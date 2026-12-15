<?php
/**
 * GET  → demandas publicadas no mapa (JSON)
 * POST → registra uma nova demanda (fica "Nova" no painel até o gabinete aprovar)
 */
require dirname(__DIR__) . '/app/bootstrap.php';
require_once ROOT . '/app/tickets.php';
require ROOT . '/app/mail.php';

if (!is_post()) {
    // ?near=lat,lng[&cat=][&rua=][&bairro=] → demandas em aberto que podem ser o mesmo problema
    // (mesmo tipo no raio do tipo, ou mesma rua e bairro). Das que ainda não estão no mapa, só tipo, distância e dias: nada pessoal.
    if (isset($_GET['near'])) {
        header('Cache-Control: no-store');
        if (!rate_ok('near', 90, 600)) json_out(['ok' => true, 'items' => []]);
        $p = array_map('floatval', explode(',', (string) $_GET['near']));
        if (count($p) !== 2 || abs($p[0] + 22.28) > 0.6 || abs($p[1] + 42.53) > 0.6) json_out(['ok' => true, 'items' => []]);
        [$la, $lo] = $p;
        $cat = (string) ($_GET['cat'] ?? '');
        if (!isset(ticket_cats(true)[$cat])) $cat = '';
        $rows = dup_candidates(['cat' => $cat, 'lat' => $la, 'lng' => $lo, 'street' => mb_substr((string) ($_GET['rua'] ?? ''), 0, 255), 'hood' => mb_substr((string) ($_GET['bairro'] ?? ''), 0, 120), 'limit' => 8]);
        $out = [];
        foreach ($rows as $r) {
            $pub = $r['status'] === 'publicado';
            $ph = $pub ? (json_decode((string) $r['photos'], true) ?: []) : [];
            $out[] = [
                'id' => $pub ? (int) $r['id'] : null,
                'tk' => (int) $r['id'] . '.' . dup_token((int) $r['id']),
                'cat' => (string) $r['category'], 'catLabel' => cat_label($r['category']),
                'pub' => $pub, 'dist' => $r['dist'], 'why' => $r['why'], 'reports' => $r['reports'],
                'code' => $pub ? ticket_code((int) $r['id']) : null,
                'place' => $pub ? trim(($r['address'] ?: '') . ($r['neighborhood'] ? ($r['address'] ? ' – ' : '') . $r['neighborhood'] : '')) : '',
                'thumb' => $ph ? ticket_photo_url((int) $r['id'], $ph[0]['src']) . '&s=s' : null,
                'since' => $pub && $r['published_at'] ? date('c', strtotime($r['published_at'])) : null,
                'days' => max(0, (int) floor((time() - strtotime($r['created_at'])) / 86400)),
            ];
        }
        json_out(['ok' => true, 'r' => $cat !== '' ? cat_radius($cat) : CAT_RADIUS_FALLBACK, 'items' => $out]);
    }
    header('Cache-Control: public, max-age=60');
    json_out(['ok' => true, 'items' => tickets_public()]);
}

if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) json_out(['ok' => false, 'error' => 'Os arquivos ficaram pesados demais. Tente com menos fotos ou um vídeo mais curto.'], 413);
$origin = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($origin !== '' && $host !== '' && parse_url($origin, PHP_URL_HOST) !== parse_url('http://' . $host, PHP_URL_HOST)) json_out(['ok' => false, 'error' => 'Origem não permitida.'], 403);

$f = function (string $k, int $max = 255): string {
    $v = $_POST[$k] ?? '';
    return is_string($v) ? mb_substr(trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v)), 0, $max) : '';
};
$started = (int) $f('t', 20);
if ($f('website') !== '' || ($started > 0 && time() - intdiv($started, 1000) < 4)) json_out(['ok' => true, 'code' => '#00000']);
if (!rate_ok('demanda', 6, 3600)) json_out(['ok' => false, 'error' => 'Você já registrou várias demandas agora há pouco. Tente mais tarde ou fale pelo WhatsApp.'], 429);

$anon = $f('anonimo', 1) === '1';
$d = [
    'source' => 'mapa',
    'category' => $f('categoria', 20),
    'name' => $f('nome', 120),
    'phone' => $f('whatsapp', 30),
    'email' => mb_strtolower($f('email', 190)),
    'anonymous' => $anon,
    'description' => $f('descricao', 1500),
    'address' => $f('endereco', 255),
    'neighborhood' => $f('bairro', 120),
    'geo_address' => $f('geo_addr', 300),
    'consent' => $f('consentimento', 1) === '1',
];
$lat = filter_var($_POST['lat'] ?? '', FILTER_VALIDATE_FLOAT);
$lng = filter_var($_POST['lng'] ?? '', FILTER_VALIDATE_FLOAT);
$digits = preg_replace('/\D+/', '', $d['phone']);

// "É o mesmo problema": soma o relato a uma demanda que já existe, em vez de abrir outra
$junto = $f('junto', 40);
if ($junto !== '') {
    [$jid, $jtk] = array_pad(explode('.', $junto, 2), 2, '');
    $jid = (int) $jid;
    $orig = $jid ? q('SELECT * FROM tickets WHERE id = ?', [$jid])->fetch() : null;
    if ($orig && $orig['dup_of']) $orig = q('SELECT * FROM tickets WHERE id = ?', [(int) $orig['dup_of']])->fetch();
    if (!$orig || !hash_equals(dup_token($jid), (string) $jtk) || !in_array($orig['status'], ['novo', 'analise', 'publicado'], true)) {
        json_out(['ok' => false, 'error' => 'Essa demanda não está mais aberta. Toque em "Desfazer" e envie como uma demanda nova.'], 422);
    }
    if (!$anon && $d['name'] === '') json_out(['ok' => false, 'error' => 'Informe seu nome (ou marque para não aparecer).', 'field' => 'nome'], 422);
    if (strlen($digits) < 10 || strlen($digits) > 13) json_out(['ok' => false, 'error' => 'Informe seu WhatsApp com DDD para nossa equipe falar com você.', 'field' => 'whatsapp'], 422);
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => 'Informe um e-mail válido para receber os avisos da demanda.', 'field' => 'email'], 422);
    if (!$d['consent']) json_out(['ok' => false, 'error' => 'Para enviar, é preciso concordar com o uso dos dados.', 'field' => 'consentimento'], 422);
    $q = q('SELECT COUNT(*) FROM ticket_reports WHERE ticket_id = ? AND (phone = ? OR email = ?)', [(int) $orig['id'], $d['phone'], $d['email']])->fetchColumn();
    $oid = (int) $orig['id'];
    $code = ticket_code($oid);
    if ($q || ($d['email'] !== '' && mb_strtolower((string) $orig['email']) === $d['email'])) json_out(['ok' => true, 'code' => $code, 'joined' => true, 'reports' => ticket_report_count($oid), 'again' => true]);
    $media = [];
    $files = $_FILES['fotos'] ?? null;
    if ($files && is_array($files['name'])) {
        foreach ($files['name'] as $i => $name) {
            if (count($media['photos'] ?? []) >= 3 || $files['error'][$i] !== UPLOAD_ERR_OK) continue;
            try { $media['photos'][] = ticket_photo_store($files['tmp_name'][$i]); } catch (Throwable $ex) {}
        }
    }
    $vf = $_FILES['video'] ?? null;
    if ($vf && !is_array($vf['name']) && $vf['error'] === UPLOAD_ERR_OK) { try { $media['video'] = ticket_video_store($vf['tmp_name']); } catch (Throwable $ex) {} }
    $jl = filter_var($_POST['lat'] ?? '', FILTER_VALIDATE_FLOAT); $jg = filter_var($_POST['lng'] ?? '', FILTER_VALIDATE_FLOAT);
    ticket_report_add($oid, $d + ['lat' => $jl !== false ? round($jl, 7) : null, 'lng' => $jg !== false ? round($jg, 7) : null], $media);
    $n = ticket_report_count($oid);
    ticket_note($oid, 'Mais uma pessoa relatou o mesmo problema pelo site: ' . ($d['name'] ?: 'sem nome') . ' (' . $d['phone'] . '). Agora são ' . $n . '.');
    if ($f('novidades', 1) === '1') { try { subscriber_optin($d['email'], $d['name'], 'demanda'); } catch (Throwable $ex) {} }
    $cat = cat_label($orig['category']);
    $link = abs_url('/admin/atendimento.php?id=' . $oid);
    $html = '<!doctype html><html><body style="margin:0;background:#F1F4F9;font-family:Arial,Helvetica,sans-serif"><div style="max-width:600px;margin:0 auto;padding:24px 14px">
  <div style="background:#031436;color:#fff;border-radius:16px 16px 0 0;padding:20px 22px"><div style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#FF8A3D;font-weight:700">Mais um relato no Friburgo no Mapa</div>
  <div style="font-size:20px;font-weight:700;margin-top:6px">' . e($cat) . ' ' . $code . ' — agora ' . $n . ' pessoas</div></div>
  <div style="background:#fff;border-radius:0 0 16px 16px;padding:18px 22px 22px;color:#0F1B3A;font-size:15px;line-height:1.6">
  <p style="margin:0 0 8px"><b>' . e($d['name'] ?: 'Sem nome') . '</b> · ' . e($d['phone']) . ' · ' . e($d['email']) . '</p>' .
  ($d['description'] !== '' ? '<p style="margin:0 0 12px">' . nl2br(e($d['description'])) . '</p>' : '') .
  '<p style="margin:0 0 14px;color:#5B6884;font-size:13px">A pessoa marcou "é o mesmo problema" no site. Não foi aberta uma demanda nova.</p>
  <a href="' . e($link) . '" style="display:inline-block;padding:12px 20px;border-radius:999px;background:#FE6500;color:#fff;text-decoration:none;font-weight:700">Abrir no painel</a></div></div></body></html>';
    [$sent, $info] = brevo_send('Mais um relato: ' . $cat . ' ' . $code . ' (' . $n . ' pessoas)', $html, "Mais um relato na demanda $code ($cat). Agora são $n pessoas.\n{$d['name']} · {$d['phone']} · {$d['email']}\n{$d['description']}\n\n$link\n", [], ['email' => $d['email'], 'name' => $d['name'] ?: $d['email']]);
    app_log('demandas', $code . ' | relato somado | e-mail ' . ($sent ? 'enviado ' . $info : 'falhou: ' . $info));
    json_out(['ok' => true, 'code' => $code, 'joined' => true, 'reports' => $n]);
}

if (!isset(ticket_cats()[$d['category']])) json_out(['ok' => false, 'error' => 'Escolha o tipo da demanda.', 'field' => 'categoria'], 422);
if ($lat === false || $lng === false || abs($lat + 22.28) > 0.6 || abs($lng + 42.53) > 0.6) json_out(['ok' => false, 'error' => 'Marque no mapa onde fica o problema (dentro de Nova Friburgo).', 'field' => 'lat'], 422);
if ($d['description'] === '') json_out(['ok' => false, 'error' => 'Descreva rapidamente o problema.', 'field' => 'descricao'], 422);
if (!$anon && $d['name'] === '') json_out(['ok' => false, 'error' => 'Informe seu nome (ou marque para não aparecer).', 'field' => 'nome'], 422);
if (strlen($digits) < 10 || strlen($digits) > 13) json_out(['ok' => false, 'error' => 'Informe seu WhatsApp com DDD para nossa equipe falar com você.', 'field' => 'whatsapp'], 422);
if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => 'Informe um e-mail válido para receber os avisos da sua demanda.', 'field' => 'email'], 422);
if (!$d['consent']) json_out(['ok' => false, 'error' => 'Para enviar, é preciso concordar com o uso dos dados.', 'field' => 'consentimento'], 422);

$photos = [];
$files = $_FILES['fotos'] ?? null;
if ($files && is_array($files['name'])) {
    foreach ($files['name'] as $i => $name) {
        if (count($photos) >= 3 || $files['error'][$i] !== UPLOAD_ERR_OK) continue;
        try { $photos[] = ticket_photo_store($files['tmp_name'][$i]); }
        catch (Throwable $ex) { json_out(['ok' => false, 'error' => 'Foto "' . $name . '": ' . $ex->getMessage(), 'field' => 'fotos'], 422); }
    }
}
// vídeo (opcional, 1 por demanda): chega já comprimido pelo navegador; a capa vem como imagem
$video = null;
$vf = $_FILES['video'] ?? null;
if ($vf && !is_array($vf['name']) && $vf['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($vf['error'] !== UPLOAD_ERR_OK) json_out(['ok' => false, 'error' => $vf['error'] === UPLOAD_ERR_INI_SIZE ? 'O vídeo ficou grande demais. Envie um vídeo mais curto.' : 'Falha no envio do vídeo. Tente de novo.', 'field' => 'fotos'], 422);
    try { $video = ticket_video_store($vf['tmp_name']); }
    catch (Throwable $ex) { foreach ($photos as $p) if ($pf = ticket_photo_path($p['src'])) @unlink($pf); json_out(['ok' => false, 'error' => $ex->getMessage(), 'field' => 'fotos'], 422); }
    $pp = $_FILES['video_poster'] ?? null;
    if ($pp && !is_array($pp['name']) && $pp['error'] === UPLOAD_ERR_OK) {
        try { $video['poster'] = ticket_photo_store($pp['tmp_name']); } catch (Throwable $ex) {}
    }
    $dur = (float) ($_POST['video_dur'] ?? 0);
    if ($dur > 0 && $dur < 3600) $video['dur'] = round($dur, 1);
    if (!$photos && !empty($video['poster'])) $photos[] = $video['poster']; // a capa vira a foto do card no mapa
}
if (!$photos && !$video) json_out(['ok' => false, 'error' => 'Envie pelo menos uma foto ou um vídeo do problema.', 'field' => 'fotos'], 422);

$d['lat'] = round($lat, 7);
$d['lng'] = round($lng, 7);
$d['accuracy'] = (int) round((float) ($_POST['acc'] ?? 0)) ?: null;
$d['geo_manual'] = $f('geo_manual', 1) === '1';
$d['photos'] = $photos;
$id = ticket_create($d);
if ($video) q('UPDATE tickets SET video = ? WHERE id = ?', [json_encode($video, JSON_UNESCAPED_SLASHES), $id]);
ticket_note($id, 'Demanda registrada pelo Friburgo no Mapa.');
$dup = null;
try { $dup = ticket_flag_dup($id); } catch (Throwable $ex) { app_log('demandas', 'checagem de duplicada falhou: ' . $ex->getMessage()); }
if ($f('novidades', 1) === '1') {
    q('UPDATE tickets SET news_optin = 1 WHERE id = ?', [$id]);
    try { subscriber_optin($d['email'], $d['name'], 'demanda'); } catch (Throwable $ex) { app_log('demandas', 'inscrição de novidades falhou: ' . $ex->getMessage()); }
}

// e-mail para o gabinete: "Nova demanda", com as fotos em anexo
$cat = cat_label($d['category']);
$code = ticket_code($id);
$link = abs_url('/admin/atendimento.php?id=' . $id);
$ll = sprintf('%.6f,%.6f', $d['lat'], $d['lng']);
$gmaps = 'https://www.google.com/maps/search/?api=1&query=' . $ll;
$waNum = strlen($digits) <= 11 ? '55' . $digits : $digits;
$attach = [];
foreach ((is_array($files) ? (array) $files['tmp_name'] : []) as $i => $tmp) {
    if (count($attach) >= 3 || ($files['error'][$i] ?? 1) !== UPLOAD_ERR_OK) continue;
    try { $attach[] = ['name' => sprintf('foto-%d-%s.jpg', count($attach) + 1, ltrim($code, '#')), 'content' => img_to_jpeg($tmp)]; } catch (Throwable $ex) {}
}
if ($video && !empty($video['poster']) && count($attach) < 3 && ($pf = ticket_photo_path($video['poster']['src']))) {
    try { $attach[] = ['name' => 'capa-do-video-' . ltrim($code, '#') . '.jpg', 'content' => img_to_jpeg($pf)]; } catch (Throwable $ex) {}
}
$place = trim($d['address'] . ($d['neighborhood'] ? ($d['address'] ? ' – ' : '') . $d['neighborhood'] : ''));
$rows = [
    ['Protocolo', $code],
    ['Tipo', e($cat)],
    ['Nome', e($d['name'] ?: 'Não informado') . ($anon ? ' <span style="color:#9A5B00">(não quer o nome no mapa)</span>' : '')],
    ['WhatsApp', e($d['phone']) . ' &nbsp;<a href="https://wa.me/' . $waNum . '" style="color:#0144C9">abrir conversa</a>'],
    ['E-mail', '<a href="mailto:' . e($d['email']) . '" style="color:#0144C9">' . e($d['email']) . '</a>'],
    ['Local', ($place !== '' ? e($place) . '<br>' : '') . ($d['geo_address'] !== '' ? '<span style="color:#5B6884">' . e($d['geo_address']) . '</span><br>' : '') .
        '<a href="' . e($gmaps) . '" style="color:#0144C9">Ver no Google Maps</a>'],
    ...($dup ? [['Atenção', '<b style="color:#B84800">Possível duplicada de ' . ticket_code((int) $dup['id']) . '</b> (' . e(cat_label($dup['category'])) . ', ' . e(dup_why($dup)) . ') — confira no painel e use "Juntar" se for o mesmo problema.']] : []),
    ['Fotos', count($attach) . ' em anexo'],
    ...($video ? [['Vídeo', number_format($video['size'] / 1048576, 1, ',', '') . ' MB' . (!empty($video['dur']) ? ', ' . (int) round($video['dur']) . ' s' : '') . ' — <a href="' . e($link) . '" style="color:#0144C9">assistir no painel</a>']] : []),
];
$tr = '';
foreach ($rows as [$k, $v]) {
    $tr .= '<tr><td style="padding:10px 14px;border-bottom:1px solid #E3EAF4;color:#5B6884;font-size:13px;font-weight:700;white-space:nowrap;vertical-align:top">' . $k .
           '</td><td style="padding:10px 14px;border-bottom:1px solid #E3EAF4;color:#0F1B3A;font-size:15px">' . $v . '</td></tr>';
}
$html = '<!doctype html><html><body style="margin:0;background:#F1F4F9;font-family:Arial,Helvetica,sans-serif">
<div style="max-width:640px;margin:0 auto;padding:24px 14px">
  <div style="background:#031436;color:#fff;border-radius:16px 16px 0 0;padding:20px 22px">
    <div style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#FF8A3D;font-weight:700">Nova demanda no Friburgo no Mapa</div>
    <div style="font-size:20px;font-weight:700;margin-top:6px">' . e($cat) . ($d['neighborhood'] ? ' — ' . e($d['neighborhood']) : '') . '</div>
  </div>
  <table role="presentation" cellspacing="0" cellpadding="0" style="width:100%;background:#fff;border-collapse:collapse">' . $tr . '</table>
  <div style="background:#fff;padding:18px 22px;border-top:4px solid #FE6500">
    <div style="font-size:13px;font-weight:700;color:#5B6884;margin-bottom:6px">O que está acontecendo</div>
    <div style="font-size:15px;line-height:1.6;color:#0F1B3A">' . nl2br(e($d['description'])) . '</div>
  </div>
  <div style="background:#fff;border-radius:0 0 16px 16px;padding:6px 22px 22px">
    <a href="' . e($link) . '" style="display:inline-block;padding:12px 20px;border-radius:999px;background:#FE6500;color:#fff;text-decoration:none;font-weight:700">Abrir no painel</a>
    <p style="color:#8A96B0;font-size:12px;margin:14px 0 0">Registrado em ' . date('d/m/Y \à\s H:i') . '. Só aparece no mapa depois que o gabinete aprovar.</p>
  </div>
</div></body></html>';
$text = "NOVA DEMANDA NO FRIBURGO NO MAPA\n\nProtocolo: $code\nTipo: $cat\nNome: " . ($d['name'] ?: 'Não informado') . ($anon ? ' (não quer o nome no mapa)' : '') .
    "\nWhatsApp: {$d['phone']}\nE-mail: {$d['email']}\nLocal: $place " . $d['geo_address'] . "\nMapa: $gmaps\n\n{$d['description']}\n\nAbrir no painel: $link\n";
[$sent, $info] = brevo_send('Nova demanda: ' . $cat . ($d['neighborhood'] ? ' – ' . $d['neighborhood'] : ''), $html, $text, $attach, ['email' => $d['email'], 'name' => $d['name'] ?: $d['email']]);
app_log('demandas', $code . ' | ' . $cat . ' | e-mail ' . ($sent ? 'enviado ' . $info : 'falhou: ' . $info));

json_out(['ok' => true, 'code' => ticket_code($id)]);
