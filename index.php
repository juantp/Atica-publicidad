<?php
require __DIR__ . '/inc/config.php';

$featured = get_projects(true, 8);
$clients  = get_clients();
$posts    = get_posts(3);

$page = [
  'title' => 'Agencia de Publicidad, Diseño Web e IA | Atica Publicidad',
  'description' => 'Agencia de publicidad y diseño: webs, tiendas online, software a medida, chatbots e inteligencia artificial, marketing y SEO. Más de 20 años ayudando a empresas de toda España. Pide presupuesto.',
  'path' => '/',
  'body_class' => 'home',
  'preload_poster' => true,
];

$circleOuter = 'DISEÑO WEB • CHATBOT IA • APPS • AUTOMATIZACIÓN IA • ';
$circleInner = 'MARKETING • BRANDING • SOFTWARE A MEDIDA • SEO • ';

require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">

  <!-- HERO -->
  <section class="hero" data-hero>
    <div class="hero-media">
      <video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="/assets/img/hero-poster.webp" aria-hidden="true">
        <source src="/assets/video/hero.mp4" type="video/mp4">
      </video>
      <div class="hero-shade"></div>
    </div>

    <div class="hero-circle" aria-hidden="true">
      <svg class="ring ring-outer" viewBox="0 0 335 335">
        <defs><path id="ringOuter" d="M167.5,167.5 m-134,0 a134,134 0 1,1 268,0 a134,134 0 1,1 -268,0"/></defs>
        <text><textPath href="#ringOuter" textLength="840" lengthAdjust="spacing"><?= e($circleOuter) ?></textPath></text>
      </svg>
      <svg class="ring ring-inner" viewBox="0 0 335 335">
        <defs><path id="ringInner" d="M167.5,167.5 m-101,0 a101,101 0 1,1 202,0 a101,101 0 1,1 -202,0"/></defs>
        <text><textPath href="#ringInner" textLength="633" lengthAdjust="spacing"><?= e($circleInner) ?></textPath></text>
      </svg>
    </div>

    <div class="hero-content">
      <p class="eyebrow" data-fade>_Agencia de publicidad y diseño</p>
      <h1 class="hero-title">
        <span class="line"><span data-line>Publicidad,</span></span>
        <span class="line"><span data-line>diseño web</span></span>
        <span class="line"><span data-line>e <span class="accent">inteligencia artificial</span></span></span>
      </h1>
      <p class="hero-lead" data-fade>Hacemos que tu empresa se vea, se encuentre en Google y consiga clientes. Más de 20 años creando marcas, webs y software para empresas de toda España.</p>
    </div>

    <div class="scroll-hint" aria-hidden="true"><span></span>Scroll</div>
  </section>

  <!-- CINTA DE SERVICIOS -->
  <div class="marquee" aria-hidden="true">
    <div class="marquee-track" data-marquee>
      <?php for ($i = 0; $i < 3; $i++): ?>
      <span>Diseño web</span><i>✦</i><span class="outline">Chatbot IA</span><i>✦</i><span>Software a medida</span><i>✦</i><span class="outline">Automatización</span><i>✦</i><span>Branding</span><i>✦</i><span class="outline">Marketing</span><i>✦</i>
      <?php endfor; ?>
    </div>
  </div>

  <!-- INTRO + DIFERENCIAS -->
  <section class="intro section bg-cream">
    <div class="wrap">
      <p class="kicker">_Nos importas tú</p>
      <p class="manifesto-text" data-split>Llevamos más de 20 años ayudando a empresas a vender más. Diseñamos marcas, webs y campañas, programamos el software que tu negocio necesita y <strong>ponemos la inteligencia artificial a trabajar para ti</strong>, sin que tengas que saber de tecnología.</p>
      <div class="pillars">
        <article data-fade>
          <span class="pillar-n">01</span>
          <h2 class="h4">Todo en un mismo equipo</h2>
          <p>Diseño, web, software, marketing e imprenta. Un solo interlocutor que entiende tu negocio de principio a fin.</p>
        </article>
        <article data-fade>
          <span class="pillar-n">02</span>
          <h2 class="h4">Tecnología propia</h2>
          <p>No dependemos de plantillas: programamos webs y aplicaciones a medida, y las adaptamos cuando tu empresa crece.</p>
        </article>
        <article data-fade>
          <span class="pillar-n">03</span>
          <h2 class="h4">Cerca, estés donde estés</h2>
          <p>Reuniones en persona en Murcia y Alicante, y online con clientes de toda España. Siempre con la misma persona al otro lado.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- SERVICIOS -->
  <section class="services section bg-white" id="servicios">
    <div class="wrap">
      <header class="section-head split">
        <div>
          <p class="kicker">_Qué hacemos</p>
          <h2 class="h2" data-reveal>Diseñamos.<br>Desarrollamos.<br><span class="accent">Automatizamos.</span></h2>
        </div>
        <p class="section-lead" data-fade>Todo lo que tu empresa necesita para comunicar, vender y trabajar mejor, bajo un mismo techo.</p>
      </header>
      <ol class="service-list" data-service-list>
        <?php foreach ($SERVICES as $i => $s): ?>
        <li class="service-row" data-img="/assets/img/<?= $s['img'] ?>">
          <a href="/servicios/<?= $s['slug'] ?>/">
            <span class="service-num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <span class="service-name"><?= e($s['name']) ?></span>
            <span class="service-desc"><?= e($s['short']) ?></span>
            <span class="service-arrow" aria-hidden="true">↗</span>
          </a>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
    <div class="service-hover" aria-hidden="true" data-service-hover><img src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt=""></div>
  </section>

  <!-- SOFTWARE A MEDIDA -->
  <section class="software section bg-dark">
    <div class="wrap">
      <header class="section-head split">
        <div>
          <p class="kicker">_Software a medida</p>
          <h2 class="h2" data-reveal>Si tu negocio<br>lo necesita,<br><span class="accent">lo programamos.</span></h2>
        </div>
        <div data-fade>
          <p class="section-lead">Creamos aplicaciones web a medida para cualquier sector: herramientas que se usan desde el ordenador, la tablet o el móvil, sin instalar nada, y que hacen exactamente lo que tu empresa necesita.</p>
          <a class="pill-btn pill-light" href="/servicios/software-a-medida/" data-magnetic>Cuéntanos tu idea <span>→</span></a>
        </div>
      </header>
      <ul class="tags" data-fade>
        <li>Reservas y citas online</li><li>Gestión de clientes (CRM)</li><li>Presupuestos y facturación</li><li>Pedidos y stock</li>
        <li>Alquiler de vehículos</li><li>Gestión inmobiliaria</li><li>Hostelería y restauración</li><li>Intranets y portales de empleados</li>
        <li>Áreas privadas de clientes</li><li>Paneles de datos e informes</li><li>Conexión con tus programas</li><li>Lo que se te ocurra</li>
      </ul>
      <div class="cases">
        <article class="case" data-card><span class="case-tag">Reservas</span><h3 class="h4">Villa Salada</h3><p>Gestión de clientes, reservas de clases en el club hípico y reservas del restaurante.</p></article>
        <article class="case" data-card><span class="case-tag">Alquiler</span><h3 class="h4">Mobility Mar Menor</h3><p>Flota, reservas online, contratos y disponibilidad de vehículos en un solo panel.</p></article>
        <article class="case" data-card><span class="case-tag">Inmobiliaria</span><h3 class="h4">Inmopolt</h3><p>Inmuebles, propietarios e inquilinos gestionados y publicados en la web al instante.</p></article>
      </div>
    </div>
  </section>

  <!-- INTELIGENCIA ARTIFICIAL -->
  <section class="ai section bg-cream">
    <div class="wrap">
      <header class="section-head split">
        <div>
          <p class="kicker">_Inteligencia artificial</p>
          <h2 class="h2" data-reveal>Pon la IA<br>a <span class="accent">trabajar</span> para ti.</h2>
        </div>
        <p class="section-lead" data-fade>Sin tecnicismos y sin que tengas que aprender nada nuevo: nosotros lo configuramos, tú ves los resultados.</p>
      </header>
      <div class="ai-cols">
        <a class="ai-card" href="/servicios/chatbot-ia/" data-card>
          <span class="ai-n">01</span>
          <h3 class="h3">Chatbot con IA</h3>
          <p>Atiende a tus clientes 24 horas en tu web y WhatsApp, resuelve dudas, toma reservas y te pasa los contactos interesados.</p>
          <span class="ai-more">Quiero un chatbot <i>→</i></span>
        </a>
        <a class="ai-card" href="/servicios/automatizacion-ia/" data-card>
          <span class="ai-n">02</span>
          <h3 class="h3">Automatizaciones</h3>
          <p>Presupuestos que se envían solos, facturas que se registran y correos que se responden. Menos horas perdidas en tareas repetitivas.</p>
          <span class="ai-more">Quiero automatizar <i>→</i></span>
        </a>
        <a class="ai-card" href="/servicios/apps-moviles/" data-card>
          <span class="ai-n">03</span>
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
          <p class="kicker">_Casos de éxito</p>
          <h2 class="h2" data-reveal><span class="accent">Ideas claras.</span><br>Resultados reales.</h2>
        </div>
        <div data-fade>
          <p class="section-lead">Webs, marcas, campañas y aplicaciones para empresas que querían crecer. Cada proyecto, una solución a medida.</p>
          <a class="pill-btn pill-light" href="/proyectos/" data-magnetic>Ver todos los proyectos <span>→</span></a>
        </div>
      </header>
      <div class="work-grid">
        <?php foreach ($featured as $p): ?>
        <a class="work-card" href="/proyectos/<?= e($p['slug']) ?>/" data-card>
          <span class="work-img">
            <img src="<?= e(img_url($p['cover'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy" width="600" height="800">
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
  <?php endif; ?>

  <!-- CLIENTES -->
  <?php if ($clients): ?>
  <section class="clients section bg-white">
    <div class="wrap">
      <header class="section-head center">
        <p class="kicker">_Clientes</p>
        <h2 class="h2" data-reveal>Empresas que<br>confían en nosotros</h2>
      </header>
      <ul class="logo-grid">
        <?php foreach ($clients as $c): ?>
        <li data-card><?php if ($c['url']): ?><a href="<?= e($c['url']) ?>" target="_blank" rel="noopener nofollow"><?php endif; ?>
          <img src="<?= e(img_url($c['logo'])) ?>" alt="<?= e($c['name']) ?>" loading="lazy">
        <?php if ($c['url']): ?></a><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
  <?php endif; ?>

  <!-- BLOG -->
  <?php if ($posts): ?>
  <section class="blog-home section bg-cream">
    <div class="wrap">
      <header class="section-head split">
        <div>
          <p class="kicker">_Blog</p>
          <h2 class="h2" data-reveal>Ideas para<br>hacer crecer tu negocio</h2>
        </div>
        <div data-fade><a class="pill-btn" href="/blog/" data-magnetic>Ver el blog <span>→</span></a></div>
      </header>
      <div class="post-grid">
        <?php foreach ($posts as $b): ?>
        <a class="post-card" href="/blog/<?= e($b['slug']) ?>/" data-card>
          <span class="post-img"><?php if ($b['cover']): ?><img src="<?= e(img_url($b['cover'])) ?>" alt="" loading="lazy" width="600" height="400"><?php endif; ?></span>
          <time datetime="<?= e(substr($b['published_at'], 0, 10)) ?>"><?= e(fecha($b['published_at'])) ?></time>
          <h3 class="h4"><?= e($b['title']) ?></h3>
          <p><?= e($b['excerpt']) ?></p>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- KIT DIGITAL (discreto) -->
  <section class="kit bg-white">
    <div class="wrap kit-inner" data-fade>
      <div>
        <p class="kicker">_Agentes digitalizadores</p>
        <p class="kit-text">Somos <strong>Agente Digitalizador</strong> del programa <strong>Kit Digital</strong>. Te informamos de las ayudas disponibles para digitalizar tu empresa.</p>
        <a class="link-arrow" href="/kit-digital/">Más información →</a>
      </div>
      <img class="kit-logos" src="/assets/img/logo-digitalizadores-1536x178-1.png" alt="Financiado por la Unión Europea, NextGenerationEU, Gobierno de España, Plan de Recuperación y Kit Digital" loading="lazy" width="1536" height="178">
    </div>
  </section>

</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
