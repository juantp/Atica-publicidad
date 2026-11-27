<?php
require __DIR__ . '/inc/config.php';
$posts = get_posts();
$page = [
  'title' => 'Blog de marketing, diseño web e inteligencia artificial | Atica',
  'description' => 'Consejos prácticos sobre diseño web, marketing digital, SEO, software a medida e inteligencia artificial para pymes y autónomos.',
  'path' => '/blog/',
  'schema' => [['@context' => 'https://schema.org', '@type' => 'Blog', 'name' => 'Blog de Atica Publicidad', 'url' => SITE_URL . '/blog/', 'publisher' => ['@id' => SITE_URL . '/#empresa']]],
];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><span>Blog</span></nav>
      <h1 class="h1" data-fade>Ideas para hacer <span class="accent">crecer</span> tu negocio</h1>
      <p class="lead" data-fade>Marketing, diseño web, software e inteligencia artificial explicados de forma clara y práctica.</p>
    </div>
  </section>
  <section class="section bg-cream page-end-cream">
    <div class="wrap">
      <?php if (!$posts): ?><p class="empty">Pronto publicaremos nuevos artículos.</p><?php else: ?>
      <div class="post-grid">
        <?php foreach ($posts as $b): ?>
        <a class="post-card" href="/blog/<?= e($b['slug']) ?>/" data-card>
          <span class="post-img"><?php if ($b['cover']): ?><img src="<?= e(img_url($b['cover'])) ?>" alt="" loading="lazy" width="600" height="400"><?php endif; ?></span>
          <time datetime="<?= e(substr($b['published_at'], 0, 10)) ?>"><?= e(fecha($b['published_at'])) ?></time>
          <h2 class="h4"><?= e($b['title']) ?></h2>
          <p><?= e($b['excerpt']) ?></p>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
