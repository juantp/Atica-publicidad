<?php
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/antispam.php';
$kitProjects = array_slice(array_values(array_filter(get_projects(), fn($p) => in_array('kit-digital', array_column($p['categories'], 'slug'), true))), 0, 8);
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
        <?php if (KIT_DIGITAL_OPEN): ?>
        <p class="kit-status open" data-fade><span></span>Convocatoria abierta: te ayudamos a solicitarla</p>
        <div class="hero-actions" data-fade><a class="pill-btn pill-light" href="/contacto/?servicio=Kit%20Digital" data-magnetic>Quiero solicitarlo <span>→</span></a></div>
        <?php else: ?>
        <p class="kit-status" data-fade><span></span>Ahora mismo no hay ninguna convocatoria abierta</p>
        <div class="hero-actions" data-fade><a class="pill-btn pill-light" href="#lista" data-magnetic>Avísame cuando se abra <span>→</span></a><a class="link-arrow light" href="/contacto/">No quiero esperar</a></div>
        <?php endif; ?>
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
        <p>Las últimas convocatorias para autónomos y microempresas cerraron en octubre de 2025. El programa sigue vigente mientras queden fondos, pero <strong>hasta que Red.es publique una nueva convocatoria no se pueden pedir nuevas ayudas</strong>. Apúntate a nuestra lista y te avisamos en cuanto se abra el plazo.</p>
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

  <?php if (!KIT_DIGITAL_OPEN): ?>
  <section class="section bg-dark kit-wait" id="lista">
    <div class="wrap kit-wait-grid">
      <div>
        <p class="kicker">Lista de espera</p>
        <h2 class="h2" data-reveal>Te avisamos<br>en cuanto <span class="accent">se abra.</span></h2>
        <p class="section-lead" data-fade>Déjanos tus datos y, cuando Red.es publique la nueva convocatoria, te escribimos para revisar si puedes pedir la ayuda y prepararlo todo antes que nadie. Sin compromiso.</p>
        <p class="kit-wait-alt" data-fade>¿Prefieres no esperar? Te ayudamos igualmente con planes adaptados a tu presupuesto. <a href="/contacto/">Cuéntanos qué necesitas →</a></p>
      </div>
      <form class="cf kit-form" action="/enviar.php" method="post" data-form data-fade>
        <input type="hidden" name="servicio" value="Kit Digital – lista de espera">
        <div class="cf-field"><input id="k-nombre" name="nombre" required autocomplete="name" placeholder=" "><label for="k-nombre">Nombre *</label></div>
        <div class="cf-row">
          <div class="cf-field"><input id="k-email" name="email" type="email" required autocomplete="email" placeholder=" "><label for="k-email">Email *</label></div>
          <div class="cf-field"><input id="k-tel" name="telefono" type="tel" autocomplete="tel" placeholder=" "><label for="k-tel">Teléfono</label></div>
        </div>
        <fieldset class="cf-chips">
          <legend>Tu negocio es…</legend>
          <?php foreach (['Autónomo', 'Microempresa (1-2 empleados)', 'Pequeña empresa (3-49)', 'Mediana empresa (50-249)'] as $i => $t): ?>
          <label><input type="radio" name="tipo" value="<?= e($t) ?>" <?= $i === 0 ? 'required' : '' ?>><span><?= e($t) ?></span></label>
          <?php endforeach; ?>
        </fieldset>
        <?= antispam_fields() ?>
        <div class="cf-foot">
          <label class="cf-check"><input type="checkbox" name="privacidad" required><span></span><em>Acepto la <a href="/politica-de-privacidad/">política de privacidad</a></em></label>
          <button class="cf-send" type="submit" data-magnetic><span>Avísame</span><i aria-hidden="true">→</i></button>
        </div>
        <p class="form-msg" role="status" data-form-msg></p>
      </form>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($kitProjects): ?>
  <section class="section bg-cream">
    <div class="wrap">
      <header class="section-head split">
        <div><p class="kicker">Proyectos con Kit Digital</p><h2 class="h2" data-reveal>Empresas que ya<br>se han <span class="accent">digitalizado</span></h2></div>
        <div data-fade><a class="pill-btn" href="/proyectos/#kit-digital" data-magnetic>Ver todos <span>→</span></a></div>
      </header>
      <div class="work-grid">
        <?php foreach ($kitProjects as $p): ?>
        <a class="work-card" href="/proyectos/<?= e($p['slug']) ?>/" data-card>
          <span class="work-img"><?php if ($p['cover']): ?><img src="<?= e(img_url($p['cover'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy" width="600" height="800"><?php endif; ?><span class="work-letter" aria-hidden="true"><?= e(mb_strtolower(mb_substr($p['title'], 0, 1))) ?></span></span>
          <span class="work-meta"><strong><?= e($p['title']) ?></strong><span><?= inline_html($p['summary']) ?></span></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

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
