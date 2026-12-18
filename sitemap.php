<?php require __DIR__ . '/inc/lib.php'; header('Content-Type: application/xml; charset=utf-8');
$m = @filemtime(DATA . '/sito.json') ?: filemtime(ROOT . '/inc/contenuti.php'); $b = h(base_url()); $im = '';
foreach (site_state()['sections'] ?? [] as $s) if (($s['type'] ?? '') === 'gallery' && !empty($s['on'])) foreach ($s['items'] ?? [] as $i) if ($u = img($i['image'] ?? '')) $im .= "<image:image><image:loc>$b/" . h($u) . '</image:loc></image:image>';
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"><url><loc>' . $b . '/</loc><lastmod>' . date('Y-m-d', $m) . "</lastmod>$im</url></urlset>";
