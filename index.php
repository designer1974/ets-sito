<?php
require __DIR__ . '/inc/lib.php'; require __DIR__ . '/inc/render.php';
headers_sec();
$admin = is_admin(); $edit = $admin && isset($_GET['modifica']);
$S = site_state(); $P = new Page($S, $edit); $seo = $S['seo']; $base = base_url();
$font = ['montserrat' => 'montserrat', 'archivo' => 'archivo', 'figtree' => 'figtree', 'manrope' => 'manrope', 'fraunces' => 'fraunces', 'malt' => 'malt-700'][$S['theme']['head'] ?? ''] ?? '';
$img = img($seo['image'] ?? ''); $index = !empty($seo['index']) && !$edit;
header('Cache-Control: no-cache, private');
?><!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h(tv($seo['title'] ?? 'ETS Srls')) ?></title>
<meta name="description" content="<?= h(tv($seo['desc'] ?? '')) ?>">
<?php if (!empty($seo['keywords'])): ?><meta name="keywords" content="<?= h($seo['keywords']) ?>">
<?php endif ?>
<meta name="geo.region" content="IT-BO"><meta name="geo.placename" content="Imola">
<meta name="robots" content="<?= $index ? 'index,follow,max-image-preview:large' : 'noindex' ?>">
<link rel="canonical" href="<?= h($base) ?>/">
<?php if (!empty($seo['verify'])): ?><meta name="google-site-verification" content="<?= h($seo['verify']) ?>">
<?php endif ?>
<meta property="og:type" content="website"><meta property="og:locale" content="it_IT"><meta property="og:site_name" content="ETS Srls">
<meta property="og:title" content="<?= h(tv($seo['title'] ?? '')) ?>"><meta property="og:description" content="<?= h(tv($seo['desc'] ?? '')) ?>">
<meta property="og:url" content="<?= h($base) ?>/"><?php if ($img): ?><meta property="og:image" content="<?= h("$base/$img") ?>"><?php endif ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="<?= h(col($S['theme']['dark'] ?? '', '#13241b')) ?>">
<link rel="icon" href="/favicon.ico" sizes="48x48"><link rel="icon" href="/assets/img/favicon-96.png" type="image/png" sizes="96x96"><link rel="icon" href="/assets/img/icon-192.png" type="image/png" sizes="192x192"><link rel="apple-touch-icon" href="assets/img/icon-180.png">
<link rel="manifest" href="manifest.webmanifest">
<meta name="apple-mobile-web-app-capable" content="yes"><meta name="mobile-web-app-capable" content="yes"><meta name="apple-mobile-web-app-title" content="ETS"><meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<?php if ($font): ?><link rel="preload" href="assets/fonts/<?= $font ?>.woff2" as="font" type="font/woff2" crossorigin>
<?php endif ?>
<link rel="stylesheet" href="<?= ver('assets/sito.css') ?>">
<?php if ($edit): ?><link rel="stylesheet" href="<?= ver('assets/editor.css') ?>">
<?php endif ?>
<script type="application/ld+json"><?= $P->jsonld($base) ?></script>
</head>
<?php $ga = !$edit && preg_match('/^G-[A-Z0-9]{4,14}$/', (string)($seo['ga'] ?? '')) ? $seo['ga'] : ''; ?>
<body<?= $edit ? ' class="editing"' : '' ?><?= $ga ? ' data-ga="' . h($ga) . '"' : '' ?>>
<div id="site" style="<?= h($P->vars()) ?>"><?= $P->html() ?></div>
<script src="<?= ver('assets/sito.js') ?>"></script>
<?php if ($admin && !$edit): ?><a class="to-edit" href="./?modifica">Modifica il sito</a>
<?php endif ?>
<?php if ($edit): ?>
<script type="application/json" id="stato"><?= json_encode(['s' => $S, 'csrf' => csrf()], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<script src="assets/sortable.min.js"></script><script src="<?= ver('assets/editor.js') ?>"></script>
<?php endif ?>
</body>
</html>
