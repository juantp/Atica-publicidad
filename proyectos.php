<?php
require __DIR__ . '/inc/config.php';
$projects = get_projects();
$cats = array_filter(get_categories(), fn($c) => $c['total'] > 0);

$page = [
  'title' => 'Proyectos de diseño web, branding y software | Atica Publicidad',
  'description' => 'Webs, tiendas online, aplicaciones a medida, identidad corporativa y campañas que hemos hecho para empresas y ayuntamientos. Descubre nuestros trabajos.',
  'path' => '/proyectos/',
  'schema' => [[
    '@context' => 'https://schema.org', '@type' => 'BreadcrumbList',
    'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => SITE_URL . '/'],
      ['@type' => 'ListItem', 'position' => 2, 'name' => 'Proyectos', 'item' => SITE_URL . '/proyectos/'],
    ],
  ]],
];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><span>Proyectos</span></nav>
      <h1 class="h1" data-fade><span class="accent">Ideas claras.</span> Resultados reales.</h1>
      <p class="lead" data-fade>Una selección de webs, tiendas online, aplicaciones, marcas y campañas que hemos creado para nuestros clientes.</p>
    </div>
  </section>

  <section class="section bg-white">
    <div class="wrap">
      <div class="filter-bar" data-filter-bar role="toolbar" aria-label="Filtrar por categoría">
        <button type="button" class="on" data-filter="*">Todos <small><?= count($projects) ?></small></button>
        <?php foreach ($cats as $c): ?><button type="button" data-filter="<?= e($c['slug']) ?>"><?= e($c['name']) ?> <small><?= $c['total'] ?></small></button><?php endforeach; ?>
      </div>
      <div class="work-grid">
        <?php foreach ($projects as $p): ?>
        <a class="work-card" href="/proyectos/<?= e($p['slug']) ?>/" data-cats="<?= e(implode(' ', array_column($p['categories'], 'slug'))) ?>" data-card>
          <span class="work-img">
            <?php if ($p['cover']): ?><img src="<?= e(img_url($p['cover'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy" width="600" height="800"><?php endif; ?>
            <span class="work-letter" aria-hidden="true"><?= e(mb_strtolower(mb_substr($p['title'], 0, 1))) ?></span>
          </span>
          <span class="work-meta">
            <strong><?= e($p['title']) ?></strong>
            <span><?= e($p['summary']) ?></span>
            <em><?= e(implode(' · ', array_column($p['categories'], 'name'))) ?></em>
          </span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
