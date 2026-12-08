<?php
/** Painel › Obras da cidade: revisar obras vindas do PNCP, publicar, editar situação e moderar fotos de moradores. */
require dirname(__DIR__) . '/app/bootstrap.php';
require ROOT . '/app/admin_ui.php';
require ROOT . '/app/obras.php';
admin_guard(true);
ob_tables();
$self = url('/admin/obras.php');

if (is_post()) {
    csrf_check();
    $do = in('do');
    if ($do === 'coletar') {
        $lock = fopen(storage() . '/obras.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) { flash('err', 'Já tem uma coleta rodando. Espere alguns minutos.'); redirect($self); }
        try {
            $r = ob_sync(45);
            flash($r['erros'] && !$r['lidos'] ? 'err' : 'ok', "Coleta: {$r['de_compras']} obras achadas nas licitações do Fiscalize Você; no PNCP, {$r['lidos']} contratos lidos, {$r['novas']} de obra novos, {$r['atualizadas']} atualizados." .
                ($r['completo'] ? '' : ' Ainda há meses para ler: clique de novo ou deixe a coleta automática terminar.') . ($r['erros'] ? ' Erros: ' . e(implode(' | ', array_slice($r['erros'], 0, 2))) : ''));
        } catch (Throwable $ex) { flash('err', 'A coleta falhou: ' . $ex->getMessage()); }
        redirect($self);
    }
    if ($do === 'salvar') {
        $id = (int) in('id');
        $num = function (string $k) { $s = preg_replace('/[^\d,.]/', '', in($k)); if ($s === '') return null; return (float) str_replace(['.', ','], ['', '.'], $s); };
        $d = function (string $k) { $v = in($k); return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null; };
        $st = isset(OB_STATUS[in('status')]) ? in('status') : 'novo';
        $sit = array_key_exists(in('situacao'), OB_SITUACAO) ? in('situacao') : '';
        q('UPDATE ob_obras SET titulo = ?, bairro = ?, situacao = ?, nota_publica = ?, nota_interna = ?, valor_pago = ?, valor_pago_fonte = ?, valor_pago_data = ?, status = ? WHERE id = ?',
            [in('titulo', '', 200) ?: null, in('bairro', '', 120) ?: null, $sit ?: null, in('nota_publica', '', 2000) ?: null, in('nota_interna', '', 5000) ?: null,
             $num('valor_pago'), in('valor_pago_fonte', '', 255) ?: null, $d('valor_pago_data'), $st, $id]);
        flash('ok', 'Obra salva.' . ($st === 'publicado' ? ' Ela aparece na página.' : ''));
        redirect($self . '?id=' . $id);
    }
    if ($do === 'lote') {
        $ids = array_map('intval', (array) ($_POST['ids'] ?? []));
        if ($ids && isset(OB_STATUS[in('para')])) {
            q('UPDATE ob_obras SET status = ? WHERE id IN (' . implode(',', $ids) . ')', [in('para')]);
            flash('ok', count($ids) . ' obra(s) agora: ' . mb_strtolower(OB_STATUS[in('para')], 'UTF-8') . '.');
        }
        redirect($self . '?st=' . rawurlencode(in('st')));
    }
    if ($do === 'foto') {
        $fid = (int) in('fid'); $to = in('para');
        if (in_array($to, ['aprovada', 'recusada', 'pendente'], true)) q('UPDATE ob_fotos SET status = ? WHERE id = ?', [$to, $fid]);
        if ($to === 'excluir') {
            $f = q('SELECT src FROM ob_fotos WHERE id = ?', [$fid])->fetch();
            if ($f && ($p = ob_foto_path($f['src']))) @unlink($p);
            q('DELETE FROM ob_fotos WHERE id = ?', [$fid]);
        }
        flash('ok', 'Foto atualizada.');
        $volta = in('volta');
        redirect(strpos($volta, $self) === 0 ? $volta : $self . '?aba=fotos');
    }
}

$id = (int) ($_GET['id'] ?? 0);
$aba = ($_GET['aba'] ?? '') === 'fotos' ? 'fotos' : 'lista';
$pend = (int) q("SELECT COUNT(*) FROM ob_fotos WHERE status = 'pendente'")->fetchColumn();
admin_head('Obras da cidade', 'ob');

if ($id):
    $o = q('SELECT * FROM ob_obras WHERE id = ?', [$id])->fetch();
    if (!$o) { echo '<p class="empty">Obra não encontrada.</p>'; admin_foot(); exit; }
    $fotos = q('SELECT * FROM ob_fotos WHERE obra_id = ? ORDER BY id DESC', [$id])->fetchAll();
    [, $sl] = ob_situacao($o);
?>
<div class="top">
  <div><a class="small" href="<?= e($self) ?>">← Obras</a><h1><?= e(ob_titulo($o)) ?></h1><p><?= e($o['fornecedor_nome'] ?: '') ?> · contrato <?= e($o['numero_contrato'] ?: '—') ?> · <span class="badge"><?= e(OB_STATUS[$o['status']]) ?></span></p></div>
  <div class="row">
    <a class="btn btn--ghost" href="<?= e($o['url_fonte']) ?>" target="_blank" rel="noopener"><?= icon('arrow-square-out') ?>Ver no PNCP</a>
    <?php if ($o['status'] === 'publicado'): ?><a class="btn btn--ghost" href="<?= e(url('/obras-da-cidade/#obra-' . $id)) ?>" target="_blank" rel="noopener"><?= icon('arrow-square-out') ?>Ver na página</a><?php endif; ?>
  </div>
</div>
<div class="grid g2" style="align-items:start">
  <form method="post" class="card">
    <?= csrf_field() ?><input type="hidden" name="do" value="salvar"><input type="hidden" name="id" value="<?= $id ?>">
    <h2>Como aparece na página</h2>
    <div class="fd"><label for="t">Título simples</label><input id="t" name="titulo" maxlength="200" value="<?= e($o['titulo']) ?>" placeholder="<?= e(fv_short_title((string) $o['objeto'])) ?>"><p class="hint">Ex.: "Contenção de encosta na Rua X". Em branco, usa o começo do objeto do contrato.</p></div>
    <div class="fd"><label for="b">Bairro</label><input id="b" name="bairro" maxlength="120" value="<?= e($o['bairro']) ?>"></div>
    <div class="fd"><label for="s">Situação</label><select id="s" name="situacao">
<?php foreach (OB_SITUACAO as $k => $l): ?>      <option value="<?= e($k) ?>"<?= (string) $o['situacao'] === $k ? ' selected' : '' ?>><?= e($l) ?></option>
<?php endforeach; ?></select><p class="hint">Hoje aparece: <b><?= e($sl) ?></b>. Use "Atrasada" ou "Parada" só quando o gabinete tiver conferido (foto, vistoria ou resposta da Prefeitura).</p></div>
    <div class="fd"><label for="np">Nota pública <small>(opcional)</small></label><textarea id="np" name="nota_publica" rows="3" maxlength="2000"><?= e($o['nota_publica']) ?></textarea><p class="hint">Ex.: "Vistoria do gabinete em 10/12: obra sem trabalhadores há 3 semanas. Ofício nº X enviado."</p></div>
    <div class="grid g2" style="gap:12px">
      <div class="fd"><label for="vp">Valor já pago (R$)</label><input id="vp" name="valor_pago" inputmode="decimal" value="<?= $o['valor_pago'] !== null ? e(number_format((float) $o['valor_pago'], 2, ',', '.')) : '' ?>"></div>
      <div class="fd"><label for="vd">Pago até a data</label><input id="vd" type="date" name="valor_pago_data" value="<?= e($o['valor_pago_data']) ?>"></div>
    </div>
    <div class="fd"><label for="vf">Fonte do valor pago</label><input id="vf" name="valor_pago_fonte" maxlength="255" value="<?= e($o['valor_pago_fonte']) ?>" placeholder="Portal da Transparência da Prefeitura, empenhos e pagamentos"></div>
    <div class="fd"><label for="ni">Nota interna <small>(não aparece no site)</small></label><textarea id="ni" name="nota_interna" rows="2"><?= e($o['nota_interna']) ?></textarea></div>
    <div class="fd"><label for="st">Status</label><select id="st" name="status">
<?php foreach (OB_STATUS as $k => $l): ?>      <option value="<?= e($k) ?>"<?= $o['status'] === $k ? ' selected' : '' ?>><?= e($l) ?></option>
<?php endforeach; ?></select></div>
    <button class="btn btn--or" type="submit"><?= icon('check', 'bold') ?>Salvar</button>
  </form>
  <div>
    <div class="card">
      <h2>Dados do contrato (PNCP)</h2>
      <p class="small"><?= e($o['objeto']) ?></p>
      <table class="tbl" style="margin-top:10px">
        <tr><td class="muted">Empresa</td><td><?= e($o['fornecedor_nome'] ?: '—') ?><br><span class="small muted"><?= e(fv_cnpj($o['fornecedor_cnpj'])) ?></span></td></tr>
        <tr><td class="muted">Valor inicial / global</td><td><?= fv_money($o['valor_inicial']) ?> / <b><?= fv_money($o['valor_global']) ?></b></td></tr>
        <tr><td class="muted">Assinatura</td><td><?= date_short($o['data_assinatura']) ?: '—' ?></td></tr>
        <tr><td class="muted">Vigência</td><td><?= date_short($o['vigencia_inicio']) ?: '—' ?> a <?= date_short($o['vigencia_fim']) ?: '—' ?></td></tr>
        <tr><td class="muted">Termos aditivos</td><td><?= (int) $o['aditivos'] ?><?= $o['termos_em'] ? ' <span class="small muted">(conferido em ' . date('d/m H:i', strtotime($o['termos_em'])) . ')</span>' : '' ?></td></tr>
        <tr><td class="muted">Categoria</td><td><?= e(OB_CATEGORIAS[(int) $o['categoria_id']] ?? 'outra (achada pelo texto)') ?></td></tr>
        <tr><td class="muted">Processo</td><td><?= e($o['processo'] ?: '—') ?></td></tr>
      </table>
    </div>
    <div class="card">
      <h2>Fotos de moradores (<?= count($fotos) ?>)</h2>
<?php if (!$fotos): ?><p class="muted small">Nenhuma foto enviada.</p><?php endif; ?>
<?php foreach ($fotos as $f) { ob_admin_foto($f, $self . '?id=' . $id); } ?>
    </div>
  </div>
</div>
<?php
elseif ($aba === 'fotos'):
    $fotos = q("SELECT f.*, o.titulo, o.objeto FROM ob_fotos f JOIN ob_obras o ON o.id = f.obra_id ORDER BY f.status = 'pendente' DESC, f.id DESC LIMIT 120")->fetchAll();
?>
<div class="top"><div><h1>Fotos de moradores</h1><p>Só as <b>aprovadas</b> aparecem na página. Recuse fotos com rostos em destaque, placas de carro ou que não mostrem a obra.</p></div>
  <div class="row"><a class="btn btn--ghost" href="<?= e($self) ?>"><?= icon('hard-hat') ?>Obras</a></div></div>
<div class="card">
<?php if (!$fotos): ?><p class="empty">Nenhuma foto enviada ainda.</p><?php endif; ?>
<?php foreach ($fotos as $f): ?>
  <p class="small" style="margin:14px 0 6px"><b><?= e($f['titulo'] ?: fv_short_title((string) $f['objeto'])) ?></b> · <a href="<?= e($self . '?id=' . $f['obra_id']) ?>">abrir obra</a></p>
  <?php ob_admin_foto($f, $self . '?aba=fotos'); ?>
<?php endforeach; ?>
</div>
<?php
else:
    $st = (string) ($_GET['st'] ?? 'novo');
    if (!isset(OB_STATUS[$st]) && $st !== 'todos') $st = 'novo';
    $counts = array_fill_keys(array_keys(OB_STATUS), 0);
    foreach (q('SELECT status, COUNT(*) n FROM ob_obras GROUP BY status')->fetchAll() as $r) $counts[$r['status']] = (int) $r['n'];
    $rows = q('SELECT o.*, (SELECT COUNT(*) FROM ob_fotos f WHERE f.obra_id = o.id AND f.status = \'pendente\') f_pend FROM ob_obras o' . ($st === 'todos' ? '' : ' WHERE o.status = ?') . ' ORDER BY COALESCE(o.data_assinatura, DATE(o.criado_em)) DESC, o.id DESC LIMIT 300', $st === 'todos' ? [] : [$st])->fetchAll();
?>
<div class="top">
  <div><h1>Obras da cidade</h1><p>Contratos de obras e serviços de engenharia da Prefeitura vindos do PNCP. Só as <b>publicadas</b> aparecem em <a href="<?= e(url('/obras-da-cidade/')) ?>" target="_blank">/obras-da-cidade/</a> (link aberto, fora do menu e do Google).</p></div>
  <div class="row">
    <a class="btn btn--ghost" href="<?= e($self . '?aba=fotos') ?>"><?= icon('camera') ?>Fotos<?= $pend ? ' <span class="badge badge--new">' . $pend . ' novas</span>' : '' ?></a>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="coletar"><button class="btn btn--or" type="submit"><?= icon('arrows-clockwise') ?>Coletar agora</button></form>
  </div>
</div>
<p class="small muted" style="margin:-8px 0 16px">Última coleta: <b><?= ob_cfg('ultima_coleta') ? date('d/m/Y H:i', strtotime(ob_cfg('ultima_coleta'))) : 'nunca' ?></b>. A coleta automática roda junto com a do Fiscalize Você (mesmo cron). Leitura do histórico até: <b><?= ob_cfg('cursor') ? date('m/Y', strtotime(ob_cfg('cursor') . ' -1 day')) : 'ainda não começou' ?></b>.</p>
<nav class="tabs" aria-label="Situação">
<?php foreach (OB_STATUS + ['todos' => 'Todas'] as $k => $label): ?>
  <a href="<?= e($self . '?st=' . $k) ?>"<?= $k === $st ? ' class="on" aria-current="page"' : '' ?>><?= $label ?><span><?= $k === 'todos' ? array_sum($counts) : $counts[$k] ?></span></a>
<?php endforeach; ?>
</nav>
<div class="card">
<?php if (!$rows): ?>
  <p class="empty"><?= array_sum($counts) ? 'Nenhuma obra aqui.' : 'Nenhuma obra coletada ainda. Clique em "Coletar agora".' ?></p>
<?php else: ?>
  <form method="post" id="ob-lote">
    <?= csrf_field() ?><input type="hidden" name="do" value="lote"><input type="hidden" name="st" value="<?= e($st) ?>">
    <div class="row" style="margin-bottom:10px"><label class="check small"><input type="checkbox" id="ob-all"> Selecionar todas</label>
      <select name="para"><option value="publicado">Publicar</option><option value="ocultado">Ocultar</option><option value="novo">Voltar para novas</option></select>
      <button class="btn btn--ghost btn--sm" type="submit">Aplicar às selecionadas</button></div>
  <table class="tbl">
    <thead><tr><th style="width:28px"></th><th>Obra</th><th>Valor</th><th class="hide-m">Prazo</th><th class="hide-m">Situação</th></tr></thead>
    <tbody>
<?php foreach ($rows as $o): $link = $self . '?id=' . $o['id']; [, $sl] = ob_situacao($o); ?>
      <tr data-href="<?= e($link) ?>" tabindex="0">
        <td><input type="checkbox" name="ids[]" value="<?= (int) $o['id'] ?>" aria-label="Selecionar"></td>
        <td><a class="t" href="<?= e($link) ?>"><?= e(ob_titulo($o)) ?></a><div class="small muted"><?= e(str_limit((string) $o['fornecedor_nome'], 60)) ?><?= $o['bairro'] ? ' · ' . e($o['bairro']) : '' ?><?= $o['f_pend'] ? ' <span class="badge badge--new">' . (int) $o['f_pend'] . ' foto(s) nova(s)</span>' : '' ?></div></td>
        <td><b><?= fv_money($o['valor_global'] ?: $o['valor_inicial'], false) ?></b></td>
        <td class="hide-m small"><?= $o['vigencia_fim'] ? 'até ' . date_short($o['vigencia_fim']) : '—' ?><?= (int) $o['aditivos'] ? '<br><span class="muted">' . (int) $o['aditivos'] . ' aditivo(s)</span>' : '' ?></td>
        <td class="hide-m small"><?= e($sl) ?></td>
      </tr>
<?php endforeach; ?>
    </tbody>
  </table>
  </form>
<?php endif; ?>
</div>
<?php endif;

function ob_admin_foto(array $f, string $volta): void
{
    $badge = ['pendente' => 'badge--new', 'aprovada' => 'badge--pub', 'recusada' => ''][$f['status']] ?? '';
    echo '<div class="row" style="align-items:flex-start;gap:14px;margin-bottom:14px">';
    echo '<a href="' . e(ob_foto_url($f)) . '" target="_blank"><img src="' . e(ob_foto_url($f)) . '" alt="" style="width:150px;height:110px;object-fit:cover;border-radius:10px"></a>';
    echo '<div style="flex:1;min-width:200px"><span class="badge ' . $badge . '">' . e($f['status']) . '</span> <span class="small muted">' . date('d/m/Y H:i', strtotime($f['criado_em'])) . '</span>';
    echo '<p class="small" style="margin:6px 0">' . e($f['comentario'] ?: '(sem comentário)') . '</p>';
    echo '<p class="small muted" style="margin:0 0 8px">' . e($f['nome'] ?: 'sem nome') . ($f['contato'] ? ' · ' . e($f['contato']) : '') . '</p><div class="row">';
    foreach (['aprovada' => 'Aprovar', 'recusada' => 'Recusar', 'excluir' => 'Excluir'] as $to => $lab) {
        if ($to === $f['status']) continue;
        echo '<form method="post"' . ($to === 'excluir' ? ' data-confirm="Excluir esta foto de vez?"' : '') . '>' . csrf_field() . '<input type="hidden" name="do" value="foto"><input type="hidden" name="fid" value="' . (int) $f['id'] . '"><input type="hidden" name="para" value="' . $to . '"><input type="hidden" name="volta" value="' . e($volta) . '"><button class="btn btn--sm ' . ($to === 'aprovada' ? '' : ($to === 'excluir' ? 'btn--danger' : 'btn--ghost')) . '" type="submit">' . $lab . '</button></form>';
    }
    echo '</div></div></div>';
}
admin_foot('<script>(function(){var a=document.getElementById("ob-all");if(a)a.addEventListener("change",function(){document.querySelectorAll("#ob-lote input[name=\'ids[]\']").forEach(function(c){c.checked=a.checked;});});})();</script>');
