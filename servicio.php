<?php
require __DIR__ . '/inc/config.php';
$slug = (string)($_GET['s'] ?? '');
$all = require __DIR__ . '/inc/services-content.php';
$svc = null; $idx = 0;
foreach ($SERVICES as $i => $s) if ($s['slug'] === $slug) { $svc = $s; $idx = $i; }
if (!$svc || !isset($all[$slug])) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$c = $all[$slug];

// Trabajos relacionados (por categoría)
$related = array_values(array_filter(get_projects(), fn($p) => in_array($c['cat'], array_column($p['categories'], 'slug'), true)));
$related = array_slice($related, 0, 4);
$others = array_values(array_filter($SERVICES, fn($s) => $s['slug'] !== $slug));

$path = '/servicios/' . $slug . '/';
$page = array_merge(page_meta($path), [
  'image' => $svc['img'] ? img_url($svc['img']) : null,
  'body_class' => 'page-service',
  'schema' => [
    ['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $svc['name'], 'serviceType' => $svc['name'],
     'description' => $c['seo_desc'], 'url' => SITE_URL . $path, 'provider' => ['@id' => SITE_URL . '/#empresa'],
     'areaServed' => [['@type' => 'Country', 'name' => 'España'], ['@type' => 'AdministrativeArea', 'name' => 'Región de Murcia'], ['@type' => 'AdministrativeArea', 'name' => 'Provincia de Alicante']],
     'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => $svc['name'], 'itemListElement' => array_map(fn($it) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $it[0], 'description' => $it[1]]], $c['includes'])]],
    ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $c['faqs'])],
    breadcrumb_schema([['Inicio', '/'], ['Servicios', '/servicios/'], [$svc['name'], $path]]),
  ],
]);
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
$num = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
?>
<main id="main">
  <section class="page-hero svc-hero">
    <div class="wrap svc-hero-grid">
      <div>
        <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><a href="/servicios/">Servicios</a><span aria-hidden="true">/</span><span><?= e($svc['name']) ?></span></nav>
        <p class="kicker" data-fade><?= e($svc['name']) ?></p>
        <h1 class="h1" data-fade><?= e($c['h1']) ?></h1>
        <p class="lead" data-fade><?= e($c['lead']) ?></p>
        <div class="hero-actions" data-fade>
          <a class="pill-btn pill-light" href="/contacto/?servicio=<?= rawurlencode($svc['name']) ?>" data-magnetic>Pide presupuesto <span>→</span></a>
          <a class="link-arrow light" href="https://wa.me/<?= WHATSAPP ?>?text=<?= rawurlencode('Hola, quiero información sobre ' . $svc['name']) ?>" target="_blank" rel="noopener">Pregúntanos por WhatsApp</a>
        </div>
      </div>
      <span class="svc-num" aria-hidden="true" data-svc-num><?= $num ?></span>
    </div>
  </section>

  <?php if ($svc['img']): ?>
  <div class="svc-band full" aria-hidden="true"><div class="svc-band-img" data-parallax><img src="<?= e(img_url($svc['img'])) ?>" alt="" width="1600" height="900"></div></div>
  <?php endif; ?>

  <section class="section bg-white">
    <div class="wrap svc-intro">
      <h2 class="h2" data-reveal>Cómo te<br>ayudamos</h2>
      <div class="prose big" data-fade><?= md($c['intro']) ?></div>
    </div>
  </section>

  <section class="section bg-cream">
    <div class="wrap">
      <header class="section-head split">
        <div><p class="kicker">Qué incluye</p><h2 class="h2" data-reveal>Todo lo que<br>necesitas, <span class="accent">resuelto.</span></h2></div>
        <p class="section-lead" data-fade>Adaptamos cada proyecto a tu empresa: elige lo que necesitas ahora y amplía cuando quieras.</p>
      </header>
      <ol class="bento" data-bento>
        <?php foreach ($c['includes'] as $i => [$t, $d]): ?>
        <li class="bento-item b<?= $i + 1 ?>">
          <span class="bento-n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <div><h3 class="h4"><?= e($t) ?></h3><p><?= e($d) ?></p></div>
          <?php if ($i === 0): ?><span class="bento-mark" aria-hidden="true">✦</span><?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <section class="section bg-dark">
    <div class="wrap">
      <header class="section-head"><p class="kicker">Cómo trabajamos</p><h2 class="h2" data-reveal>Paso a paso,<br>contigo.</h2></header>
      <ol class="steps-line" data-steps>
        <li><span class="dot"></span><b>01</b><h3 class="h4">Hablamos</h3><p>Nos cuentas qué necesitas, por teléfono, WhatsApp o en una reunión.</p></li>
        <li><span class="dot"></span><b>02</b><h3 class="h4">Propuesta</h3><p>En 24-48 h tienes un presupuesto cerrado, con plazos claros.</p></li>
        <li><span class="dot"></span><b>03</b><h3 class="h4">Creamos</h3><p>Diseñamos y desarrollamos contigo, enseñándote cada avance.</p></li>
        <li><span class="dot"></span><b>04</b><h3 class="h4">Lanzamos</h3><p>Publicamos, te formamos y seguimos a tu lado.</p></li>
      </ol>
    </div>
  </section>

  <?php if ($related): ?>
  <section class="section bg-white">
    <div class="wrap">
      <header class="section-head split">
        <div><p class="kicker">Proyectos</p><h2 class="h2" data-reveal>Trabajos<br>relacionados</h2></div>
        <div data-fade><a class="pill-btn" href="/proyectos/#<?= e($c['cat']) ?>" data-magnetic>Ver más proyectos <span>→</span></a></div>
      </header>
      <div class="work-grid">
        <?php foreach ($related as $p): ?>
        <a class="work-card" href="/proyectos/<?= e($p['slug']) ?>/" data-card>
          <span class="work-img"><?php if ($p['cover']): ?><img src="<?= e(img_url($p['cover'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy" width="600" height="800"><?php endif; ?></span>
          <span class="work-meta"><strong><?= e($p['title']) ?></strong><span><?= inline_html($p['summary']) ?></span></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="section bg-dark faq-sec">
    <div class="wrap faq-grid">
      <div class="faq-side">
        <p class="kicker">Preguntas frecuentes</p>
        <h2 class="h2" data-reveal>Lo que nos<br>suelen <span class="accent">preguntar</span></h2>
        <p class="section-lead" data-fade>¿Tienes otra duda? Pregúntanos sin compromiso y te respondemos el mismo día.</p>
        <a class="pill-btn pill-light" href="https://wa.me/<?= WHATSAPP ?>?text=<?= rawurlencode('Hola, tengo una duda sobre ' . $svc['name']) ?>" target="_blank" rel="noopener" data-fade>Pregúntanos <span>→</span></a>
      </div>
      <div class="faq-cards" data-faq>
        <?php foreach ($c['faqs'] as $i => [$q, $a]): ?>
        <details class="faq-card" <?= $i === 0 ? 'open' : '' ?>>
          <summary><span class="fq-n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span><span class="fq-q"><?= e($q) ?></span><span class="fq-ico" aria-hidden="true"></span></summary>
          <div class="fq-a"><p><?= e($a) ?></p></div>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section bg-white others">
    <div class="wrap">
      <p class="kicker">Otros servicios</p>
      <p class="zone-line"><?= e($svc['name']) ?> en <?php
        $own = []; foreach (zones() as $zs => $zz) if (in_array($svc['slug'], $zz['services'] ?? [], true)) $own[$zz['name']] = $zs; // página propia de este servicio en esa ciudad
        $zl = []; foreach (city_zones() as $zs => $zz) $zl[] = '<a href="/' . ($own[$zz['name']] ?? $zs) . '/">' . e($zz['name']) . '</a>'; echo implode(' · ', $zl); ?></p>
      <ul class="others-list">
        <?php foreach ($others as $o): ?><li><a href="/servicios/<?= e($o['slug']) ?>/"><span class="roll" data-text="<?= e($o['name']) ?>"><span><?= e($o['name']) ?></span></span><i aria-hidden="true">↗</i></a></li><?php endforeach; ?>
      </ul>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
