<?php
require __DIR__ . '/inc/lib.php';
headers_sec();
function out(bool $ok, string $m): never {
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') { header('Content-Type: application/json'); echo json_encode(['ok' => $ok, 'msg' => $m]); }
    else { header('Content-Type: text/html; charset=utf-8'); echo '<!DOCTYPE html><html lang="it"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>ETS Srls</title><p>' . h($m) . '</p><p><a href="/#contatti">Torna al sito</a></p>'; }
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /'); exit; }
$g = fn($k, $n) => mb_substr(trim(str_replace("\0", '', is_string($_POST[$k] ?? null) ? $_POST[$k] : '')), 0, $n);
if ($g('sito', 50) !== '') out(true, 'Richiesta inviata. Ti richiamiamo presto.');
$l = ['id' => bin2hex(random_bytes(6)), 'quando' => date('c'), 'nome' => $g('nome', 100), 'telefono' => $g('telefono', 30), 'email' => $g('email', 120), 'messaggio' => $g('messaggio', 2000), 'letto' => false];
if ($l['nome'] === '' || strlen(preg_replace('/\D/', '', $l['telefono'])) < 6 || $l['messaggio'] === '') out(false, 'Compila nome, telefono e messaggio.');
if ($l['email'] !== '' && !filter_var($l['email'], FILTER_VALIDATE_EMAIL)) out(false, "Controlla l'indirizzo email.");
// spam: link nel messaggio o testo in inglese tipico delle offerte automatiche. Rispondiamo "ok" ma non salviamo.
$txt = mb_strtolower($l['nome'] . ' ' . $l['messaggio']);
preg_match_all('/\b(the|and|you|your|website|business|seo|google\'s|dear|hello|regards|offer|services|traffic|rank)\b/', $txt, $en);
if (preg_match('~https?://|www\.|\[url|<a ~i', $txt) || count($en[0]) >= 5) out(true, 'Richiesta inviata. Ti richiamiamo presto.');
if (empty($_POST['privacy'])) out(false, 'Per inviare, conferma di aver letto la privacy policy.');
if (!throttle('contatto', 5, 3600)) out(false, 'Hai già inviato più richieste. Per urgenze chiamaci al telefono.');
$fp = fopen(DATA . '/messaggi.lock', 'c'); flock($fp, LOCK_EX);
$all = read_json('messaggi'); array_unshift($all, $l); write_json('messaggi', array_slice($all, 0, 1000));
flock($fp, LOCK_UN);
$to = site_state()['settings']['notify'] ?? '';
if (filter_var($to, FILTER_VALIDATE_EMAIL)) {
    $host = preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    @mail($to, '=?UTF-8?B?' . base64_encode('Nuova richiesta dal sito ETS') . '?=', "Nome: {$l['nome']}\nTelefono: {$l['telefono']}\nEmail: {$l['email']}\n\n{$l['messaggio']}\n",
        "From: Sito ETS <noreply@$host>\r\nContent-Type: text/plain; charset=UTF-8" . ($l['email'] ? "\r\nReply-To: {$l['email']}" : ''));
}
out(true, 'Richiesta inviata. Ti richiamiamo presto.');
