<?php
require __DIR__ . '/inc/config.php';

$featured = get_projects(true, 4);
$clients  = get_clients();
$posts    = get_posts(3);

$page = [
  ...page_meta('/'),
  'body_class' => 'home',
  'preload_poster' => true,
  'schema' => [['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Atica Publicidad', 'url' => SITE_URL . '/', 'inLanguage' => 'es-ES', 'publisher' => ['@id' => SITE_URL . '/#empresa']]],
];


require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">

  <!-- HERO -->
  <section class="hero" data-hero>
    <div class="hero-media">
      <video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="/assets/img/hero-atica.webp" aria-hidden="true">
        <source src="/assets/video/hero-atica-movil.mp4" type="video/mp4" media="(max-width: 700px)">
        <source src="/assets/video/hero-atica.mp4" type="video/mp4">
      </video>
      <div class="hero-shade"></div>
    </div>

    <div class="hero-content">
      <h1 class="hero-title">
        <span class="eyebrow" data-fade>Agencia de publicidad y diseño en Murcia y Alicante</span>
        <span class="line"><span data-line>Publicidad,</span></span>
        <span class="line"><span data-line>diseño web</span></span>
        <span class="line"><span data-line>e <span class="accent">inteligencia artificial</span></span></span>
      </h1>
      <p class="hero-lead" data-fade>Hacemos que tu empresa se vea, se encuentre en Google y consiga clientes. Más de 20 años creando marcas, webs y software para empresas de toda España.</p>
      <div class="hero-actions" data-fade><a class="pill-btn pill-light" href="/contacto/">Pide tu propuesta <span>→</span></a></div>
    </div>

    <div class="scroll-hint" aria-hidden="true"><span></span>Scroll</div>
  </section>

  <!-- INTRO + DIFERENCIAS -->
  <section class="intro section bg-dark glow">
    <div class="wrap">
      <p class="kicker">Quiénes somos</p>
      <p class="manifesto-text" data-split>Llevamos más de 20 años ayudando a empresas a vender más. Diseñamos marcas, webs y campañas, programamos el software que tu negocio necesita y <strong>ponemos la inteligencia artificial a trabajar para ti</strong>, sin que tengas que saber de tecnología.</p>
    </div>
  </section>

  <!-- SERVICIOS -->
  <section class="services section bg-white" id="servicios">
    <div class="wrap">
      <header class="section-head split">
        <div>
          <p class="kicker">Qué hacemos</p>
          <h2 class="h2" data-reveal>Diseñamos.<br>Desarrollamos.<br><span class="accent">Automatizamos.</span></h2>
        </div>
        <p class="section-lead" data-fade>Todo lo que tu empresa necesita para comunicar, vender y trabajar mejor, bajo un mismo techo: del <a href="/diseno-web-murcia/">diseño web en Murcia</a> al software a medida.</p>
      </header>
      <ol class="service-list">
        <?php foreach ($SERVICES as $i => $s): ?>
        <li class="service-row">
          <a href="/servicios/<?= $s['slug'] ?>/">
            <span class="service-num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <span class="service-name"><span class="roll" data-text="<?= e($s['name']) ?>"><span><?= e($s['name']) ?></span></span></span>
            <span class="service-desc"><?= e($s['short']) ?></span>
            <span class="service-arrow" aria-hidden="true">↗</span>
          </a>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- SOFTWARE E INTELIGENCIA ARTIFICIAL -->
  <section class="ai section bg-red">
    <div class="wrap">
      <header class="section-head split">
        <div>
          <p class="kicker">Software e inteligencia artificial</p>
          <h2 class="h2" data-reveal>Si tu negocio<br>lo necesita,<br><span class="accent">lo programamos.</span></h2>
        </div>
        <p class="section-lead" data-fade>Herramientas hechas a la medida de tu empresa y la IA trabajando para ti. Sin tecnicismos: nosotros lo configuramos, tú ves los resultados.</p>
      </header>
      <div class="ai-cols four">
        <a class="ai-card" href="/servicios/software-a-medida/">
          <h3 class="h3">Software a medida</h3>
          <p>Reservas, clientes, pedidos, alquileres o facturación. La herramienta exacta para tu negocio, desde cualquier dispositivo.</p>
          <span class="ai-more">Cuéntanos tu idea <i>→</i></span>
        </a>
        <a class="ai-card" href="/servicios/chatbot-ia/">
          <h3 class="h3">Chatbot con IA</h3>
          <p>Atiende a tus clientes 24 horas en tu web y WhatsApp, resuelve dudas, toma reservas y te pasa los contactos interesados.</p>
          <span class="ai-more">Quiero un chatbot <i>→</i></span>
        </a>
        <a class="ai-card" href="/servicios/automatizacion-ia/">
          <h3 class="h3">Automatizaciones</h3>
          <p>Presupuestos que se envían solos, facturas que se registran y correos que se responden. Menos horas en tareas repetitivas.</p>
          <span class="ai-more">Quiero automatizar <i>→</i></span>
        </a>
        <a class="ai-card" href="/servicios/apps-moviles/">
          <h3 class="h3">Apps móviles</h3>
          <p>Tu propia app para iPhone y Android. Nos ocupamos del diseño, el desarrollo y la publicación en las tiendas.</p>
          <span class="ai-more">Quiero mi app <i>→</i></span>
        </a>
      </div>
    </div>
  </section>

  <!-- TRABAJOS DESTACADOS -->
  <?php if ($featured): ?>
  <section class="work section bg-dark">
    <div class="wrap">
      <header class="section-head split">
        <div>
          <p class="kicker">Proyectos</p>
          <h2 class="h2" data-reveal>Algunos trabajos<br><span class="accent">recientes.</span></h2>
        </div>
        <div data-fade>
          <p class="section-lead">Webs, marcas, campañas y aplicaciones para empresas con las que trabajamos día a día.</p>
          <a class="pill-btn pill-light" href="/proyectos/" data-magnetic>Ver todos los proyectos <span>→</span></a>
        </div>
      </header>
      <div class="work-grid">
        <?php foreach ($featured as $p): ?>
        <a class="work-card" href="/proyectos/<?= e($p['slug']) ?>/" data-card>
          <span class="work-img">
            <img src="<?= e(img_url($p['cover'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy" width="600" height="800">
          </span>
          <span class="work-meta">
            <strong><?= e($p['title']) ?></strong>
            <span><?= inline_html($p['summary']) ?></span>
            <em><?= e(implode(' · ', array_column($p['categories'], 'name'))) ?></em>
          </span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- CLIENTES -->
  <?php if ($clients): ?>
  <section class="clients section bg-logos">
    <div class="wrap">
      <header class="section-head center">
        <p class="kicker">Clientes</p>
        <h2 class="h2" data-reveal>Empresas que<br>confían en nosotros</h2>
      </header>
    </div>
    <div class="logo-marquee">
      <?php
      // Una o dos filas de logos que pasan solas (la segunda en sentido contrario)
      $rows = count($clients) >= 12 ? [array_slice($clients, 0, intdiv(count($clients) + 1, 2)), array_slice($clients, intdiv(count($clients) + 1, 2))] : [$clients];
      foreach ($rows as $r => $row):
        $half = $row; while (count($half) < 10) $half = array_merge($half, $row);
      ?>
      <div class="logo-line<?= $r ? ' rev' : '' ?>">
        <ul class="logo-track" style="--n: <?= count($half) ?>">
          <?php foreach (array_merge($half, $half) as $k => $c): ?>
          <li<?= $k >= count($row) ? ' aria-hidden="true"' : '' ?>><?php if ($c['url']): ?><a href="<?= e($c['url']) ?>" target="_blank" rel="noopener nofollow"<?= $k >= count($row) ? ' tabindex="-1"' : '' ?>><?php endif; ?>
            <img src="<?= e(img_url($c['logo'])) ?>" alt="<?= $k >= count($row) ? '' : e($c['name']) ?>" loading="lazy">
          <?php if ($c['url']): ?></a><?php endif; ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- BLOG -->
  <?php if ($posts): ?>
  <section class="blog-home section bg-cream">
    <div class="wrap">
      <header class="section-head split">
        <div>
          <p class="kicker">Blog</p>
          <h2 class="h2" data-reveal>Ideas para<br>hacer crecer tu negocio</h2>
        </div>
        <div data-fade><a class="pill-btn" href="/blog/" data-magnetic>Ver el blog <span>→</span></a></div>
      </header>
      <div class="post-grid">
        <?php foreach ($posts as $b): ?>
        <a class="post-card" href="/blog/<?= e($b['slug']) ?>/" data-card>
          <span class="post-img"><?php if ($b['cover']): ?><img src="<?= e(img_url($b['cover'])) ?>" alt="<?= e($b['title']) ?>" loading="lazy" width="600" height="400"><?php endif; ?></span>
          <time datetime="<?= e(substr($b['published_at'], 0, 10)) ?>"><?= e(fecha($b['published_at'])) ?></time>
          <h3 class="h4"><?= e($b['title']) ?></h3>
          <p><?= e($b['excerpt']) ?></p>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- KIT DIGITAL -->
  <section class="kit section bg-white">
    <div class="wrap">
      <div class="kit-card" data-fade>
        <div class="kit-body">
          <p class="kicker">Ayudas para tu empresa</p>
          <h2 class="h2">Somos <span class="accent">Agente Digitalizador</span> oficial</h2>
          <p class="kit-text">Adheridos al programa <strong>Kit Digital</strong>, financiado por los fondos Next Generation EU. Te decimos qué ayudas puedes pedir y nos encargamos de toda la tramitación.</p>
          <div class="kit-actions">
            <a class="pill-btn pill-light" href="/kit-digital/" data-magnetic>¿Puedo pedir la ayuda? <span>→</span></a>
            <a class="link-arrow" href="/contacto/">Pregúntanos sin compromiso</a>
          </div>
        </div>
      </div>
      <img class="kit-logos" src="/assets/img/logo-digitalizadores-1536x178-1.png" alt="Financiado por la Unión Europea, NextGenerationEU, Gobierno de España, Plan de Recuperación y Kit Digital" loading="lazy" width="1536" height="178">
    </div>
  </section>

</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
