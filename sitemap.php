<?php
/**
 * Dynamic XML sitemap for Non Profits Elevate.
 * Driven by the page registry in include/seo.php, so it stays in sync
 * automatically as pages are added. Includes image sitemap extensions.
 *
 * Served at /sitemap.xml via .htaccess rewrite (or directly at /sitemap.php).
 */
require_once(__DIR__ . '/include/seo.php');

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');

$pages = $GLOBALS['ELEV_PAGES'];

/* Priority + change frequency heuristics per page. */
$priority = array(
    'index.php' => '1.0',
);
$changefreq_home = 'weekly';

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
echo '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

foreach ($pages as $file => $meta) {
    $loc      = elev_url(ltrim($meta['path'], '/'));
    $path     = __DIR__ . '/' . $file;
    $lastmod  = file_exists($path) ? date('c', filemtime($path)) : date('c');
    $isHome   = ($file === 'index.php');
    $isLegal  = in_array($file, array('privacy-policy.php', 'terms-of-service.php'), true);

    $prio = $isHome ? '1.0' : ($isLegal ? '0.3' : (!empty($meta['is_service']) ? '0.8' : '0.7'));
    $freq = $isHome ? 'weekly' : ($isLegal ? 'yearly' : 'monthly');

    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . $lastmod . "</lastmod>\n";
    echo '    <changefreq>' . $freq . "</changefreq>\n";
    echo '    <priority>' . $prio . "</priority>\n";

    if (!empty($meta['image'])) {
        $img = (strpos($meta['image'], 'http') === 0) ? $meta['image'] : elev_url($meta['image']);
        echo "    <image:image>\n";
        echo '      <image:loc>' . htmlspecialchars($img, ENT_QUOTES, 'UTF-8') . "</image:loc>\n";
        echo '      <image:title>' . htmlspecialchars($meta['title'], ENT_QUOTES, 'UTF-8') . "</image:title>\n";
        echo "    </image:image>\n";
    }

    echo "  </url>\n";
}

echo '</urlset>' . "\n";
