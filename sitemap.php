<?php require __DIR__ . '/inc/lib.php'; header('Content-Type: application/xml; charset=utf-8');
$m = @filemtime(DATA . '/sito.json') ?: filemtime(ROOT . '/inc/contenuti.php');
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>' . h(base_url()) . '/</loc><lastmod>' . date('Y-m-d', $m) . '</lastmod></url></urlset>';
