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
      <p class="eyebrow" data-fade>Agencia de publicidad y diseño</p>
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
      <p class="kicker">Nos importas tú</p>
      <p class="manifesto-text" data-split>Llevamos más de 20 años ayudando a empresas a vender más. Diseñamos marcas, webs y campañas, programamos el software que tu negocio necesita y <strong>ponemos la inteligencia artificial a trabajar para ti</strong>, sin que tengas que saber de tecnología.</p>
      <ol class="statements">
        <li class="statement">
          <span class="st-n">01</span>
          <h2 class="st-title">Un solo equipo.</h2>
          <p>Diseño, web, software, marketing e imprenta. Una sola persona de contacto que entiende tu negocio de principio a fin.</p>
        </li>
        <li class="statement">
          <span class="st-n">02</span>
          <h2 class="st-title">Hecho a medida.</h2>
          <p>Sin plantillas. Programamos webs y aplicaciones pensadas para ti, y las adaptamos cuando tu empresa crece.</p>
        </li>
        <li class="statement">
          <span class="st-n">03</span>
          <h2 class="st-title">Cerca de ti.</h2>
          <p>Reuniones en persona en Murcia y Alicante, y online con clientes de toda España. Siempre la misma cara al otro lado.</p>
        </li>
      </ol>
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
        <p class="section-lead" data-fade>Todo lo que tu empresa necesita para comunicar, vender y trabajar mejor, bajo un mismo techo.</p>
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

  <!-- SOFTWARE A MEDIDA -->
  <section class="software section bg-dark">
    <div class="wrap">
      <header class="section-head split">
        <div>
          <p class="kicker">Software a medida</p>
          <h2 class="h2" data-reveal>Si tu negocio<br>lo necesita,<br><span class="accent">lo programamos.</span></h2>
        </div>
        <div data-fade>
          <p class="section-lead">Dejamos atrás las hojas de cálculo, las libretas y los programas que no encajan. Diseñamos y desarrollamos la herramienta exacta que tu empresa necesita, sea del sector que sea.</p>
          <a class="pill-btn pill-light" href="/servicios/software-a-medida/" data-magnetic>Cuéntanos tu idea <span>→</span></a>
        </div>
      </header>
    </div>
    <div class="tag-rows" aria-label="Ejemplos de aplicaciones a medida">
      <ul class="tag-row" data-tag-row="-1"><?php for ($i = 0; $i < 2; $i++): ?><li>Reservas y citas online</li><li>Gestión de clientes (CRM)</li><li>Presupuestos y facturación</li><li>Pedidos y stock</li><li>Alquiler de vehículos</li><li>Gestión inmobiliaria</li><li>Control de horarios</li><?php endfor; ?></ul>
      <ul class="tag-row" data-tag-row="1"><?php for ($i = 0; $i < 2; $i++): ?><li>Hostelería y restauración</li><li>Intranets para empleados</li><li>Áreas privadas de clientes</li><li>Paneles de datos e informes</li><li>Conexión con tus programas</li><li>Gestión de proyectos</li><li>Lo que se te ocurra</li><?php endfor; ?></ul>
    </div>
    <div class="wrap soft-split">
      <div class="mock" aria-hidden="true" data-mock>
        <div class="mock-win">
          <div class="mock-bar"><i></i><i></i><i></i><span>app.tuempresa.com</span></div>
          <div class="mock-body">
            <div class="mock-side"><b></b><span class="on"></span><span></span><span></span><span></span><span></span></div>
            <div class="mock-main">
              <div class="mock-kpis">
                <div><small>Reservas hoy</small><strong>24</strong></div>
                <div><small>Facturado</small><strong>3.480 €</strong></div>
                <div><small>Clientes</small><strong>1.206</strong></div>
              </div>
              <div class="mock-chart"><?php foreach ([38, 52, 44, 66, 58, 74, 62, 88, 70, 92, 80, 96] as $h): ?><span style="--h:<?= $h ?>%"></span><?php endforeach; ?></div>
              <ul class="mock-list">
                <li><i></i><span>María G.</span><span>Sáb · 21:00</span><em>Confirmada</em></li>
                <li><i></i><span>Talleres López</span><span>Presupuesto</span><em class="w">Pendiente</em></li>
                <li><i></i><span>Hotel Mar Menor</span><span>Factura 0231</span><em>Pagada</em></li>
              </ul>
            </div>
          </div>
        </div>
        <div class="mock-float f1"><span class="dot"></span>Nueva reserva · Sáb 21:00</div>
        <div class="mock-float f2"><span class="ok">✓</span>Factura enviada al cliente</div>
      </div>
      <ol class="soft-points">
        <li><h3 class="h4">Desde cualquier dispositivo</h3><p>Ordenador, tablet o móvil. Sin instalar nada: entras desde el navegador, estés donde estés.</p></li>
        <li><h3 class="h4">Tus datos, seguros</h3><p>Copias de seguridad diarias, accesos por usuario y cumplimiento de la protección de datos.</p></li>
        <li><h3 class="h4">Conectado con todo</h3><p>Con tu web, tu tienda online, tu correo, WhatsApp o tu programa de facturación.</p></li>
        <li><h3 class="h4">Crece contigo</h3><p>Empezamos por lo imprescindible y añadimos funciones cuando tu negocio las necesita.</p></li>
      </ol>
    </div>
  </section>

  <!-- INTELIGENCIA ARTIFICIAL -->
  <section class="ai section bg-cream">
    <div class="wrap">
      <header class="section-head split">
        <div>
          <p class="kicker">Inteligencia artificial</p>
          <h2 class="h2" data-reveal>Pon la IA<br>a <span class="accent">trabajar</span> para ti.</h2>
        </div>
        <p class="section-lead" data-fade>Sin tecnicismos y sin que tengas que aprender nada nuevo: nosotros lo configuramos, tú ves los resultados.</p>
      </header>
      <div class="ai-split">
        <div class="chat" aria-hidden="true" data-chat>
          <div class="chat-head"><span class="chat-av">A</span><div><b>Asistente de tu empresa</b><small><i></i>En línea · responde al instante</small></div></div>
          <div class="chat-body">
            <p class="msg user">Hola, ¿tenéis mesa para 4 este sábado por la noche?</p>
            <p class="msg bot">¡Hola! Sí, el sábado tengo mesa para 4 a las 21:00 o a las 22:30. ¿Cuál prefieres?</p>
            <p class="msg user">A las 21:00, perfecto 🙌</p>
            <p class="msg bot">¡Reservado! Te acabo de enviar la confirmación por WhatsApp. ¡Os esperamos!</p>
            <p class="typing"><i></i><i></i><i></i></p>
          </div>
          <div class="chat-input"><span>Escribe un mensaje…</span><b>→</b></div>
        </div>
        <ol class="ai-list">
          <li>
            <a href="/servicios/chatbot-ia/">
              <span class="ai-n">01</span>
              <div><h3 class="h3">Chatbot con IA</h3><p>Atiende a tus clientes 24 horas en tu web y WhatsApp, resuelve dudas, toma reservas y te pasa los contactos interesados.</p></div>
              <span class="ai-arrow" aria-hidden="true">↗</span>
            </a>
          </li>
          <li>
            <a href="/servicios/automatizacion-ia/">
              <span class="ai-n">02</span>
              <div><h3 class="h3">Automatizaciones</h3><p>Presupuestos que se envían solos, facturas que se registran y correos que se responden. Menos horas en tareas repetitivas.</p></div>
              <span class="ai-arrow" aria-hidden="true">↗</span>
            </a>
          </li>
          <li>
            <a href="/servicios/apps-moviles/">
              <span class="ai-n">03</span>
              <div><h3 class="h3">Apps móviles</h3><p>Tu propia app para iPhone y Android. Nos ocupamos del diseño, el desarrollo y la publicación en las tiendas.</p></div>
              <span class="ai-arrow" aria-hidden="true">↗</span>
            </a>
          </li>
        </ol>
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
        <p class="kicker">Clientes</p>
        <h2 class="h2" data-reveal>Empresas que<br>confían en nosotros</h2>
      </header>
      <ul class="logo-grid">
        <?php foreach ($clients as $c): ?>
        <li><?php if ($c['url']): ?><a href="<?= e($c['url']) ?>" target="_blank" rel="noopener nofollow"><?php endif; ?>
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
          <p class="kicker">Blog</p>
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

  <!-- KIT DIGITAL -->
  <section class="kit section bg-white">
    <div class="wrap">
      <div class="kit-card" data-fade>
        <div class="kit-badge" aria-hidden="true">
          <svg viewBox="0 0 120 120"><defs><path id="kitRing" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs><text><textPath href="#kitRing" textLength="289" lengthAdjust="spacing">AGENTE DIGITALIZADOR • KIT DIGITAL • </textPath></text></svg>
          <span>✓</span>
        </div>
        <div class="kit-body">
          <p class="kicker">Ayudas para tu empresa</p>
          <h2 class="h2">Somos <span class="accent">Agente Digitalizador</span> oficial</h2>
          <p class="kit-text">Estamos adheridos al programa <strong>Kit Digital</strong>, financiado por los fondos Next Generation EU. Te informamos de las ayudas a las que puede acogerse tu empresa o tu negocio como autónomo y nos encargamos de toda la tramitación.</p>
          <div class="kit-actions">
            <a class="pill-btn" href="/kit-digital/" data-magnetic>¿Puedo pedir la ayuda? <span>→</span></a>
            <a class="link-arrow" href="/contacto/">Pregúntanos sin compromiso</a>
          </div>
        </div>
      </div>
      <img class="kit-logos" src="/assets/img/logo-digitalizadores-1536x178-1.png" alt="Financiado por la Unión Europea, NextGenerationEU, Gobierno de España, Plan de Recuperación y Kit Digital" loading="lazy" width="1536" height="178">
    </div>
  </section>

</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
