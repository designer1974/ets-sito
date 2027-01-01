<?php
/* ETS Srls - funzioni comuni. I dati (contenuti, accesso, messaggi) stanno fuori dal codice. */
declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
date_default_timezone_set('Europe/Rome');
define('ROOT', dirname(__DIR__));
$ext = dirname(ROOT, 2) . '/ets-data';              // fuori dalla cartella pubblica, se esiste
define('DATA', is_dir($ext) ? $ext : ROOT . '/data');
if (!is_dir(DATA . '/versioni')) @mkdir(DATA . '/versioni', 0700, true);
ini_set('error_log', DATA . '/errori.log');

function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function read_json(string $f, $def = []) {
    $p = DATA . "/$f.json";
    if (!is_file($p)) return $def;
    $d = json_decode((string)file_get_contents($p), true);
    return is_array($d) ? $d : $def;
}
function write_json(string $f, $d): void {
    $p = DATA . "/$f.json"; $t = $p . '.' . bin2hex(random_bytes(4));
    $j = json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    if (file_put_contents($t, $j) === false || !rename($t, $p)) throw new RuntimeException('scrittura non riuscita');
    @chmod($p, 0600);
}
function site_state(): array {
    $s = read_json('sito', null);
    return is_array($s) && isset($s['sections']) ? $s : require ROOT . '/inc/contenuti.php';
}

function start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('ets_admin');
    session_set_cookie_params(['lifetime' => 60 * 60 * 24 * 14, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => is_https()]);
    ini_set('session.gc_maxlifetime', (string)(60 * 60 * 24 * 14));
    if (!is_dir(DATA . '/sessioni')) @mkdir(DATA . '/sessioni', 0700, true);
    session_save_path(DATA . '/sessioni');
    session_start();
}
function is_https(): bool { return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'; }
function base_url(): string { return (is_https() ? 'https' : 'http') . '://' . preg_replace('/[^a-zA-Z0-9.:-]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost'); }
function is_admin(): bool {
    if (empty($_COOKIE['ets_admin'])) return false;
    start_session();
    $u = read_json('accesso');
    return !empty($_SESSION['admin']) && !empty($u['hash']) && hash_equals(substr(hash('sha256', $u['hash']), 0, 16), (string)($_SESSION['v'] ?? ''));
}
function login_ok(array $u): void {
    session_regenerate_id(true);
    $_SESSION['admin'] = true;
    $_SESSION['v'] = substr(hash('sha256', $u['hash']), 0, 16);
    $_SESSION['csrf'] = bin2hex(random_bytes(20));
}
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(20)); }
function csrf_ok(string $t): bool { return $t !== '' && hash_equals((string)($_SESSION['csrf'] ?? ''), $t); }

/* Limite di tentativi: $max in $sec secondi per ogni indirizzo. */
function throttle(string $what, int $max, int $sec, bool $hit = true): bool {
    $k = $what . ':' . substr(hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . __DIR__), 0, 20);
    $fp = fopen(DATA . '/tentativi.lock', 'c'); flock($fp, LOCK_EX);
    $all = read_json('tentativi'); $now = time();
    foreach ($all as $i => $v) { $all[$i] = array_values(array_filter($v, fn($x) => $x > $now - 3600)); if (!$all[$i]) unset($all[$i]); }
    $mine = array_filter($all[$k] ?? [], fn($x) => $x > $now - $sec);
    $ok = count($mine) < $max;
    if ($ok && $hit) { $all[$k][] = $now; write_json('tentativi', $all); }
    flock($fp, LOCK_UN);
    return $ok;
}

function headers_sec(): void {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
function ver(string $f): string { return $f . '?v=' . (@filemtime(ROOT . '/' . $f) ?: 1); }

/* ---- valori sicuri da stampare ---- */
function tv($v): string { return is_array($v) ? (string)($v['t'] ?? '') : (string)$v; }
function col($v, string $def = ''): string { return is_string($v) && preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? $v : $def; }
function href($v): string { $v = trim((string)$v); return preg_match('~^(https?://|mailto:|tel:|#|/)~i', $v) ? $v : '#'; }
function img($v): string { $v = (string)$v; return preg_match('~^(assets|uploads)/[A-Za-z0-9._/-]+$~', $v) && !str_contains($v, '..') ? $v : ''; }
function lum(string $hex): float {
    $c = array_map(fn($x) => ($x = hexdec($x) / 255) <= .03928 ? $x / 12.92 : (($x + .055) / 1.055) ** 2.4, str_split(substr($hex, 1), 2));
    return .2126 * $c[0] + .7152 * $c[1] + .0722 * $c[2];
}
function ink(string $bg): string { return lum($bg) > .36 ? '#16231b' : '#ffffff'; }
const FONTS = [
    'montserrat' => '"Montserrat",Arial,sans-serif', 'archivo' => '"Archivo",Arial,sans-serif', 'figtree' => '"Figtree",Arial,sans-serif', 'manrope' => '"Manrope",Arial,sans-serif',
    'fraunces' => '"Fraunces",Georgia,serif', 'malt' => '"Montserrat Alternates",Arial,sans-serif', 'sistema' => 'system-ui,Arial,sans-serif',
];

/* pagine di città e servizi */
function pages(): array { static $p = null; return $p ??= require ROOT . '/inc/pagine.php'; }

/* i comuni con testo generato restano sul sito ma non su Google: solo le pagine scritte a mano vanno indicizzate */
function indexable(array $x): bool { return ($x['kind'] ?? '') !== 'citta' || !empty($x['main']); }
