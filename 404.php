<?php
require_once __DIR__ . '/inc/config.php';

/*
 * Páginas que ya no existen (sobre todo de la web antigua en WordPress):
 * se redirigen (301) a la página nueva más parecida o, si no hay ninguna, a la portada.
 * Los archivos (imágenes, PDF, CSS…) sí devuelven 404 normal.
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (!preg_match('~\.(jpe?g|png|gif|webp|svg|ico|css|js|map|pdf|zip|mp4|woff2?|ttf|xml|txt|json)$~i', $path) && !str_starts_with($path, '/admin')) {
    $to = '/';
    $cats = array_column(get_categories(), 'slug');
    if (preg_match('~^/portfolio_category/([a-z0-9-]+)~i', $path, $m)) {
        $c = strtolower($m[1]);
        $c = ['diseno-grafico' => 'diseno-grafico', 'disenio-grafico' => 'diseno-grafico', 'diseno-web' => 'diseno-web', 'disenio-web' => 'diseno-web', 'e-commerce' => 'e-commerce', 'tienda-online' => 'e-commerce', 'kit-digital' => 'kit-digital'][$c] ?? $c;
        $to = '/proyectos/' . (in_array($c, $cats, true) ? '#' . $c : '');
    } elseif (preg_match('~^/(portfolio|proyectos|proyecto)(/|$)~i', $path)) {
        $to = '/proyectos/';
    } elseif (preg_match('~^/(blog|category|tag|author|20\d\d)(/|$)~i', $path)) {
        $to = '/blog/';
    } elseif (preg_match('~^/servicios?(/|$)~i', $path)) {
        $to = '/servicios/';
    } elseif (preg_match('~kit[-_]?digital~i', $path)) {
        $to = '/kit-digital/';
    } elseif (preg_match('~(contacto|contact|presupuesto)~i', $path)) {
        $to = '/contacto/';
    } elseif (preg_match('~(agencia|nosotros|quienes|about)~i', $path)) {
        $to = '/agencia/';
    }
    if ($to !== $path) { header('Location: ' . $to, true, 301); exit; }
}

http_response_code(404);
$page = ['noindex' => true, 'title' => 'Página no encontrada | Atica Publicidad', 'description' => 'La página que buscas no existe o ha cambiado de dirección.', 'path' => $_SERVER['REQUEST_URI'] ?? '/'];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero" style="min-height:70vh">
    <div class="wrap">
      <p class="kicker">Error 404</p>
      <h1 class="h1">Esta página <span class="accent">no existe</span>… todavía.</h1>
      <p class="lead">Puede que haya cambiado de dirección. Vuelve al inicio o cuéntanos qué buscabas.</p>
      <p style="margin-top:2rem"><a class="pill-btn pill-light" href="/">Ir al inicio <span>→</span></a></p>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
