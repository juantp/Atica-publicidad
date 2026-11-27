<?php
require __DIR__ . '/inc/config.php';
$pre = (string)($_GET['servicio'] ?? '');
$page = array_merge(page_meta('/contacto/'), [
  'no_cta' => true,
  'body_class' => 'page-contact',
  'schema' => [
    ['@context' => 'https://schema.org', '@type' => 'ContactPage', 'name' => 'Contacto', 'url' => SITE_URL . '/contacto/', 'about' => ['@id' => SITE_URL . '/#empresa']],
    breadcrumb_schema([['Inicio', '/'], ['Contacto', '/contacto/']]),
  ],
]);
$mapQ = rawurlencode(ADDRESS_STREET . ', ' . ADDRESS_ZIP . ' ' . ADDRESS_CITY . ', ' . ADDRESS_REGION);
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero contact-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><span>Contacto</span></nav>
      <p class="kicker" data-fade>Solicitud de presupuesto</p>
      <h1 class="h1 contact-title" data-reveal>Cuéntanos qué<br>necesitas <span class="accent">mejorar.</span></h1>
      <p class="lead" data-fade>Cuéntanos en qué punto estás, qué quieres conseguir y qué te está costando resolver. Revisaremos el contexto antes de proponerte un servicio, un proyecto o una forma de colaboración.</p>
      <p class="contact-quick" data-fade><a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a><a href="https://wa.me/<?= WHATSAPP ?>" target="_blank" rel="noopener">WhatsApp</a></p>
    </div>
  </section>

  <section class="section bg-dark contact-form-sec">
    <div class="wrap">
      <form class="contact-form big" action="/enviar.php" method="post" data-form data-fade>
        <div class="field-row">
          <div class="field"><label for="f-nombre">Nombre *</label><input id="f-nombre" name="nombre" required autocomplete="name"></div>
          <div class="field"><label for="f-empresa">Empresa</label><input id="f-empresa" name="empresa" autocomplete="organization"></div>
        </div>
        <div class="field-row">
          <div class="field"><label for="f-email">Email *</label><input id="f-email" name="email" type="email" required autocomplete="email"></div>
          <div class="field"><label for="f-tel">Teléfono</label><input id="f-tel" name="telefono" type="tel" autocomplete="tel"></div>
        </div>
        <div class="field"><label for="f-web">Web actual</label><input id="f-web" name="web" placeholder="https://" autocomplete="url"></div>
        <div class="field-row">
          <div class="field">
            <label for="f-servicio">¿En qué crees que podemos ayudarte?</label>
            <select id="f-servicio" name="servicio">
              <option value="">Selecciona una opción</option>
              <?php foreach ($SERVICES as $s): ?><option <?= $pre === $s['name'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?>
              <option <?= $pre === 'Kit Digital' ? 'selected' : '' ?>>Kit Digital</option>
              <option>No lo tengo claro</option>
            </select>
          </div>
          <div class="field">
            <label for="f-objetivo">¿Qué te gustaría conseguir?</label>
            <select id="f-objetivo" name="objetivo">
              <option value="">Qué necesitas conseguir</option>
              <option>Conseguir más clientes</option><option>Mejorar mi imagen de marca</option><option>Vender online</option>
              <option>Ahorrar tiempo y organizarme mejor</option><option>Aparecer en Google</option><option>Otro objetivo</option>
            </select>
          </div>
        </div>
        <div class="field">
          <label for="f-presupuesto">Inversión orientativa</label>
          <select id="f-presupuesto" name="presupuesto">
            <option value="">Rango aproximado</option>
            <option>Menos de 1.000 €</option><option>1.000 € – 3.000 €</option><option>3.000 € – 6.000 €</option><option>Más de 6.000 €</option><option>Aún no lo sé</option>
          </select>
        </div>
        <div class="field"><label for="f-msg">Cuéntanos un poco más *</label><textarea id="f-msg" name="mensaje" rows="5" required placeholder="Qué tienes ahora, qué quieres conseguir, plazos, referencias o cualquier detalle importante."></textarea></div>
        <div class="hp" aria-hidden="true"><label>Web <input name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-foot">
          <label class="check"><input type="checkbox" name="privacidad" required> Acepto la <a href="/politica-de-privacidad/">política de privacidad</a></label>
          <p class="muted-note">Si te resulta más cómodo, también puedes escribirnos por <a href="https://wa.me/<?= WHATSAPP ?>" target="_blank" rel="noopener">WhatsApp</a> y lo vemos entre manos.</p>
        </div>
        <button class="pill-btn" type="submit">Enviar solicitud <span>→</span></button>
        <p class="form-msg" role="status" data-form-msg></p>
      </form>
    </div>
  </section>

  <section class="section bg-cream">
    <div class="wrap">
      <header class="section-head"><p class="kicker">Después de enviar</p><h2 class="h2" data-reveal>¿Qué ocurre cuando<br>nos escribes?</h2></header>
      <ol class="after-steps">
        <li><span>01</span><h3>Leemos el contexto.</h3><p>Revisamos tu empresa, el punto de partida y lo que quieres conseguir.</p></li>
        <li><span>02</span><h3>Ordenamos la necesidad.</h3><p>Valoramos qué puede ayudarte más y qué debería tener prioridad.</p></li>
        <li><span>03</span><h3>Te proponemos el siguiente paso.</h3><p>Te respondemos en menos de 24 horas con una primera orientación, el posible alcance y la información para preparar el presupuesto.</p></li>
      </ol>
    </div>
  </section>

  <section class="map-sec bg-white">
    <div class="map-grid">
      <div class="map-info">
        <p class="kicker">Visítanos</p>
        <h2 class="h2">Nuestro estudio</h2>
        <address><?= ADDRESS_STREET ?><br><?= ADDRESS_ZIP ?> <?= ADDRESS_CITY ?> (<?= ADDRESS_REGION ?>)</address>
        <p><a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a><br><a href="tel:<?= PHONE_FIXED_T ?>"><?= PHONE_FIXED ?></a><br><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></p>
        <a class="pill-btn" href="https://www.google.com/maps/dir/?api=1&destination=<?= $mapQ ?>" target="_blank" rel="noopener">Cómo llegar <span>→</span></a>
      </div>
      <div class="map-box" data-map="https://www.google.com/maps?q=<?= $mapQ ?>&output=embed">
        <div class="map-placeholder">
          <span class="map-pin" aria-hidden="true"></span>
          <p>Atica Publicidad · <?= ADDRESS_CITY ?></p>
          <button type="button" class="pill-btn" data-map-load>Ver mapa <span>→</span></button>
          <small>Al cargar el mapa, Google puede instalar sus cookies.</small>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
