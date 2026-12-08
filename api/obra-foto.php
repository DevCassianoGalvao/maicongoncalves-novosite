<?php
/**
 * Obras da cidade: GET ?id= mostra a foto (aprovada, ou qualquer uma para quem está logado no painel);
 * POST envia a foto de um morador (fica pendente até o gabinete aprovar em Painel › Obras da cidade).
 */
require dirname(__DIR__) . '/app/bootstrap.php';
require_once ROOT . '/app/obras.php';
ob_tables();
require ROOT . '/app/auth.php';

if (!is_post()) {
    $f = q('SELECT * FROM ob_fotos WHERE id = ?', [(int) ($_GET['id'] ?? 0)])->fetch();
    $path = $f ? ob_foto_path($f['src']) : null;
    if (!$path || ($f['status'] !== 'aprovada' && !auth_user())) { http_response_code(404); exit; }
    header('Content-Type: ' . (substr($path, -4) === 'webp' ? 'image/webp' : 'image/jpeg'));
    header('Content-Length: ' . filesize($path));
    header('Cache-Control: ' . ($f['status'] === 'aprovada' ? 'public, max-age=604800' : 'private, no-store'));
    header('X-Robots-Tag: noindex');
    readfile($path);
    exit;
}

header('Cache-Control: no-store');
$origin = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($origin !== '' && $host !== '' && parse_url($origin, PHP_URL_HOST) !== parse_url('http://' . $host, PHP_URL_HOST)) json_out(['ok' => false, 'error' => 'Origem não permitida.'], 403);
$v = function (string $k, int $max = 255): string {
    $x = $_POST[$k] ?? '';
    return is_string($x) ? mb_substr(trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $x)), 0, $max) : '';
};
$started = (int) $v('t', 20);
if ($v('website') !== '' || ($started > 0 && time() - intdiv($started, 1000) < 3)) json_out(['ok' => true]);
if (!rate_ok('ob-foto', 8, 3600)) json_out(['ok' => false, 'error' => 'Você já mandou várias fotos agora há pouco. Tente mais tarde.'], 429);
$o = q("SELECT id FROM ob_obras WHERE id = ? AND status = 'publicado'", [(int) $v('obra', 12)])->fetch();
if (!$o) json_out(['ok' => false, 'error' => 'Obra não encontrada.'], 404);
if (empty($_FILES['foto']['tmp_name']) || !is_uploaded_file($_FILES['foto']['tmp_name'])) json_out(['ok' => false, 'error' => 'Escolha uma foto.']);
if ((int) $_FILES['foto']['size'] > 15 * 1024 * 1024) json_out(['ok' => false, 'error' => 'Foto grande demais (máximo de 15 MB).']);
if (empty($_POST['aceite'])) json_out(['ok' => false, 'error' => 'Marque que a foto é sua e pode ser publicada.']);
try { $img = ob_foto_store($_FILES['foto']['tmp_name']); }
catch (Throwable $ex) { json_out(['ok' => false, 'error' => $ex->getMessage()]); }
q('INSERT INTO ob_fotos (obra_id, src, w, h, nome, contato, comentario, ip) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
    [$o['id'], $img['src'], $img['w'], $img['h'], $v('nome', 120) ?: null, $v('contato', 190) ?: null, $v('comentario', 600) ?: null, client_ip()]);
json_out(['ok' => true]);
