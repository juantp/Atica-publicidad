<?php
// robots.txt dinámico: bloquea Google mientras SITE_NOINDEX = true y lo abre al publicar
require __DIR__ . '/inc/config.php';
header('Content-Type: text/plain; charset=utf-8');
if (SITE_NOINDEX) { echo "# Web en pruebas: no indexar\nUser-agent: *\nDisallow: /\n"; exit; }
echo "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /enviar.php\nDisallow: /consent.php\n\nSitemap: " . SITE_URL . "/sitemap.xml\n";
