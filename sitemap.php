<?php
// Mapa del sitio para Google (se genera solo con los trabajos y artículos publicados)
require __DIR__ . '/inc/config.php';
header('Content-Type: application/xml; charset=utf-8');
$urls = [['/', '1.0'], ['/proyectos/', '0.8'], ['/blog/', '0.7'], ['/contacto/', '0.6']];
foreach ($GLOBALS['SERVICES'] as $s) if (is_file(__DIR__ . '/servicio.php')) $urls[] = ['/servicios/' . $s['slug'] . '/', '0.9'];
foreach (get_projects() as $p) $urls[] = ['/proyectos/' . $p['slug'] . '/', '0.6', $p['updated_at']];
foreach (get_posts() as $b) $urls[] = ['/blog/' . $b['slug'] . '/', '0.6', $b['updated_at'] ?: $b['published_at']];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo '  <url><loc>' . e(SITE_URL . $u[0]) . '</loc>' . (!empty($u[2]) ? '<lastmod>' . date('Y-m-d', strtotime($u[2])) . '</lastmod>' : '') . '<priority>' . $u[1] . "</priority></url>\n";
}
echo '</urlset>';
