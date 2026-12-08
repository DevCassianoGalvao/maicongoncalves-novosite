<?php
/** Opine no projeto: voto (apoio / não apoio) e comentário (entra como pendente e só aparece depois de aprovado no painel). */
require dirname(__DIR__) . '/app/bootstrap.php';
require_once ROOT . '/app/mandato.php';
header('Cache-Control: no-store');
if (!is_post()) json_out(['ok' => false, 'error' => 'Método não permitido.'], 405);
$origin = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($origin !== '' && $host !== '' && parse_url($origin, PHP_URL_HOST) !== parse_url('http://' . $host, PHP_URL_HOST)) json_out(['ok' => false, 'error' => 'Origem não permitida.'], 403);
if (!db_or_null()) json_out(['ok' => false, 'error' => 'Indisponível no momento.'], 503);

$f = function (string $k, int $max = 255): string {
    $v = $_POST[$k] ?? '';
    return is_string($v) ? mb_substr(trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v)), 0, $max) : '';
};
$p = mp_get($f('projeto', 140));
if (!$p) json_out(['ok' => false, 'error' => 'Projeto não encontrado.'], 404);
if (!mp_consulta_aberta($p)) json_out(['ok' => false, 'error' => 'A consulta deste projeto está encerrada.']);
$ipHash = sha1(client_ip() . '|' . (env('APP_KEY', '') ?: 'mp'));

$counts = function (int $pid): array {
    $r = q("SELECT SUM(voto = 'apoio') a, SUM(voto = 'contra') c FROM mp_votos WHERE projeto_id = ?", [$pid])->fetch();
    return ['apoio' => (int) $r['a'], 'contra' => (int) $r['c']];
};

if ($f('acao', 20) === 'voto') {
    $voto = $f('voto', 10);
    if (!in_array($voto, ['apoio', 'contra'], true)) json_out(['ok' => false, 'error' => 'Escolha uma opção.']);
    if (!rate_ok('mp-voto', 40, 3600)) json_out(['ok' => false, 'error' => 'Muitos votos seguidos. Tente mais tarde.'], 429);
    $voter = mp_voter();
    $ja = q('SELECT id FROM mp_votos WHERE projeto_id = ? AND voter = ?', [$p['id'], $voter])->fetchColumn();
    if ($ja) q('UPDATE mp_votos SET voto = ? WHERE id = ?', [$voto, $ja]);
    else {
        // limite por conexão (casas e empresas dividem o mesmo IP, por isso não é 1)
        if ((int) q('SELECT COUNT(*) FROM mp_votos WHERE projeto_id = ? AND ip_hash = ?', [$p['id'], $ipHash])->fetchColumn() >= 15)
            json_out(['ok' => false, 'error' => 'Já recebemos muitos votos desta conexão para este projeto.']);
        q('INSERT INTO mp_votos (projeto_id, voto, voter, ip_hash) VALUES (?, ?, ?, ?)', [$p['id'], $voto, $voter, $ipHash]);
    }
    json_out(['ok' => true, 'voto' => $voto] + $counts((int) $p['id']));
}

if ($f('acao', 20) === 'comentario') {
    $started = (int) $f('t', 20);
    if ($f('website') !== '' || ($started > 0 && time() - intdiv($started, 1000) < 4)) json_out(['ok' => true]);
    if (!rate_ok('mp-com', 5, 3600)) json_out(['ok' => false, 'error' => 'Você já mandou várias opiniões agora há pouco. Tente mais tarde.'], 429);
    $nome = $f('nome', 120);
    $texto = $f('texto', 1500);
    if (mb_strlen($nome) < 2) json_out(['ok' => false, 'error' => 'Escreva seu nome.']);
    if (mb_strlen($texto) < 10) json_out(['ok' => false, 'error' => 'Escreva sua opinião (pelo menos uma frase).']);
    if (empty($_POST['aceite'])) json_out(['ok' => false, 'error' => 'Marque que concorda com a publicação do seu primeiro nome e bairro.']);
    $voto = in_array($f('voto', 10), ['apoio', 'contra'], true) ? $f('voto', 10) : null;
    q('INSERT INTO mp_comentarios (projeto_id, nome, bairro, contato, texto, voto, ip) VALUES (?, ?, ?, ?, ?, ?, ?)',
        [$p['id'], $nome, $f('bairro', 120) ?: null, $f('contato', 190) ?: null, $texto, $voto, client_ip()]);
    json_out(['ok' => true]);
}
json_out(['ok' => false, 'error' => 'Ação inválida.'], 400);
