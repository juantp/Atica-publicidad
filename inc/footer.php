<?php if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente ?>
<?php if (empty($page['no_cta'])): ?>
<section class="cta-band" aria-labelledby="cta-title">
  <div class="cta-head wrap">
    <p class="kicker">Hablemos</p>
    <h2 id="cta-title" class="sr-only">¿Tienes una idea? Le damos forma.</h2>
  </div>
  <div class="cta-marquee" aria-hidden="true">
    <div class="cta-track" data-tag-row="-1">
      <?php for ($i = 0; $i < 2; $i++): ?><span>¿Tienes una idea?</span><i>✦</i><span class="red">Le damos forma</span><i>✦</i><?php endfor; ?>
    </div>
  </div>
  <div class="cta-body wrap">
    <p class="cta-text" data-fade>Cuéntanos qué necesitas y te respondemos en menos de 24 horas con una propuesta clara y sin compromiso. Trabajamos con empresas de toda España.</p>
    <ul class="cta-links" data-fade>
      <li><small>Llámanos</small><a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a></li>
      <li><small>Escríbenos</small><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></li>
    </ul>
    <a class="cta-orb" href="/contacto/" data-magnetic aria-label="Pide tu propuesta">
      <svg viewBox="0 0 200 200" aria-hidden="true"><defs><path id="ctaRing" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"/></defs><text><textPath href="#ctaRing" textLength="488" lengthAdjust="spacing">PIDE TU PROPUESTA • PIDE TU PROPUESTA • </textPath></text></svg>
      <span aria-hidden="true">→</span>
    </a>
  </div>
</section>
<?php endif; ?>

<footer class="site-footer">
  <div class="footer-services">
    <p class="kicker">Servicios</p>
    <ul>
      <?php foreach ($GLOBALS['SERVICES'] as $s): ?><li><a href="/servicios/<?= $s['slug'] ?>/"><span><?= e($s['name']) ?></span><i aria-hidden="true">↗</i></a></li><?php endforeach; ?>
    </ul>
  </div>
  <div class="footer-main">
    <div>
      <a class="footer-logo" href="/"><img src="/assets/img/atica_logo6.png" alt="Atica Publicidad" width="171" height="28" loading="lazy"></a>
      <ul class="social"><li><a href="https://www.facebook.com/aticapublicidad" target="_blank" rel="noopener me" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v9h4v-9h3l.5-4h-3.5V8.8c0-.5.3-.8.5-.8z"/></svg></a></li><li><a href="https://www.instagram.com/aticapublicidad/" target="_blank" rel="noopener me" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.3"/></svg></a></li><li><a href="https://x.com/aticapublicidad" target="_blank" rel="noopener me" aria-label="X (Twitter)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.8 3h3.3l-7.2 8.2L22.3 21h-6.6l-5.2-6.8L4.5 21H1.2l7.7-8.8L.9 3h6.8l4.7 6.2zm-1.2 16h1.8L6.6 4.9H4.6z"/></svg></a></li><li><a href="https://www.linkedin.com/in/juan-albaladejo-b7b4411b" target="_blank" rel="noopener me" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4V21H3zM9.5 9.5h3.8v1.6h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.1c0-1.2 0-2.8-1.7-2.8s-2 1.3-2 2.7V21h-4z"/></svg></a></li></ul>
    </div>
    <div>
      <h3>Estudio</h3>
      <address><?= ADDRESS_STREET ?><br><?= ADDRESS_ZIP ?> <?= ADDRESS_CITY ?> (<?= ADDRESS_REGION ?>)</address>
      <p class="hours">Lunes a viernes<br>9:00–14:00 y 16:00–20:00</p>
    </div>
    <div>
      <h3>Contacto</h3>
      <p><a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a><br><a href="tel:<?= PHONE_FIXED_T ?>"><?= PHONE_FIXED ?></a><br><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></p>
    </div>
    <div>
      <h3>Zonas</h3>
      <p><?php foreach (zones() as $zs => $zz): ?><a href="/<?= $zs ?>/"><?= e($zz['name']) ?></a><br><?php endforeach; ?></p>
    </div>
    <div>
      <h3>Agencia</h3>
      <p><a href="/agencia/">Quiénes somos</a><br><a href="/proyectos/">Proyectos</a><br><a href="/blog/">Blog</a><br><a href="/kit-digital/">Kit Digital</a></p>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© <?= date('Y') ?> Atica Publicidad y Diseño · Agencia de publicidad, diseño web e inteligencia artificial</p>
    <ul>
      <li><a href="/aviso-legal/">Aviso legal</a></li>
      <li><a href="/politica-de-privacidad/">Privacidad</a></li>
      <li><a href="/politica-de-cookies/">Cookies</a></li>
      <li><button type="button" class="link-btn" data-cookies-open>Configurar cookies</button></li>
    </ul>
  </div>
</footer>

<a class="wa-float" href="https://wa.me/<?= WHATSAPP ?>?text=<?= rawurlencode('Hola, quiero información sobre ') ?>" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp">
  <span class="wa-icon"><svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.7c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.7 10.7 0 1 1 16 26.7zm5.9-8c-.3-.2-1.9-1-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0a8.8 8.8 0 0 1-4.4-3.8c-.3-.6.3-.5 1-1.7.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.9 1 3.9.8a3.4 3.4 0 0 0 2.2-1.6 2.8 2.8 0 0 0 .2-1.6c-.1-.1-.3-.2-.6-.3z"/></svg></span>
  <span class="wa-label">WhatsApp</span>
</a>


<!-- Aviso de cookies -->
<div class="ck-banner" role="region" aria-label="Aviso de cookies" data-ck-banner hidden>
  <div class="ck-banner-in">
    <p class="ck-title"><span aria-hidden="true">🍪</span> Usamos cookies</p>
    <p class="ck-text">Utilizamos cookies propias necesarias para que la web funcione y, solo si lo aceptas, cookies de análisis, de publicidad y de contenido de terceros (como Google Maps). Puedes aceptarlas, rechazarlas o elegir cuáles. Más información en la <a href="/politica-de-cookies/">política de cookies</a>.</p>
    <div class="ck-actions">
      <button type="button" class="ck-btn ck-solid" data-ck="accept">Aceptar todas</button>
      <button type="button" class="ck-btn ck-solid" data-ck="reject">Rechazar todas</button>
      <button type="button" class="ck-btn ck-ghost" data-ck="config">Configurar</button>
    </div>
  </div>
</div>

<dialog class="ck-modal" data-ck-modal aria-labelledby="ck-modal-title">
  <form method="dialog" class="ck-modal-in">
    <header class="ck-modal-head">
      <h2 id="ck-modal-title">Configuración de cookies</h2>
      <button type="button" class="ck-close" data-ck="close" aria-label="Cerrar">×</button>
    </header>
    <p class="ck-text">Elige qué cookies quieres permitir. Puedes cambiar tu decisión cuando quieras desde el enlace «Configurar cookies» del pie de la web.</p>
    <div class="ck-cats">
      <div class="ck-cat">
        <div class="ck-cat-head"><div><b>Necesarias</b><small>Siempre activas</small></div><span class="ck-switch is-locked" aria-hidden="true"><i></i></span></div>
        <p>Imprescindibles para que la web funcione y para recordar tu elección sobre las cookies (<code>atica_consent</code>) y la sesión del panel privado. No se pueden desactivar.</p>
      </div>
      <div class="ck-cat">
        <div class="ck-cat-head"><div><b>Análisis</b><small>Google Analytics</small></div><label class="ck-switch"><input type="checkbox" name="analytics"><i></i><span class="sr-only">Permitir cookies de análisis</span></label></div>
        <p>Nos ayudan a saber cuántas personas visitan la web y qué páginas consultan, de forma agregada, para mejorarla.</p>
      </div>
      <div class="ck-cat">
        <div class="ck-cat-head"><div><b>Publicidad</b><small>Google Ads, Meta</small></div><label class="ck-switch"><input type="checkbox" name="marketing"><i></i><span class="sr-only">Permitir cookies de publicidad</span></label></div>
        <p>Permiten medir nuestras campañas y mostrarte anuncios relacionados con tus intereses en otras webs y redes sociales.</p>
      </div>
      <div class="ck-cat">
        <div class="ck-cat-head"><div><b>Contenido de terceros</b><small>Google Maps, vídeos</small></div><label class="ck-switch"><input type="checkbox" name="external"><i></i><span class="sr-only">Permitir contenido de terceros</span></label></div>
        <p>Cargan servicios externos integrados en la web, como el mapa de la página de contacto. Esos servicios pueden instalar sus propias cookies.</p>
      </div>
    </div>
    <footer class="ck-modal-foot">
      <button type="button" class="ck-btn ck-solid" data-ck="reject">Rechazar todas</button>
      <button type="button" class="ck-btn ck-ghost" data-ck="save">Guardar selección</button>
      <button type="button" class="ck-btn ck-solid" data-ck="accept">Aceptar todas</button>
    </footer>
  </form>
</dialog>

<script src="<?= asset('js/cookies.js') ?>" defer></script>
<script src="<?= asset('vendor/gsap.min.js') ?>" defer></script>
<script src="<?= asset('vendor/ScrollTrigger.min.js') ?>" defer></script>
<script src="<?= asset('vendor/SplitText.min.js') ?>" defer></script>
<script src="<?= asset('vendor/lenis.min.js') ?>" defer></script>
<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
