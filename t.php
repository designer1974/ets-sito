<?php
/* Riceve le visite dal sito (senza cookie). k: v = pagina vista, d = tempo sulla pagina, c = contatto (chiamata, WhatsApp, modulo, mappa), p = ancora qui */
require __DIR__ . '/inc/lib.php'; require __DIR__ . '/inc/visite.php';
header('Content-Type: text/plain'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
http_response_code(204);
$ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || v_bot($ua) || !empty($_COOKIE['ets_admin']) && is_admin()) exit;
$raw = (string)file_get_contents('php://input', false, null, 0, 2048);
$x = json_decode($raw, true); if (!is_array($x)) exit;
$k = (string)($x['k'] ?? '');
if (!in_array($k, ['v', 'd', 'c', 'p'], true)) exit;
if (!is_dir(VDIR)) @mkdir(VDIR, 0700, true);
$vid = substr(hash('sha256', date('Y-m-d') . ($_SERVER['REMOTE_ADDR'] ?? '') . $ua . v_secret()), 0, 12);
$id = preg_match('/^[a-z0-9]{6,16}$/', (string)($x['i'] ?? '')) ? $x['i'] : '';
$p = v_path($x['p'] ?? '/'); $t = time();
if ($k === 'p' || $k === 'v') {
    $fp = fopen(VDIR . '/live.lock', 'c'); flock($fp, LOCK_EX);
    $live = array_filter(read_json('visite/live'), fn($e) => $t - $e[0] < 300); $live[$vid] = [$t, $p]; write_json('visite/live', $live);
    flock($fp, LOCK_UN);
    if ($k === 'p') exit;
}
$e = ['t' => $t, 'k' => $k];
if ($k === 'v') $e += ['v' => $vid, 'i' => $id, 'p' => $p, 'r' => v_source(mb_substr((string)($x['r'] ?? ''), 0, 300)), 'd' => v_device($ua)];
elseif ($k === 'd') { if (!$id) exit; $e += ['i' => $id, 's' => max(0, min(7200, (int)($x['s'] ?? 0)))]; }
else { $a = (string)($x['a'] ?? ''); if (!in_array($a, ['tel', 'wa', 'form', 'maps'], true)) exit; $e += ['v' => $vid, 'a' => $a, 'p' => $p, 'd' => v_device($ua), 'r' => v_source(mb_substr((string)($x['r'] ?? ''), 0, 300))]; }
file_put_contents(VDIR . '/' . date('Y-m-d') . '.log', json_encode($e, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);
