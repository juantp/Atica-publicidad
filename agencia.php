<?php
require __DIR__ . '/inc/config.php';
$clients = get_clients();
// Trabajos para la tira de la agencia (distintos de los que salen en portada y servicios)
$stripSlugs = ['medsea-invest', 'contigo-siempre', 'feria-de-berlin-fruits-logistica', 'inseguros', 'guia-de-turismo', 'construcciones-y-reformas-sergio-penalver', 'ejusal-instalaciones-electricas', 'clinica-dental-msb'];
$works = array_values(array_filter(get_projects(), fn($p) => in_array($p['slug'], $stripSlugs, true) && $p['cover']));
$page = array_merge(page_meta('/agencia/'), [
  'body_class' => 'page-about',
  'schema' => [
    breadcrumb_schema([['Inicio', '/'], ['Agencia', '/agencia/']]),
    ['@context' => 'https://schema.org', '@type' => 'AboutPage', 'name' => 'Sobre Atica Publicidad', 'url' => SITE_URL . '/agencia/', 'about' => ['@id' => SITE_URL . '/#empresa']],
  ],
]);
$values = [
  ['Escuchar primero', 'Antes de proponer nada, entendemos tu negocio, tus clientes y lo que quieres conseguir. Las mejores ideas salen de ahí.'],
  ['Hablar claro', 'Sin tecnicismos ni letra pequeña. Presupuestos cerrados, plazos realistas y explicaciones que se entienden.'],
  ['Hacerlo bien', 'Cuidamos cada detalle del diseño, del código y de la impresión, porque tu imagen está en juego.'],
  ['Seguir a tu lado', 'No desaparecemos al entregar. Mantenemos, mejoramos y te acompañamos mientras tu empresa crece.'],
];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero about-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><span>Agencia</span></nav>
      <h1 class="about-title" data-giant>
        <span class="sm">Si se puede diseñar o programar,</span>
        <span>lo hacemos</span>
        <span class="xl accent">aquí.</span>
      </h1>
    </div>
  </section>

  <section class="section bg-red about-works">
    <div class="wrap">
      <p class="kicker">Cómo trabajamos</p>
      <p class="about-statement" data-fade>Escuchamos primero. Después lo <span class="accent">diseñamos</span>, lo <span class="accent">programamos</span> o lo <span class="accent">imprimimos</span>.</p>
      <p class="about-facts" data-fade>Torre Pacheco (Murcia) · Un solo equipo · Una persona de contacto</p>
    </div>
    <?php if ($works): ?>
    <div class="works-strip">
      <div class="works-track" data-strip>
        <?php foreach ($works as $w): ?>
        <a class="ws-card" href="/proyectos/<?= e($w['slug']) ?>/"><img src="<?= e(img_url($w['cover'])) ?>" alt="<?= e($w['title']) ?>" loading="lazy" width="480" height="360"><span><?= e($w['title']) ?></span></a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </section>

  <section class="section bg-dark since">
    <div class="wrap since-grid">
      <div class="since-year" aria-hidden="true"><small>Desde</small><b data-year>2002</b></div>
      <div>
        <p class="kicker">Nuestra historia</p>
        <h2 class="h2" data-reveal>Más de 20 años<br>creciendo con<br><span class="accent">nuestros clientes.</span></h2>
        <p class="section-lead" data-fade>Empezamos diseñando e imprimiendo para los negocios de nuestra zona. Con los años llegaron las webs, las tiendas online, el marketing digital y el software a medida. Hoy sumamos la inteligencia artificial, siempre con la misma idea: que la tecnología trabaje para tu empresa, y no al revés.</p>
      </div>
    </div>
  </section>

  <section class="section bg-cream">
    <div class="wrap">
      <header class="section-head split">
        <div><p class="kicker">Cómo somos</p><h2 class="h2" data-reveal>Más que una agencia,<br>tu <span class="accent">equipo.</span></h2></div>
        <p class="section-lead" data-fade>Trabajamos con empresas que quieren hablar con quien hace el trabajo. Estos son nuestros compromisos.</p>
      </header>
      <ol class="values">
        <?php foreach ($values as $i => [$t, $d]): ?>
        <li tabindex="0"><span class="v-n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span><h3 class="v-title"><?= e($t) ?></h3><p><?= e($d) ?></p></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <?php if ($clients): ?>
  <section class="section bg-white">
    <div class="wrap"><header class="section-head center"><p class="kicker">Clientes</p><h2 class="h2" data-reveal>Han confiado<br>en nosotros</h2></header></div>
    <div class="logo-rows" aria-label="Logotipos de clientes">
      <?php foreach (array_chunk($clients, (int)ceil(count($clients) / 2)) as $r => $chunk): ?>
      <ul class="logo-row" data-tag-row="<?= $r ? 1 : -1 ?>"><?php for ($k = 0; $k < 2; $k++): foreach ($chunk as $c): ?><li><img src="<?= e(img_url($c['logo'])) ?>" alt="<?= $k ? '' : e($c['name']) ?>" loading="lazy"></li><?php endforeach; endfor; ?></ul>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
