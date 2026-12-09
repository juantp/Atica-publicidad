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
// Servicios agrupados en tres familias
$families = [
  ['Diseño e imprenta', 'Tu marca bien hecha y en todos los soportes: del logotipo al catálogo, el rótulo o el stand de feria.', 'assets/img/disenio_editorial_atica.webp', ['diseno-grafico', 'imprenta-rotulacion']],
  ['Web y marketing', 'Webs y tiendas online rápidas, que aparecen en Google y consiguen clientes. Y del alojamiento nos encargamos nosotros.', 'assets/img/hero-atica.webp', ['diseno-web', 'marketing-digital', 'hosting-dominios']],
  ['Software a medida', 'Programas, apps y automatizaciones hechos para tu forma de trabajar. Si se puede programar, lo hacemos aquí.', 'assets/img/servicios-software.webp', ['software-a-medida', 'apps-moviles', 'chatbot-ia', 'automatizacion-ia']],
];
$bySlug = array_column($SERVICES, null, 'slug');
$steps = ['Escuchamos', 'Analizamos', 'Planificamos', 'Diseñamos', 'Desarrollamos', 'Probamos', 'Lanzamos'];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero words-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><span>Servicios</span></nav>
      <h1 class="svc-h1" data-fade>Servicios de diseño gráfico, diseño web, marketing, software a medida e imprenta</h1>
      <div class="giant-words" aria-hidden="true" data-giant>
        <span>Diseñamos.</span><span class="r o">Programamos.</span><span class="accent">Imprimimos.</span>
      </div>
      <div class="words-foot">
        <p class="lead" data-fade>Cada empresa necesita una combinación distinta. Diseño, web, software e imprenta bajo un mismo techo y con una sola persona de contacto.</p>
        <a class="pill-btn pill-light" href="/contacto/" data-fade data-magnetic>Cuéntanos qué necesitas <span>→</span></a>
      </div>
    </div>
  </section>

  <section class="section bg-dark stack-sec">
    <div class="wrap stack">
      <?php foreach ($families as $i => [$fname, $fdesc, $fimg, $slugs]): ?>
      <article class="stack-card c<?= $i + 1 ?>" data-stack>
        <div class="stack-body">
          <span class="stack-n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?> / <?= str_pad((string)count($families), 2, '0', STR_PAD_LEFT) ?></span>
          <h2 class="stack-title"><?= e($fname) ?></h2>
          <p class="stack-lead"><?= e($fdesc) ?></p>
          <ul class="stack-svcs">
            <?php foreach ($slugs as $sl): $sv = $bySlug[$sl]; ?>
            <li><a href="/servicios/<?= e($sl) ?>/" title="<?= e($sv['short']) ?>"><?= e($sv['name']) ?> <i aria-hidden="true">↗</i></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <figure class="stack-img"><img src="/<?= $fimg ?>" alt="" loading="<?= $i ? 'lazy' : 'eager' ?>" width="800" height="600"></figure>
      </article>
      <?php endforeach; ?>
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
