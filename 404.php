<?php
require_once __DIR__ . '/inc/config.php';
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
