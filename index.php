<?php
require __DIR__ . '/inc/config.php';

$faqs = [
  ['¿Cuánto cuesta una página web en Murcia?', 'Depende de lo que necesites: una web corporativa sencilla no tiene el mismo precio que una tienda online o una aplicación de reservas. Te damos un presupuesto cerrado y sin compromiso en 24-48 horas, y si tu empresa puede acogerse a ayudas, te lo indicamos.'],
  ['¿Trabajáis solo en Murcia y Alicante?', 'Estamos en Torre Pacheco y trabajamos a diario con empresas de toda la Región de Murcia y la provincia de Alicante, pero también hacemos proyectos para clientes de toda España mediante reuniones online.'],
  ['¿Necesito saber de tecnología para tener un chatbot o automatizaciones con IA?', 'No. Nosotros lo configuramos, lo conectamos con tu web, WhatsApp o correo y te enseñamos a usarlo. Tú solo ves los resultados: más contactos atendidos y menos tareas repetitivas.'],
  ['¿Podéis hacer una aplicación a medida para gestionar mi negocio?', 'Sí. Desarrollamos aplicaciones web para reservas, alquiler de vehículos, gestión de inmuebles, hostelería y otros sectores. Se usan desde el navegador, el móvil o la tablet, sin instalar nada.'],
  ['¿Cuánto se tarda en tener la web lista?', 'Una web corporativa suele estar lista en 3-5 semanas. Tiendas online y aplicaciones a medida dependen del alcance; te damos un calendario desde el primer día.'],
];

$page = [
  'title' => 'Agencia de Publicidad y Diseño Web en Murcia y Alicante | Atica',
  'description' => 'Agencia de publicidad en Murcia y Alicante: diseño web, tiendas online, aplicaciones de gestión, chatbots e inteligencia artificial, marketing y SEO. Más de 20 años ayudando a empresas a vender más. Pide presupuesto.',
  'path' => '/',
  'body_class' => 'home',
  'preload_poster' => true,
  'schema' => [[
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($f) => [
      '@type' => 'Question', 'name' => $f[0],
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
    ], $faqs),
  ]],
];

$circleOuter = 'DISEÑO WEB • CHATBOT IA • APPS • AUTOMATIZACIÓN IA • ';
$circleInner = 'MARKETING • BRANDING • SOFTWARE A MEDIDA • SEO • ';

$projects = [
  ['Santa Rosalía Resort', 'Branding y diseño gráfico', 'topproject.webp'],
  ['Inmopolt', 'Aplicación de gestión inmobiliaria', 'desarrollo_plataformas.webp'],
  ['Feria del Comercio', 'Campaña y producción gráfica', 'atica_disenio.webp'],
  ['Medsea Invest', 'Diseño web corporativo', 'disenio_web2.webp'],
  ['Stand Fruit Logistica', 'Diseño y producción de stand', 'disenio_editorial_atica.webp'],
  ['Guía Turística', 'Diseño editorial', 'quienes_atica.webp'],
];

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

    <div class="hero-content">
      <p class="eyebrow" data-fade>Agencia de publicidad · Murcia · Alicante · España</p>
      <h1 class="hero-title">
        <span class="line"><span data-line>Publicidad,</span></span>
        <span class="line"><span data-line>diseño web</span></span>
        <span class="line"><span data-line class="accent">e IA</span></span>
        <span class="sr-only"> para empresas en Murcia y Alicante</span>
      </h1>
      <p class="hero-lead" data-fade>Hacemos que tu empresa se vea, se encuentre en Google y consiga clientes. Más de 20 años creando marcas, webs y, ahora, herramientas con inteligencia artificial para negocios de Murcia y Alicante.</p>
      <div class="hero-ctas" data-fade>
        <a class="btn" href="#contacto" data-magnetic>Quiero más clientes</a>
        <a class="btn btn-ghost" href="https://wa.me/<?= WHATSAPP ?>" target="_blank" rel="noopener">WhatsApp directo</a>
      </div>
    </div>

    <!-- Círculo giratorio de servicios (2 anillos, como referencia Nómadas) -->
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

    <div class="scroll-hint" aria-hidden="true"><span></span>Scroll</div>
  </section>

  <!-- MARQUEE -->
  <div class="marquee" aria-hidden="true">
    <div class="marquee-track" data-marquee>
      <?php for ($i = 0; $i < 2; $i++): ?>
      <span>Diseño web</span><i>✦</i><span class="outline">Chatbot IA</span><i>✦</i><span>Apps</span><i>✦</i><span class="outline">Automatización</span><i>✦</i><span>Branding</span><i>✦</i><span class="outline">Marketing</span><i>✦</i>
      <?php endfor; ?>
    </div>
  </div>

  <!-- MANIFIESTO -->
  <section class="manifesto section">
    <p class="kicker">Nos importas tú</p>
    <p class="manifesto-text" data-split>Llevamos más de 20 años ayudando a empresas de Murcia y Alicante a vender más. Diseñamos marcas, webs y campañas. <strong>Y ahora ponemos la inteligencia artificial a trabajar para tu negocio</strong>, sin que tengas que saber de tecnología.</p>
    <div class="stats">
      <div class="stat" data-fade><span class="stat-num"><span data-count="20">0</span>+</span><span class="stat-label">años de experiencia</span></div>
      <div class="stat" data-fade><span class="stat-num"><span data-count="10">0</span></span><span class="stat-label">servicios bajo un mismo techo</span></div>
      <div class="stat" data-fade><span class="stat-num">24h</span><span class="stat-label">para tu presupuesto sin compromiso</span></div>
    </div>
  </section>

  <!-- SERVICIOS (estilo lista grande) -->
  <section class="services section" id="servicios">
    <header class="section-head">
      <p class="kicker">¿Qué podemos hacer por ti?</p>
      <h2 class="big-title" data-reveal>Diseñamos.<br>Desarrollamos.<br><span class="accent">Automatizamos.</span></h2>
    </header>
    <ol class="service-list" data-service-list>
      <?php foreach ($SERVICES as $i => $s): ?>
      <li class="service-row" data-img="/assets/img/<?= $s['img'] ?>">
        <a href="/servicios/<?= $s['slug'] ?>/">
          <span class="service-num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="service-name"><?= e($s['name']) ?><?php if ($s['new']): ?> <em class="tag">Nuevo</em><?php endif; ?></span>
          <span class="service-desc"><?= e($s['short']) ?></span>
          <span class="service-arrow" aria-hidden="true">→</span>
        </a>
      </li>
      <?php endforeach; ?>
    </ol>
    <div class="service-hover" aria-hidden="true" data-service-hover><img src="" alt=""></div>
  </section>

  <!-- APLICACIONES DE GESTIÓN -->
  <section class="apps section">
    <header class="section-head split">
      <div>
        <p class="kicker">Software a medida</p>
        <h2 class="big-title" data-reveal>Tu negocio,<br>en una <span class="accent">app</span></h2>
      </div>
      <p class="section-lead" data-fade>Dejamos atrás las hojas de cálculo y las libretas. Creamos aplicaciones web para gestionar reservas, alquileres, inmuebles o tu restaurante, que se usan desde el móvil, la tablet o el ordenador. Ya funcionan en empresas reales de la Región de Murcia.</p>
    </header>
    <div class="app-grid">
      <article class="app-card" data-card>
        <span class="app-num">01</span>
        <h3>Hostelería</h3>
        <p>Comandas, reservas de mesa, carta digital y control de caja en tiempo real.</p>
      </article>
      <article class="app-card" data-card>
        <span class="app-num">02</span>
        <h3>Rent a car</h3>
        <p>Flota, reservas online, contratos y disponibilidad en un solo panel. Como el que usa Mobility Mar Menor.</p>
      </article>
      <article class="app-card" data-card>
        <span class="app-num">03</span>
        <h3>Reservas de actividades</h3>
        <p>Calendario, plazas, pagos y avisos automáticos. Como las rutas a caballo de Villa Salada.</p>
      </article>
      <article class="app-card" data-card>
        <span class="app-num">04</span>
        <h3>Inmobiliarias</h3>
        <p>Gestión de inmuebles, propietarios e inquilinos, publicada en tu web al instante. Como Inmopolt.</p>
      </article>
    </div>
    <a class="btn" href="/servicios/aplicaciones-gestion/" data-magnetic>Ver aplicaciones de gestión</a>
  </section>

  <!-- IA -->
  <section class="ai section">
    <div class="ai-inner">
      <p class="kicker">Inteligencia artificial para pymes</p>
      <h2 class="big-title" data-reveal>Pon la IA<br>a <span class="accent">trabajar</span><br>para ti</h2>
      <div class="ai-cols">
        <div data-fade>
          <h3>Chatbot con IA</h3>
          <p>Responde a tus clientes 24 horas en tu web y en WhatsApp, resuelve dudas, toma reservas y te pasa los contactos interesados. Habla como tu empresa, porque lo entrenamos con tu información.</p>
          <a class="link-arrow" href="/servicios/chatbot-ia/">Quiero un chatbot →</a>
        </div>
        <div data-fade>
          <h3>Automatizaciones</h3>
          <p>Presupuestos que se envían solos, facturas que se registran, correos que se responden y datos que se pasan de un programa a otro. Menos horas perdidas, sin que tengas que programar nada.</p>
          <a class="link-arrow" href="/servicios/automatizacion-ia/">Quiero automatizar →</a>
        </div>
        <div data-fade>
          <h3>Apps sin complicaciones</h3>
          <p>Tu propia app para iPhone y Android. Nosotros nos ocupamos del diseño, el desarrollo y la publicación en las tiendas; tú solo la usas.</p>
          <a class="link-arrow" href="/servicios/apps-moviles/">Quiero mi app →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- PROYECTOS (scroll horizontal) -->
  <section class="work" data-work>
    <div class="work-pin">
      <header class="work-head">
        <p class="kicker">Proyectos</p>
        <h2 class="big-title">Trabajo<br><span class="outline">real</span></h2>
        <a class="link-arrow" href="/proyectos/">Ver todos →</a>
      </header>
      <div class="work-track" data-work-track>
        <?php foreach ($projects as $p): ?>
        <a class="work-card" href="/proyectos/">
          <span class="work-img"><img src="/assets/img/<?= $p[2] ?>" alt="<?= e($p[0]) ?>" loading="lazy" width="800" height="600"></span>
          <span class="work-meta"><strong><?= e($p[0]) ?></strong><span><?= e($p[1]) ?></span></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CLIENTES -->
  <section class="clients section">
    <p class="kicker center">Empresas que confían en nosotros</p>
    <div class="logo-marquee">
      <div class="logo-track" data-logos>
        <?php for ($i = 0; $i < 2; $i++): foreach ($CLIENTS as $c): ?>
        <img src="/assets/img/clientes/<?= $c[1] ?>" alt="<?= $i ? '' : e($c[0]) ?>" loading="lazy" width="300" height="171">
        <?php endforeach; endfor; ?>
      </div>
    </div>
  </section>

  <!-- KIT DIGITAL -->
  <section class="kit section">
    <div class="kit-inner" data-fade>
      <div>
        <p class="kicker">Agentes digitalizadores</p>
        <h2 class="big-title">Kit <span class="accent">Digital</span></h2>
      </div>
      <div>
        <p>Somos Agente Digitalizador adherido al programa Kit Digital, financiado por los fondos Next Generation EU. Te ayudamos a solicitar las ayudas para digitalizar tu pyme o tu negocio como autónomo y nos encargamos de todo el proceso.</p>
        <a class="btn btn-ghost" href="/kit-digital/">Comprobar si puedo pedirlo</a>
      </div>
    </div>
    <img class="kit-logos" src="/assets/img/logo-digitalizadores-1536x178-1.png" alt="Financiado por la Unión Europea, NextGenerationEU, Gobierno de España, Plan de Recuperación y Kit Digital" loading="lazy" width="1536" height="178">
  </section>

  <!-- PROCESO -->
  <section class="process section">
    <header class="section-head">
      <p class="kicker">Cómo trabajamos</p>
      <h2 class="big-title" data-reveal>Fácil.<br>Rápido.<br><span class="outline">Claro.</span></h2>
    </header>
    <ol class="steps">
      <li data-fade><span>01</span><h3>Hablamos</h3><p>Nos cuentas qué necesitas por teléfono, WhatsApp o en una reunión. Sin tecnicismos.</p></li>
      <li data-fade><span>02</span><h3>Propuesta</h3><p>En 24-48 h tienes un presupuesto cerrado, con plazos y sin letra pequeña.</p></li>
      <li data-fade><span>03</span><h3>Creamos</h3><p>Diseñamos y desarrollamos contigo, enseñándote cada avance.</p></li>
      <li data-fade><span>04</span><h3>Lanzamos y medimos</h3><p>Publicamos, te formamos y seguimos a tu lado para que consigas resultados.</p></li>
    </ol>
  </section>

  <!-- ZONAS (SEO local) -->
  <section class="zones section">
    <div class="zones-inner">
      <div>
        <p class="kicker">Dónde trabajamos</p>
        <h2 class="mid-title">Agencia de publicidad y diseño web en Murcia, Alicante y toda España</h2>
        <p>Desde Torre Pacheco damos servicio a empresas de toda la Región de Murcia y la provincia de Alicante, con reuniones en persona cuando lo necesitas. Para el resto de España trabajamos online con la misma cercanía.</p>
      </div>
      <div class="zone-lists">
        <div><h3>Región de Murcia</h3><ul class="chips"><?php foreach ($ZONES_MURCIA as $z): ?><li><?= e($z) ?></li><?php endforeach; ?></ul></div>
        <div><h3>Provincia de Alicante</h3><ul class="chips"><?php foreach ($ZONES_ALICANTE as $z): ?><li><?= e($z) ?></li><?php endforeach; ?></ul></div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq section">
    <header class="section-head">
      <p class="kicker">Preguntas frecuentes</p>
      <h2 class="mid-title">Lo que nos preguntan antes de empezar</h2>
    </header>
    <div class="faq-list">
      <?php foreach ($faqs as $f): ?>
      <details>
        <summary><?= e($f[0]) ?><span aria-hidden="true">+</span></summary>
        <p><?= e($f[1]) ?></p>
      </details>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- CONTACTO -->
  <section class="contact section" id="contacto">
    <div class="contact-inner">
      <div>
        <p class="kicker">Hablemos</p>
        <h2 class="big-title" data-reveal>¿Tienes<br>un <span class="accent">proyecto</span>?</h2>
        <p class="section-lead">Cuéntanos qué necesitas y te respondemos en menos de 24 horas con una propuesta sin compromiso.</p>
        <ul class="contact-direct">
          <li><a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a></li>
          <li><a href="https://wa.me/<?= WHATSAPP ?>" target="_blank" rel="noopener">WhatsApp</a></li>
          <li><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></li>
        </ul>
      </div>
      <form class="contact-form" action="/enviar.php" method="post" data-form>
        <div class="field"><label for="f-nombre">Nombre</label><input id="f-nombre" name="nombre" required autocomplete="name"></div>
        <div class="field-row">
          <div class="field"><label for="f-tel">Teléfono</label><input id="f-tel" name="telefono" type="tel" autocomplete="tel"></div>
          <div class="field"><label for="f-email">Email</label><input id="f-email" name="email" type="email" required autocomplete="email"></div>
        </div>
        <div class="field">
          <label for="f-servicio">¿Qué necesitas?</label>
          <select id="f-servicio" name="servicio">
            <option value="">Elige un servicio</option>
            <?php foreach ($SERVICES as $s): ?><option><?= e($s['name']) ?></option><?php endforeach; ?>
            <option>Kit Digital</option>
            <option>Otro / no lo tengo claro</option>
          </select>
        </div>
        <div class="field"><label for="f-msg">Cuéntanos tu proyecto</label><textarea id="f-msg" name="mensaje" rows="4"></textarea></div>
        <div class="hp" aria-hidden="true"><label>Web <input name="website" tabindex="-1" autocomplete="off"></label></div>
        <label class="check"><input type="checkbox" name="privacidad" required> Acepto la <a href="/politica-de-privacidad/">política de privacidad</a></label>
        <button class="btn" type="submit">Enviar y recibir propuesta</button>
        <p class="form-msg" role="status" data-form-msg></p>
      </form>
    </div>
  </section>

</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
