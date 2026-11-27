<?php
require __DIR__ . '/inc/config.php';
$page = [
  'title' => 'Contacto: pide presupuesto sin compromiso | Atica Publicidad',
  'description' => 'Cuéntanos tu proyecto de diseño web, software a medida, IA o marketing y te respondemos en menos de 24 horas. Teléfono, WhatsApp y email.',
  'path' => '/contacto/',
  'no_cta' => true,
];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<main id="main">
  <section class="page-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><span>Contacto</span></nav>
      <h1 class="h1" data-fade>¿Tienes una idea? <span class="accent">Le damos forma.</span></h1>
      <p class="lead" data-fade>Cuéntanos qué necesitas y te respondemos en menos de 24 horas con una propuesta sin compromiso. Trabajamos con empresas de toda España.</p>
    </div>
  </section>
  <section class="section bg-cream">
    <div class="wrap contact-layout">
      <dl class="contact-direct" data-fade>
        <div><dt>Teléfono</dt><dd><a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a><br><a href="tel:<?= PHONE_FIXED_T ?>"><?= PHONE_FIXED ?></a></dd></div>
        <div><dt>WhatsApp</dt><dd><a href="https://wa.me/<?= WHATSAPP ?>" target="_blank" rel="noopener">Escríbenos ahora →</a></dd></div>
        <div><dt>Email</dt><dd><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></dd></div>
        <div><dt>Estudio</dt><dd><?= ADDRESS_STREET ?><br><?= ADDRESS_ZIP ?> <?= ADDRESS_CITY ?> (<?= ADDRESS_REGION ?>)</dd></div>
      </dl>
      <form class="contact-form" action="/enviar.php" method="post" data-form data-fade>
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
        <div class="field"><label for="f-msg">Cuéntanos tu proyecto</label><textarea id="f-msg" name="mensaje" rows="5"></textarea></div>
        <div class="hp" aria-hidden="true"><label>Web <input name="website" tabindex="-1" autocomplete="off"></label></div>
        <label class="check"><input type="checkbox" name="privacidad" required> Acepto la <a href="/politica-de-privacidad/">política de privacidad</a></label>
        <button class="btn" type="submit">Enviar y recibir propuesta</button>
        <p class="form-msg" role="status" data-form-msg></p>
      </form>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
