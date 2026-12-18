<?php
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/antispam.php';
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
    <div class="wrap cf-grid">
      <aside class="cf-side" data-fade>
        <p class="kicker">Hablemos directamente</p>
        <ul class="cf-direct">
          <li><small>Llámanos</small><a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a></li>
          <li><small>Escríbenos</small><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></li>
          <li><small>WhatsApp</small><a href="https://wa.me/<?= WHATSAPP ?>" target="_blank" rel="noopener">Abrir conversación ↗</a></li>
        </ul>
        <p class="cf-note">Te respondemos en menos de 24 horas laborables.</p>
        <ul class="social"><li><a href="https://www.facebook.com/aticapublicidad" target="_blank" rel="noopener me" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v9h4v-9h3l.5-4h-3.5V8.8c0-.5.3-.8.5-.8z"/></svg></a></li><li><a href="https://www.instagram.com/aticapublicidad/" target="_blank" rel="noopener me" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.3"/></svg></a></li><li><a href="https://x.com/aticapublicidad" target="_blank" rel="noopener me" aria-label="X (Twitter)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.8 3h3.3l-7.2 8.2L22.3 21h-6.6l-5.2-6.8L4.5 21H1.2l7.7-8.8L.9 3h6.8l4.7 6.2zm-1.2 16h1.8L6.6 4.9H4.6z"/></svg></a></li><li><a href="https://www.linkedin.com/in/juan-albaladejo-b7b4411b" target="_blank" rel="noopener me" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4V21H3zM9.5 9.5h3.8v1.6h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.1c0-1.2 0-2.8-1.7-2.8s-2 1.3-2 2.7V21h-4z"/></svg></a></li></ul>
      </aside>

      <form class="cf" action="/enviar.php" method="post" data-form data-fade>
        <fieldset class="cf-chips">
          <legend>¿En qué podemos ayudarte?</legend>
          <?php foreach ($SERVICES as $s): ?>
          <label><input type="radio" name="servicio" value="<?= e($s['name']) ?>" <?= $pre === $s['name'] ? 'checked' : '' ?>><span><?= e($s['name']) ?></span></label>
          <?php endforeach; ?>
          <label><input type="radio" name="servicio" value="Kit Digital" <?= $pre === 'Kit Digital' ? 'checked' : '' ?>><span>Kit Digital</span></label>
          <label><input type="radio" name="servicio" value="No lo tengo claro"><span>No lo tengo claro</span></label>
        </fieldset>

        <div class="cf-row">
          <div class="cf-field"><input id="f-nombre" name="nombre" required autocomplete="name" placeholder=" "><label for="f-nombre">Nombre *</label></div>
          <div class="cf-field"><input id="f-empresa" name="empresa" autocomplete="organization" placeholder=" "><label for="f-empresa">Empresa</label></div>
        </div>
        <div class="cf-row">
          <div class="cf-field"><input id="f-email" name="email" type="email" required autocomplete="email" placeholder=" "><label for="f-email">Email *</label></div>
          <div class="cf-field"><input id="f-tel" name="telefono" type="tel" autocomplete="tel" placeholder=" "><label for="f-tel">Teléfono</label></div>
        </div>
        <div class="cf-field"><textarea id="f-msg" name="mensaje" rows="4" required placeholder=" "></textarea><label for="f-msg">Cuéntanos tu proyecto *</label></div>
        <?= antispam_fields() ?>

        <div class="cf-foot">
          <label class="cf-check"><input type="checkbox" name="privacidad" required><span></span><em>Acepto la <a href="/politica-de-privacidad/">política de privacidad</a></em></label>
          <button class="cf-send" type="submit" data-magnetic><span>Enviar solicitud</span><i aria-hidden="true">→</i></button>
        </div>
        <p class="form-msg" role="status" data-form-msg></p>
      </form>
    </div>
  </section>

  <section class="map-sec bg-white">
    <div class="map-grid">
      <div class="map-info">
        <p class="kicker">Visítanos</p>
        <h2 class="h2">Nuestro estudio</h2>
        <address><?= ADDRESS_STREET ?><br><?= ADDRESS_ZIP ?> <?= ADDRESS_CITY ?> (<?= ADDRESS_REGION ?>)</address>
        <p><b>Horario:</b> lunes a viernes, de 9:00 a 14:00 y de 16:00 a 20:00</p>
        <p><a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a><br><a href="tel:<?= PHONE_FIXED_T ?>"><?= PHONE_FIXED ?></a><br><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></p>
        <a class="pill-btn" href="https://www.google.com/maps/dir/?api=1&destination=<?= $mapQ ?>" target="_blank" rel="noopener">Cómo llegar <span>→</span></a>
        <p class="zone-line">Atendemos en <?php $zl = []; foreach (city_zones() as $zs => $zz) $zl[] = '<a href="/' . $zs . '/">' . e($zz['name']) . '</a>'; echo implode(', ', $zl); ?> y toda España.</p>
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
