<?php
// Mapa del sitio para Google (se genera solo con los trabajos y artículos publicados)
require __DIR__ . '/inc/config.php';
header('Content-Type: application/xml; charset=utf-8');
$urls = [];
foreach (array_keys(seo_defaults()) as $path) {
    if (str_starts_with($path, '/politica') || $path === '/aviso-legal/') continue; // legales: no indexar
    $prio = $path === '/' ? '1.0' : (str_starts_with($path, '/servicios/') ? '0.9' : '0.7');
    $urls[] = [$path, $prio];
}
foreach (get_projects() as $p) $urls[] = ['/proyectos/' . $p['slug'] . '/', '0.6', $p['updated_at'], $p['cover'] ? [[$p['cover'], $p['title']]] : []];
foreach (get_posts() as $b) $urls[] = ['/blog/' . $b['slug'] . '/', '0.6', $b['updated_at'] ?: $b['published_at'], $b['cover'] ? [[$b['cover'], $b['title']]] : []];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
foreach ($urls as $u) {
    $img = '';
    foreach ($u[3] ?? [] as [$src, $cap]) $img .= '<image:image><image:loc>' . e(SITE_URL . img_url($src)) . '</image:loc></image:image>';
    echo '  <url><loc>' . e(SITE_URL . $u[0]) . '</loc>' . (!empty($u[2]) ? '<lastmod>' . date('Y-m-d', strtotime($u[2])) . '</lastmod>' : '') . '<priority>' . $u[1] . '</priority>' . $img . "</url>\n";
}
echo '</urlset>';
