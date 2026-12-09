<?php
require __DIR__ . '/inc/config.php';
$clients = get_clients();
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

  <section class="section bg-white">
    <div class="wrap about-intro">
      <div class="about-text" data-fade>
        <p class="big-p">Nos gusta escuchar, hacer preguntas y entender qué necesita realmente cada proyecto antes de empezar. Después unimos estrategia, creatividad y tecnología para convertirlo en algo concreto.</p>
        <p>Somos una agencia de publicidad, diseño y tecnología con sede en Torre Pacheco (Murcia). Desde 2002 ayudamos a empresas, comercios, profesionales e instituciones a comunicar mejor, vender más y trabajar de forma más eficiente.</p>
        <p>Diseñamos marcas, webs y campañas, producimos todo tipo de material impreso y desarrollamos software a medida e inteligencia artificial. Todo con un mismo equipo y una única persona de contacto.</p>
      </div>
      <div class="collage" aria-hidden="true">
        <figure class="c1" data-parallax="-12"><img src="/assets/img/quienes_atica.webp" alt="" loading="lazy" width="800" height="550"></figure>
        <figure class="c2" data-parallax="14"><img src="/assets/img/atica_disenio.webp" alt="" loading="lazy" width="800" height="600"></figure>
        <figure class="c3" data-parallax="-6"><img src="/assets/img/disenio_editorial_atica.webp" alt="" loading="lazy" width="800" height="530"></figure>
      </div>
    </div>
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
        <p class="section-lead" data-fade>Trabajamos con empresas que valoran la cercanía y las cosas bien hechas. Estos son nuestros compromisos.</p>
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
