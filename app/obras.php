<?php
/**
 * Obras da cidade: contratos de obras e serviços de engenharia da Prefeitura vindos do PNCP
 * (API de consulta /v1/contratos, categorias 7 = Obras e 9 = Serviços de Engenharia), com prazo, valor,
 * empresa e situação. O gabinete revisa no painel (admin/obras.php): título simples, bairro, situação, valor pago.
 * Só o que estiver "publicado" aparece na página. Moradores podem mandar fotos (ficam pendentes até aprovação).
 */
defined('APP') or exit;
require_once __DIR__ . '/fiscalize.php'; // fv_http, fv_cfg (CNPJ do órgão), fv_money, fv_cnpj

const OB_STATUS = ['novo' => 'Nova', 'publicado' => 'Publicada', 'ocultado' => 'Ocultada'];
// Situação definida pelo gabinete. Vazia = automática pelo prazo do contrato.
const OB_SITUACAO = ['' => 'Automática (pelo prazo)', 'andamento' => 'Em andamento', 'atrasada' => 'Atrasada', 'parada' => 'Parada', 'concluida' => 'Concluída', 'nao_iniciada' => 'Não iniciada'];
const OB_CATEGORIAS = [7 => 'Obras', 9 => 'Serviços de engenharia'];
const OB_PALAVRAS = '/\b(obras?|pavimenta|asfalt|drenagem|conten[cç][aã]o|encosta|ponte|reforma|constru[cç]|amplia[cç][aã]o|recupera[cç][aã]o estrutural|muro|cal[cç]amento|urbaniza[cç]|galeria|escada|passarela)/iu';
const OB_CFG_DEFAULTS = ['coleta_desde' => '2023-01-01', 'cursor' => '', 'ultima_coleta' => ''];

function ob_tables(): void
{
    static $done = false;
    if ($done) return;
    $done = true;
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS ob_obras (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pncp_id VARCHAR(100) NOT NULL UNIQUE,
        orgao_cnpj VARCHAR(20) NOT NULL, ano SMALLINT NOT NULL, sequencial INT NOT NULL,
        numero_contrato VARCHAR(80) NULL, processo VARCHAR(100) NULL, compra_pncp VARCHAR(100) NULL,
        categoria_id TINYINT NULL,
        objeto TEXT NULL,
        titulo VARCHAR(200) NULL, bairro VARCHAR(120) NULL,
        fornecedor_nome VARCHAR(255) NULL, fornecedor_cnpj VARCHAR(20) NULL,
        valor_inicial DECIMAL(16,2) NULL, valor_global DECIMAL(16,2) NULL,
        valor_pago DECIMAL(16,2) NULL, valor_pago_fonte VARCHAR(255) NULL, valor_pago_data DATE NULL,
        data_assinatura DATE NULL, vigencia_inicio DATE NULL, vigencia_fim DATE NULL,
        aditivos INT NOT NULL DEFAULT 0, termos_em DATETIME NULL,
        situacao VARCHAR(20) NULL, nota_publica TEXT NULL, nota_interna TEXT NULL,
        status ENUM('novo','publicado','ocultado') NOT NULL DEFAULT 'novo',
        url_fonte VARCHAR(500) NULL, pncp_atualizacao VARCHAR(30) NULL,
        raw_json MEDIUMTEXT NULL,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
        atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
        KEY (status), KEY (vigencia_fim)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("CREATE TABLE IF NOT EXISTS ob_fotos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        obra_id INT NOT NULL,
        src VARCHAR(200) NOT NULL, w INT NULL, h INT NULL,
        nome VARCHAR(120) NULL, contato VARCHAR(190) NULL, comentario VARCHAR(600) NULL,
        status ENUM('pendente','aprovada','recusada') NOT NULL DEFAULT 'pendente',
        ip VARCHAR(45) NULL,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
        KEY (obra_id, status),
        CONSTRAINT ob_fotos_o FOREIGN KEY (obra_id) REFERENCES ob_obras(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("CREATE TABLE IF NOT EXISTS ob_config (chave VARCHAR(100) PRIMARY KEY, valor VARCHAR(255) NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}
function ob_cfg(string $k): string
{
    if (!isset($GLOBALS['ob_cfg_cache'])) {
        $GLOBALS['ob_cfg_cache'] = OB_CFG_DEFAULTS;
        try { ob_tables(); foreach (q('SELECT chave, valor FROM ob_config')->fetchAll() as $r) $GLOBALS['ob_cfg_cache'][$r['chave']] = (string) $r['valor']; } catch (Throwable $ex) {}
    }
    return $GLOBALS['ob_cfg_cache'][$k] ?? '';
}
function ob_cfg_set(string $k, string $v): void
{
    ob_tables();
    q('INSERT INTO ob_config (chave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)', [$k, $v]);
    ob_cfg($k);
    $GLOBALS['ob_cfg_cache'][$k] = $v;
}

/** Situação mostrada: a do gabinete ou, se vazia, calculada pelo prazo. Retorna [chave, rótulo]. */
function ob_situacao(array $o): array
{
    if (!empty($o['situacao']) && isset(OB_SITUACAO[$o['situacao']])) return [$o['situacao'], OB_SITUACAO[$o['situacao']]];
    if ($o['vigencia_fim'] && $o['vigencia_fim'] < date('Y-m-d')) return ['vencida', 'Prazo do contrato terminou'];
    if ($o['vigencia_inicio'] && $o['vigencia_inicio'] > date('Y-m-d')) return ['nao_iniciada', 'Não iniciada'];
    return ['andamento', 'Em andamento'];
}
/** Quanto do prazo do contrato já passou (0 a 100), ou null sem datas. */
function ob_prazo_pct(array $o): ?int
{
    $i = $o['vigencia_inicio'] ?: $o['data_assinatura'];
    if (!$i || !$o['vigencia_fim']) return null;
    $a = strtotime($i); $b = strtotime($o['vigencia_fim']);
    if ($b <= $a) return null;
    return (int) max(0, min(100, round((time() - $a) * 100 / ($b - $a))));
}
function ob_titulo(array $o): string { return $o['titulo'] ?: (fv_short_title((string) $o['objeto']) ?: 'Obra'); }
function ob_url_fonte(string $cnpj, int $ano, int $seq): string { return "https://pncp.gov.br/app/contratos/$cnpj/$ano/$seq"; }
function ob_foto_url(array $f): string { return url('/api/obra-foto.php') . '?id=' . (int) $f['id']; }
function ob_foto_path(string $src): ?string
{
    if (!preg_match('#^\d{4}/\d{2}/[\w-]+\.(webp|jpg)$#', $src)) return null;
    $p = storage('obras') . '/' . $src;
    return is_file($p) ? $p : null;
}
function ob_foto_store(string $tmp): array
{
    $im = img_fit(img_open($tmp), 1600);
    $rel = date('Y/m');
    storage('obras/' . $rel);
    $name = date('dHis') . '-' . bin2hex(random_bytes(6));
    if (function_exists('imagewebp')) { $file = "$rel/$name.webp"; $ok = imagewebp($im, storage('obras') . '/' . $file, 82); }
    else { $file = "$rel/$name.jpg"; $ok = imagejpeg($im, storage('obras') . '/' . $file, 84); }
    if (!$ok) throw new RuntimeException('Não foi possível salvar a foto.');
    return ['src' => $file, 'w' => imagesx($im), 'h' => imagesy($im)];
}

/** Obras publicadas (página) com as fotos aprovadas. */
function ob_public(): array
{
    ob_tables();
    $rows = q("SELECT * FROM ob_obras WHERE status = 'publicado' ORDER BY COALESCE(vigencia_fim, '9999-12-31') ASC, id DESC")->fetchAll();
    if (!$rows) return [];
    $ids = array_column($rows, 'id');
    $fotos = [];
    foreach (q("SELECT id, obra_id, src, w, h, nome, comentario, criado_em FROM ob_fotos WHERE status = 'aprovada' AND obra_id IN (" . implode(',', array_map('intval', $ids)) . ") ORDER BY id DESC")->fetchAll() as $f) $fotos[$f['obra_id']][] = $f;
    foreach ($rows as &$r) $r['fotos'] = $fotos[$r['id']] ?? [];
    return $rows;
}

/* ---------- coleta no PNCP ---------- */
function ob_e_obra(array $c): bool
{
    $cat = (int) ($c['categoriaProcesso']['id'] ?? 0);
    if (in_array($cat, [7, 9], true)) return true;
    return $cat !== 2 && $cat !== 3 && preg_match(OB_PALAVRAS, (string) ($c['objetoContrato'] ?? '')) === 1;
}
function ob_upsert(array $c): string
{
    $cnpj = preg_replace('/\D/', '', (string) ($c['orgaoEntidade']['cnpj'] ?? ''));
    $ano = (int) ($c['anoContrato'] ?? 0); $seq = (int) ($c['sequencialContrato'] ?? 0);
    $id = (string) ($c['numeroControlePNCP'] ?? '');
    if ($cnpj === '' || !$ano || !$seq || $id === '') return 'skip';
    $d = function ($v) { $v = substr((string) $v, 0, 10); return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null; };
    $row = [
        'orgao_cnpj' => $cnpj, 'ano' => $ano, 'sequencial' => $seq,
        'numero_contrato' => mb_substr((string) ($c['numeroContratoEmpenho'] ?? ''), 0, 80) ?: null,
        'processo' => mb_substr((string) ($c['processo'] ?? ''), 0, 100) ?: null,
        'compra_pncp' => mb_substr((string) ($c['numeroControlePncpCompra'] ?? $c['numeroControlePNCPCompra'] ?? ''), 0, 100) ?: null,
        'categoria_id' => isset($c['categoriaProcesso']['id']) ? (int) $c['categoriaProcesso']['id'] : null,
        'objeto' => (string) ($c['objetoContrato'] ?? ''),
        'fornecedor_nome' => mb_substr((string) ($c['nomeRazaoSocialFornecedor'] ?? ''), 0, 255) ?: null,
        'fornecedor_cnpj' => preg_replace('/\D/', '', (string) ($c['niFornecedor'] ?? '')) ?: null,
        'valor_inicial' => isset($c['valorInicial']) ? (float) $c['valorInicial'] : null,
        'valor_global' => isset($c['valorGlobal']) ? (float) $c['valorGlobal'] : null,
        'data_assinatura' => $d($c['dataAssinatura'] ?? ''), 'vigencia_inicio' => $d($c['dataVigenciaInicio'] ?? ''), 'vigencia_fim' => $d($c['dataVigenciaFim'] ?? ''),
        'url_fonte' => ob_url_fonte($cnpj, $ano, $seq), 'pncp_atualizacao' => mb_substr((string) ($c['dataAtualizacao'] ?? ''), 0, 30) ?: null,
        'raw_json' => json_encode($c, JSON_UNESCAPED_UNICODE),
    ];
    $old = q('SELECT id, pncp_atualizacao FROM ob_obras WHERE pncp_id = ?', [$id])->fetch();
    if (!$old && $row['compra_pncp']) {
        // a obra já tinha entrado pela licitação (Fiscalize Você): o contrato completa a mesma linha
        $old = q('SELECT id, pncp_atualizacao FROM ob_obras WHERE pncp_id = ?', ['compra:' . $row['compra_pncp']])->fetch();
        if ($old) { $row['pncp_id'] = $id; $old['pncp_atualizacao'] = '-'; }
    }
    if ($old) {
        if ($old['pncp_atualizacao'] === $row['pncp_atualizacao']) return 'same';
        $set = implode(', ', array_map(function ($k) { return "$k = ?"; }, array_keys($row)));
        q("UPDATE ob_obras SET $set, termos_em = NULL WHERE id = ?", array_merge(array_values($row), [$old['id']]));
        return 'upd';
    }
    $row['bairro'] = ob_bairro((string) $row['objeto']);
    q('INSERT INTO ob_obras (pncp_id, ' . implode(', ', array_keys($row)) . ') VALUES (?' . str_repeat(', ?', count($row)) . ')', array_merge([$id], array_values($row)));
    return 'new';
}
/** Acha o bairro citado no objeto (lista de bairros do site). */
function ob_bairro(string $txt): ?string
{
    static $bs = null;
    if ($bs === null) { $bs = is_file(__DIR__ . '/bairros.php') ? (array) require __DIR__ . '/bairros.php' : []; usort($bs, function ($a, $b) { return mb_strlen($b) - mb_strlen($a); }); }
    $t = ' ' . fv_fold($txt) . ' ';
    foreach ($bs as $b) {
        if (mb_strlen($b) < 4 || in_array($b, ['Centro'], true)) continue;
        if (preg_match('/[^a-z0-9]' . preg_quote(fv_fold($b), '/') . '[^a-z0-9]/u', $t)) return $b;
    }
    return null;
}
/** Licitações de obra já coletadas pelo Fiscalize Você entram como obras (até o contrato aparecer no PNCP). */
function ob_import_compras(): int
{
    $n = 0;
    foreach (q("SELECT * FROM fv_compras WHERE status <> 'ocultado' AND objeto IS NOT NULL")->fetchAll() as $c) {
        $obj = (string) $c['objeto'];
        if (!preg_match(OB_PALAVRAS, $obj) || preg_match('/^\s*(aquisi|compra|fornecimento|loca[cç][aã]o|registro de pre)/iu', $obj)) continue;
        if (q('SELECT 1 FROM ob_obras WHERE pncp_id = ? OR compra_pncp = ?', ['compra:' . $c['pncp_id'], $c['pncp_id']])->fetch()) continue;
        q('INSERT INTO ob_obras (pncp_id, orgao_cnpj, ano, sequencial, compra_pncp, processo, objeto, bairro, fornecedor_nome, fornecedor_cnpj, valor_inicial, valor_global, data_assinatura, url_fonte, pncp_atualizacao, termos_em)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())',
            ['compra:' . $c['pncp_id'], $c['orgao_cnpj'], $c['ano'], $c['sequencial'], $c['pncp_id'], $c['numero_processo'], $obj, ob_bairro($obj),
             $c['fornecedor_nome'], $c['fornecedor_cnpj'], $c['valor_estimado'], $c['valor_total'], $c['data_homologacao'], $c['url_fonte'], 'compra']);
        $n++;
    }
    return $n;
}
/** Termos aditivos: contam e atualizam o prazo final e o valor quando o PNCP informa. */
function ob_sync_termos(array $o): void
{
    $j = fv_http("https://pncp.gov.br/api/pncp/v1/orgaos/{$o['orgao_cnpj']}/contratos/{$o['ano']}/{$o['sequencial']}/termos");
    $termos = isset($j['data']) && is_array($j['data']) ? $j['data'] : (isset($j[0]) ? $j : []);
    $fim = $o['vigencia_fim']; $valor = $o['valor_global'];
    foreach ($termos as $t) {
        $tf = substr((string) ($t['dataVigenciaFim'] ?? ''), 0, 10);
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tf) && (!$fim || $tf > $fim)) $fim = $tf;
        if (isset($t['valorGlobal']) && (float) $t['valorGlobal'] > (float) $valor) $valor = (float) $t['valorGlobal'];
    }
    q('UPDATE ob_obras SET aditivos = ?, vigencia_fim = ?, valor_global = ?, termos_em = NOW() WHERE id = ?', [count($termos), $fim, $valor, $o['id']]);
}
/**
 * Coleta. Percorre os meses desde "coleta_desde" (cursor salvo) e, depois, sempre os últimos 60 dias.
 * $budget = segundos disponíveis. Pode ser chamada várias vezes: continua de onde parou.
 */
function ob_sync(int $budget = 120, ?callable $say = null): array
{
    ob_tables();
    $t0 = time();
    $left = function () use ($t0, $budget) { return $budget - (time() - $t0); };
    $say = $say ?: function ($m) {};
    $r = ['novas' => 0, 'atualizadas' => 0, 'termos' => 0, 'lidos' => 0, 'de_compras' => 0, 'erros' => [], 'completo' => false];
    // 1º: obras já achadas nas compras do Fiscalize Você (licitações de obra); garantem dados mesmo se o PNCP não tiver o contrato
    try { $r['de_compras'] = ob_import_compras(); } catch (Throwable $ex) { $r['erros'][] = 'compras: ' . $ex->getMessage(); }
    $cnpjs = array_filter(explode(',', fv_cfg('orgaos_cnpj')));
    $hoje = date('Y-m-d');
    $cursor = ob_cfg('cursor') ?: ob_cfg('coleta_desde');
    $janelas = [];
    for ($d = $cursor; $d <= $hoje; $d = date('Y-m-d', strtotime($d . ' +1 month'))) $janelas[] = [$d, min($hoje, date('Y-m-d', strtotime($d . ' +1 month -1 day'))), true];
    $janelas[] = [date('Y-m-d', strtotime('-60 days')), $hoje, false];
    foreach ($janelas as [$ini, $fimJ, $avanca]) {
        foreach ($cnpjs as $cnpj) {
            for ($pg = 1; $pg <= 40; $pg++) {
                if ($left() < 12) break 3;
                try {
                    $j = fv_http('https://pncp.gov.br/api/consulta/v1/contratos?' . http_build_query(['dataInicial' => str_replace('-', '', $ini), 'dataFinal' => str_replace('-', '', $fimJ), 'cnpjOrgao' => $cnpj, 'pagina' => $pg, 'tamanhoPagina' => 500]));
                } catch (Throwable $ex) { $r['erros'][] = $ex->getMessage(); break; }
                foreach (($j['data'] ?? []) as $c) {
                    $r['lidos']++;
                    if (!ob_e_obra($c)) continue;
                    $s = ob_upsert($c);
                    if ($s === 'new') $r['novas']++; elseif ($s === 'upd') $r['atualizadas']++;
                }
                if ((int) ($j['paginasRestantes'] ?? 0) <= 0) break;
            }
        }
        if ($avanca) { ob_cfg_set('cursor', date('Y-m-d', strtotime($ini . ' +1 month'))); $say("Mês $ini lido"); }
    }
    foreach (q("SELECT * FROM ob_obras WHERE status <> 'ocultado' AND pncp_id NOT LIKE 'compra:%' AND (termos_em IS NULL OR termos_em < NOW() - INTERVAL 7 DAY) ORDER BY termos_em IS NULL DESC, id DESC LIMIT 60")->fetchAll() as $o) {
        if ($left() < 8) break;
        try { ob_sync_termos($o); $r['termos']++; } catch (Throwable $ex) { $r['erros'][] = $ex->getMessage(); q('UPDATE ob_obras SET termos_em = NOW() WHERE id = ?', [$o['id']]); }
    }
    $r['completo'] = (ob_cfg('cursor') ?: '0') > $hoje;
    ob_cfg_set('ultima_coleta', date('Y-m-d H:i:s'));
    return $r;
}
