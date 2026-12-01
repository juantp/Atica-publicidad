<?php
require __DIR__ . '/inc/config.php';
$page = array_merge(page_meta('/servicios/'), [
  'body_class' => 'page-services',
  'schema' => [
    breadcrumb_schema([['Inicio', '/'], ['Servicios', '/servicios/']]),
    ['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Servicios de Atica Publicidad',
     'itemListElement' => array_map(fn($s, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $s['name'], 'url' => SITE_URL . '/servicios/' . $s['slug'] . '/'], $SERVICES, array_keys($SERVICES))],
  ],
]);
$steps = ['Escuchamos', 'Analizamos', 'Planificamos', 'Diseñamos', 'Desarrollamos', 'Probamos', 'Lanzamos'];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero words-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><span>Servicios</span></nav>
      <h1 class="svc-h1" data-fade>Servicios de diseño web, software a medida, inteligencia artificial y marketing</h1>
      <div class="giant-words" aria-hidden="true" data-giant>
        <span>Pensar.</span><span class="r">Crear.</span><span class="o">Medir.</span><span class="r accent">Mejorar.</span>
      </div>
      <div class="words-foot">
        <p class="lead" data-fade>Cada empresa necesita una combinación distinta. Por eso unimos estrategia, diseño y tecnología para construir la respuesta adecuada: desde una marca o una web hasta el software o la inteligencia artificial que hacen crecer tu negocio.</p>
        <a class="pill-btn pill-light" href="/contacto/" data-fade data-magnetic>Cuéntanos qué necesitas <span>→</span></a>
      </div>
    </div>
  </section>

  <section class="section bg-white">
    <div class="wrap">
      <ol class="svc-big">
        <?php foreach ($SERVICES as $i => $s): ?>
        <li>
          <a href="/servicios/<?= e($s['slug']) ?>/">
            <div class="svc-big-text">
              <h2 class="h3"><?= e($s['name']) ?></h2>
              <p><?= e($s['short']) ?></p>
              <span class="link-arrow">Ver servicio →</span>
            </div>
            <span class="svc-big-num" aria-hidden="true"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          </a>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <section class="section bg-dark process">
    <div class="wrap process-grid">
      <div>
        <p class="kicker">Nuestro método</p>
        <h2 class="h2 statement-xl" data-reveal>No tienes que saber qué servicio necesitas antes de hablar con nosotros.</h2>
        <p class="section-lead" data-fade>Cuéntanos qué está ocurriendo y qué quieres conseguir. Nosotros te ayudamos a ordenar las prioridades y a definir si necesitas un proyecto concreto, varios servicios trabajando juntos o un acompañamiento continuado.</p>
      </div>
      <div class="orbit" aria-label="Proceso de trabajo" data-orbit>
        <div class="orbit-ring"></div>
        <div class="orbit-center"><b>Tu</b><span>empresa</span></div>
        <ol class="orbit-steps">
          <?php foreach ($steps as $i => $st): ?>
          <li style="--i:<?= $i ?>;--n:<?= count($steps) ?>"><span><b><?= $i + 1 ?></b><?= e($st) ?></span></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
