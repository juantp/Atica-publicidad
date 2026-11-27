<?php
require __DIR__ . '/inc/config.php';
$page = array_merge(page_meta('/kit-digital/'), [
  'body_class' => 'page-kit',
  'schema' => [breadcrumb_schema([['Inicio', '/'], ['Kit Digital', '/kit-digital/']])],
]);
$solutions = ['Sitio web y presencia en internet', 'Comercio electrónico', 'Gestión de redes sociales', 'Gestión de clientes (CRM)', 'Business Intelligence y analítica', 'Gestión de procesos', 'Factura electrónica', 'Oficina virtual', 'Comunicaciones seguras', 'Ciberseguridad', 'Presencia avanzada en internet', 'Marketplace'];
$req = [
  'Ser pequeña empresa, microempresa o persona autónoma.',
  'Cumplir los límites financieros y de plantilla de cada categoría de empresa.',
  'Estar de alta y tener la antigüedad mínima que fije cada convocatoria.',
  'No tener la consideración de empresa en crisis.',
  'Estar al corriente de las obligaciones tributarias y con la Seguridad Social.',
  'No superar el límite de ayudas de pequeña cuantía (minimis).',
];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero kit-hero">
    <div class="wrap kit-hero-grid">
      <div>
        <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><span>Kit Digital</span></nav>
        <p class="kicker" data-fade>Agente Digitalizador oficial</p>
        <h1 class="h1" data-fade>Digitaliza tu negocio con el <span class="accent">Kit Digital</span></h1>
        <p class="lead" data-fade>Estamos adheridos al programa Kit Digital, financiado por los fondos Next Generation EU. Te informamos de las ayudas a las que puede acogerse tu empresa y nos encargamos de toda la tramitación y de la solución digital.</p>
        <div class="hero-actions" data-fade><a class="pill-btn pill-light" href="/contacto/?servicio=Kit%20Digital" data-magnetic>¿Puedo pedir la ayuda? <span>→</span></a></div>
      </div>
      <div class="kit-badge big" aria-hidden="true">
        <svg viewBox="0 0 120 120"><defs><path id="kitRingH" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs><text><textPath href="#kitRingH" textLength="289" lengthAdjust="spacing">AGENTE DIGITALIZADOR • KIT DIGITAL • </textPath></text></svg>
        <span>✓</span>
      </div>
    </div>
  </section>

  <section class="section bg-white">
    <div class="wrap kit-what">
      <div><p class="kicker">Qué es</p><h2 class="h2" data-reveal>Una ayuda para<br>pymes y autónomos</h2></div>
      <div class="prose big" data-fade>
        <p>El <strong>Kit Digital</strong> es un programa del Gobierno de España, financiado por el Plan de Recuperación, Transformación y Resiliencia y los fondos europeos <strong>Next Generation EU</strong>, que ayuda a pequeñas empresas, microempresas y autónomos a digitalizarse.</p>
        <p>Funciona con un <strong>bono digital</strong> que se canjea por soluciones de un <strong>agente digitalizador</strong> como nosotros: una web, una tienda online, la gestión de tus redes sociales o de tus clientes, entre otras.</p>
        <p>Las convocatorias, plazos e importes cambian según el momento y el tamaño de tu empresa. Escríbenos y te decimos qué ayudas están abiertas ahora y si puedes solicitarlas.</p>
      </div>
    </div>
  </section>

  <section class="section bg-dark">
    <div class="wrap">
      <header class="section-head split">
        <div><p class="kicker">Soluciones</p><h2 class="h2" data-reveal>Qué puedes<br>conseguir</h2></div>
        <p class="section-lead" data-fade>Estas son las categorías de soluciones del programa. Te ayudamos a elegir las que más impacto tendrán en tu negocio.</p>
      </header>
      <ul class="sol-grid">
        <?php foreach ($solutions as $i => $s): ?><li><span><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span><b><?= e($s) ?></b></li><?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="section bg-cream">
    <div class="wrap kit-req">
      <div><p class="kicker">Requisitos</p><h2 class="h2" data-reveal>¿Puedes<br>solicitarlo?</h2><p class="section-lead" data-fade>Requisitos generales del programa. Cada convocatoria puede añadir condiciones propias; te lo revisamos sin compromiso.</p></div>
      <ul class="checklist">
        <?php foreach ($req as $r): ?><li><span aria-hidden="true">✓</span><?= e($r) ?></li><?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="section bg-white">
    <div class="wrap">
      <header class="section-head"><p class="kicker">Cómo funciona</p><h2 class="h2" data-reveal>Nos encargamos<br>de todo</h2></header>
      <ol class="steps-line light" data-steps>
        <li><span class="dot"></span><b>01</b><h3 class="h4">Comprobamos</h3><p>Revisamos si tu empresa cumple los requisitos y qué ayuda le corresponde.</p></li>
        <li><span class="dot"></span><b>02</b><h3 class="h4">Tramitamos</h3><p>Te guiamos en la solicitud del bono y en la firma del acuerdo.</p></li>
        <li><span class="dot"></span><b>03</b><h3 class="h4">Implantamos</h3><p>Desarrollamos la solución digital y te formamos para usarla.</p></li>
        <li><span class="dot"></span><b>04</b><h3 class="h4">Justificamos</h3><p>Preparamos la documentación de justificación de la ayuda.</p></li>
      </ol>
      <img class="kit-logos" src="/assets/img/logo-digitalizadores-1536x178-1.png" alt="Financiado por la Unión Europea, NextGenerationEU, Gobierno de España, Plan de Recuperación y Kit Digital" loading="lazy" width="1536" height="178">
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
