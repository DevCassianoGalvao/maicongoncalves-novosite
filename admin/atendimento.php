<?php
require dirname(__DIR__) . '/app/bootstrap.php';
require ROOT . '/app/admin_ui.php';
require_once ROOT . '/app/notify.php';
$user = admin_guard();

$id = (int) ($_GET['id'] ?? 0);
$t = q('SELECT * FROM tickets WHERE id = ?', [$id])->fetch();
if (!$t) { flash('err', 'Atendimento não encontrado.'); redirect(url('/admin/atendimentos.php')); }
$self = url('/admin/atendimento.php?id=' . $id);
$photos = json_decode((string) $t['photos'], true) ?: [];
$after = json_decode((string) $t['after_photo'], true);
$video = json_decode((string) ($t['video'] ?? ''), true);
$canPublish = $t['lat'] !== null && ($photos || $video || !empty($t['instagram']));

if (is_post()) {
    csrf_check();
    $do = in('do');
    $from = $t['status'];
    $set = function (string $status, array $extra = []) use ($t, $user, $from) {
        $cols = array_merge(['status' => $status], $extra);
        $sql = implode(', ', array_map(function ($c) { return "$c = ?"; }, array_keys($cols)));
        q("UPDATE tickets SET $sql, updated_at = NOW() WHERE id = ?", array_merge(array_values($cols), [$t['id']]));
        ticket_note((int) $t['id'], 'Situação: ' . TICKET_STATUS[$from] . ' → ' . TICKET_STATUS[$status] . '.', (int) $user['id']);
    };
    // aviso por e-mail para quem enviou (quando marcado e houver e-mail)
    $notify = function (string $kind) use ($id, $user) {
        if (empty($_POST['notify'])) return '';
        [$ok, $info] = citizen_notify($id, $kind);
        ticket_note($id, $ok ? 'E-mail de aviso enviado para a pessoa.' : 'E-mail de aviso não enviado: ' . $info . '.', (int) $user['id']);
        return $ok ? ' A pessoa foi avisada por e-mail.' : ' Não foi possível enviar o e-mail de aviso (' . $info . ').';
    };
    switch ($do) {
        case 'save':
            $cat = in('category', '', 20);
            $mail = mb_strtolower(in('email', '', 190));
            $igIn = is_admin($user) ? in('instagram', '', 255) : (string) ($t['instagram'] ?? ''); // só o administrador mexe no vídeo do Instagram
            $ig = $igIn !== '' ? instagram_normalize($igIn) : null;
            if ($igIn !== '' && !$ig) { flash('err', 'O link do Instagram não parece ser de um post ou reel. O restante foi salvo.'); }
            if (($ig ?? '') !== (string) ($t['instagram'] ?? '')) {
                $old = json_decode((string) ($t['instagram_thumb'] ?? ''), true);
                if ($old && ($of = ticket_photo_path($old['src']))) @unlink($of);
                $th = $ig ? instagram_fetch_thumb($ig) : null;
                q('UPDATE tickets SET instagram = ?, instagram_thumb = ? WHERE id = ?', [$ig, $th ? json_encode($th, JSON_UNESCAPED_SLASHES) : null, $id]);
                ticket_note($id, $ig ? 'Vídeo do Instagram vinculado' . ($th ? ' (capa baixada).' : ' (sem capa: o card usa a foto da demanda).') : 'Vídeo do Instagram removido.', (int) $user['id']);
            }
            q('UPDATE tickets SET category = ?, secretaria = ?, protocol = ?, public_text = ?, anonymous = ?, address = ?, neighborhood = ?, email = ?, updated_at = NOW() WHERE id = ?', [
                isset(ticket_cats(true)[$cat]) ? $cat : null, (isset(SECRETARIAS[in('secretaria', '', 20)]) ? in('secretaria', '', 20) : null), in('protocol', '', 80) ?: null, in('public_text', '', 3000) ?: null,
                !empty($_POST['anonymous']) ? 1 : 0, in('address', '', 255) ?: null, in('neighborhood', '', 120) ?: null, filter_var($mail, FILTER_VALIDATE_EMAIL) ? $mail : null, $id]);
            flash('ok', 'Dados do atendimento salvos.');
            break;
        case 'photo_add':
            $room = 3 - count(array_filter($photos, function ($p) use ($video) { return empty($video['poster']) || $p['src'] !== $video['poster']['src']; }));
            $files = $_FILES['fotos'] ?? null; $added = 0; $errs = [];
            if ($files && is_array($files['name'])) {
                foreach ($files['name'] as $i => $name) {
                    if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                    if ($added >= $room) { $errs[] = 'o limite é de 3 fotos'; break; }
                    if ($files['error'][$i] !== UPLOAD_ERR_OK) { $errs[] = '"' . $name . '": falha no envio'; continue; }
                    try { $photos[] = ticket_photo_store($files['tmp_name'][$i]); $added++; } catch (Throwable $ex) { $errs[] = '"' . $name . '": ' . $ex->getMessage(); }
                }
            }
            if ($added) {
                q('UPDATE tickets SET photos = ?, updated_at = NOW() WHERE id = ?', [json_encode(array_values($photos), JSON_UNESCAPED_SLASHES), $id]);
                ticket_note($id, $added . ($added === 1 ? ' foto adicionada.' : ' fotos adicionadas.'), (int) $user['id']);
            }
            if ($added) flash('ok', $added . ($added === 1 ? ' foto adicionada.' : ' fotos adicionadas.') . ($errs ? ' Mas: ' . implode('; ', $errs) . '.' : ''));
            else flash('err', $errs ? 'Não foi possível adicionar: ' . implode('; ', $errs) . '.' : 'Escolha uma foto para enviar.');
            break;
        case 'photo_del':
            $src = in('src', '', 120);
            if (!empty($video['poster']) && $video['poster']['src'] === $src) { flash('err', 'Essa imagem é a capa do vídeo.'); break; }
            $keep = array_values(array_filter($photos, function ($p) use ($src) { return $p['src'] !== $src; }));
            if (count($keep) === count($photos)) break;
            if (!$keep && !$video && empty($t['instagram']) && in_array($t['status'], ['publicado', 'resolvido'], true)) { flash('err', 'Esta demanda está no mapa e precisa de ao menos uma foto, vídeo ou Instagram.'); break; }
            if ($f = ticket_photo_path($src)) @unlink($f);
            q('UPDATE tickets SET photos = ?, updated_at = NOW() WHERE id = ?', [json_encode($keep, JSON_UNESCAPED_SLASHES), $id]);
            ticket_note($id, 'Foto removida.', (int) $user['id']);
            flash('ok', 'Foto removida.');
            break;
        case 'merge':
            $other = (int) in('other', '', 10);
            $into = in('dir', '', 6) === 'here' ? $id : $other;  // here = a outra vem para esta; there = esta vai para a outra
            $from = $into === $id ? $other : $id;
            $o = q('SELECT * FROM tickets WHERE id = ?', [$other])->fetch();
            if (!$o || $o['dup_of'] || !in_array($o['status'], ['novo', 'analise', 'publicado'], true) || $t['dup_of']) { flash('err', 'Não dá para juntar: uma das demandas já foi juntada ou não está mais aberta.'); break; }
            try {
                ticket_merge($from, $into, (int) $user['id']);
                flash('ok', 'Pronto: ' . ticket_code($from) . ' foi juntada a ' . ticket_code($into) . '. Agora são ' . ticket_report_count($into) . ' pessoas relatando, e todas recebem os avisos por e-mail.');
                if ($into !== $id) redirect(url('/admin/atendimento.php?id=' . $into));
            } catch (Throwable $ex) { flash('err', $ex->getMessage()); }
            break;
        case 'notdup':
            q('UPDATE tickets SET dup_suspect = NULL WHERE id = ?', [$id]);
            ticket_note($id, 'Conferido: não é duplicada.', (int) $user['id']);
            flash('ok', 'Marcado como problema diferente.');
            break;
        case 'note':
            if (in('body', '', 3000) !== '') { ticket_note($id, in('body', '', 3000), (int) $user['id']); flash('ok', 'Anotação registrada.'); }
            break;
        case 'analise':
            $set('analise');
            flash('ok', 'Atendimento em análise.');
            break;
        case 'publish':
            if (!$canPublish) { flash('err', 'Para ir ao mapa, o atendimento precisa de foto ou vídeo e localização.'); break; }
            if (!$t['category']) q('UPDATE tickets SET category = ? WHERE id = ?', [isset(ticket_cats(true)[in('category', '', 20)]) ? in('category', '', 20) : 'outro', $id]);
            if ($t['public_text'] === null || $t['public_text'] === '') q('UPDATE tickets SET public_text = description WHERE id = ?', [$id]);
            $set('publicado', ['published_at' => date('Y-m-d H:i:s'), 'resolved_at' => null]);
            flash('ok', 'Aprovado! Já está no mapa e o contador começou a contar.' . $notify('publicado'));
            break;
        case 'resolve':
            $extra = ['resolved_at' => date('Y-m-d H:i:s')];
            if (!empty($_FILES['after']['tmp_name']) && $_FILES['after']['error'] === UPLOAD_ERR_OK) {
                try { $extra['after_photo'] = json_encode(ticket_photo_store($_FILES['after']['tmp_name']), JSON_UNESCAPED_SLASHES); }
                catch (Throwable $ex) { flash('err', 'Foto de depois: ' . $ex->getMessage()); }
            }
            $set('resolvido', $extra);
            flash('ok', 'Marcado como resolvido. O pino ficou verde no mapa.' . $notify('resolvido'));
            break;
        case 'unpublish':
            $set('analise', ['published_at' => null, 'resolved_at' => null]);
            flash('ok', 'Retirado do mapa. Voltou para análise.');
            break;
        case 'reopen':
            $t['status'] === 'resolvido' ? $set('publicado', ['resolved_at' => null]) : $set('analise');
            flash('ok', 'Atendimento reaberto.');
            break;
        case 'archive':
            $set('arquivado', ['published_at' => null, 'resolved_at' => null]);
            flash('ok', 'Atendimento arquivado. Não aparece no mapa.');
            break;
        case 'delete':
            if (!is_admin($user)) { flash('err', 'Só o administrador pode excluir atendimentos.'); break; }
            foreach (array_merge($photos, $after ? [$after] : [], !empty($video['poster']) ? [$video['poster']] : []) as $p) if ($f = ticket_photo_path($p['src'])) @unlink($f);
            if ($video && ($f = ticket_video_path($video['src']))) @unlink($f);
            if (($it = json_decode((string) ($t['instagram_thumb'] ?? ''), true)) && ($f = ticket_photo_path($it['src']))) @unlink($f);
            foreach (q('SELECT media FROM ticket_reports WHERE ticket_id = ?', [$id])->fetchAll(PDO::FETCH_COLUMN) as $m) {
                $m = json_decode((string) $m, true) ?: [];
                foreach (array_merge($m['photos'] ?? [], !empty($m['video']['poster']) ? [$m['video']['poster']] : []) as $p) if ($f = ticket_photo_path($p['src'])) @unlink($f);
                if (!empty($m['video']['src']) && ($f = ticket_video_path($m['video']['src']))) @unlink($f);
            }
            app_log('exclusoes', ticket_code($id) . ' | ' . $t['name'] . ' | ' . $t['category'] . ' | ' . $t['status'] . ' | por ' . $user['email']);
            q('DELETE FROM tickets WHERE id = ?', [$id]);
            flash('ok', 'Atendimento ' . ticket_code($id) . ' e as fotos foram apagados.');
            redirect(url('/admin/atendimentos.php'));
    }
    redirect($self);
}

$reports = q('SELECT * FROM ticket_reports WHERE ticket_id = ? ORDER BY created_at, id', [$id])->fetchAll();
$recips = ticket_recipients($t);
$cands = (!$t['dup_of'] && in_array($t['status'], ['novo', 'analise', 'publicado'], true) && $t['source'] !== 'contato')
    ? dup_candidates(['cat' => $t['category'], 'lat' => $t['lat'], 'lng' => $t['lng'], 'street' => $t['address'], 'hood' => $t['neighborhood'], 'exclude' => $id, 'limit' => 6]) : [];
if ($t['dup_suspect'] && $t['status'] !== 'arquivado' && !array_filter($cands, function ($c) use ($t) { return (int) $c['id'] === (int) $t['dup_suspect']; })) {
    // a sugestão feita na chegada continua valendo mesmo que o tipo ou o local tenham sido editados depois
    $sus = q("SELECT t.*, (SELECT COUNT(*) FROM ticket_reports r WHERE r.ticket_id = t.id) AS reps FROM tickets t WHERE t.id = ? AND t.dup_of IS NULL AND t.status IN ('novo','analise','publicado')", [(int) $t['dup_suspect']])->fetch();
    if ($sus) { $sus['dist'] = ($t['lat'] !== null && $sus['lat'] !== null) ? (int) round(geo_distance((float) $t['lat'], (float) $t['lng'], (float) $sus['lat'], (float) $sus['lng'])) : null; $sus['why'] = 'perto'; $sus['reports'] = 1 + (int) $sus['reps']; array_unshift($cands, $sus); }
}
$notifyLabel = function () use ($recips) {
    if (!$recips) return '';
    $n = count($recips);
    return '<label class="check small"><input type="checkbox" name="notify" value="1" checked> Avisar ' . ($n === 1 ? e(array_key_first($recips)) : $n . ' pessoas') . ' por e-mail</label>';
};
$notes = q('SELECT n.*, u.name AS author FROM ticket_notes n LEFT JOIN users u ON u.id = n.user_id WHERE n.ticket_id = ? ORDER BY n.created_at DESC, n.id DESC', [$id])->fetchAll();
$digits = preg_replace('/\D+/', '', (string) $t['phone']);
$wa = $digits ? 'https://wa.me/' . (strlen($digits) <= 11 ? '55' : '') . $digits . '?text=' . rawurlencode('Olá' . ($t['name'] ? ', ' . first_name($t['name']) : '') . '! Aqui é do gabinete do Vereador Maicon Gonçalves, sobre a sua ' . ($t['source'] !== 'contato' ? 'demanda ' : 'mensagem ') . ticket_code($id) . '.') : '';
$what = $t['source'] !== 'contato' ? cat_label($t['category']) : ($t['subject'] ?: 'Contato');
$leaflet = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css"><script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>';

admin_head('Atendimento ' . ticket_code($id), 'tickets', $leaflet);
?>
<div class="top">
  <div><h1><?= e($what) ?> <span class="muted" style="font-weight:600"><?= ticket_code($id) ?></span></h1>
    <p><?= ticket_badge($t) ?><?= $reports ? ' <span class="badge badge--rep">' . (count($reports) + 1) . ' pessoas relataram</span>' : '' ?> <span class="badge badge--src"><?= ['mapa' => 'Enviada pelo site', 'painel' => 'Cadastrada no painel', 'contato' => 'Formulário de contato (antigo)'][$t['source']] ?? 'Site' ?></span> · recebido em <?= date('d/m/Y \à\s H:i', strtotime($t['created_at'])) ?></p></div>
  <a class="btn btn--ghost" href="<?= e(url('/admin/atendimentos.php')) ?>"><?= icon('arrow-left') ?>Voltar</a>
</div>
<?php if ($t['dup_of']): ?>
<div class="alert alert--ok"><?= icon('git-merge') ?><span>Esta demanda foi juntada à <a href="<?= e(url('/admin/atendimento.php?id=' . (int) $t['dup_of'])) ?>"><b><?= ticket_code((int) $t['dup_of']) ?></b></a> (mesmo problema). Quem enviou recebe os avisos de lá.</span></div>
<?php endif; ?>
<?php if ($cands): ?>
<div class="card dup-card">
  <h2><?= icon('copy') ?><?= $t['dup_suspect'] ? 'Possível duplicada' : 'Demandas parecidas por perto' ?></h2>
  <p class="small muted" style="margin:-6px 0 12px">Mesmo tipo, a até <?= cat_radius($t['category']) ?> m (raio de "<?= e(cat_label($t['category'])) ?>") ou na mesma rua. Se for o mesmo problema, junte: as fotos e o contato vão para uma só demanda e todos recebem os avisos.</p>
  <ul class="dup-list">
<?php foreach ($cands as $c): $cph = json_decode((string) $c['photos'], true) ?: []; $clink = url('/admin/atendimento.php?id=' . $c['id']); ?>
    <li>
      <a href="<?= e($clink) ?>" target="_blank"><?php if ($cph): ?><img class="thumb" src="<?= e(ticket_photo_url((int) $c['id'], $cph[0]['src']) . '&s=s') ?>" alt=""><?php else: ?><span class="thumb thumb--ic"><?= icon('map-pin') ?></span><?php endif; ?></a>
      <div><a class="t" href="<?= e($clink) ?>" target="_blank"><?= e(cat_label($c['category'])) ?> <?= ticket_code((int) $c['id']) ?></a> <?= ticket_badge($c) ?><?= $c['reports'] > 1 ? ' <span class="badge badge--rep">' . $c['reports'] . ' pessoas</span>' : '' ?>
        <div class="small muted"><?= e(dup_why($c)) ?> · <?= e(trim(($c['address'] ?: '') . ($c['neighborhood'] ? ' – ' . $c['neighborhood'] : '')) ?: '—') ?> · recebida em <?= date('d/m/Y', strtotime($c['created_at'])) ?> · <?= e($c['name'] ?: 'sem nome') ?></div></div>
      <div class="dup-acts">
        <form method="post" data-confirm="Juntar esta demanda (<?= ticket_code($id) ?>) à <?= ticket_code((int) $c['id']) ?>? Esta será arquivada e quem enviou passa a acompanhar a <?= ticket_code((int) $c['id']) ?>."><?= csrf_field() ?><input type="hidden" name="do" value="merge"><input type="hidden" name="other" value="<?= (int) $c['id'] ?>"><input type="hidden" name="dir" value="there"><button class="btn btn--or btn--sm" type="submit"><?= icon('git-merge') ?>Juntar a <?= ticket_code((int) $c['id']) ?></button></form>
        <form method="post" data-confirm="Trazer a <?= ticket_code((int) $c['id']) ?> para esta (<?= ticket_code($id) ?>)? A <?= ticket_code((int) $c['id']) ?> será arquivada."><?= csrf_field() ?><input type="hidden" name="do" value="merge"><input type="hidden" name="other" value="<?= (int) $c['id'] ?>"><input type="hidden" name="dir" value="here"><button class="link-btn small" type="submit">ou trazer ela para esta</button></form>
      </div>
    </li>
<?php endforeach; ?>
  </ul>
<?php if ($t['dup_suspect']): ?>
  <form method="post" style="margin-top:10px"><?= csrf_field() ?><input type="hidden" name="do" value="notdup"><button class="link-btn small" type="submit">Não é duplicada (é outro problema)</button></form>
<?php endif; ?>
</div>
<?php endif; ?>
<div class="edit">
  <div>
<?php if ($video): ?>
    <div class="card">
      <h2>Vídeo <span class="small muted" style="font-weight:600"><?= number_format(($video['size'] ?? 0) / 1048576, 1, ',', '') ?> MB<?= !empty($video['dur']) ? ' · ' . (int) round($video['dur']) . ' s' : '' ?></span></h2>
      <video class="tk-video" controls playsinline preload="metadata"<?= !empty($video['poster']) ? ' poster="' . e(ticket_photo_url($id, $video['poster']['src'])) . '"' : '' ?>><source src="<?= e(ticket_photo_url($id, $video['src'])) ?>" type="<?= e($video['mime'] ?? 'video/mp4') ?>"></video>
      <p class="small muted" style="margin:8px 0 0"><a href="<?= e(ticket_photo_url($id, $video['src'])) ?>" download>Baixar o vídeo</a></p>
    </div>
<?php endif; ?>
<?php if (!empty($t['instagram'])): $it = json_decode((string) ($t['instagram_thumb'] ?? ''), true); ?>
    <div class="card">
      <h2>Vídeo do Instagram</h2>
      <a class="tk-ig" href="<?= e($t['instagram']) ?>" target="_blank" rel="noopener"><?php if ($it): ?><img src="<?= e(ticket_photo_url($id, $it['src'])) ?>" alt=""><?php endif; ?><span><?= icon('instagram-logo') ?>Abrir no Instagram</span></a>
      <p class="small muted" style="margin:8px 0 0"><?= e($t['instagram']) ?><?= $it ? '' : ' · sem capa do Instagram: no mapa aparece a foto da demanda' ?></p>
    </div>
<?php endif; ?>
<?php $shown = array_values(array_filter($photos, function ($p) use ($video) { return empty($video['poster']) || $p['src'] !== $video['poster']['src']; })); ?>
    <div class="card">
      <h2>Fotos</h2>
<?php if ($shown): ?>
      <div class="tk-photos">
<?php foreach ($shown as $p): $u = ticket_photo_url($id, $p['src']); ?>
        <div style="position:relative"><a href="<?= e($u) ?>" target="_blank" rel="noopener"><img src="<?= e($u) ?>" alt="Foto enviada"></a>
          <form method="post" data-confirm="Remover esta foto?" style="margin:6px 0 0"><?= csrf_field() ?><input type="hidden" name="do" value="photo_del"><input type="hidden" name="src" value="<?= e($p['src']) ?>"><button class="link-btn small danger" type="submit">Remover</button></form></div>
<?php endforeach; ?>
      </div>
<?php else: ?><p class="small muted" style="margin:0 0 10px">Nenhuma foto ainda.</p><?php endif; ?>
<?php if (count($shown) < 3): ?>
      <form method="post" enctype="multipart/form-data" style="margin-top:12px"><?= csrf_field() ?><input type="hidden" name="do" value="photo_add">
        <label class="drop"><input type="file" name="fotos[]" accept="image/*" multiple required><span>Adicionar foto (até <?= 3 - count($shown) ?>)</span></label>
        <button class="btn btn--ghost btn--sm" type="submit" style="margin-top:8px"><?= icon('plus', 'bold') ?>Enviar</button>
      </form>
<?php endif; ?>
    </div>
    <div class="card">
      <h2><?= $t['source'] !== 'contato' ? 'Relato' : 'Mensagem' ?></h2>
      <p class="tk-text"><?= nl2br(e($t['description'])) ?></p>
    </div>
<?php if ($reports): ?>
    <div class="card">
      <h2>Outras pessoas que relataram <span class="small muted" style="font-weight:600"><?= count($reports) ?></span></h2>
      <ol class="rep-list">
<?php foreach ($reports as $r): $m = json_decode((string) $r['media'], true) ?: []; $rd = preg_replace('/\D+/', '', (string) $r['phone']); ?>
        <li>
          <p style="margin:0"><b><?= e($r['name'] ?: 'Sem nome') ?></b><?= $r['anonymous'] ? ' <span class="badge">não quer o nome no mapa</span>' : '' ?>
            <?= $r['merged_from'] ? ' <span class="badge">veio da ' . ticket_code((int) $r['merged_from']) . '</span>' : ' <span class="badge">"é o mesmo problema" no site</span>' ?></p>
          <p class="small muted" style="margin:2px 0 6px"><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?> · <?= e($r['phone']) ?><?= $rd ? ' · <a href="https://wa.me/' . (strlen($rd) <= 11 ? '55' : '') . $rd . '" target="_blank" rel="noopener">WhatsApp</a>' : '' ?><?= $r['email'] ? ' · <a href="mailto:' . e($r['email']) . '">' . e($r['email']) . '</a>' : '' ?></p>
<?php if ($r['description']): ?>          <p class="tk-text" style="margin:0 0 6px"><?= nl2br(e($r['description'])) ?></p><?php endif; ?>
<?php if (!empty($m['photos']) || !empty($m['video'])): ?>
          <div class="tk-photos tk-photos--sm">
<?php foreach ($m['photos'] ?? [] as $p): $u = ticket_photo_url($id, $p['src']); ?><a href="<?= e($u) ?>" target="_blank" rel="noopener"><img src="<?= e($u) ?>&amp;s=s" alt="Foto do relato"></a><?php endforeach; ?>
<?php if (!empty($m['video']['src'])): ?><a class="small" href="<?= e(ticket_photo_url($id, $m['video']['src'])) ?>" target="_blank" rel="noopener"><?= icon('video-camera') ?> Ver vídeo</a><?php endif; ?>
          </div>
<?php endif; ?>
        </li>
<?php endforeach; ?>
      </ol>
    </div>
<?php endif; ?>
    <div class="card">
      <h2>Local</h2>
      <p style="margin:0 0 4px"><b><?= e($t['address'] ?: 'Endereço não informado') ?></b><?= $t['neighborhood'] ? ' – ' . e($t['neighborhood']) : '' ?></p>
<?php if ($t['geo_address']): ?><p class="small muted" style="margin:0 0 10px">Pela localização: <?= e($t['geo_address']) ?></p><?php endif; ?>
<?php if ($t['lat'] !== null): ?>
      <div id="tk-map" class="tk-map" data-lat="<?= e($t['lat']) ?>" data-lng="<?= e($t['lng']) ?>"></div>
      <p class="small muted" style="margin:8px 0 0"><?= $t['geo_manual'] ? 'Ponto marcado à mão no mapa.' : ($t['accuracy'] ? 'GPS do aparelho, precisão de ±' . (int) $t['accuracy'] . ' m.' : '') ?>
        <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= e($t['lat'] . ',' . $t['lng']) ?>" target="_blank" rel="noopener">Abrir no Google Maps</a></p>
<?php else: ?>
      <p class="small muted">A pessoa não compartilhou a localização.</p>
<?php endif; ?>
    </div>
    <div class="card">
      <h2>Histórico e anotações</h2>
      <form method="post" class="tk-note">
        <?= csrf_field() ?><input type="hidden" name="do" value="note">
        <textarea name="body" rows="2" placeholder="Ex.: Liguei para a moradora, buraco confirmado. Ofício enviado à Secretaria de Obras." required></textarea>
        <button class="btn btn--sm" type="submit">Anotar</button>
      </form>
      <ol class="tk-log">
<?php foreach ($notes as $n): ?>
        <li><span class="small muted"><?= date('d/m/Y H:i', strtotime($n['created_at'])) ?> · <?= e($n['author'] ?: 'Sistema') ?></span><p><?= nl2br(e($n['body'])) ?></p></li>
<?php endforeach; ?>
      </ol>
    </div>
  </div>

  <div class="edit-side">
    <div class="card">
      <h2>Situação</h2>
<?php if ($t['status'] === 'publicado'): ?>
      <div class="tk-timer"><?= icon('timer') ?><div><small>Aguardando a Prefeitura há</small><b><?= human_span(time() - strtotime($t['published_at'])) ?></b><small>desde <?= date('d/m/Y H:i', strtotime($t['published_at'])) ?></small></div></div>
<?php elseif ($t['status'] === 'resolvido'): ?>
      <div class="tk-timer tk-timer--ok"><?= icon('check-circle') ?><div><small>Resolvido em</small><b><?= human_span(strtotime($t['resolved_at']) - strtotime($t['published_at'])) ?></b><small>em <?= date('d/m/Y', strtotime($t['resolved_at'])) ?></small></div></div>
<?php if ($after): ?><img class="tk-after" src="<?= e(ticket_photo_url($id, $after['src'])) ?>" alt="Foto depois"><?php endif; ?>
<?php endif; ?>
      <div class="tk-acts">
<?php if (in_array($t['status'], ['novo', 'analise'], true)): ?>
<?php if ($t['status'] === 'novo'): ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="analise"><button class="btn btn--ghost btn--block" type="submit"><?= icon('magnifying-glass') ?>Começar análise</button></form>
<?php endif; ?>
        <form method="post" data-confirm="Aprovar e publicar no mapa? O contador começa a contar agora."><?= csrf_field() ?><input type="hidden" name="do" value="publish">
          <?= $notifyLabel() ?>
          <button class="btn btn--or btn--block" type="submit"<?= $canPublish ? '' : ' disabled' ?>><?= icon('map-pin') ?>Aprovar e publicar no mapa</button></form>
<?php if (!$canPublish): ?><p class="hint small muted" style="margin:0">Só vai ao mapa com foto, vídeo ou Instagram, e localização.</p><?php else: ?><p class="hint small muted" style="margin:0">Use depois de enviar o pedido à Prefeitura. O contador começa a contar no momento da aprovação.</p><?php endif; ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="archive"><button class="link-btn small" type="submit">Arquivar (não vai ao mapa)</button></form>
<?php elseif ($t['status'] === 'publicado'): ?>
        <form method="post" enctype="multipart/form-data" class="tk-resolve" data-confirm="Marcar como resolvido? O contador para e o pino fica verde.">
          <?= csrf_field() ?><input type="hidden" name="do" value="resolve">
          <label class="drop"><input type="file" name="after" accept="image/*"><span>Foto de depois (opcional)</span></label>
          <?= $notifyLabel() ?>
          <button class="btn btn--block" type="submit" style="background:#16A34A"><?= icon('check-circle') ?>Marcar como resolvido</button>
        </form>
        <form method="post" data-confirm="Tirar do mapa e voltar para análise? O contador será zerado."><?= csrf_field() ?><input type="hidden" name="do" value="unpublish"><button class="link-btn small" type="submit">Tirar do mapa</button></form>
<?php else: ?>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="reopen"><button class="btn btn--ghost btn--block" type="submit"><?= icon('arrow-counter-clockwise') ?>Reabrir</button></form>
<?php endif; ?>
      </div>
    </div>
    <div class="card">
      <h2>Quem enviou</h2>
      <p style="margin:0 0 4px"><b><?= e($t['name'] ?: 'Sem nome') ?></b><?= $t['anonymous'] ? ' <span class="badge">não quer o nome no mapa</span>' : '' ?></p>
      <p class="small muted" style="margin:0 0 12px"><?= e($t['phone']) ?><?= $t['birth'] ? ' · nasc. ' . e($t['birth']) : '' ?><?php if ($t['email']): ?><br><a href="mailto:<?= e($t['email']) ?>"><?= e($t['email']) ?></a><?php endif; ?></p>
<?php if ($wa): ?><a class="btn btn--block" style="background:#1FAF5A" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?>Conversar no WhatsApp</a><?php endif; ?>
    </div>
    <form method="post" class="card" id="oficio" data-download action="<?= e(url('/admin/oficio.php')) ?>">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $id ?>">
      <h2>Gerar ofício</h2>
      <p class="hint small muted" style="margin:-6px 0 12px">Baixa o ofício em Word, já com texto formal, endereço, data e <?= count($photos) ? count($photos) . ' foto' . (count($photos) > 1 ? 's' : '') : 'sem fotos' ?>. Revise, salve em PDF e assine.</p>
      <div class="fd"><label for="of-sec">Para quem</label><select id="of-sec" name="secretaria" required><?= str_replace('<option value="">Ainda não definida</option>', '<option value="">Escolha…</option>', secretaria_options($t['secretaria'] ?? null)) ?></select></div>
      <div class="fd"><label>Tratamento</label>
        <div class="row" style="gap:16px"><label class="check small"><input type="radio" name="g" value="m" checked> Senhor</label><label class="check small"><input type="radio" name="g" value="f"> Senhora</label></div>
        <p class="hint">Vira "Senhor Secretário", "Senhora Subprefeita" etc.</p></div>
      <div class="fd"><label for="of-num">Nº do ofício <small class="muted">(opcional)</small></label><input type="text" id="of-num" name="numero" inputmode="numeric" maxlength="6" placeholder="Em branco = preencher no Word"><p class="hint">Se ficar em branco, sai destacado em amarelo no documento.</p></div>
      <div class="fd"><label for="of-comp">Motivo com suas palavras <small class="muted">(opcional)</small></label><textarea id="of-comp" name="complemento" rows="3" placeholder="Ex.: os brinquedos encontram-se quebrados e enferrujados, apresentando riscos à segurança das crianças"></textarea><p class="hint">Se vazio, usa o texto padrão do tipo "<?= e(cat_label($t['category'])) ?>".</p></div>
      <button class="btn btn--or btn--block" type="submit"><?= icon('download-simple') ?>Gerar ofício (Word)</button>
    </form>
    <form method="post" class="card">
      <?= csrf_field() ?><input type="hidden" name="do" value="save">
      <h2>Encaminhamento</h2>
      <div class="fd"><label for="category">Tipo do problema</label><select id="category" name="category"><option value="">—</option>
<?php $cats = ticket_cats(); if ($t['category'] && !isset($cats[$t['category']])) $cats[$t['category']] = cat_label($t['category']) . ' (desativado)'; foreach ($cats as $k => $v): ?><option value="<?= $k ?>"<?= $t['category'] === $k ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
      <div class="fd"><label for="secretaria">Secretaria responsável <small class="muted">(só equipe)</small></label><select id="secretaria" name="secretaria"><?= secretaria_options($t['secretaria'] ?? null) ?></select><p class="hint">Quem recebe o pedido na Prefeitura. Não aparece no mapa nem no card; alimenta o comparativo de resolução por secretaria no site.</p></div>
      <div class="fd"><label for="protocol">Nº do ofício ou protocolo</label><input type="text" id="protocol" name="protocol" value="<?= e($t['protocol']) ?>"><p class="hint">Aparece no card da demanda no mapa. Ex.: Ofício nº 209/2026.</p></div>
<?php if (is_admin($user)): ?>
      <div class="fd"><label for="instagram">Vídeo do Instagram <small class="muted">(só administrador)</small></label><input type="url" id="instagram" name="instagram" value="<?= e($t['instagram'] ?? '') ?>" placeholder="https://www.instagram.com/reel/..." inputmode="url"><p class="hint">Aparece no card do mapa com play; ao tocar, abre no Instagram.</p></div>
<?php endif; ?>
      <div class="fd"><label for="email">E-mail da pessoa</label><input type="email" id="email" name="email" value="<?= e($t['email'] ?? '') ?>"><p class="hint">Recebe os avisos quando for à Prefeitura e quando for resolvida.</p></div>
      <div class="fd"><label for="address">Rua e número</label><input type="text" id="address" name="address" value="<?= e($t['address']) ?>"></div>
      <div class="fd"><label for="neighborhood">Bairro</label><input type="text" id="neighborhood" name="neighborhood" value="<?= e($t['neighborhood']) ?>"></div>
      <div class="fd"><label for="public_text">Texto que aparece no mapa</label><textarea id="public_text" name="public_text" rows="4" placeholder="Se vazio, usa o relato da pessoa."><?= e($t['public_text'] ?? '') ?></textarea><p class="hint">Revise e tire dados pessoais antes de publicar.</p></div>
      <label class="check small" style="margin-bottom:14px"><input type="checkbox" name="anonymous" value="1"<?= $t['anonymous'] ? ' checked' : '' ?>> Não mostrar o nome no mapa</label>
      <button class="btn btn--block" type="submit"><?= icon('check', 'bold') ?>Salvar</button>
    </form>
<?php if (is_admin($user)): ?>
    <form method="post" class="card" style="margin-top:34px" data-confirm="EXCLUIR DE VEZ o atendimento <?= e(ticket_code($id)) ?> e as fotos? Não dá para desfazer. Para só tirar da lista, use Arquivar.">
      <?= csrf_field() ?><input type="hidden" name="do" value="delete">
      <button class="btn btn--danger btn--block" type="submit">Excluir atendimento</button>
    </form>
<?php endif; ?>
  </div>
</div>
<?php ob_start(); ?>
<script>
(function () {
  var el = document.getElementById('tk-map');
  if (!el || !window.L) return;
  var ll = [parseFloat(el.dataset.lat), parseFloat(el.dataset.lng)];
  var m = L.map(el, { scrollWheelZoom: false }).setView(ll, 17);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(m);
  L.marker(ll).addTo(m);
})();
</script>
<?php admin_foot(ob_get_clean());
