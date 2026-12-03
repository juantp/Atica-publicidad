<?php
require __DIR__ . '/inc/config.php';
$slug = (string)($_GET['slug'] ?? '');
// Direcciones antiguas de la web en WordPress
$alias = ['https-aquariocelebraciones-com' => 'aquario-celebraciones', 'plataforma-contigo-siempre' => 'contigo-siempre', 'rutero' => 'ruta-de-la-tapa', 'gastrobar' => 'gastrobar-6-sentidos'];
if (isset($alias[$slug])) { header('Location: /proyectos/' . $alias[$slug] . '/', true, 301); exit; }
$p = get_project($slug);
if (!$p) { http_response_code(404); require __DIR__ . '/404.php'; exit; }

// Anterior / siguiente
$all = get_projects();
$idx = array_search($p['id'], array_column($all, 'id'));
$prev = $all[$idx - 1] ?? end($all);
$next = $all[$idx + 1] ?? $all[0];
$catNames = implode(', ', array_column($p['categories'], 'name'));

$page = [
  'title' => $p['meta_title'] ?: (mb_strlen($p['title']) > 45 ? $p['title'] . ' · Atica' : $p['title'] . ' · ' . (explode(', ', $catNames)[0] ?: 'Proyecto') . ' | Atica'),
  'description' => meta_cut($p['meta_description'] ?: (plain_text($p['summary']) ?: 'Proyecto de ' . $catNames . ' realizado por Atica Publicidad.')),
  'path' => '/proyectos/' . $p['slug'] . '/',
  'image' => $p['cover'] ? img_url($p['cover']) : null,
  'schema' => [
    ['@context' => 'https://schema.org', '@type' => 'CreativeWork', 'name' => $p['title'], 'description' => plain_text($p['summary']),
     'image' => $p['cover'] ? SITE_URL . img_url($p['cover']) : null, 'creator' => ['@id' => SITE_URL . '/#empresa'], 'url' => SITE_URL . '/proyectos/' . $p['slug'] . '/'],
    ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => SITE_URL . '/'],
      ['@type' => 'ListItem', 'position' => 2, 'name' => 'Proyectos', 'item' => SITE_URL . '/proyectos/'],
      ['@type' => 'ListItem', 'position' => 3, 'name' => $p['title'], 'item' => SITE_URL . '/proyectos/' . $p['slug'] . '/'],
    ]],
  ],
];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><a href="/proyectos/">Proyectos</a><span aria-hidden="true">/</span><span><?= e($p['title']) ?></span></nav>
      <h1 class="h1" data-fade><?= e($p['title']) ?></h1>
      <?php if ($p['summary']): ?><p class="lead" data-fade><?= inline_html($p['summary']) ?></p><?php endif; ?>
    </div>
  </section>

  <section class="section bg-white">
    <div class="wrap">
      <?php if ($p['cover']): ?><figure class="project-cover" data-fade><img src="<?= e(img_url($p['cover'])) ?>" alt="<?= e($p['title']) ?>"></figure><?php endif; ?>
      <div class="project-layout">
        <div>
          <div class="prose" data-fade><?= render_body($p['body'] ?: $p['summary']) ?></div>
          <?php if ($p['images']): ?>
          <div class="project-gallery">
            <?php foreach ($p['images'] as $img): ?><figure data-card><img src="<?= e(img_url($img)) ?>" alt="<?= e($p['title']) ?>" loading="lazy"></figure><?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
        <dl class="project-facts" data-fade>
          <?php if ($p['client']): ?><div><dt>Cliente</dt><dd><?= e($p['client']) ?></dd></div><?php endif; ?>
          <?php if ($catNames): ?><div><dt>Servicios</dt><dd><?= e($catNames) ?></dd></div><?php endif; ?>
          <?php if ($url = normalize_url($p['url'])): ?><div><dt>Web</dt><dd><a class="link-arrow" href="<?= e($url) ?>" target="_blank" rel="noopener">Visitar la web ↗</a></dd></div><?php endif; ?>
          <div><a class="pill-btn" href="/contacto/">Quiero algo así <span>→</span></a></div>
        </dl>
      </div>
      <?php if (count($all) > 1): ?>
      <nav class="project-nav" aria-label="Más proyectos">
        <a href="/proyectos/<?= e($prev['slug']) ?>/"><small>← Anterior</small><strong><?= e($prev['title']) ?></strong></a>
        <a href="/proyectos/<?= e($next['slug']) ?>/"><small>Siguiente →</small><strong><?= e($next['title']) ?></strong></a>
      </nav>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
