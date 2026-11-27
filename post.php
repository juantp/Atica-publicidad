<?php
require __DIR__ . '/inc/config.php';
$b = get_post((string)($_GET['slug'] ?? ''));
if (!$b) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$more = array_values(array_filter(get_posts(4), fn($x) => $x['id'] !== $b['id']));
$more = array_slice($more, 0, 3);
$url = SITE_URL . '/blog/' . $b['slug'] . '/';
$page = [
  'title' => ($b['meta_title'] ?: $b['title']) . ' | Atica Publicidad',
  'description' => $b['meta_description'] ?: $b['excerpt'],
  'path' => '/blog/' . $b['slug'] . '/',
  'og_type' => 'article',
  'image' => $b['cover'] ? img_url($b['cover']) : null,
  'schema' => [
    ['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $b['title'], 'description' => $b['excerpt'],
     'image' => $b['cover'] ? SITE_URL . img_url($b['cover']) : null, 'datePublished' => date('c', strtotime($b['published_at'])),
     'dateModified' => date('c', strtotime($b['updated_at'] ?: $b['published_at'])), 'mainEntityOfPage' => $url,
     'author' => ['@type' => 'Organization', 'name' => 'Atica Publicidad'], 'publisher' => ['@id' => SITE_URL . '/#empresa']],
    ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => SITE_URL . '/'],
      ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => SITE_URL . '/blog/'],
      ['@type' => 'ListItem', 'position' => 3, 'name' => $b['title'], 'item' => $url],
    ]],
  ],
];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero">
    <div class="wrap article-head">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><a href="/blog/">Blog</a></nav>
      <h1 class="h1" data-fade style="max-width:22ch"><?= e($b['title']) ?></h1>
      <p class="article-meta" data-fade><time datetime="<?= e(substr($b['published_at'], 0, 10)) ?>"><?= e(fecha($b['published_at'])) ?></time> · Atica Publicidad</p>
    </div>
  </section>
  <div class="bg-white">
    <?php if ($b['cover']): ?><figure class="article-cover"><img src="<?= e(img_url($b['cover'])) ?>" alt="" width="1100" height="620"></figure><?php endif; ?>
    <article class="section article-body">
      <div class="prose"><?php if ($b['excerpt']): ?><p><strong><?= e($b['excerpt']) ?></strong></p><?php endif; ?><?= render_body($b['body']) ?></div>
    </article>
  </div>
  <?php if ($more): ?>
  <section class="section bg-cream page-end-cream">
    <div class="wrap">
      <header class="section-head split"><h2 class="h2">Sigue leyendo</h2><div><a class="pill-btn" href="/blog/">Ver el blog <span>→</span></a></div></header>
      <div class="post-grid">
        <?php foreach ($more as $m): ?>
        <a class="post-card" href="/blog/<?= e($m['slug']) ?>/" data-card>
          <span class="post-img"><?php if ($m['cover']): ?><img src="<?= e(img_url($m['cover'])) ?>" alt="" loading="lazy" width="600" height="400"><?php endif; ?></span>
          <time datetime="<?= e(substr($m['published_at'], 0, 10)) ?>"><?= e(fecha($m['published_at'])) ?></time>
          <h3 class="h4"><?= e($m['title']) ?></h3>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
