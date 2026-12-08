<?php
/** Painel › Mandato: propostas (projetos, indicações, requerimentos), números do mandato e opiniões da consulta pública. */
require dirname(__DIR__) . '/app/bootstrap.php';
require ROOT . '/app/admin_ui.php';
require ROOT . '/app/mandato.php';
admin_guard(true);
mp_tables();
$self = url('/admin/mandato.php');

if (is_post()) {
    csrf_check();
    $do = in('do');
    $d = function (string $k) { $v = in($k); return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null; };
    if ($do === 'salvar') {
        $id = (int) in('id');
        $titulo = in('titulo', '', 200);
        if ($titulo === '') { flash('err', 'Informe o título.'); redirect($self . '?id=' . ($id ?: 'novo')); }
        $u = in('documento_url', '', 500); $su = in('sapl_url', '', 500);
        if (($u !== '' && !filter_var($u, FILTER_VALIDATE_URL)) || ($su !== '' && !filter_var($su, FILTER_VALIDATE_URL))) { flash('err', 'Link inválido (comece com https://).'); redirect($self . '?id=' . ($id ?: 'novo')); }
        $cols = [
            'tipo' => isset(MP_TIPOS[in('tipo')]) ? in('tipo') : 'projeto_lei', 'numero' => in('numero', '', 40) ?: null, 'titulo' => $titulo,
            'resumo' => in('resumo', '', 1000) ?: null, 'o_que_muda' => in('o_que_muda', '', 4000) ?: null, 'tema' => in('tema', '', 80) ?: null,
            'fase' => isset(MP_FASES[in('fase')]) ? in('fase') : 'protocolado', 'fase_data' => $d('fase_data'), 'apresentado_em' => $d('apresentado_em'),
            'documento_url' => $u ?: null, 'sapl_url' => $su ?: null, 'consulta_aberta' => !empty($_POST['consulta_aberta']) ? 1 : 0, 'consulta_ate' => $d('consulta_ate'),
            'status' => in('status') === 'publicado' ? 'publicado' : 'rascunho', 'destaque' => !empty($_POST['destaque']) ? 1 : 0,
        ];
        if ($id) {
            if (!empty($_POST['novo_slug'])) $cols['slug'] = mp_slug_unique($titulo, $id);
            q('UPDATE mp_projetos SET ' . implode(', ', array_map(function ($k) { return "$k = ?"; }, array_keys($cols))) . ' WHERE id = ?', array_merge(array_values($cols), [$id]));
        } else {
            $cols['slug'] = mp_slug_unique($titulo);
            q('INSERT INTO mp_projetos (' . implode(', ', array_keys($cols)) . ') VALUES (?' . str_repeat(', ?', count($cols) - 1) . ')', array_values($cols));
            $id = (int) db()->lastInsertId();
        }
        flash('ok', 'Proposta salva.' . ($cols['status'] === 'publicado' ? ' Ela aparece na página.' : ' Está em rascunho.'));
        redirect($self . '?id=' . $id);
    }
    if ($do === 'excluir') {
        q('DELETE FROM mp_projetos WHERE id = ?', [(int) in('id')]);
        flash('ok', 'Proposta excluída (com votos e opiniões).');
        redirect($self);
    }
    if ($do === 'numeros') {
        foreach (['projetos', 'leis', 'indicacoes', 'requerimentos', 'audiencias', 'mocoes', 'presenca'] as $k) mp_cfg_set($k, preg_replace('/[^\d,.]/', '', in($k)));
        mp_cfg_set('numeros_ate', $d('numeros_ate') ?? '');
        mp_cfg_set('numeros_fonte', in('numeros_fonte', '', 300) ?: MP_CFG_DEFAULTS['numeros_fonte']);
        flash('ok', 'Números salvos.');
        redirect($self . '?aba=numeros');
    }
    if ($do === 'comentario') {
        $cid = (int) in('cid');
        $to = in('para');
        if ($to === 'excluir') q('DELETE FROM mp_comentarios WHERE id = ?', [$cid]);
        elseif (in_array($to, ['aprovado', 'recusado', 'pendente'], true)) q('UPDATE mp_comentarios SET status = ? WHERE id = ?', [$to, $cid]);
        if (isset($_POST['resposta'])) { $r = in('resposta', '', 2000); q('UPDATE mp_comentarios SET resposta = ?, resposta_em = ? WHERE id = ?', [$r ?: null, $r ? date('Y-m-d H:i:s') : null, $cid]); }
        flash('ok', 'Opinião atualizada.');
        redirect($self . '?aba=opinioes' . (in('st') ? '&st=' . rawurlencode(in('st')) : ''));
    }
}

$idq = (string) ($_GET['id'] ?? '');
$aba = in_array($_GET['aba'] ?? '', ['numeros', 'opinioes'], true) ? $_GET['aba'] : 'lista';
$pend = (int) q("SELECT COUNT(*) FROM mp_comentarios WHERE status = 'pendente'")->fetchColumn();
admin_head('Mandato', 'mp');
$tabs = function (string $on) use ($self, $pend) {
    echo '<nav class="tabs" aria-label="Seções">';
    foreach (['lista' => 'Propostas', 'opinioes' => 'Opiniões' . ($pend ? ' <span>' . $pend . '</span>' : ''), 'numeros' => 'Números do mandato'] as $k => $l)
        echo '<a href="' . e($self . ($k === 'lista' ? '' : '?aba=' . $k)) . '"' . ($k === $on ? ' class="on" aria-current="page"' : '') . '>' . $l . '</a>';
    echo '</nav>';
};

if ($idq !== ''):
    $p = $idq === 'novo' ? null : q('SELECT * FROM mp_projetos WHERE id = ?', [(int) $idq])->fetch();
    if ($idq !== 'novo' && !$p) { echo '<p class="empty">Proposta não encontrada.</p>'; admin_foot(); exit; }
    $p = $p ?: ['id' => 0, 'tipo' => 'projeto_lei', 'numero' => '', 'titulo' => '', 'resumo' => '', 'o_que_muda' => '', 'tema' => '', 'fase' => 'protocolado', 'fase_data' => '', 'apresentado_em' => '', 'documento_url' => '', 'sapl_url' => '', 'consulta_aberta' => 0, 'consulta_ate' => '', 'status' => 'rascunho', 'destaque' => 0, 'slug' => ''];
    $votos = $p['id'] ? q("SELECT SUM(voto = 'apoio') a, SUM(voto = 'contra') c FROM mp_votos WHERE projeto_id = ?", [$p['id']])->fetch() : ['a' => 0, 'c' => 0];
?>
<div class="top">
  <div><a class="small" href="<?= e($self) ?>">← Propostas</a><h1><?= $p['id'] ? e($p['titulo']) : 'Nova proposta' ?></h1>
    <?php if ($p['id']): ?><p><span class="badge <?= $p['status'] === 'publicado' ? 'badge--pub' : 'badge--draft' ?>"><?= $p['status'] === 'publicado' ? 'Publicada' : 'Rascunho' ?></span> · <?= (int) $votos['a'] ?> apoiam · <?= (int) $votos['c'] ?> não apoiam</p><?php endif; ?></div>
  <?php if ($p['id']): ?><div class="row"><a class="btn btn--ghost" href="<?= e(url('/mandato/' . $p['slug'] . '/')) ?>" target="_blank" rel="noopener"><?= icon('arrow-square-out') ?>Ver a página</a></div><?php endif; ?>
</div>
<form method="post" class="card" style="max-width:860px">
  <?= csrf_field() ?><input type="hidden" name="do" value="salvar"><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
  <div class="grid g3" style="gap:12px">
    <div class="fd"><label for="tp">Tipo</label><select id="tp" name="tipo"><?php foreach (MP_TIPOS as $k => [$l]): ?><option value="<?= e($k) ?>"<?= $p['tipo'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <div class="fd"><label for="nu">Número</label><input id="nu" name="numero" maxlength="40" value="<?= e($p['numero']) ?>" placeholder="Ex.: 123/2026"></div>
    <div class="fd"><label for="tm">Tema</label><input id="tm" name="tema" maxlength="80" value="<?= e($p['tema']) ?>" placeholder="Ex.: Moradia"></div>
  </div>
  <div class="fd"><label for="ti">Título (em linguagem simples)</label><input id="ti" name="titulo" maxlength="200" required value="<?= e($p['titulo']) ?>"></div>
  <?php if ($p['id']): ?><label class="check small" style="margin:-8px 0 14px"><input type="checkbox" name="novo_slug" value="1"> Atualizar o endereço da página com o novo título (o link antigo para de funcionar)</label><?php endif; ?>
  <div class="fd"><label for="re">Resumo</label><textarea id="re" name="resumo" rows="3" maxlength="1000"><?= e($p['resumo']) ?></textarea><p class="hint">Duas ou três frases: o problema e o que a proposta faz.</p></div>
  <div class="fd"><label for="om">O que muda <small>(um item por linha)</small></label><textarea id="om" name="o_que_muda" rows="4"><?= e($p['o_que_muda']) ?></textarea></div>
  <div class="grid g3" style="gap:12px">
    <div class="fd"><label for="fa">Fase</label><select id="fa" name="fase"><?php foreach (MP_FASES as $k => $l): ?><option value="<?= e($k) ?>"<?= $p['fase'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <div class="fd"><label for="fd">Data da fase</label><input id="fd" type="date" name="fase_data" value="<?= e($p['fase_data']) ?>"></div>
    <div class="fd"><label for="ap">Apresentado em</label><input id="ap" type="date" name="apresentado_em" value="<?= e($p['apresentado_em']) ?>"></div>
  </div>
  <div class="fd"><label for="du">Link do texto completo <small>(PDF no site da Câmara ou outro)</small></label><input id="du" type="url" name="documento_url" maxlength="500" value="<?= e($p['documento_url']) ?>" placeholder="https://"></div>
  <div class="fd"><label for="su">Link da matéria no SAPL da Câmara</label><input id="su" type="url" name="sapl_url" maxlength="500" value="<?= e($p['sapl_url'] ?? '') ?>" placeholder="https://sapl.novafriburgo.rj.leg.br/materia/..."></div>
  <div class="grid g2" style="gap:12px;align-items:end">
    <label class="check"><input type="checkbox" name="consulta_aberta" value="1"<?= (int) $p['consulta_aberta'] ? ' checked' : '' ?>> Consulta pública aberta (votos e opiniões)</label>
    <div class="fd"><label for="ca">Consulta aberta até <small>(opcional)</small></label><input id="ca" type="date" name="consulta_ate" value="<?= e($p['consulta_ate']) ?>"></div>
  </div>
  <div class="grid g2" style="gap:12px;align-items:end;margin-top:6px">
    <div class="fd"><label for="sta">Status</label><select id="sta" name="status"><option value="rascunho"<?= $p['status'] === 'rascunho' ? ' selected' : '' ?>>Rascunho (só no painel)</option><option value="publicado"<?= $p['status'] === 'publicado' ? ' selected' : '' ?>>Publicada</option></select></div>
    <label class="check"><input type="checkbox" name="destaque" value="1"<?= (int) $p['destaque'] ? ' checked' : '' ?>> Mostrar primeiro na lista</label>
  </div>
  <div class="row" style="margin-top:10px"><button class="btn btn--or" type="submit"><?= icon('check', 'bold') ?>Salvar</button></div>
</form>
<?php if ($p['id']): ?>
<form method="post" class="row" style="margin-top:14px" data-confirm="Excluir esta proposta com todos os votos e opiniões?"><?= csrf_field() ?><input type="hidden" name="do" value="excluir"><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><button class="btn btn--danger btn--sm" type="submit">Excluir proposta</button></form>
<?php endif; ?>
<?php
elseif ($aba === 'numeros'):
    $tabs('numeros');
?>
<form method="post" class="card" style="max-width:760px">
  <?= csrf_field() ?><input type="hidden" name="do" value="numeros">
  <h2>Números do mandato</h2>
  <p class="small muted" style="margin:-6px 0 14px">Automáticos: projetos de lei (pelas propostas publicadas), ofícios enviados e demandas resolvidas (pelo Friburgo no Mapa). Os campos abaixo vêm do SAPL da Câmara (sapl.novafriburgo.rj.leg.br/parlamentar/136/materias). Em branco, usa a contagem das propostas cadastradas; número zero não aparece no site.</p>
  <div class="grid g2" style="gap:12px">
    <div class="fd"><label for="n0">Projetos de lei apresentados</label><input id="n0" name="projetos" inputmode="numeric" value="<?= e(mp_cfg('projetos')) ?>"></div>
    <div class="fd"><label for="n7">Audiências públicas pedidas</label><input id="n7" name="audiencias" inputmode="numeric" value="<?= e(mp_cfg('audiencias')) ?>"></div>
    <div class="fd"><label for="n8">Moções de louvor e homenagens</label><input id="n8" name="mocoes" inputmode="numeric" value="<?= e(mp_cfg('mocoes')) ?>"></div>
    <div class="fd"><label for="n1">Projetos que viraram lei</label><input id="n1" name="leis" inputmode="numeric" value="<?= e(mp_cfg('leis')) ?>"></div>
    <div class="fd"><label for="n2">Indicações</label><input id="n2" name="indicacoes" inputmode="numeric" value="<?= e(mp_cfg('indicacoes')) ?>"></div>
    <div class="fd"><label for="n3">Requerimentos</label><input id="n3" name="requerimentos" inputmode="numeric" value="<?= e(mp_cfg('requerimentos')) ?>"></div>
    <div class="fd"><label for="n4">Presença nas sessões (%)</label><input id="n4" name="presenca" inputmode="decimal" value="<?= e(mp_cfg('presenca')) ?>"></div>
    <div class="fd"><label for="n5">Atualizado em</label><input id="n5" type="date" name="numeros_ate" value="<?= e(mp_cfg('numeros_ate')) ?>"></div>
    <div class="fd"><label for="n6">Fonte</label><input id="n6" name="numeros_fonte" maxlength="300" value="<?= e(mp_cfg('numeros_fonte')) ?>"></div>
  </div>
  <button class="btn btn--or" type="submit"><?= icon('check', 'bold') ?>Salvar números</button>
</form>
<?php
elseif ($aba === 'opinioes'):
    $tabs('opinioes');
    $st = in_array($_GET['st'] ?? '', ['aprovado', 'recusado', 'todos'], true) ? $_GET['st'] : 'pendente';
    $rows = q('SELECT c.*, p.titulo, p.slug FROM mp_comentarios c JOIN mp_projetos p ON p.id = c.projeto_id' . ($st === 'todos' ? '' : ' WHERE c.status = ?') . ' ORDER BY c.id DESC LIMIT 200', $st === 'todos' ? [] : [$st])->fetchAll();
?>
<div class="row" style="margin-bottom:12px">
<?php foreach (['pendente' => 'Para revisar', 'aprovado' => 'Aprovadas', 'recusado' => 'Recusadas', 'todos' => 'Todas'] as $k => $l): ?>
  <a class="btn btn--sm <?= $k === $st ? '' : 'btn--ghost' ?>" href="<?= e($self . '?aba=opinioes&st=' . $k) ?>"><?= $l ?></a>
<?php endforeach; ?>
</div>
<div class="card">
<?php if (!$rows): ?><p class="empty">Nenhuma opinião aqui.</p><?php endif; ?>
<?php foreach ($rows as $c): ?>
  <div style="padding:14px 0;border-bottom:1px solid var(--line)">
    <p class="small muted" style="margin:0 0 4px"><a href="<?= e($self . '?id=' . $c['projeto_id']) ?>"><?= e($c['titulo']) ?></a> · <?= date('d/m/Y H:i', strtotime($c['criado_em'])) ?> · <span class="badge"><?= e($c['status']) ?></span><?= $c['voto'] ? ' · ' . ($c['voto'] === 'apoio' ? 'apoia' : 'não apoia') : '' ?></p>
    <p style="margin:0 0 4px"><b><?= e($c['nome']) ?></b><?= $c['bairro'] ? ' · ' . e($c['bairro']) : '' ?><?= $c['contato'] ? ' <span class="small muted">(' . e($c['contato']) . ')</span>' : '' ?></p>
    <p style="margin:0 0 10px;white-space:pre-line"><?= e($c['texto']) ?></p>
    <form method="post" class="grid" style="gap:8px">
      <?= csrf_field() ?><input type="hidden" name="do" value="comentario"><input type="hidden" name="cid" value="<?= (int) $c['id'] ?>"><input type="hidden" name="st" value="<?= e($st) ?>">
      <textarea name="resposta" rows="2" placeholder="Resposta do gabinete (opcional, aparece embaixo da opinião)"><?= e($c['resposta']) ?></textarea>
      <div class="row">
        <button class="btn btn--sm" name="para" value="aprovado" type="submit">Aprovar<?= $c['status'] === 'aprovado' ? ' e salvar resposta' : '' ?></button>
        <?php if ($c['status'] !== 'recusado'): ?><button class="btn btn--sm btn--ghost" name="para" value="recusado" type="submit">Recusar</button><?php endif; ?>
        <button class="btn btn--sm btn--danger" name="para" value="excluir" type="submit" formnovalidate>Excluir</button>
      </div>
    </form>
  </div>
<?php endforeach; ?>
</div>
<?php
else:
    $tabs('lista');
    $rows = mp_list(true);
?>
<div class="top">
  <div><h1>Mandato</h1><p>Propostas que aparecem em <a href="<?= e(url('/mandato/')) ?>" target="_blank">/mandato/</a> (link aberto, fora do menu e do Google). Rascunhos só aparecem para quem está logado.</p></div>
  <div class="row"><a class="btn btn--or" href="<?= e($self . '?id=novo') ?>"><?= icon('plus', 'bold') ?>Nova proposta</a></div>
</div>
<div class="card">
<?php if (!$rows): ?><p class="empty">Nenhuma proposta cadastrada.</p><?php else: ?>
  <table class="tbl">
    <thead><tr><th>Proposta</th><th class="hide-m">Fase</th><th>Consulta</th><th class="hide-m">Status</th></tr></thead>
    <tbody>
<?php foreach ($rows as $p): $link = $self . '?id=' . $p['id']; ?>
      <tr data-href="<?= e($link) ?>" tabindex="0">
        <td><a class="t" href="<?= e($link) ?>"><?= e($p['titulo']) ?></a><div class="small muted"><?= e(mp_tipo($p['tipo'])) ?><?= $p['numero'] ? ' nº ' . e($p['numero']) : '' ?></div></td>
        <td class="hide-m small"><?= e(mp_fase($p['fase'])) ?></td>
        <td class="small"><?= mp_consulta_aberta($p) ? '<span class="badge badge--new">aberta</span>' : 'fechada' ?><br><span class="muted"><?= (int) $p['v_apoio'] ?> sim · <?= (int) $p['v_contra'] ?> não · <?= (int) $p['n_com'] ?> opiniões</span></td>
        <td class="hide-m"><span class="badge <?= $p['status'] === 'publicado' ? 'badge--pub' : 'badge--draft' ?>"><?= $p['status'] === 'publicado' ? 'Publicada' : 'Rascunho' ?></span></td>
      </tr>
<?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
</div>
<?php endif;
admin_foot();
