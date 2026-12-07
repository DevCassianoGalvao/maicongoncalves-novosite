<?php
/** Fiscalize Você: inscrição nos avisos de editais por e-mail. Manda o link de confirmação (dupla confirmação). */
require dirname(__DIR__) . '/app/bootstrap.php';
require_once ROOT . '/app/fiscalize_avisos.php';
require_once ROOT . '/app/auth.php';
header('Cache-Control: no-store');
if (!is_post()) json_out(['ok' => false, 'error' => 'Método não permitido.'], 405);
$origin = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($origin !== '' && $host !== '' && parse_url($origin, PHP_URL_HOST) !== parse_url('http://' . $host, PHP_URL_HOST)) json_out(['ok' => false, 'error' => 'Origem não permitida.'], 403);
$f = function (string $k, int $max = 255): string { $v = $_POST[$k] ?? ''; return is_string($v) ? mb_substr(trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v)), 0, $max) : ''; };
$started = (int) $f('t', 20);
if ($f('website') !== '' || ($started > 0 && time() - intdiv($started, 1000) < 3)) json_out(['ok' => true]);
try {
    fva_tables();
    // Avisos desligados: só quem está logado no painel consegue testar a inscrição.
    if (!fva_ativo() && auth_user() === null) json_out(['ok' => false, 'error' => 'Os avisos por e-mail ainda não estão abertos.'], 403);
} catch (Throwable $ex) { json_out(['ok' => false, 'error' => 'Não foi possível se inscrever agora.'], 500); }
if (!rate_ok('fv-avisos', 5, 3600)) json_out(['ok' => false, 'error' => 'Muitas tentativas agora há pouco. Tente mais tarde.'], 429);

$email = mb_strtolower($f('email', 190));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => 'Confira o e-mail digitado.']);
if (empty($_POST['aceite'])) json_out(['ok' => false, 'error' => 'Marque que concorda em receber os avisos.']);
$prefs = fva_prefs($_POST['areas'] ?? [], $f('palavras', 500));
try {
    [$ok, $err] = fva_inscrever($email, $f('nome', 120), $prefs);
} catch (Throwable $ex) {
    app_log('fiscalize', 'avisos: inscrição falhou: ' . $ex->getMessage());
    json_out(['ok' => false, 'error' => 'Não foi possível se inscrever agora. Tente de novo mais tarde.'], 500);
}
json_out($ok ? ['ok' => true] : ['ok' => false, 'error' => $err]);
