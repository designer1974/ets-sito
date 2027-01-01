<?php
/* Pagine dedicate a una città o a un servizio: /fotovoltaico-imola, /batterie-di-accumulo-fotovoltaico, ... */
require __DIR__ . '/inc/lib.php'; require __DIR__ . '/inc/render.php';
headers_sec();
$slug = preg_replace('/[^a-z0-9-]/', '', strtolower(trim((string)($_GET['p'] ?? ''), '/')));
$L = pages()[$slug] ?? null;
if (!$L) { http_response_code(404); header('Location: /', true, 302); exit; }
$S = site_state(); $P = new Page($S, false); $seo = $S['seo']; $base = base_url(); $url = "$base/$slug";
$font = ['montserrat' => 'montserrat', 'archivo' => 'archivo', 'figtree' => 'figtree', 'manrope' => 'manrope', 'fraunces' => 'fraunces', 'malt' => 'malt-700'][$S['theme']['head'] ?? ''] ?? '';
$index = !empty($seo['index']); $thin = !indexable($L);
header('Cache-Control: no-cache, private');
$html = $P->landing($slug, $L, $base);
?><!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($L['title']) ?></title>
<meta name="description" content="<?= h($L['desc']) ?>">
<meta name="geo.region" content="IT-BO"><meta name="geo.placename" content="<?= h($L['city'] ?? 'Imola') ?>">
<meta name="robots" content="<?= $index && !$thin ? 'index,follow,max-image-preview:large' : 'noindex,follow' ?>">
<link rel="canonical" href="<?= h($url) ?>">
<meta property="og:type" content="website"><meta property="og:locale" content="it_IT"><meta property="og:site_name" content="ETS Srls">
<meta property="og:title" content="<?= h($L['title']) ?>"><meta property="og:description" content="<?= h($L['desc']) ?>">
<meta property="og:url" content="<?= h($url) ?>"><meta property="og:image" content="<?= h("$base/{$L['photo']}") ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="<?= h(col($S['theme']['dark'] ?? '', '#13241b')) ?>">
<link rel="icon" href="/favicon.ico" sizes="48x48"><link rel="icon" href="/assets/img/favicon-96.png" type="image/png" sizes="96x96"><link rel="icon" href="/assets/img/icon-192.png" type="image/png" sizes="192x192"><link rel="apple-touch-icon" href="/assets/img/icon-180.png">
<link rel="manifest" href="/manifest.webmanifest">
<?php if ($font): ?><link rel="preload" href="/assets/fonts/<?= $font ?>.woff2" as="font" type="font/woff2" crossorigin>
<?php endif ?>
<link rel="preload" href="/<?= h($L['photo']) ?>" as="image">
<link rel="stylesheet" href="/<?= ver('assets/sito.css') ?>">
<script type="application/ld+json"><?= $P->landingJson($slug, $L, $base) ?></script>
</head>
<?php $ga = preg_match('/^G-[A-Z0-9]{4,14}$/', (string)($seo['ga'] ?? '')) ? $seo['ga'] : ''; ?>
<body<?= $ga ? ' data-ga="' . h($ga) . '"' : '' ?>>
<div id="site" style="<?= h($P->vars()) ?>"><?= $html ?></div>
<script src="/<?= ver('assets/sito.js') ?>"></script>
</body>
</html>
