<?php
require __DIR__ . '/inc/lib.php';
headers_sec(); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
start_session();
if (isset($_GET['esci'])) { if (csrf_ok((string)$_GET['esci'])) { $_SESSION = []; session_destroy(); } header('Location: login.php'); exit; }
if (is_admin()) { header('Location: ./?modifica'); exit; }
$u = read_json('accesso'); $err = '';
$tok = is_string($_REQUEST['attiva'] ?? null) ? $_REQUEST['attiva'] : '';
$setup = empty($u['hash']) && !empty($u['attiva']) && $tok !== '' && hash_equals($u['attiva'], hash('sha256', $tok));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim((string)($_POST['utente'] ?? '')); $p = (string)($_POST['password'] ?? '');
    if (!csrf_ok((string)($_POST['csrf'] ?? ''))) $err = 'La pagina era scaduta. Riprova.';
    elseif ($setup) {
        if (!preg_match('/^[\w.@-]{3,60}$/', $n)) $err = 'Il nome utente deve avere almeno 3 lettere, senza spazi.';
        elseif (mb_strlen($p) < 10) $err = 'La password deve avere almeno 10 caratteri.';
        else { $u = ['utente' => $n, 'hash' => password_hash($p, PASSWORD_DEFAULT)]; write_json('accesso', $u); login_ok($u); header('Location: ./?modifica'); exit; }
    } elseif (!throttle('login', 8, 900)) $err = 'Troppi tentativi. Riprova tra 15 minuti.';
    elseif (!empty($u['hash']) && password_verify($p, $u['hash']) && strcasecmp($n, $u['utente']) === 0) { login_ok($u); header('Location: ./?modifica'); exit; }
    else $err = 'Nome utente o password non corretti.';
}
?><!DOCTYPE html>
<html lang="it"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title><?= $setup ? 'Crea il tuo accesso' : 'Accedi' ?> | ETS Srls</title><link rel="icon" href="assets/img/favicon.png">
<style>
@font-face{font-family:Archivo;src:url(assets/fonts/archivo.woff2);font-weight:100 900;font-stretch:62% 125%}@font-face{font-family:Figtree;src:url(assets/fonts/figtree.woff2);font-weight:300 900}
*{box-sizing:border-box}body{margin:0;min-height:100svh;display:grid;align-items:center;padding:20px clamp(20px,8vw,130px);background:#0b4f8f url(assets/img/campo-solare.webp) center/cover;font:400 17px/1.5 Figtree,Arial,sans-serif;color:#16231b}
canvas{position:fixed;inset:0;width:100%;height:100%}
main{position:relative;width:min(100%,410px);padding:30px 28px;background:#fff;border-radius:10px;box-shadow:0 24px 70px #13241b66}
img{height:92px;display:block}h1{margin:20px 0 4px;font:750 1.9rem/1.1 Archivo,Arial,sans-serif;font-stretch:112%;letter-spacing:-.025em}p{margin:0 0 20px}
label{display:block;margin-bottom:16px;font-weight:600}input{display:block;width:100%;height:52px;margin-top:6px;padding:0 14px;border:1.5px solid #8b98ad;border-radius:6px;font:inherit;font-weight:400;color:inherit}
.pw{position:relative}.pw input{padding-right:92px}.pw button{position:absolute;right:4px;bottom:4px;height:44px;padding:0 12px;border:0;background:none;font:600 .95rem Figtree,Arial;color:#1b7016;cursor:pointer}
.go{width:100%;min-height:54px;border:0;border-radius:6px;background:#1b7016;color:#fff;font:650 1.05rem Figtree,Arial;cursor:pointer}.go:hover{background:#12540e}
:focus-visible{outline:3px solid #0b6cb0;outline-offset:2px}.err{padding:12px 14px;border-radius:6px;background:#fde9e7;font-weight:600}a{display:inline-block;margin-top:16px;padding:6px 0;color:#1b7016}
@media(max-width:620px){body{align-items:end}}
</style></head><body><canvas id="c" aria-hidden="true"></canvas><main>
<img src="assets/img/logo.webp" alt="ETS Srls"><h1><?= $setup ? 'Crea il tuo accesso' : 'Bentornato' ?></h1>
<p><?= $setup ? 'Scegli nome utente e password. Questo link funziona una sola volta.' : 'Accedi per modificare il sito.' ?></p>
<?php if ($err): ?><p class="err" role="alert"><?= h($err) ?></p><?php endif ?>
<form method="post" action="login.php"><input type="hidden" name="csrf" value="<?= h(csrf()) ?>"><?php if ($setup): ?><input type="hidden" name="attiva" value="<?= h($tok) ?>"><?php endif ?>
<label>Nome utente<input name="utente" autocomplete="username" autocapitalize="none" required value="<?= h($_POST['utente'] ?? '') ?>"></label>
<label class="pw">Password<?= $setup ? ' (almeno 10 caratteri)' : '' ?><input type="password" name="password" id="p" autocomplete="<?= $setup ? 'new-password' : 'current-password' ?>" required><button type="button" onclick="var i=document.getElementById('p'),s=i.type==='password';i.type=s?'text':'password';this.textContent=s?'Nascondi':'Mostra'">Mostra</button></label>
<button class="go"><?= $setup ? 'Crea accesso' : 'Accedi' ?></button></form><a href="./">Torna al sito</a></main>
<script src="<?= ver('assets/scene.js') ?>"></script><script>SolarScene.play(document.getElementById('c'))</script></body></html>
