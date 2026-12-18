<?php
require __DIR__ . '/inc/config.php';
$zones = require __DIR__ . '/inc/zones-content.php';
$slug = (string)($_GET['z'] ?? '');
if (!isset($zones[$slug])) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$z = $zones[$slug];
$path = '/' . $slug . '/';
$topic = $z['topic'] ?? '';                       // páginas de servicio + ciudad («Software a medida en Murcia»)
$crumb = $topic ? $topic . ' en ' . $z['name'] : $z['name'];

// Trabajos de la zona: los indicados y los que mencionen la zona en su texto
$all = get_projects();
$bySlug = array_column($all, null, 'slug');
$list = [];
foreach ($z['projects'] as $ps) if (isset($bySlug[$ps])) $list[$ps] = $bySlug[$ps];
foreach ($all as $p) {
    if (count($list) >= 8) break;
    $txt = mb_strtolower($p['title'] . ' ' . strip_tags($p['summary']) . ' ' . strip_tags($p['body']));
    foreach ($z['match'] as $m) if (str_contains($txt, $m)) { $list[$p['slug']] = $p; break; }
}
$list = array_slice(array_values($list), 0, 8);

$page = array_merge(page_meta($path), [
  'body_class' => 'page-zone',
  'schema' => [
    ['@context' => 'https://schema.org', '@type' => 'Service', 'name' => ($topic ?: 'Diseño web, publicidad y marketing') . ' en ' . $z['name'],
     'serviceType' => $topic ?: 'Agencia de publicidad y diseño web', 'url' => SITE_URL . $path, 'provider' => ['@id' => SITE_URL . '/#empresa'],
     'areaServed' => array_merge([['@type' => 'City', 'name' => $z['name']]], array_map(fn($n) => ['@type' => 'City', 'name' => $n], $z['nearby']), [['@type' => 'AdministrativeArea', 'name' => $z['region']]])],
    ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $z['faqs'])],
    breadcrumb_schema([['Inicio', '/'], ['Servicios', '/servicios/'], [$crumb, $path]]),
  ],
]);
$mapQ = rawurlencode(ADDRESS_STREET . ', ' . ADDRESS_ZIP . ' ' . ADDRESS_CITY . ', ' . ADDRESS_REGION);
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero zone-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><a href="/servicios/">Servicios</a><span aria-hidden="true">/</span><span><?= e($crumb) ?></span></nav>
      <p class="kicker" data-fade><?= e($z['region']) ?></p>
      <h1 class="h1" data-fade><?= e($z['h1']) ?></h1>
      <p class="lead" data-fade><?= e($z['lead']) ?></p>
      <div class="hero-actions" data-fade>
        <a class="pill-btn pill-light" href="/contacto/" data-magnetic>Pide presupuesto <span>→</span></a>
        <a class="link-arrow light" href="https://wa.me/<?= WHATSAPP ?>?text=<?= rawurlencode('Hola, soy de ' . $z['name'] . ' y quiero información') ?>" target="_blank" rel="noopener">Escríbenos por WhatsApp</a>
      </div>
      <span class="zone-word" aria-hidden="true"><?= e($z['name']) ?></span>
    </div>
  </section>

  <section class="section bg-white">
    <div class="wrap svc-intro">
      <h2 class="h2" data-reveal>Tu agencia<br>cerca de <span class="accent"><?= e($z['name']) ?></span></h2>
      <div class="prose big" data-fade><?= md($z['intro']) ?></div>
    </div>
  </section>

  <section class="section bg-cream">
    <div class="wrap">
      <header class="section-head split">
        <div><p class="kicker">Lo que más nos piden</p><h2 class="h2" data-reveal>Qué hacemos para<br>empresas de <?= e($z['name']) ?></h2></div>
        <p class="section-lead" data-fade>Y todo lo demás que necesites: diseño, web, software, IA, marketing, imprenta y hosting, con un solo equipo.</p>
      </header>
      <ol class="zone-focus">
        <?php foreach ($z['focus'] as $i => [$t, $d]): ?>
        <li data-card><span><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span><h3 class="h4"><?= e($t) ?></h3><p><?= e($d) ?></p></li>
        <?php endforeach; ?>
      </ol>
      <ul class="zone-services" data-fade>
        <?php foreach ($SERVICES as $s): ?><li><a href="/servicios/<?= e($s['slug']) ?>/"><?= e($s['name']) ?> <i aria-hidden="true">↗</i></a></li><?php endforeach; ?>
      </ul>
    </div>
  </section>

  <?php if ($list): ?>
  <section class="section bg-dark">
    <div class="wrap">
      <header class="section-head split">
        <div><p class="kicker">Proyectos</p><h2 class="h2" data-reveal><?php if ($topic): ?>Proyectos de<br><?= e(mb_strtolower($topic)) ?><?php else: ?>Trabajos en<br><?= e($z['name']) ?> y alrededores<?php endif; ?></h2></div>
        <div data-fade><a class="pill-btn pill-light" href="/proyectos/" data-magnetic>Ver todos los proyectos <span>→</span></a></div>
      </header>
      <div class="work-grid">
        <?php foreach ($list as $p): ?>
        <a class="work-card" href="/proyectos/<?= e($p['slug']) ?>/" data-card>
          <span class="work-img"><?php if ($p['cover']): ?><img src="<?= e(img_url($p['cover'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy" width="600" height="800"><?php endif; ?></span>
          <span class="work-meta"><strong><?= e($p['title']) ?></strong><span><?= inline_html($p['summary']) ?></span></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="section bg-white">
    <div class="wrap zone-area">
      <div>
        <p class="kicker">Zona de trabajo</p>
        <h2 class="h2" data-reveal>Dónde<br>trabajamos</h2>
        <p class="section-lead" data-fade><?= e($z['access']) ?></p>
        <ul class="chips" data-fade><li><b><?= e($z['name']) ?></b></li><?php foreach ($z['nearby'] as $n): ?><li><?= e($n) ?></li><?php endforeach; ?></ul>
        <a class="pill-btn" href="https://www.google.com/maps/dir/?api=1&destination=<?= $mapQ ?>" target="_blank" rel="noopener" data-fade>Cómo llegar al estudio <span>→</span></a>
      </div>
      <div class="faq-cards light" data-faq>
        <?php foreach ($z['faqs'] as $i => [$q, $a]): ?>
        <details class="faq-card" <?= $i === 0 ? 'open' : '' ?>>
          <summary><span class="fq-n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span><span class="fq-q"><?= e($q) ?></span><span class="fq-ico" aria-hidden="true"></span></summary>
          <div class="fq-a"><p><?= e($a) ?></p></div>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section bg-cream others">
    <div class="wrap">
      <p class="kicker"><?= $topic ? 'Más en ' . e($z['name']) : 'También trabajamos en' ?></p>
      <ul class="others-list">
        <?php foreach ($z['neighbors'] as $nb): if (!isset($zones[$nb])) continue; $nz = $zones[$nb]; $nl = !$topic ? $nz['name'] : (isset($nz['topic']) ? $nz['topic'] . ' en ' . $nz['name'] : $nz['h1']); ?><li><a href="/<?= e($nb) ?>/"><span class="roll" data-text="<?= e($nl) ?>"><span><?= e($nl) ?></span></span><i aria-hidden="true">↗</i></a></li><?php endforeach; ?>
      </ul>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
