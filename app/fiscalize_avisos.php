<?php
/**
 * Fiscalize Você › Avisos de editais por e-mail.
 *
 * A pessoa se inscreve na página (e-mail + áreas e/ou palavras-chave), confirma pelo link que recebe (dupla confirmação)
 * e passa a receber, no máximo uma vez por dia, um resumo com os editais novos da Prefeitura ainda abertos a propostas.
 * O envio roda no fim da coleta diária (tools/fiscalize-coletar.php) ou pelo botão do painel.
 *
 * Tabelas: fv_avisos (inscritos). Coluna fv_compras.aviso_em = quando o edital entrou no "feed" de avisos.
 * Config (fv_config): avisos_ativos (0/1), avisos_desde (data em que foi ligado), avisos_ultimo (último envio).
 */
defined('APP') or exit;
require_once __DIR__ . '/fiscalize.php';
require_once __DIR__ . '/mail.php';

/** Áreas que a pessoa escolhe => secretarias que entram em cada uma. */
const FVA_AREAS = [
    'saude' => ['Saúde', ['saude'], 'heartbeat'],
    'educacao' => ['Educação', ['educacao'], 'graduation-cap'],
    'obras' => ['Obras e infraestrutura', ['obras', 'habitacao', 'defesacivil', 'sub_olaria', 'sub_conselheiro'], 'hard-hat'],
    'servicos' => ['Limpeza e meio ambiente', ['servicos', 'ambiente', 'animal'], 'leaf'],
    'social' => ['Assistência social', ['social', 'mulher'], 'hand-heart'],
    'transito' => ['Trânsito e segurança', ['mobilidade', 'seguranca'], 'traffic-cone'],
    'cultura' => ['Cultura, esporte e eventos', ['cultura', 'turismo', 'esportes'], 'confetti'],
    'rural' => ['Agricultura e economia', ['agricultura', 'regional', 'ciencia'], 'plant'],
    'admin' => ['Administração e compras gerais', ['fazenda', 'gestao', 'governo', 'licitacoes', 'gabinete', 'controladoria', 'procuradoria'], 'briefcase'],
];
// Modalidades em que empresas disputam (as demais só entram se o PNCP informar prazo de proposta aberto).
const FVA_DISPUTA = [1, 2, 3, 4, 5, 6, 7, 10, 11, 12, 13];
const FVA_MAX_ITENS = 40; // editais por e-mail

function fva_tables(): void
{
    static $done = false;
    if ($done) return;
    $done = true;
    fv_tables();
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS fv_avisos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(190) NOT NULL UNIQUE,
        nome VARCHAR(120) NULL,
        token CHAR(32) NOT NULL UNIQUE,
        areas VARCHAR(255) NULL, palavras VARCHAR(500) NULL,
        pendente TEXT NULL,
        confirmado_em DATETIME NULL, saiu_em DATETIME NULL,
        visto_ate DATETIME NULL, ultimo_envio DATETIME NULL, envios INT NOT NULL DEFAULT 0,
        pedido_em DATETIME NULL, ip VARCHAR(45) NULL,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
        KEY (confirmado_em), KEY (saiu_em)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $has = (int) q("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'fv_compras' AND COLUMN_NAME = 'aviso_em'")->fetchColumn();
    if (!$has) $pdo->exec('ALTER TABLE fv_compras ADD COLUMN aviso_em DATETIME NULL, ADD KEY (aviso_em)');
}

/** Botões de área (checkbox) usados na inscrição e na página de gerenciar. */
function fva_chips(array $marcadas = []): string
{
    $h = '<div class="fva-chips">';
    foreach (FVA_AREAS as $k => $a) {
        $h .= '<label class="fva-chip"><input type="checkbox" name="areas[]" value="' . e($k) . '"' . (in_array($k, $marcadas, true) ? ' checked' : '') . '>'
            . '<span class="fva-chip-ic">' . icon($a[2]) . '</span><span class="fva-chip-t">' . e($a[0]) . '</span><span class="fva-chip-ok" aria-hidden="true">' . icon('check', 'bold') . '</span></label>';
    }
    return $h . '</div><p class="fva-h fva-chips-h">"Administração e compras gerais" inclui material de escritório, informática, veículos e combustível.</p>';
}

function fva_ativo(): bool { return fv_cfg('avisos_ativos') === '1'; }
function fva_url(string $token, string $extra = ''): string { return abs_url('/avisos-de-editais/') . '?t=' . $token . $extra; }

/** Normaliza as escolhas: áreas válidas e até 10 palavras-chave. */
function fva_prefs($areas, string $palavras): array
{
    $a = array_values(array_intersect(array_keys(FVA_AREAS), array_map('strval', (array) $areas)));
    $p = [];
    foreach (preg_split('/[,;\n]+/u', $palavras) as $w) {
        $w = trim(preg_replace('/\s+/u', ' ', $w));
        if (mb_strlen($w) >= 3 && !in_array(mb_strtolower($w), array_map('mb_strtolower', $p), true)) $p[] = mb_substr($w, 0, 40);
        if (count($p) >= 10) break;
    }
    return ['areas' => $a, 'palavras' => $p];
}

function fva_prefs_text(array $areas, array $palavras): string
{
    if (!$areas && !$palavras) return 'Todos os editais';
    $out = [];
    if ($areas) $out[] = 'Áreas: ' . implode(', ', array_map(function ($a) { return FVA_AREAS[$a][0]; }, $areas));
    if ($palavras) $out[] = 'Palavras: ' . implode(', ', $palavras);
    return implode(' · ', $out);
}

function fva_area_of(?string $secretaria): ?string
{
    if (!$secretaria) return null;
    foreach (FVA_AREAS as $k => $a) if (in_array($secretaria, $a[1], true)) return $k;
    return null;
}

/** Datas e link do edital tirados do JSON do PNCP. */
function fva_info(array $c): array
{
    $j = json_decode((string) ($c['raw_json'] ?? ''), true) ?: [];
    $dt = function ($v) { return $v ? date('Y-m-d H:i:s', strtotime((string) $v)) : null; };
    $link = (string) ($j['linkSistemaOrigem'] ?? '');
    return [
        'abertura' => $dt($j['dataAberturaProposta'] ?? null),
        'encerramento' => $dt($j['dataEncerramentoProposta'] ?? null),
        'link' => $link !== '' && preg_match('~^https?://~i', $link) ? $link : (string) $c['url_fonte'],
        'pncp' => (string) $c['url_fonte'],
    ];
}

/** Põe no feed os editais novos que ainda recebem propostas. Devolve quantos entraram. */
function fva_feed(): int
{
    $desde = fv_cfg('avisos_desde') ?: date('Y-m-d');
    $min = max(date('Y-m-d', strtotime($desde . ' -7 days')), date('Y-m-d', strtotime('-30 days')));
    $n = 0;
    foreach (q('SELECT id, modalidade_id, data_publicacao, raw_json, url_fonte FROM fv_compras WHERE aviso_em IS NULL AND data_publicacao >= ?', [$min])->fetchAll() as $c) {
        $i = fva_info($c);
        $aberto = $i['encerramento'] ? strtotime($i['encerramento']) > time()
            : (in_array((int) $c['modalidade_id'], FVA_DISPUTA, true) && $c['data_publicacao'] >= date('Y-m-d', strtotime('-3 days')));
        if (!$aberto) continue;
        q('UPDATE fv_compras SET aviso_em = NOW() WHERE id = ?', [$c['id']]);
        $n++;
    }
    return $n;
}

/** Editais do feed que combinam com a pessoa e ainda estão abertos. */
function fva_para(array $s, ?string $depois = null): array
{
    $areas = array_filter(explode(',', (string) $s['areas']));
    $pal = array_filter(explode('|', (string) $s['palavras']));
    $depois = $depois ?? ($s['visto_ate'] ?: $s['confirmado_em']);
    $out = [];
    foreach (q('SELECT * FROM fv_compras WHERE aviso_em IS NOT NULL AND aviso_em > ? AND status <> \'ocultado\' ORDER BY aviso_em, id', [$depois])->fetchAll() as $c) {
        $i = fva_info($c);
        if ($i['encerramento'] && strtotime($i['encerramento']) <= time()) continue;
        $ok = !$areas && !$pal;
        if (!$ok && $areas) { $a = fva_area_of($c['secretaria']); $ok = $a === null || in_array($a, $areas, true); }
        if (!$ok && $pal) {
            $txt = fv_fold((string) $c['objeto']);
            foreach ($pal as $w) if (strpos($txt, fv_fold($w)) !== false) { $ok = true; break; }
        }
        if ($ok) $out[] = $c + ['_i' => $i];
    }
    return $out;
}

function fva_sender(): array
{
    $from = (string) env('PUBLIC_FROM_EMAIL', '') ?: (string) env('MAIL_FROM_EMAIL', '');
    return ['email' => $from, 'name' => (string) env('PUBLIC_FROM_NAME', '') ?: 'Vereador Maicon Gonçalves'];
}
function fva_reply(): ?array
{
    $r = (string) env('PUBLIC_REPLY_TO', '') ?: (S('email') ?: '');
    return filter_var($r, FILTER_VALIDATE_EMAIL) ? ['email' => $r, 'name' => 'Gabinete do Vereador Maicon Gonçalves'] : null;
}

/** Moldura dos e-mails (mesmo visual do aviso de artigo novo). */
function fva_shell(string $eyebrow, string $body, string $foot): string
{
    return '<!doctype html><html><body style="margin:0;background:#F1F4F9;font-family:Arial,Helvetica,sans-serif">
<div style="max-width:600px;margin:0 auto;padding:24px 14px">
  <div style="background:#031436;color:#fff;border-radius:16px 16px 0 0;padding:22px">
    <div style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#FF8A3D;font-weight:700">' . e($eyebrow) . '</div>
    <div style="font-size:16px;font-weight:700;margin-top:6px;color:#C9D5EE">Fiscalize Você · Vereador Maicon Gonçalves</div>
  </div>
  <div style="background:#fff;border-radius:0 0 16px 16px;padding:22px 22px 26px;border-top:4px solid #FE6500">' . $body . '</div>
  <p style="color:#8A96B0;font-size:12px;line-height:1.6;margin:14px 6px 0">' . $foot . '</p>
</div></body></html>';
}

/** E-mail de confirmação da inscrição. */
function fva_mail_confirmar(array $s, array $prefs): array
{
    $link = fva_url($s['token'], '&c=1');
    $first = first_name((string) $s['nome']);
    $html = fva_shell('Confirme seu e-mail', '
    <p style="font-size:15px;color:#3B4763;margin:0 0 10px">Olá' . ($first !== '' ? ', ' . e($first) : '') . '!</p>
    <p style="font-size:15px;line-height:1.6;color:#3B4763;margin:0 0 14px">Recebemos o pedido para avisar este e-mail quando a Prefeitura de Nova Friburgo publicar um edital novo.</p>
    <p style="font-size:14px;line-height:1.6;color:#0F1B3A;background:#F1F4F9;border-radius:10px;padding:12px 14px;margin:0 0 18px"><b>O que você vai receber:</b><br>' . e(fva_prefs_text($prefs['areas'], $prefs['palavras'])) . '</p>
    <a href="' . e($link) . '" style="display:inline-block;padding:13px 22px;border-radius:999px;background:#FE6500;color:#fff;text-decoration:none;font-weight:700">Confirmar e começar a receber</a>
    <p style="font-size:13px;line-height:1.6;color:#5B6884;margin:18px 0 0">No máximo um e-mail por dia, só quando houver edital novo. Você pode mudar as escolhas ou sair a qualquer momento.</p>',
        'Não pediu isso? É só ignorar este e-mail: sem a confirmação, nada será enviado.');
    $text = "Recebemos o pedido para avisar este e-mail quando a Prefeitura de Nova Friburgo publicar um edital novo.\n"
        . 'O que você vai receber: ' . fva_prefs_text($prefs['areas'], $prefs['palavras']) . "\n\nConfirme aqui: $link\n\nNão pediu isso? Ignore este e-mail.";
    return ['subject' => 'Confirme: avisos de editais da Prefeitura de Nova Friburgo', 'html' => $html, 'text' => $text];
}

/** Resumo diário com os editais. */
function fva_mail_resumo(array $s, array $eds): array
{
    $first = first_name((string) $s['nome']);
    $n = count($eds);
    $show = array_slice($eds, 0, FVA_MAX_ITENS);
    $rows = ''; $txt = '';
    foreach ($show as $c) {
        $i = $c['_i'];
        $prazo = $i['encerramento'] ? 'Propostas até ' . date('d/m/Y \à\s H\hi', strtotime($i['encerramento'])) : 'Prazo: veja no edital';
        $val = (float) $c['valor_estimado'] > 0 ? 'Valor estimado: ' . fv_money($c['valor_estimado'], false) : 'Valor estimado: não informado';
        $obj = str_limit(trim((string) $c['objeto']), 320);
        $rows .= '<div style="border:1px solid #E3E9F3;border-radius:12px;padding:14px 16px;margin:0 0 12px">
      <div style="font-size:12px;font-weight:700;color:#FE6500;text-transform:uppercase;letter-spacing:.05em">' . e((string) $c['modalidade']) . ' · ' . e(fv_secretaria_label($c['secretaria'])) . '</div>
      <div style="font-size:15px;line-height:1.5;color:#0F1B3A;margin:6px 0 8px">' . e($obj) . '</div>
      <div style="font-size:13.5px;color:#3B4763;line-height:1.6"><b>' . e($prazo) . '</b><br>' . e($val) . ($c['numero_compra'] ? ' · Nº ' . e((string) $c['numero_compra']) : '') . '</div>
      <a href="' . e($i['link']) . '" style="display:inline-block;margin-top:10px;font-size:14px;font-weight:700;color:#1F5BD8">Ver o edital</a>' .
            ($i['link'] !== $i['pncp'] ? ' <span style="color:#B8C2D6">·</span> <a href="' . e($i['pncp']) . '" style="font-size:14px;color:#5B6884">no PNCP</a>' : '') . '
    </div>';
        $txt .= "\n- " . $c['modalidade'] . ' · ' . fv_secretaria_label($c['secretaria']) . "\n  " . $obj . "\n  " . $prazo . ' · ' . $val . "\n  " . $i['link'] . "\n";
    }
    $mais = $n > count($show) ? '<p style="font-size:14px;color:#3B4763">E mais ' . ($n - count($show)) . ' edital(is). Veja todos no <a href="https://pncp.gov.br/app/editais" style="color:#1F5BD8">PNCP</a> (filtre por Nova Friburgo).</p>' : '';
    $manage = fva_url($s['token']);
    $html = fva_shell($n === 1 ? 'Edital novo' : $n . ' editais novos', '
    <p style="font-size:15px;color:#3B4763;margin:0 0 16px">Olá' . ($first !== '' ? ', ' . e($first) : '') . '! ' . ($n === 1 ? 'A Prefeitura de Nova Friburgo publicou um edital que está recebendo propostas:' : 'A Prefeitura de Nova Friburgo publicou ' . $n . ' editais que estão recebendo propostas:') . '</p>' .
        $rows . $mais . '
    <p style="font-size:12.5px;line-height:1.6;color:#5B6884;margin:16px 0 0">Informações do Portal Nacional de Contratações Públicas (PNCP). Prazos e condições valem como estão no edital oficial: confira sempre lá antes de participar.</p>',
        'Você recebe este e-mail porque se inscreveu nos avisos de editais do Fiscalize Você. <a href="' . e($manage) . '" style="color:#5B6884">Mudar o que recebo ou parar de receber</a>.');
    $text = "Editais novos da Prefeitura de Nova Friburgo recebendo propostas:\n" . $txt . "\nMudar o que recebo ou parar de receber: $manage";
    $subj = $n === 1 ? 'Edital novo: ' . str_limit(fv_short_title((string) $show[0]['objeto']), 70) : $n . ' editais novos da Prefeitura de Nova Friburgo';
    return ['subject' => $subj, 'html' => $html, 'text' => $text];
}

/** Inscrição (ou mudança de escolhas): guarda o pedido e manda o link de confirmação. */
function fva_inscrever(string $email, string $nome, array $prefs): array
{
    fva_tables();
    $email = mb_strtolower(trim($email));
    $s = q('SELECT * FROM fv_avisos WHERE email = ?', [$email])->fetch();
    if ($s && $s['pedido_em'] && strtotime($s['pedido_em']) > time() - 120) return [true, '']; // evita reenvio em sequência
    $pend = json_encode(['areas' => $prefs['areas'], 'palavras' => $prefs['palavras'], 'nome' => $nome], JSON_UNESCAPED_UNICODE);
    if (!$s) {
        $tok = bin2hex(random_bytes(16));
        q('INSERT INTO fv_avisos (email, nome, token, pendente, pedido_em, ip) VALUES (?, ?, ?, ?, NOW(), ?)', [$email, $nome ?: null, $tok, $pend, client_ip()]);
        $s = q('SELECT * FROM fv_avisos WHERE email = ?', [$email])->fetch();
    } else {
        q('UPDATE fv_avisos SET pendente = ?, pedido_em = NOW(), ip = ? WHERE id = ?', [$pend, client_ip(), $s['id']]);
    }
    $m = fva_mail_confirmar(['token' => $s['token'], 'nome' => $nome ?: $s['nome']], $prefs);
    [$ok, $err] = brevo_send($m['subject'], $m['html'], $m['text'], [], fva_reply(), ['to' => [['email' => $email, 'name' => $nome ?: $email]], 'sender' => fva_sender(), 'tag' => 'editais-confirmacao']);
    if (!$ok) app_log('fiscalize', 'avisos: confirmação para ' . $email . ' falhou: ' . $err);
    return [$ok, $ok ? '' : 'Não foi possível enviar o e-mail de confirmação agora. Tente de novo em alguns minutos.'];
}

/** Aplica o pedido confirmado pelo link. */
function fva_confirmar(array $s): array
{
    $p = json_decode((string) $s['pendente'], true);
    if (is_array($p)) {
        q('UPDATE fv_avisos SET areas = ?, palavras = ?, nome = COALESCE(?, nome), pendente = NULL, saiu_em = NULL,
            confirmado_em = COALESCE(confirmado_em, NOW()), visto_ate = COALESCE(visto_ate, NOW() - INTERVAL 7 DAY) WHERE id = ?',
            [implode(',', $p['areas'] ?? []) ?: null, implode('|', $p['palavras'] ?? []) ?: null, ($p['nome'] ?? '') ?: null, $s['id']]);
        if ($s['saiu_em']) q('UPDATE fv_avisos SET confirmado_em = NOW(), visto_ate = NOW() WHERE id = ?', [$s['id']]);
    }
    return q('SELECT * FROM fv_avisos WHERE id = ?', [$s['id']])->fetch();
}

/**
 * Envia o resumo do dia. Cada pessoa recebe no máximo um e-mail por dia ($forcar ignora isso, para o botão do painel).
 * Devolve ['feed' => editais novos, 'enviados' => n, 'falhas' => n, 'erro' => ''].
 */
function fva_enviar(bool $forcar = false, ?callable $say = null): array
{
    fva_tables();
    $say = $say ?: function ($m) {};
    $out = ['feed' => 0, 'enviados' => 0, 'falhas' => 0, 'erro' => ''];
    if (!fva_ativo()) { $out['erro'] = 'avisos desligados no painel'; return $out; }
    $out['feed'] = fva_feed();
    $subs = q('SELECT * FROM fv_avisos WHERE confirmado_em IS NOT NULL AND saiu_em IS NULL' . ($forcar ? '' : ' AND (ultimo_envio IS NULL OR DATE(ultimo_envio) < CURDATE())') . ' ORDER BY id')->fetchAll();
    foreach ($subs as $s) {
        $eds = fva_para($s);
        if (!$eds) continue;
        $m = fva_mail_resumo($s, $eds);
        $unsub = fva_url($s['token'], '&sair=1');
        [$ok, $err] = brevo_send($m['subject'], $m['html'], $m['text'], [], fva_reply(), ['to' => [['email' => $s['email'], 'name' => $s['nome'] ?: $s['email']]], 'sender' => fva_sender(), 'tag' => 'editais-resumo',
            'headers' => ['List-Unsubscribe' => '<' . $unsub . '>']]);
        if ($ok) {
            $ate = max(array_map(function ($c) { return $c['aviso_em']; }, $eds));
            q('UPDATE fv_avisos SET visto_ate = ?, ultimo_envio = NOW(), envios = envios + 1 WHERE id = ?', [$ate, $s['id']]);
            $out['enviados']++;
        } else {
            $out['falhas']++; $out['erro'] = $err;
            if (preg_match('/\b(401|402|403|429)\b/', $err)) break; // chave errada ou limite do plano: tenta de novo na próxima
        }
    }
    fv_cfg_set('avisos_ultimo', date('Y-m-d H:i:s'));
    $msg = "avisos de editais: {$out['feed']} editais novos, {$out['enviados']} e-mails enviados, {$out['falhas']} falhas" . ($out['erro'] ? ' | ' . $out['erro'] : '');
    app_log('fiscalize', $msg);
    $say($msg);
    return $out;
}

function fva_stats(): array
{
    fva_tables();
    return [
        'ativos' => (int) q('SELECT COUNT(*) FROM fv_avisos WHERE confirmado_em IS NOT NULL AND saiu_em IS NULL')->fetchColumn(),
        'pendentes' => (int) q('SELECT COUNT(*) FROM fv_avisos WHERE confirmado_em IS NULL')->fetchColumn(),
        'sairam' => (int) q('SELECT COUNT(*) FROM fv_avisos WHERE saiu_em IS NOT NULL')->fetchColumn(),
        'abertos' => (int) q("SELECT COUNT(*) FROM fv_compras WHERE aviso_em >= NOW() - INTERVAL 30 DAY")->fetchColumn(),
    ];
}
