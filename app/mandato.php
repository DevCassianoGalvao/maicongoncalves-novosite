<?php
/**
 * O mandato em números + Opine no projeto.
 * Projetos, indicações e requerimentos cadastrados pelo gabinete (admin/mandato.php). Cada projeto pode abrir
 * uma consulta pública: a pessoa vota "apoio / não apoio" e comenta. Comentários só aparecem depois de aprovados.
 */
defined('APP') or exit;
require_once __DIR__ . '/tickets.php';
require_once __DIR__ . '/mandato_dados.php';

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
    // requerimentos de informação
    'enviado'     => 'Enviado à Prefeitura',
    'respondido'  => 'Prefeitura respondeu',
    'concluido'   => 'Concluído',
];
const MP_CAMINHO = ['consulta', 'protocolado', 'comissoes', 'votacao', 'aprovado', 'lei'];
const MP_CFG_DEFAULTS = [
    'projetos' => '', 'leis' => '', 'indicacoes' => '', 'requerimentos' => '', 'audiencias' => '', 'mocoes' => '', 'presenca' => '',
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
        sapl_url VARCHAR(500) NULL,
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
    if (!q("SHOW COLUMNS FROM mp_projetos LIKE 'sapl_url'")->fetch()) $pdo->exec('ALTER TABLE mp_projetos ADD COLUMN sapl_url VARCHAR(500) NULL AFTER documento_url'); // tabela da 1ª versão
    $v = q("SELECT valor FROM mp_config WHERE chave = 'seed_v'")->fetchColumn();
    if ((int) $v < 2) mp_seed();
}

/** Carga inicial com os dados do SAPL (app/mandato_dados.php). Roda uma vez; troca os 2 rascunhos da primeira versão. */
function mp_seed(): void
{
    q("DELETE FROM mp_projetos WHERE slug IN ('remicao-do-foro', 'publicidade-de-bets') AND status = 'rascunho' AND numero IS NULL");
    foreach (MP_PROJETOS_SEED as [$slug, $num, $t, $r, $m, $tema, $fase, $fd, $ap, $sid, $pdf, $cons, $dest]) {
        q('INSERT IGNORE INTO mp_projetos (slug, tipo, numero, titulo, resumo, o_que_muda, tema, fase, fase_data, apresentado_em, documento_url, sapl_url, consulta_aberta, status, destaque)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$slug, 'projeto_lei', $num, $t, $r, $m, $tema, $fase, $fd, $ap, MP_SAPL . '/media/sapl/public/materialegislativa/' . $pdf, MP_SAPL . '/materia/' . $sid, $cons, 'publicado', $dest]);
    }
    foreach (MP_REQUERIMENTOS_SEED as [$num, $ap, $t, $fase, $sid]) {
        q('INSERT IGNORE INTO mp_projetos (slug, tipo, numero, titulo, fase, apresentado_em, sapl_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            ['requerimento-' . str_replace('/', '-', $num), 'requerimento', $num, $t, $fase, $ap, MP_SAPL . '/materia/' . $sid, 'publicado']);
    }
    $GLOBALS['mp_cfg_cache'] = null; unset($GLOBALS['mp_cfg_cache']);
    foreach (MP_NUMEROS_SEED as $k => $val) q('INSERT INTO mp_config (chave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = IF(valor = \'\' OR valor IS NULL, VALUES(valor), valor)', [$k, $val]);
    q("INSERT INTO mp_config (chave, valor) VALUES ('seed_v', '2') ON DUPLICATE KEY UPDATE valor = '2'");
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

/** Números do mandato: os do SAPL (painel) e os automáticos do Friburgo no Mapa. Zeros não aparecem. */
function mp_numeros(): array
{
    mp_tables();
    $n = [];
    $c = [];
    foreach (q("SELECT tipo, COUNT(*) n FROM mp_projetos WHERE status = 'publicado' GROUP BY tipo")->fetchAll() as $r) $c[$r['tipo']] = (int) $r['n'];
    $v = function (string $k, int $auto = 0) { $x = trim(mp_cfg($k)); return $x === '' ? $auto : $x; };
    $n[] = ['Projetos de lei apresentados', $v('projetos', $c['projeto_lei'] ?? 0), 'file-text'];
    $n[] = ['Projetos que viraram lei', $v('leis', (int) q("SELECT COUNT(*) FROM mp_projetos WHERE status = 'publicado' AND fase = 'lei'")->fetchColumn()), 'seal-check'];
    $n[] = ['Pedidos de informação à Prefeitura', $v('requerimentos', $c['requerimento'] ?? 0), 'clipboard-text'];
    $n[] = ['Audiências públicas pedidas', $v('audiencias'), 'users-three'];
    $n[] = ['Indicações legislativas', $v('indicacoes', $c['indicacao'] ?? 0), 'megaphone'];
    $n[] = ['Moções de louvor e homenagens', $v('mocoes', $c['mocao'] ?? 0), 'hand-heart'];
    try {
        $n[] = ['Ofícios à Prefeitura pelo Friburgo no Mapa', (int) q("SELECT COUNT(*) FROM tickets WHERE protocol IS NOT NULL AND protocol <> ''")->fetchColumn(), 'paper-plane-tilt'];
        $n[] = ['Demandas da população resolvidas', (int) q("SELECT COUNT(*) FROM tickets WHERE status = 'resolvido'")->fetchColumn(), 'check-circle'];
    } catch (Throwable $ex) {}
    if (($p = trim(mp_cfg('presenca'))) !== '') $n[] = ['Presença nas sessões', rtrim($p, '%') . '%', 'calendar-check'];
    return array_values(array_filter($n, function ($x) { return !is_numeric($x[1]) || (float) $x[1] > 0; }));
}
