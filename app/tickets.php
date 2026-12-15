<?php
/**
 * Atendimentos: demandas registradas no mapa e mensagens do formulário de contato.
 */
defined('APP') or exit;
require_once __DIR__ . '/images.php';

/** Tipos iniciais (o gabinete gerencia a lista em Atendimentos › Tipos de demanda). */
const TICKET_CATS_DEFAULT = [
    'buraco'       => 'Buraco na rua',
    'pavimentacao' => 'Asfalto e calçamento',
    'calcada'      => 'Calçada',
    'iluminacao'   => 'Iluminação pública',
    'lixo'         => 'Lixo e entulho',
    'limpeza'      => 'Capina e limpeza urbana',
    'agua'         => 'Água e esgoto',
    'drenagem'     => 'Bueiro, drenagem e alagamento',
    'encosta'      => 'Encosta e risco de deslizamento',
    'arvore'       => 'Árvore e poda',
    'sinalizacao'  => 'Sinalização e trânsito',
    'transporte'   => 'Transporte público',
    'saude'        => 'Saúde',
    'educacao'     => 'Educação',
    'assistencia'  => 'Assistência social',
    'praca'        => 'Praças, parques e lazer',
    'esporte'      => 'Esporte',
    'cultura'      => 'Cultura e turismo',
    'animais'      => 'Animais e zoonoses',
    'meioambiente' => 'Meio ambiente e poluição',
    'acessib'      => 'Acessibilidade',
    'seguranca'    => 'Segurança e Guarda Municipal',
    'obras'        => 'Obras e fiscalização',
    'outro'        => 'Outra demanda',
];

/**
 * Tipos de demanda: slug => nome. $all = true inclui os desativados (para mostrar o nome em demandas antigas).
 */
function ticket_cats(bool $all = false): array
{
    static $cache = [];
    if (isset($cache[$all])) return $cache[$all];
    $out = [];
    try {
        db_migrate();
        foreach (q('SELECT slug, name FROM ticket_categories' . ($all ? '' : ' WHERE active = 1') . ' ORDER BY sort, name')->fetchAll() as $r) $out[$r['slug']] = $r['name'];
    } catch (Throwable $ex) {}
    return $cache[$all] = $out ?: TICKET_CATS_DEFAULT;
}
/* ---------- demandas repetidas ---------- */
/** Raio padrão (m) em que outra demanda do mesmo tipo é considerada "possivelmente a mesma". Editável em Tipos de demanda. */
const CAT_RADIUS_DEFAULT = [
    'iluminacao' => 30, 'arvore' => 30, 'calcada' => 50, 'sinalizacao' => 50, 'acessib' => 60, 'lixo' => 60,
    'buraco' => 80, 'agua' => 80, 'drenagem' => 80, 'pavimentacao' => 120, 'encosta' => 120,
    'limpeza' => 150, 'praca' => 150, 'transporte' => 150,
];
const CAT_RADIUS_FALLBACK = 100;
/** Na mesma rua e no mesmo bairro, o alcance vai até aqui (rua comprida: o problema pode ter sido marcado um pouco adiante). */
const DUP_STREET_WINDOW = 300;

function cat_radius(?string $slug): int
{
    static $map = null;
    if ($map === null) {
        $map = [];
        try { db_migrate(); foreach (q('SELECT slug, radius FROM ticket_categories')->fetchAll() as $r) if ($r['radius'] !== null) $map[$r['slug']] = (int) $r['radius']; } catch (Throwable $ex) {}
    }
    $slug = (string) $slug;
    return $map[$slug] ?? CAT_RADIUS_DEFAULT[$slug] ?? CAT_RADIUS_FALLBACK;
}

/** Texto sem acento, minúsculo e só letras/números (para comparar ruas e bairros). */
function fold_txt(?string $s): string
{
    $s = mb_strtolower(trim((string) $s));
    $s = strtr($s, ['á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a','é'=>'e','ê'=>'e','è'=>'e','ë'=>'e','í'=>'i','î'=>'i','ì'=>'i','ï'=>'i','ó'=>'o','ô'=>'o','õ'=>'o','ò'=>'o','ö'=>'o','ú'=>'u','û'=>'u','ù'=>'u','ü'=>'u','ç'=>'c','ñ'=>'n']);
    return trim(preg_replace('/[^a-z0-9]+/', ' ', $s));
}

/** "Rua Farinha Filho, 50 - Centro" → "farinha filho". Vazio se não der para saber a rua. */
function street_key(?string $addr): string
{
    $a = (string) $addr;
    $a = preg_split('/[,\-–(]/u', $a)[0] ?? '';
    $a = fold_txt($a);
    $a = preg_replace('/\b(n|no|num|numero)?\s*\d+[a-z]?\b/', ' ', $a);
    $a = preg_replace('/^(rua|r|avenida|av|travessa|tv|trav|estrada|estr|est|rodovia|rod|praca|pca|alameda|al|largo|beco|ladeira|servidao|via|caminho)\s+/', '', trim($a));
    $a = preg_replace('/\b(de|da|do|das|dos|e)\b/', ' ', $a);
    $a = trim(preg_replace('/\s+/', ' ', $a));
    return strlen($a) >= 3 ? $a : '';
}

/**
 * Demandas em aberto (nova, em análise ou na Prefeitura) que podem ser o mesmo problema.
 * $o: cat (null = qualquer tipo), lat, lng, street, hood, exclude (id), limit.
 * Critério: mesmo tipo e (dentro do raio do tipo, ou mesma rua e bairro até DUP_STREET_WINDOW m).
 * Retorna as linhas de tickets com 'dist' (m ou null), 'why' ('perto' | 'rua') e 'reports' (quantas pessoas relataram).
 */
function dup_candidates(array $o): array
{
    db_migrate();
    $cat = ($o['cat'] ?? '') !== '' ? (string) $o['cat'] : null;
    $lat = isset($o['lat']) && $o['lat'] !== null && $o['lat'] !== '' ? (float) $o['lat'] : null;
    $lng = isset($o['lng']) && $o['lng'] !== null && $o['lng'] !== '' ? (float) $o['lng'] : null;
    $sk = street_key($o['street'] ?? '');
    $hk = fold_txt($o['hood'] ?? '');
    $w = ["t.status IN ('novo','analise','publicado')", "t.source <> 'contato'", 't.dup_of IS NULL', 't.category IS NOT NULL'];
    $a = [];
    if (!empty($o['exclude'])) { $w[] = 't.id <> ?'; $a[] = (int) $o['exclude']; }
    if ($cat !== null) { $w[] = 't.category = ?'; $a[] = $cat; }
    $or = [];
    if ($lat !== null && $lng !== null) {
        $dl = DUP_STREET_WINDOW / 111000 + 0.0005; $dg = $dl / max(0.2, cos(deg2rad($lat)));
        $or[] = '(t.lat BETWEEN ? AND ? AND t.lng BETWEEN ? AND ?)'; array_push($a, $lat - $dl, $lat + $dl, $lng - $dg, $lng + $dg);
    }
    if ($sk !== '' && trim((string) ($o['hood'] ?? '')) !== '') { $or[] = 't.neighborhood = ?'; $a[] = trim((string) $o['hood']); }
    if (!$or) return [];
    $w[] = '(' . implode(' OR ', $or) . ')';
    $rows = q('SELECT t.*, (SELECT COUNT(*) FROM ticket_reports r WHERE r.ticket_id = t.id) AS reps FROM tickets t WHERE ' . implode(' AND ', $w) . ' ORDER BY t.created_at DESC LIMIT 200', $a)->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $d = ($lat !== null && $r['lat'] !== null) ? geo_distance($lat, $lng, (float) $r['lat'], (float) $r['lng']) : null;
        $same = $sk !== '' && street_key($r['address']) === $sk && ($hk === '' || fold_txt($r['neighborhood']) === '' || fold_txt($r['neighborhood']) === $hk);
        $why = null;
        if ($d !== null && $d <= cat_radius($r['category'])) $why = 'perto';
        elseif ($same && ($d === null || $d <= DUP_STREET_WINDOW)) $why = 'rua';
        if (!$why) continue;
        $r['dist'] = $d !== null ? (int) round($d) : null;
        $r['why'] = $why;
        $r['reports'] = 1 + (int) $r['reps'];
        $out[] = $r;
    }
    usort($out, function ($x, $y) { return [$x['dist'] === null, $x['dist']] <=> [$y['dist'] === null, $y['dist']]; });
    return array_slice($out, 0, (int) ($o['limit'] ?? 8));
}

/** Marca a demanda recém-criada como "possível duplicada" da mais próxima em aberto do mesmo tipo. Retorna a linha encontrada ou null. */
function ticket_flag_dup(int $id): ?array
{
    $t = q('SELECT * FROM tickets WHERE id = ?', [$id])->fetch();
    if (!$t || !$t['category'] || $t['source'] === 'contato') return null;
    $c = dup_candidates(['cat' => $t['category'], 'lat' => $t['lat'], 'lng' => $t['lng'], 'street' => $t['address'], 'hood' => $t['neighborhood'], 'exclude' => $id, 'limit' => 1]);
    if (!$c) return null;
    $o = $c[0];
    q('UPDATE tickets SET dup_suspect = ? WHERE id = ?', [(int) $o['id'], $id]);
    ticket_note($id, 'Possível duplicada de ' . ticket_code((int) $o['id']) . ' (' . dup_why($o) . '). Confira e, se for o mesmo problema, use "Juntar".');
    return $o;
}

function dup_why(array $o): string
{
    $d = $o['dist'] !== null ? $o['dist'] . ' m' : '';
    return $o['why'] === 'rua' ? 'mesma rua' . ($d ? ', ' . $d : '') : ($d ?: 'perto');
}

function dup_token(int $id): string
{
    $sec = '';
    try { $sec = (string) q("SELECT value FROM settings WHERE name = 'dup_secret'")->fetchColumn(); } catch (Throwable $ex) {}
    return substr(hash_hmac('sha256', 'dup|' . $id, $sec !== '' ? $sec : (string) env('DB_PASS', 'x')), 0, 16);
}

/** Quantas pessoas relataram (a de origem + as que somaram o relato). */
function ticket_report_count(int $id): int { return 1 + (int) q('SELECT COUNT(*) FROM ticket_reports WHERE ticket_id = ?', [$id])->fetchColumn(); }

function ticket_report_add(int $ticketId, array $d, array $media = [], ?int $mergedFrom = null, ?string $createdAt = null): void
{
    q('INSERT INTO ticket_reports (ticket_id, name, phone, email, anonymous, description, media, lat, lng, merged_from, ip, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
        $ticketId, ($d['name'] ?? '') !== '' ? $d['name'] : null, ($d['phone'] ?? '') !== '' ? $d['phone'] : null, ($d['email'] ?? '') !== '' ? $d['email'] : null,
        !empty($d['anonymous']) ? 1 : 0, ($d['description'] ?? '') !== '' ? $d['description'] : null, $media ? json_encode($media, JSON_UNESCAPED_SLASHES) : null,
        $d['lat'] ?? null, $d['lng'] ?? null, $mergedFrom, $mergedFrom ? null : client_ip(), $createdAt ?: date('Y-m-d H:i:s'),
    ]);
    q('UPDATE tickets SET updated_at = NOW() WHERE id = ?', [$ticketId]);
}

/**
 * Junta a demanda $from na $into: os dados de quem enviou, fotos e vídeo viram um relato da $into
 * (a pessoa passa a receber os avisos dela) e a $from é arquivada apontando para a $into.
 */
function ticket_merge(int $from, int $into, ?int $userId = null): void
{
    $a = q('SELECT * FROM tickets WHERE id = ?', [$from])->fetch();
    $b = q('SELECT * FROM tickets WHERE id = ?', [$into])->fetch();
    if (!$a || !$b || $from === $into) throw new RuntimeException('Demanda não encontrada.');
    if ($b['dup_of']) throw new RuntimeException(ticket_code($into) . ' já foi juntada a outra demanda.');
    $media = [];
    if ($ph = json_decode((string) $a['photos'], true)) $media['photos'] = $ph;
    if ($vd = json_decode((string) ($a['video'] ?? ''), true)) $media['video'] = $vd;
    ticket_report_add($into, $a, $media, $from, $a['created_at']);
    q('UPDATE ticket_reports SET ticket_id = ? WHERE ticket_id = ?', [$into, $from]); // quem já tinha somado relato na $from vem junto
    q("UPDATE tickets SET status = 'arquivado', dup_of = ?, dup_suspect = NULL, published_at = NULL, resolved_at = NULL, updated_at = NOW() WHERE id = ?", [$into, $from]);
    q('UPDATE tickets SET dup_suspect = ? WHERE dup_suspect = ?', [$into, $from]);
    $n = ticket_report_count($into);
    ticket_note($from, 'Juntada à demanda ' . ticket_code($into) . ' (mesmo problema). Arquivada; a pessoa passa a receber os avisos de ' . ticket_code($into) . '.', $userId);
    ticket_note($into, 'A demanda ' . ticket_code($from) . ' (' . ($a['name'] ?: 'sem nome') . ') foi juntada a esta. Agora são ' . $n . ' pessoas relatando.', $userId);
}

/** Pessoas que recebem os avisos por e-mail da demanda: quem enviou + quem somou o relato (sem repetir). */
function ticket_recipients(array $t): array
{
    $out = [];
    if (filter_var((string) $t['email'], FILTER_VALIDATE_EMAIL)) $out[mb_strtolower($t['email'])] = (string) $t['name'];
    try {
        foreach (q('SELECT name, email FROM ticket_reports WHERE ticket_id = ? AND email IS NOT NULL ORDER BY id', [(int) $t['id']])->fetchAll() as $r)
            if (filter_var($r['email'], FILTER_VALIDATE_EMAIL) && !isset($out[mb_strtolower($r['email'])])) $out[mb_strtolower($r['email'])] = (string) $r['name'];
    } catch (Throwable $ex) {}
    return $out;
}

function cat_label(?string $slug, string $fallback = 'Demanda'): string { return ticket_cats(true)[(string) $slug] ?? $fallback; }
const TICKET_STATUS = [
    'novo'      => 'Novo',
    'analise'   => 'Em análise',
    'publicado' => 'Na Prefeitura (no mapa)',
    'resolvido' => 'Resolvido',
    'arquivado' => 'Arquivado',
];

/* ---------- secretarias (uso interno: a equipe escolhe; o público só vê o comparativo) ---------- */
const SECRETARIAS = [
    'agricultura' => 'Secretaria de Agricultura e Desenvolvimento Rural',
    'ambiente' => 'Secretaria de Ambiente e Desenvolvimento Urbano Sustentável',
    'animal' => 'Secretaria de Bem-estar e Proteção Animal',
    'ciencia' => 'Secretaria de Ciência, Tecnologia, Inovação e Desenvolvimento Econômico',
    'cultura' => 'Secretaria de Cultura',
    'social' => 'Secretaria de Desenvolvimento Social e Direitos Humanos',
    'educacao' => 'Secretaria de Educação',
    'esportes' => 'Secretaria de Esportes e Lazer',
    'regional' => 'Secretaria Executiva de Desenvolvimento Regional',
    'fazenda' => 'Secretaria de Fazenda',
    'gestao' => 'Secretaria de Gestão e Recursos Humanos',
    'governo' => 'Secretaria de Governo',
    'habitacao' => 'Secretaria de Habitação e Regularização Fundiária',
    'obras' => 'Secretaria de Infraestrutura e Obras',
    'licitacoes' => 'Secretaria de Licitações e Planejamento',
    'mobilidade' => 'Secretaria de Mobilidade e Urbanismo',
    'mulher' => 'Secretaria da Mulher',
    'defesacivil' => 'Secretaria de Proteção e Defesa Civil',
    'saude' => 'Secretaria de Saúde',
    'seguranca' => 'Secretaria de Segurança e Ordem Pública',
    'servicos' => 'Secretaria de Serviços e Equipamentos Públicos',
    'turismo' => 'Secretaria de Turismo',
    'gabinete' => 'Gabinete do Prefeito',
    'controladoria' => 'Controladoria-Geral do Município',
    'procuradoria' => 'Procuradoria-Geral do Município',
    'sub_olaria' => 'Subprefeitura - Olaria',
    'sub_conselheiro' => 'Subprefeitura - Conselheiro',
    'energisa' => 'Energisa',
    'aguas' => 'Águas de Nova Friburgo',
];
function secretaria_name(?string $slug): string { return $slug && isset(SECRETARIAS[$slug]) ? SECRETARIAS[$slug] : ''; }
/** Campo de seleção para o painel (só equipe). */
function secretaria_options(?string $sel): string
{
    $h = '<option value="">Ainda não definida</option>';
    foreach (SECRETARIAS as $k => $n) $h .= '<option value="' . e($k) . '"' . ($k === $sel ? ' selected' : '') . '>' . e($n) . '</option>';
    return $h;
}
function secretaria_short(string $name): string { return preg_replace('/^(Secretaria Executiva de |Secretaria de |Secretaria da |Secretaria do )/u', '', $name); }
/**
 * Painel público de métricas por secretaria (só demandas já levadas à Prefeitura e com secretaria definida).
 * Retorna [] quando não há nenhuma: a seção inteira fica oculta.
 */
function secretaria_dashboard(): array
{
    $pdo = db_or_null();
    if (!$pdo) return [];
    db_migrate();
    try {
        $rows = $pdo->query("SELECT secretaria, status, published_at, resolved_at FROM tickets WHERE secretaria IS NOT NULL AND secretaria <> '' AND status IN ('publicado','resolvido') AND published_at IS NOT NULL")->fetchAll();
    } catch (Throwable $ex) { return []; }
    $by = []; $total = 0; $solved = 0; $daysSum = 0; $sent = []; $done = [];
    foreach ($rows as $r) {
        if (!isset(SECRETARIAS[$r['secretaria']])) continue;
        $k = $r['secretaria'];
        if (!isset($by[$k])) $by[$k] = ['slug' => $k, 'name' => SECRETARIAS[$k], 'short' => secretaria_short(SECRETARIAS[$k]), 'total' => 0, 'solved' => 0, 'daysSum' => 0];
        $by[$k]['total']++; $total++;
        $sent[] = strtotime($r['published_at']);
        if ($r['status'] === 'resolvido' && $r['resolved_at']) {
            $d = max(0, (int) round((strtotime($r['resolved_at']) - strtotime($r['published_at'])) / 86400));
            $by[$k]['solved']++; $by[$k]['daysSum'] += $d; $solved++; $daysSum += $d; $done[] = strtotime($r['resolved_at']);
        }
    }
    if (!$by) return [];
    $secs = [];
    foreach ($by as $s) {
        $s['rate'] = (int) round($s['solved'] * 100 / $s['total']);
        $s['avgDays'] = $s['solved'] ? (int) round($s['daysSum'] / $s['solved']) : null;
        $secs[] = $s;
    }
    usort($secs, function ($a, $b) { return [$b['solved'] / $b['total'], $b['solved'], $b['total']] <=> [$a['solved'] / $a['total'], $a['solved'], $a['total']]; });
    $byVolume = $secs;
    usort($byVolume, function ($a, $b) { return [$b['total'], $b['solved']] <=> [$a['total'], $a['solved']]; });
    // evolução acumulada nos últimos 6 meses (enviadas à Prefeitura x resolvidas)
    $mn = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
    $months = [];
    for ($i = 5; $i >= 0; $i--) {
        $first = strtotime(date('Y-m-01', strtotime("-$i month", strtotime(date('Y-m-01')))));
        $end = strtotime('+1 month', $first);
        $months[] = ['label' => $mn[(int) date('n', $first) - 1], 'sent' => count(array_filter($sent, function ($t) use ($end) { return $t < $end; })), 'solved' => count(array_filter($done, function ($t) use ($end) { return $t < $end; }))];
    }
    return [
        'secs' => $secs, 'byVolume' => array_slice($byVolume, 0, 6), 'months' => $months,
        'total' => $total, 'solved' => $solved, 'waiting' => $total - $solved, 'rate' => (int) round($solved * 100 / $total),
        'avgDays' => $solved ? (int) round($daysSum / $solved) : null, 'count' => count($secs),
    ];
}

/* ---------- atualização automática do banco ---------- */
function db_migrate(): void
{
    static $done = false;
    if ($done) return;
    $done = true;
    $pdo = db_or_null();
    if (!$pdo) return;
    try {
        $v = (int) $pdo->query("SELECT value FROM settings WHERE name = 'db_version'")->fetchColumn();
    } catch (Throwable $ex) {
        return; // site ainda não instalado
    }
    if ($v >= 9) return;
    if ($v < 2) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS tickets (
      id INT UNSIGNED NOT NULL AUTO_INCREMENT,
      source VARCHAR(12) NOT NULL DEFAULT 'mapa',
      status VARCHAR(12) NOT NULL DEFAULT 'novo',
      category VARCHAR(20) NULL,
      subject VARCHAR(80) NULL,
      name VARCHAR(120) NULL,
      phone VARCHAR(30) NULL,
      birth VARCHAR(10) NULL,
      anonymous TINYINT(1) NOT NULL DEFAULT 0,
      description TEXT NULL,
      public_text TEXT NULL,
      address VARCHAR(255) NULL,
      neighborhood VARCHAR(120) NULL,
      geo_address VARCHAR(300) NULL,
      lat DECIMAL(10,7) NULL,
      lng DECIMAL(10,7) NULL,
      accuracy INT NULL,
      geo_manual TINYINT(1) NOT NULL DEFAULT 0,
      photos TEXT NULL,
      after_photo TEXT NULL,
      department VARCHAR(160) NULL,
      protocol VARCHAR(80) NULL,
      published_at DATETIME NULL,
      resolved_at DATETIME NULL,
      consent TINYINT(1) NOT NULL DEFAULT 0,
      ip VARCHAR(45) NULL,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL,
      PRIMARY KEY (id),
      KEY tickets_status (status, created_at),
      KEY tickets_map (status, published_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("CREATE TABLE IF NOT EXISTS ticket_notes (
      id INT UNSIGNED NOT NULL AUTO_INCREMENT,
      ticket_id INT UNSIGNED NOT NULL,
      user_id INT UNSIGNED NULL,
      body TEXT NOT NULL,
      created_at DATETIME NOT NULL,
      PRIMARY KEY (id),
      KEY ticket_notes_ticket (ticket_id),
      CONSTRAINT ticket_notes_fk FOREIGN KEY (ticket_id) REFERENCES tickets (id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
    // v3: e-mail de quem envia a demanda e níveis de acesso no painel
    $has = function (string $table, string $col) use ($pdo): bool { return (bool) $pdo->query("SHOW COLUMNS FROM `$table` LIKE " . $pdo->quote($col))->fetch(); };
    if (!$has('tickets', 'email')) $pdo->exec('ALTER TABLE tickets ADD COLUMN email VARCHAR(190) NULL AFTER phone');
    if (!$has('tickets', 'created_by')) $pdo->exec('ALTER TABLE tickets ADD COLUMN created_by INT UNSIGNED NULL AFTER ip');
    if (!$has('users', 'role')) $pdo->exec("ALTER TABLE users ADD COLUMN role VARCHAR(12) NOT NULL DEFAULT 'admin' AFTER password_hash");
    // v4: lista de quem aceitou receber novidades por e-mail + controle do aviso de artigo novo
    $pdo->exec("CREATE TABLE IF NOT EXISTS subscribers (
      id INT UNSIGNED NOT NULL AUTO_INCREMENT,
      email VARCHAR(190) NOT NULL,
      name VARCHAR(120) NULL,
      token CHAR(32) NOT NULL,
      source VARCHAR(20) NOT NULL DEFAULT 'demanda',
      optin_at DATETIME NULL,
      unsub_at DATETIME NULL,
      created_at DATETIME NOT NULL,
      PRIMARY KEY (id),
      UNIQUE KEY subscribers_email (email),
      UNIQUE KEY subscribers_token (token)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    if (!$has('tickets', 'news_optin')) $pdo->exec('ALTER TABLE tickets ADD COLUMN news_optin TINYINT(1) NOT NULL DEFAULT 0 AFTER consent');
    if (!$has('posts', 'notified_at')) $pdo->exec('ALTER TABLE posts ADD COLUMN notified_at DATETIME NULL, ADD COLUMN notified_count INT UNSIGNED NULL');
    // v5: tipos de demanda gerenciáveis pelo painel
    $pdo->exec("CREATE TABLE IF NOT EXISTS ticket_categories (
      id INT UNSIGNED NOT NULL AUTO_INCREMENT,
      slug VARCHAR(20) NOT NULL,
      name VARCHAR(80) NOT NULL,
      sort INT NOT NULL DEFAULT 0,
      active TINYINT(1) NOT NULL DEFAULT 1,
      PRIMARY KEY (id),
      UNIQUE KEY ticket_categories_slug (slug)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $ins = $pdo->prepare('INSERT IGNORE INTO ticket_categories (slug, name, sort) VALUES (?, ?, ?)');
    $i = 0;
    foreach (TICKET_CATS_DEFAULT as $slug => $name) { $i += 10; $ins->execute([$slug, $name, $slug === 'outro' ? 9999 : $i]); }
    // v6: um vídeo por demanda (comprimido no aparelho de quem envia)
    if (!$has('tickets', 'video')) $pdo->exec('ALTER TABLE tickets ADD COLUMN video TEXT NULL AFTER photos');
    // v7: vídeo do Instagram (link) com capa
    if (!$has('tickets', 'instagram')) $pdo->exec('ALTER TABLE tickets ADD COLUMN instagram VARCHAR(255) NULL AFTER video, ADD COLUMN instagram_thumb TEXT NULL AFTER instagram');
    // v8: secretaria responsável (uso interno da equipe; alimenta o comparativo público por secretaria)
    if (!$has('tickets', 'secretaria')) {
        $pdo->exec('ALTER TABLE tickets ADD COLUMN secretaria VARCHAR(20) NULL AFTER department, ADD KEY tickets_secretaria (secretaria)');
        $up = $pdo->prepare('UPDATE tickets SET secretaria = ? WHERE department = ?'); // aproveita o texto livre antigo quando for igual ao nome
        foreach (SECRETARIAS as $slug => $name) $up->execute([$slug, $name]);
    }
    // v9: demandas repetidas — raio por tipo, marca de "possível duplicada", demanda juntada e relatos de outros moradores
    if (!$has('ticket_categories', 'radius')) {
        $pdo->exec('ALTER TABLE ticket_categories ADD COLUMN radius SMALLINT UNSIGNED NULL AFTER active');
        $up = $pdo->prepare('UPDATE ticket_categories SET radius = ? WHERE slug = ?');
        foreach (CAT_RADIUS_DEFAULT as $slug => $r) $up->execute([$r, $slug]);
    }
    if (!$has('tickets', 'dup_of')) $pdo->exec('ALTER TABLE tickets ADD COLUMN dup_of INT UNSIGNED NULL AFTER secretaria, ADD COLUMN dup_suspect INT UNSIGNED NULL AFTER dup_of');
    $pdo->exec("CREATE TABLE IF NOT EXISTS ticket_reports (
      id INT UNSIGNED NOT NULL AUTO_INCREMENT,
      ticket_id INT UNSIGNED NOT NULL,
      name VARCHAR(120) NULL,
      phone VARCHAR(30) NULL,
      email VARCHAR(190) NULL,
      anonymous TINYINT(1) NOT NULL DEFAULT 0,
      description TEXT NULL,
      media TEXT NULL,
      lat DECIMAL(10,7) NULL,
      lng DECIMAL(10,7) NULL,
      merged_from INT UNSIGNED NULL,
      ip VARCHAR(45) NULL,
      created_at DATETIME NOT NULL,
      PRIMARY KEY (id),
      KEY ticket_reports_ticket (ticket_id),
      CONSTRAINT ticket_reports_fk FOREIGN KEY (ticket_id) REFERENCES tickets (id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("INSERT IGNORE INTO settings (name, value) VALUES ('dup_secret', " . $pdo->quote(bin2hex(random_bytes(16))) . ")");
    $pdo->exec("INSERT INTO settings (name, value) VALUES ('db_version', '9') ON DUPLICATE KEY UPDATE value = '9'");
    // marca as repetidas que já estão na fila (novas e em análise), apontando para a mais antiga parecida
    try {
        foreach ($pdo->query("SELECT * FROM tickets WHERE status IN ('novo','analise') AND source <> 'contato' AND category IS NOT NULL AND dup_suspect IS NULL ORDER BY created_at")->fetchAll() as $t) {
            foreach (dup_candidates(['cat' => $t['category'], 'lat' => $t['lat'], 'lng' => $t['lng'], 'street' => $t['address'], 'hood' => $t['neighborhood'], 'exclude' => (int) $t['id']]) as $c) {
                if ($c['created_at'] > $t['created_at']) continue;
                $pdo->prepare('UPDATE tickets SET dup_suspect = ? WHERE id = ?')->execute([(int) $c['id'], (int) $t['id']]);
                ticket_note((int) $t['id'], 'Possível duplicada de ' . ticket_code((int) $c['id']) . ' (' . dup_why($c) . '), apontada na revisão automática das demandas em aberto.');
                break;
            }
        }
    } catch (Throwable $ex) {}
}

/* ---------- fotos (ficam fora da web; só aparecem pelo api/foto.php) ---------- */
function ticket_photo_store(string $tmp): array
{
    $im = img_fit(img_open($tmp), 1600);
    $rel = date('Y/m');
    $dir = storage('demandas/' . $rel);
    $name = date('dHis') . '-' . bin2hex(random_bytes(6));
    if (function_exists('imagewebp')) { $file = "$rel/$name.webp"; $ok = imagewebp($im, storage('demandas') . '/' . $file, 82); }
    else { $file = "$rel/$name.jpg"; $ok = imagejpeg($im, storage('demandas') . '/' . $file, 84); }
    if (!$ok) throw new RuntimeException('Não foi possível salvar a foto.');
    return ['src' => $file, 'w' => imagesx($im), 'h' => imagesy($im)];
}
/** Guarda bytes JPEG já prontos (anexos do formulário de contato). */
function ticket_photo_store_bytes(string $jpg): ?array
{
    $tmp = tempnam(sys_get_temp_dir(), 'tk');
    file_put_contents($tmp, $jpg);
    try { return ticket_photo_store($tmp); } catch (Throwable $ex) { return null; } finally { @unlink($tmp); }
}
/** Tipos de vídeo aceitos (o navegador normalmente já envia MP4 comprimido). */
const VIDEO_TYPES = ['video/mp4' => 'mp4', 'video/quicktime' => 'mov', 'video/webm' => 'webm', 'video/3gpp' => '3gp', 'video/x-m4v' => 'mp4'];
const VIDEO_MAX_BYTES = 15 * 1024 * 1024; // só chega perto disso quando o celular não consegue comprimir

/** Guarda o vídeo enviado (fora da web). Lança exceção se não for vídeo válido. */
function ticket_video_store(string $tmp): array
{
    $size = (int) @filesize($tmp);
    if ($size <= 0) throw new RuntimeException('Vídeo vazio.');
    if ($size > VIDEO_MAX_BYTES) throw new RuntimeException('Vídeo grande demais (máximo de 15 MB). Grave um vídeo mais curto.');
    $mime = function_exists('finfo_open') ? (string) finfo_file(finfo_open(FILEINFO_MIME_TYPE), $tmp) : '';
    $head = (string) file_get_contents($tmp, false, null, 0, 16);
    $isMp4 = substr($head, 4, 4) === 'ftyp';
    $isWebm = substr($head, 0, 4) === "\x1A\x45\xDF\xA3";
    if (!isset(VIDEO_TYPES[$mime]) && !$isMp4 && !$isWebm) throw new RuntimeException('Formato de vídeo não aceito. Envie em MP4, MOV ou WEBM.');
    if (!$isMp4 && !$isWebm) throw new RuntimeException('Arquivo de vídeo inválido.');
    $ext = $isWebm ? 'webm' : (VIDEO_TYPES[$mime] ?? 'mp4');
    if ($ext === '3gp') $ext = 'mp4';
    $rel = date('Y/m');
    storage('demandas/' . $rel);
    $file = $rel . '/' . date('dHis') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (!@move_uploaded_file($tmp, storage('demandas') . '/' . $file) && !@rename($tmp, storage('demandas') . '/' . $file)) throw new RuntimeException('Não foi possível salvar o vídeo.');
    return ['src' => $file, 'size' => $size, 'mime' => $ext === 'webm' ? 'video/webm' : ($ext === 'mov' ? 'video/quicktime' : 'video/mp4')];
}
function ticket_video_path(string $src): ?string
{
    if (!preg_match('#^\d{4}/\d{2}/[\w-]+\.(mp4|mov|webm)$#', $src)) return null;
    $f = storage('demandas') . '/' . $src;
    return is_file($f) ? $f : null;
}

/** Link de post/reel do Instagram no formato padrão, ou null se não for um link válido. */
function instagram_normalize(string $url): ?string
{
    $url = trim($url);
    if (!preg_match('#^(?:https?://)?(?:www\.|m\.)?instagram\.com/(?:[\w.]+/)?(p|reel|reels|tv)/([\w-]{5,40})#i', $url, $m)) return null;
    return 'https://www.instagram.com/' . (strtolower($m[1]) === 'p' ? 'p' : 'reel') . '/' . $m[2] . '/';
}

/**
 * Tenta baixar a capa do post (og:image) para mostrar no card. O Instagram nem sempre entrega:
 * nesse caso o card usa a foto da demanda. Retorna a foto guardada ou null.
 */
function instagram_fetch_thumb(string $url): ?array
{
    if (!function_exists('curl_init')) return null;
    $get = function (string $u, int $max) {
        $ch = curl_init($u);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 3, CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_USERAGENT => 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', CURLOPT_HTTPHEADER => ['Accept-Language: pt-BR,pt;q=0.9'],
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS]);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $code === 200 && is_string($body) && strlen($body) <= $max ? $body : null;
    };
    $html = $get($url, 3000000);
    if (!$html || !preg_match('#<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)#i', $html, $m)) { app_log('instagram', 'sem capa: ' . $url); return null; }
    $img = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5);
    $host = (string) parse_url($img, PHP_URL_HOST);
    if (!preg_match('#(^|\.)(cdninstagram\.com|fbcdn\.net)$#', $host)) return null;
    $bytes = $get($img, 8000000);
    return $bytes ? ticket_photo_store_bytes($bytes) : null;
}

function ticket_photo_url(int $id, string $src): string { return url('/api/foto.php') . '?t=' . $id . '&f=' . rawurlencode($src); }
function ticket_photo_path(string $src): ?string
{
    if (!preg_match('#^\d{4}/\d{2}/[\w-]+\.(webp|jpg)$#', $src)) return null;
    $f = storage('demandas') . '/' . $src;
    return is_file($f) ? $f : null;
}

function ticket_create(array $d): int
{
    db_migrate();
    q('INSERT INTO tickets (source, status, category, subject, name, phone, email, birth, anonymous, description, address, neighborhood, geo_address, lat, lng, accuracy, geo_manual, photos, consent, ip, created_at, updated_at)
       VALUES (?, \'novo\', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())', [
        $d['source'], $d['category'] ?? null, $d['subject'] ?? null, $d['name'] ?? null, $d['phone'] ?? null, ($d['email'] ?? '') !== '' ? $d['email'] : null, $d['birth'] ?? null,
        !empty($d['anonymous']) ? 1 : 0, $d['description'] ?? null, $d['address'] ?? null, $d['neighborhood'] ?? null, $d['geo_address'] ?? null,
        $d['lat'] ?? null, $d['lng'] ?? null, $d['accuracy'] ?? null, !empty($d['geo_manual']) ? 1 : 0,
        !empty($d['photos']) ? json_encode($d['photos'], JSON_UNESCAPED_SLASHES) : null, !empty($d['consent']) ? 1 : 0, client_ip(),
    ]);
    return (int) db()->lastInsertId();
}

/** Inscreve (ou reinscreve) um e-mail para receber novidades do site. */
function subscriber_optin(string $email, string $name = '', string $source = 'demanda'): void
{
    $email = mb_strtolower(trim($email));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return;
    db_migrate();
    q('INSERT INTO subscribers (email, name, token, source, optin_at, created_at) VALUES (?, ?, ?, ?, NOW(), NOW())
       ON DUPLICATE KEY UPDATE name = COALESCE(NULLIF(VALUES(name), \'\'), name), optin_at = NOW(), unsub_at = NULL',
       [$email, $name !== '' ? mb_substr($name, 0, 120) : null, bin2hex(random_bytes(16)), $source]);
}

function ticket_note(int $id, string $body, ?int $userId = null): void
{
    q('INSERT INTO ticket_notes (ticket_id, user_id, body, created_at) VALUES (?, ?, ?, NOW())', [$id, $userId, $body]);
}

/**
 * Busca do painel: cada palavra precisa aparecer em algum campo (nome, telefone, e-mail, bairro, rua, descrição,
 * texto público, ofício/protocolo, tipo, secretaria, código #). "Ofício 209/2026", "of. 209", "209/26" e "#00054" funcionam.
 * Retorna [condições, args, expressão de relevância, args da relevância]. Espera os aliases t (tickets) e c (ticket_categories).
 */
/** "212/26" -> "2122026" (ano com 2 dígitos vira 20xx), para achar o ofício digitado de forma abreviada. */
function oficio_year4(string $s): string
{
    if (preg_match('/(\d+)\s*[\/\-.]\s*(\d{2})\s*$/', $s, $m)) return $m[1] . '20' . $m[2];
    return preg_replace('/[^0-9]/', '', $s);
}

function ticket_search_sql(string $term): array
{
    $digits = function (string $col): string { return "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(LOWER($col),'/',''),'.',''),'-',''),' ',''),'º',''),'°',''),'(',''),')','')"; };
    $fold = function (string $s): string { $s = mb_strtolower($s, 'UTF-8'); return strtr($s, ['á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'é' => 'e', 'ê' => 'e', 'í' => 'i', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ú' => 'u', 'ü' => 'u', 'ç' => 'c']); };
    $term = trim(preg_replace('/\s+/u', ' ', $term));
    $conds = []; $args = []; $rank = []; $rargs = [];
    $pnorm = $digits('t.protocol');
    // 1) Busca explícita de ofício/protocolo: "ofício nº 209/2026", "of 209", "protocolo 123"
    if (preg_match('/^(?:of[ií]cios?|of\.?|oficio|prot(?:ocolo)?\.?)\s*(?:n[º°o.]*\s*)?(.+)$/iu', $term, $m) && preg_match('/\d/', $m[1])) {
        $num = $m[1];
        $n = $fold(preg_replace('/[\s\/.\-º°()]/u', '', $num));
        $conds[] = "(t.protocol LIKE ? OR $pnorm LIKE ? OR $pnorm LIKE ?)";
        array_push($args, "%$num%", "%$n%", '%' . oficio_year4($num) . '%');
        $rank[] = "($pnorm = ?) * 100 + ($pnorm LIKE ?) * 60";
        array_push($rargs, $n, "$n%");
        return [$conds, $args, implode(' + ', $rank), $rargs];
    }
    // 2) Código do atendimento: "#00054" ou "#54"
    if (preg_match('/^#\s*0*(\d+)$/', $term, $m)) {
        $conds[] = 't.id = ?'; $args[] = (int) $m[1];
        return [$conds, $args, '1', []];
    }
    // 3) Palavras livres: todas precisam bater (busca vai afunilando)
    $stop = ['de', 'da', 'do', 'das', 'dos', 'e', 'a', 'o', 'na', 'no', 'em', 'rua', 'r.', 'av', 'av.'];
    $words = array_values(array_filter(explode(' ', $term), function ($w) use ($stop) { return $w !== '' && !in_array(mb_strtolower($w, 'UTF-8'), $stop, true); }));
    if (!$words) $words = [$term];
    foreach (array_slice($words, 0, 8) as $wd) {
        $like = '%' . addcslashes($wd, '%_\\') . '%';
        $or = ['t.name LIKE ?', 't.email LIKE ?', 't.neighborhood LIKE ?', 't.address LIKE ?', 't.description LIKE ?', 't.public_text LIKE ?', 't.subject LIKE ?', 't.protocol LIKE ?', 'c.name LIKE ?', 't.category LIKE ?'];
        $a = array_fill(0, count($or), $like);
        $num = preg_replace('/[^0-9]/', '', $wd);
        if ($num !== '' && strlen($num) >= strlen(preg_replace('/[\s\/.\-()º°]/u', '', $wd)) - 1) { // a palavra é (quase) só número
            $or[] = "$pnorm LIKE ?"; $a[] = "%$num%";
            if (oficio_year4($wd) !== $num) { $or[] = "$pnorm LIKE ?"; $a[] = '%' . oficio_year4($wd) . '%'; }
            $or[] = "REPLACE(REPLACE(REPLACE(REPLACE(t.phone,' ',''),'-',''),'(',''),')','') LIKE ?"; $a[] = "%$num%";
            if (strlen($num) <= 6) { $or[] = 't.id = ?'; $a[] = (int) $num; }
            $rank[] = "($pnorm = ?) * 100 + ($pnorm LIKE ?) * 60 + (t.id = ?) * 40";
            array_push($rargs, $num, "$num%", (int) $num);
        }
        $fw = $fold($wd);
        $secs = array_keys(array_filter(SECRETARIAS, function ($name) use ($fw, $fold) { return mb_strlen($fw) >= 3 && strpos($fold($name), $fw) !== false; }));
        if ($secs) { $or[] = 't.secretaria IN (' . implode(',', array_fill(0, count($secs), '?')) . ')'; $a = array_merge($a, $secs); }
        $conds[] = '(' . implode(' OR ', $or) . ')';
        $args = array_merge($args, $a);
        $rank[] = '(t.name LIKE ?) * 10 + (t.neighborhood LIKE ?) * 8 + (c.name LIKE ?) * 6';
        array_push($rargs, $like, $like, $like);
    }
    return [$conds, $args, $rank ? implode(' + ', $rank) : '0', $rargs];
}

function ticket_code(int $id): string { return '#' . str_pad((string) $id, 5, '0', STR_PAD_LEFT); }

/** "23 dias", "5 horas", "1 dia". */
function human_span(int $seconds): string
{
    $seconds = max(0, $seconds);
    $d = intdiv($seconds, 86400);
    if ($d >= 1) return $d . ($d === 1 ? ' dia' : ' dias');
    $h = intdiv($seconds, 3600);
    if ($h >= 1) return $h . ($h === 1 ? ' hora' : ' horas');
    $m = max(1, intdiv($seconds, 60));
    return $m . ($m === 1 ? ' minuto' : ' minutos');
}

/** Distância em metros entre dois pontos (fórmula de Haversine). */
function geo_distance(float $lat1, float $lng1, float $lat2, float $lng2): float
{
    $r = 6371000;
    $dLat = deg2rad($lat2 - $lat1); $dLng = deg2rad($lng2 - $lng1);
    $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
    return 2 * $r * asin(min(1, sqrt($a)));
}

function first_name(?string $n): string
{
    $n = trim((string) $n);
    return $n === '' ? '' : mb_convert_case(explode(' ', $n)[0], MB_CASE_TITLE, 'UTF-8');
}

/** Demandas que aparecem no mapa público (publicadas ou resolvidas). */
/** Texto do ofício para o card: se o gabinete digitou só o número, acrescenta "Ofício nº". */
function oficio_label(string $p): string
{
    $p = trim($p);
    if ($p === '') return '';
    return preg_match('/of[ií]cio|protocolo/iu', $p) ? $p : 'Ofício nº ' . $p;
}

function tickets_public(): array
{
    $pdo = db_or_null();
    if (!$pdo) return [];
    db_migrate();
    try {
        $rows = $pdo->query("SELECT t.*, (SELECT COUNT(*) FROM ticket_reports r WHERE r.ticket_id = t.id) AS reps FROM tickets t WHERE t.status IN ('publicado','resolvido') AND t.published_at IS NOT NULL AND t.lat IS NOT NULL ORDER BY t.published_at DESC")->fetchAll();
    } catch (Throwable $ex) {
        return [];
    }
    $out = [];
    foreach ($rows as $t) {
        $photos = json_decode((string) $t['photos'], true) ?: [];
        $after = json_decode((string) $t['after_photo'], true);
        $start = strtotime($t['published_at']);
        $end = $t['status'] === 'resolvido' && $t['resolved_at'] ? strtotime($t['resolved_at']) : null;
        $out[] = [
            'id' => (int) $t['id'],
            'code' => ticket_code((int) $t['id']),
            'cat' => $t['category'] ?: 'outro',
            'catLabel' => cat_label($t['category'], 'Problema na cidade'),
            'status' => $t['status'],
            'lat' => (float) $t['lat'], 'lng' => (float) $t['lng'],
            'place' => trim(($t['address'] ?: '') . ($t['neighborhood'] ? ($t['address'] ? ' – ' : '') . $t['neighborhood'] : '')),
            'text' => (string) ($t['public_text'] !== null && $t['public_text'] !== '' ? $t['public_text'] : $t['description']),
            'by' => $t['anonymous'] ? '' : first_name($t['name']),
            'oficio' => oficio_label((string) $t['protocol']),
            'createdAt' => date('c', strtotime($t['created_at'])),
            'publishedAt' => date('c', $start),
            'resolvedAt' => $end ? date('c', $end) : null,
            'days' => $end ? max(0, (int) round(($end - $start) / 86400)) : null,
            'reports' => 1 + (int) ($t['reps'] ?? 0),
            'photos' => array_map(function ($p) use ($t) { $u = ticket_photo_url((int) $t['id'], $p['src']); return ['url' => $u, 'm' => $u . '&s=m', 's' => $u . '&s=s', 'w' => $p['w'] ?? null, 'h' => $p['h'] ?? null]; }, $photos),
            'insta' => !empty($t['instagram']) ? ['url' => $t['instagram'], 'thumb' => ($it = json_decode((string) ($t['instagram_thumb'] ?? ''), true)) ? ticket_photo_url((int) $t['id'], $it['src']) . '&s=m' : ($photos ? ticket_photo_url((int) $t['id'], $photos[0]['src']) . '&s=m' : null)] : null,
            'video' => ($vd = json_decode((string) ($t['video'] ?? ''), true)) ? ['url' => ticket_photo_url((int) $t['id'], $vd['src']), 'mime' => $vd['mime'] ?? 'video/mp4', 'poster' => !empty($vd['poster']) ? ticket_photo_url((int) $t['id'], $vd['poster']['src']) . '&s=m' : ($photos ? ticket_photo_url((int) $t['id'], $photos[0]['src']) . '&s=m' : null)] : null,
            'after' => $after ? ['url' => ticket_photo_url((int) $t['id'], $after['src']), 'm' => ticket_photo_url((int) $t['id'], $after['src']) . '&s=m', 'w' => $after['w'] ?? null, 'h' => $after['h'] ?? null] : null,
        ];
    }
    return $out;
}
