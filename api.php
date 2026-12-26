<?php
require __DIR__ . '/inc/lib.php'; require __DIR__ . '/inc/render.php';
headers_sec(); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
function out(array $d, int $c = 200): never { http_response_code($c); echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); exit; }
function ko(string $m, int $c = 400): never { out(['ok' => false, 'msg' => $m], $c); }
if (!is_admin()) ko("Sessione scaduta: accedi di nuovo. Le modifiche restano su questo dispositivo.", 401);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok((string)($_SERVER['HTTP_X_CSRF'] ?? ''))) ko('Richiesta non valida. Ricarica la pagina.', 403);
$a = $_GET['a'] ?? '';
$in = fn() => json_decode((string)file_get_contents('php://input'), true);
function valid($s): array {
    if (!is_array($s) || !isset($s['theme'], $s['seo'], $s['header'], $s['hero'], $s['footer'], $s['sections']) || !is_array($s['sections']) || count($s['sections']) > 60 || strlen(json_encode($s)) > 600000) ko('Contenuto non valido.');
    $s['sections'] = array_values(array_filter($s['sections'], 'is_array'));
    return $s;
}
try {
    switch ($a) {
    case 'preview': $P = new Page(valid($in()), true); out(['ok' => true, 'html' => $P->html(), 'vars' => $P->vars()]);
    case 'save':
        $s = valid($in()); (new Page($s, false))->html();
        if (is_file(DATA . '/sito.json')) copy(DATA . '/sito.json', DATA . '/versioni/' . date('Ymd-His') . '.json');
        write_json('sito', $s);
        $v = glob(DATA . '/versioni/*.json'); rsort($v); foreach (array_slice($v, 30) as $x) unlink($x);
        out(['ok' => true]);
    case 'versions':
        $v = glob(DATA . '/versioni/*.json'); rsort($v);
        out(['ok' => true, 'items' => array_map(fn($x) => basename($x, '.json'), $v)]);
    case 'version':
        $n = (string)($in()['id'] ?? '');
        if ($n === 'originale') out(['ok' => true, 's' => require ROOT . '/inc/contenuti.php']);
        if (!preg_match('/^\d{8}-\d{6}$/', $n) || !is_file(DATA . "/versioni/$n.json")) ko('Versione non trovata.');
        out(['ok' => true, 's' => json_decode(file_get_contents(DATA . "/versioni/$n.json"), true)]);
    case 'media':
        $f = array_merge(glob(ROOT . '/uploads/*.{webp,jpg,png,mp4,webm}', GLOB_BRACE) ?: [], glob(ROOT . '/assets/img/*.{webp,mp4}', GLOB_BRACE) ?: []);
        usort($f, fn($x, $y) => filemtime($y) <=> filemtime($x));
        out(['ok' => true, 'items' => array_map(fn($x) => substr($x, strlen(ROOT) + 1), array_slice($f, 0, 300))]);
    case 'del':
        $f = img((string)($in()['f'] ?? ''));
        if (!preg_match('~^uploads/[A-Za-z0-9._-]+$~', $f) || !is_file(ROOT . "/$f")) ko('Questo file non si può eliminare.');
        unlink(ROOT . "/$f"); out(['ok' => true]);
    case 'upload':
        $u = $_FILES['file'] ?? null;
        if (!$u || $u['error'] !== UPLOAD_ERR_OK) ko(($u['error'] ?? 0) === UPLOAD_ERR_INI_SIZE ? 'Il file è troppo grande.' : 'Il file non è arrivato. Riprova.');
        $m = (new finfo(FILEINFO_MIME_TYPE))->file($u['tmp_name']);
        $n = substr(trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string)iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', pathinfo($u['name'], PATHINFO_FILENAME)))), '-') ?: 'foto', 0, 40) . '-' . bin2hex(random_bytes(3));
        if (in_array($m, ['video/mp4', 'video/webm'], true)) {
            if ($u['size'] > 80 * 1048576) ko('Il video supera 80 MB. Accorcialo o comprimilo.');
            $f = "uploads/$n." . ($m === 'video/mp4' ? 'mp4' : 'webm');
            if (!move_uploaded_file($u['tmp_name'], ROOT . "/$f")) ko('Salvataggio non riuscito.', 500);
            out(['ok' => true, 'f' => $f, 'video' => true]);
        }
        if (!in_array($m, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) ko('Formato non supportato. Usa JPG, PNG, WebP oppure MP4.');
        if ($u['size'] > 25 * 1048576) ko('La foto supera 25 MB.');
        $d = getimagesize($u['tmp_name']); if (!$d || $d[0] * $d[1] > 60e6) ko('La foto è troppo grande in pixel.');
        ini_set('memory_limit', '512M');
        $im = @imagecreatefromstring(file_get_contents($u['tmp_name'])); if (!$im) ko('La foto è danneggiata.');
        if ($m === 'image/jpeg') { $o = (int)(@exif_read_data($u['tmp_name'])['Orientation'] ?? 1); $r = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0; if ($r) $im = imagerotate($im, $r, 0); }
        $w = imagesx($im); $hh = imagesy($im); $k = min(1, 2200 / max($w, $hh));
        $n2 = imagecreatetruecolor(max(1, (int)($w * $k)), max(1, (int)($hh * $k))); imagealphablending($n2, false); imagesavealpha($n2, true);
        imagecopyresampled($n2, $im, 0, 0, 0, 0, imagesx($n2), imagesy($n2), $w, $hh);
        $f = "uploads/$n.webp"; if (!imagewebp($n2, ROOT . "/$f", 82)) ko('Salvataggio non riuscito.', 500);
        out(['ok' => true, 'f' => $f]);
    case 'leads':
        $x = $in(); $fp = fopen(DATA . '/messaggi.lock', 'c'); flock($fp, LOCK_EX); $all = read_json('messaggi');
        if (!empty($x['del'])) { $all = array_values(array_filter($all, fn($l) => $l['id'] !== $x['del'])); write_json('messaggi', $all); }
        $ret = $all;
        if (!empty($x['seen']) && $all) { foreach ($all as &$l) $l['letto'] = true; unset($l); write_json('messaggi', $all); }
        out(['ok' => true, 'items' => $ret]);
    case 'stats': require ROOT . '/inc/visite.php'; out(v_stats((string)($in()['r'] ?? 'oggi')));
    case 'password':
        $x = $in(); $u = read_json('accesso');
        if (!throttle('password', 8, 900)) ko('Troppi tentativi. Riprova tra 15 minuti.');
        if (!password_verify((string)($x['old'] ?? ''), $u['hash'])) ko('La password attuale non è corretta.');
        if (mb_strlen((string)($x['new'] ?? '')) < 10) ko('La nuova password deve avere almeno 10 caratteri.');
        $u['hash'] = password_hash($x['new'], PASSWORD_DEFAULT); write_json('accesso', $u); $c = csrf(); login_ok($u); $_SESSION['csrf'] = $c;
        out(['ok' => true]);
    default: ko('Azione sconosciuta.', 404);
    }
} catch (Throwable $e) { error_log((string)$e); ko('Qualcosa non ha funzionato sul server. Le modifiche non sono state pubblicate.', 500); }
