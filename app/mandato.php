<?php
/**
 * O mandato em números + Opine no projeto.
 * Projetos, indicações e requerimentos cadastrados pelo gabinete (admin/mandato.php). Cada projeto pode abrir
 * uma consulta pública: a pessoa vota "apoio / não apoio" e comenta. Comentários só aparecem depois de aprovados.
 */
defined('APP') or exit;
require_once __DIR__ . '/tickets.php';

const MP_TIPOS = [
    'projeto_lei' => ['Projeto de lei', 'Projetos de lei'],
    'indicacao'   => ['Indicação', 'Indicações'],
    'requerimento'=> ['Requerimento', 'Requerimentos'],
    'mocao'       => ['Moção', 'Moções'],
    'emenda'      => ['Emenda', 'Emendas'],
];
// Fases na ordem do caminho de um projeto de lei. As duas últimas são fins alternativos.
const MP_FASES = [
    'consulta'    => 'Em consulta pública',
    'protocolado' => 'Protocolado na Câmara',
    'comissoes'   => 'Nas comissões',
    'votacao'     => 'Pronto para votação',
    'aprovado'    => 'Aprovado na Câmara',
    'lei'         => 'Virou lei',
    'vetado'      => 'Vetado pelo prefeito',
    'arquivado'   => 'Arquivado',
];
const MP_CAMINHO = ['consulta', 'protocolado', 'comissoes', 'votacao', 'aprovado', 'lei'];
const MP_CFG_DEFAULTS = [
    'leis' => '', 'indicacoes' => '', 'requerimentos' => '', 'presenca' => '',
    'numeros_ate' => '', 'numeros_fonte' => 'Sistema da Câmara Municipal de Nova Friburgo e registros do gabinete',
];

function mp_tables(): void
{
    static $done = false;
    if ($done) return;
    $done = true;
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS mp_projetos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        slug VARCHAR(140) NOT NULL UNIQUE,
        tipo VARCHAR(20) NOT NULL DEFAULT 'projeto_lei',
        numero VARCHAR(40) NULL,
        titulo VARCHAR(200) NOT NULL,
        resumo TEXT NULL,
        o_que_muda TEXT NULL,
        tema VARCHAR(80) NULL,
        fase VARCHAR(20) NOT NULL DEFAULT 'protocolado',
        fase_data DATE NULL,
        documento_url VARCHAR(500) NULL,
        consulta_aberta TINYINT(1) NOT NULL DEFAULT 0,
        consulta_ate DATE NULL,
        status ENUM('rascunho','publicado') NOT NULL DEFAULT 'rascunho',
        destaque TINYINT(1) NOT NULL DEFAULT 0,
        apresentado_em DATE NULL,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
        atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
        KEY (status, tipo)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mp_votos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        projeto_id INT NOT NULL,
        voto ENUM('apoio','contra') NOT NULL,
        voter CHAR(40) NOT NULL,
        ip_hash CHAR(40) NULL,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY mp_voto_uk (projeto_id, voter),
        KEY (projeto_id, ip_hash),
        CONSTRAINT mp_votos_p FOREIGN KEY (projeto_id) REFERENCES mp_projetos(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mp_comentarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        projeto_id INT NOT NULL,
        nome VARCHAR(120) NOT NULL,
        bairro VARCHAR(120) NULL,
        contato VARCHAR(190) NULL,
        texto TEXT NOT NULL,
        voto ENUM('apoio','contra') NULL,
        status ENUM('pendente','aprovado','recusado') NOT NULL DEFAULT 'pendente',
        resposta TEXT NULL, resposta_em DATETIME NULL,
        ip VARCHAR(45) NULL,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
        KEY (projeto_id, status),
        CONSTRAINT mp_com_p FOREIGN KEY (projeto_id) REFERENCES mp_projetos(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("CREATE TABLE IF NOT EXISTS mp_config (chave VARCHAR(100) PRIMARY KEY, valor VARCHAR(500) NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    if (!(int) q('SELECT COUNT(*) FROM mp_projetos')->fetchColumn()) mp_seed();
}

/** Primeiros itens, em rascunho: o gabinete confere número, fase e textos antes de publicar. */
function mp_seed(): void
{
    $rows = [
        ['remicao-do-foro', 'projeto_lei', 'Remição do foro com parcelamento', 'Facilita para o morador de Nova Friburgo deixar de pagar o foro para sempre e ter a propriedade plena do imóvel, com regras claras de cálculo e parcelamento sem juros.',
            "Parcelamento da remição em 12, 36, 60 ou 120 meses, sem juros nem correção\nRegras de cálculo claras e publicadas\nPrazo menor para o pedido ser analisado", 'Moradia', 'consulta', 1],
        ['publicidade-de-bets', 'projeto_lei', 'Proibição de publicidade de apostas (bets) em espaços públicos', 'Proíbe propaganda de casas de apostas on-line em espaços e equipamentos públicos de Nova Friburgo.',
            "Sem anúncio de bets em praças, pontos de ônibus, prédios e eventos públicos\nProteção de crianças e adolescentes", 'Saúde e família', 'protocolado', 0],
    ];
    foreach ($rows as [$slug, $tipo, $t, $r, $m, $tema, $fase, $cons]) {
        q('INSERT IGNORE INTO mp_projetos (slug, tipo, titulo, resumo, o_que_muda, tema, fase, consulta_aberta, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [$slug, $tipo, $t, $r, $m, $tema, $fase, $cons, 'rascunho']);
    }
}

function mp_cfg(string $k): string
{
    if (!isset($GLOBALS['mp_cfg_cache'])) {
        $GLOBALS['mp_cfg_cache'] = MP_CFG_DEFAULTS;
        try { mp_tables(); foreach (q('SELECT chave, valor FROM mp_config')->fetchAll() as $r) $GLOBALS['mp_cfg_cache'][$r['chave']] = (string) $r['valor']; } catch (Throwable $ex) {}
    }
    return $GLOBALS['mp_cfg_cache'][$k] ?? '';
}
function mp_cfg_set(string $k, string $v): void
{
    mp_tables();
    q('INSERT INTO mp_config (chave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)', [$k, $v]);
    mp_cfg($k);
    $GLOBALS['mp_cfg_cache'][$k] = $v;
}

function mp_tipo(string $t, bool $plural = false): string { return MP_TIPOS[$t][$plural ? 1 : 0] ?? 'Proposta'; }
function mp_fase(string $f): string { return MP_FASES[$f] ?? $f; }
function mp_slug_unique(string $titulo, int $exceptId = 0): string
{
    $base = substr(slugify($titulo), 0, 120) ?: 'projeto';
    $s = $base; $i = 2;
    while (q('SELECT 1 FROM mp_projetos WHERE slug = ? AND id <> ?', [$s, $exceptId])->fetch()) $s = $base . '-' . $i++;
    return $s;
}
function mp_consulta_aberta(array $p): bool
{
    return (int) $p['consulta_aberta'] === 1 && (!$p['consulta_ate'] || $p['consulta_ate'] >= date('Y-m-d'));
}
function mp_list(bool $todos = false): array
{
    mp_tables();
    $rows = q('SELECT p.*, (SELECT COUNT(*) FROM mp_votos v WHERE v.projeto_id = p.id AND v.voto = \'apoio\') v_apoio,
        (SELECT COUNT(*) FROM mp_votos v WHERE v.projeto_id = p.id AND v.voto = \'contra\') v_contra,
        (SELECT COUNT(*) FROM mp_comentarios c WHERE c.projeto_id = p.id AND c.status = \'aprovado\') n_com
        FROM mp_projetos p' . ($todos ? '' : " WHERE p.status = 'publicado'") . ' ORDER BY p.destaque DESC, COALESCE(p.fase_data, p.apresentado_em, DATE(p.criado_em)) DESC, p.id DESC')->fetchAll();
    return $rows;
}
function mp_get(string $slug, bool $any = false): ?array
{
    mp_tables();
    $p = q('SELECT p.*, (SELECT COUNT(*) FROM mp_votos v WHERE v.projeto_id = p.id AND v.voto = \'apoio\') v_apoio,
        (SELECT COUNT(*) FROM mp_votos v WHERE v.projeto_id = p.id AND v.voto = \'contra\') v_contra
        FROM mp_projetos p WHERE p.slug = ?' . ($any ? '' : " AND p.status = 'publicado'"), [$slug])->fetch();
    return $p ?: null;
}
function mp_comentarios(int $pid): array
{
    return q("SELECT nome, bairro, texto, voto, resposta, resposta_em, criado_em FROM mp_comentarios WHERE projeto_id = ? AND status = 'aprovado' ORDER BY id DESC LIMIT 200", [$pid])->fetchAll();
}
/** Quem está votando (cookie de 2 anos; sem login). */
function mp_voter(): string
{
    $c = (string) ($_COOKIE['mp_v'] ?? '');
    if (!preg_match('/^[a-f0-9]{32}$/', $c)) {
        $c = bin2hex(random_bytes(16));
        if (!headers_sent()) setcookie('mp_v', $c, ['expires' => time() + 63072000, 'path' => B . '/', 'secure' => !empty($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax']);
        $_COOKIE['mp_v'] = $c;
    }
    return sha1($c);
}
function mp_meu_voto(int $pid): ?string
{
    if (empty($_COOKIE['mp_v'])) return null;
    $v = q('SELECT voto FROM mp_votos WHERE projeto_id = ? AND voter = ?', [$pid, sha1((string) $_COOKIE['mp_v'])])->fetchColumn();
    return $v ?: null;
}

/** Números do mandato: parte automática (projetos e demandas do site), parte informada no painel. */
function mp_numeros(): array
{
    mp_tables();
    $n = [];
    $c = [];
    foreach (q("SELECT tipo, COUNT(*) n FROM mp_projetos WHERE status = 'publicado' GROUP BY tipo")->fetchAll() as $r) $c[$r['tipo']] = (int) $r['n'];
    $manual = function (string $k) { $v = trim(mp_cfg($k)); return $v === '' ? null : $v; };
    $n[] = ['Projetos de lei apresentados', $c['projeto_lei'] ?? 0, 'file-text'];
    if (($v = $manual('leis')) !== null) $n[] = ['Leis aprovadas', $v, 'seal-check'];
    $n[] = ['Indicações à Prefeitura', $manual('indicacoes') ?? ($c['indicacao'] ?? 0), 'megaphone'];
    $n[] = ['Requerimentos', $manual('requerimentos') ?? ($c['requerimento'] ?? 0), 'clipboard-text'];
    try {
        $of = (int) q("SELECT COUNT(*) FROM tickets WHERE protocol IS NOT NULL AND protocol <> ''")->fetchColumn();
        $res = (int) q("SELECT COUNT(*) FROM tickets WHERE status = 'resolvido'")->fetchColumn();
        $n[] = ['Ofícios enviados à Prefeitura pelo Friburgo no Mapa', $of, 'paper-plane-tilt'];
        $n[] = ['Demandas resolvidas', $res, 'check-circle'];
    } catch (Throwable $ex) {}
    if (($v = $manual('presenca')) !== null) $n[] = ['Presença nas sessões', rtrim($v, '%') . '%', 'calendar-check'];
    return $n;
}
