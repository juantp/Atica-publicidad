<?php
require __DIR__ . '/inc/config.php';
$posts = get_posts();
$page = array_merge(page_meta('/blog/'), [
  'body_class' => 'page-blog',
  'schema' => [
    ['@context' => 'https://schema.org', '@type' => 'Blog', 'name' => 'Blog de Atica Publicidad', 'url' => SITE_URL . '/blog/', 'publisher' => ['@id' => SITE_URL . '/#empresa'],
     'blogPost' => array_map(fn($b) => ['@type' => 'BlogPosting', 'headline' => $b['title'], 'url' => SITE_URL . '/blog/' . $b['slug'] . '/', 'datePublished' => date('c', strtotime($b['published_at']))], array_slice($posts, 0, 10))],
    breadcrumb_schema([['Inicio', '/'], ['Blog', '/blog/']]),
  ],
]);
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main" class="bg-dark">
  <section class="blog-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><span>Blog</span></nav>
      <h1 class="blog-title" data-giant><span>Blog<i>.</i></span><small class="blog-sub">Marketing, diseño web e inteligencia artificial</small></h1>
      <p class="lead" data-fade>Ideas prácticas sobre marketing, diseño web, software e inteligencia artificial para hacer crecer tu negocio.</p>
    </div>
  </section>
  <section class="section blog-list">
    <div class="wrap">
      <?php if (!$posts): ?><p class="empty">Pronto publicaremos nuevos artículos.</p><?php else: ?>
      <div class="news-grid" data-news>
        <?php foreach ($posts as $i => $b): ?>
        <article class="news-card<?= $i >= 12 ? ' is-more' : '' ?>" data-card>
          <a href="/blog/<?= e($b['slug']) ?>/" class="news-link">
            <span class="news-img"><?php if ($b['cover']): ?><img src="<?= e(img_url($b['cover'])) ?>" alt="<?= e($b['title']) ?>" loading="lazy" width="600" height="420"><?php endif; ?></span>
            <span class="news-meta"><?= read_time($b['body']) ?> · <time datetime="<?= e(substr($b['published_at'], 0, 10)) ?>"><?= e(fecha($b['published_at'])) ?></time></span>
            <h2 class="news-title"><?= e($b['title']) ?></h2>
            <p><?= e($b['excerpt']) ?></p>
            <span class="news-btn">Leer artículo <i>→</i></span>
          </a>
        </article>
        <?php endforeach; ?>
      </div>
      <?php if (count($posts) > 12): ?><div class="more-wrap"><button class="pill-btn pill-light" type="button" data-more>Cargar más <span>↓</span></button></div><?php endif; ?>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
