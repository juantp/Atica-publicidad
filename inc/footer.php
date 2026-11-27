<footer class="site-footer">
  <div class="footer-top">
    <p class="footer-big"><a href="#contacto">¿Hablamos?</a></p>
    <div class="footer-cols">
      <div>
        <h3>Atica Publicidad</h3>
        <address><?= ADDRESS_STREET ?><br><?= ADDRESS_ZIP ?> <?= ADDRESS_CITY ?> (<?= ADDRESS_REGION ?>)</address>
        <p><a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a><br><a href="tel:<?= PHONE_FIXED_T ?>"><?= PHONE_FIXED ?></a><br><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></p>
      </div>
      <div>
        <h3>Servicios</h3>
        <ul><?php foreach ($GLOBALS['SERVICES'] as $s): ?><li><a href="/servicios/<?= $s['slug'] ?>/"><?= e($s['name']) ?></a></li><?php endforeach; ?></ul>
      </div>
      <div>
        <h3>Agencia</h3>
        <ul>
          <li><a href="/agencia/">Quiénes somos</a></li>
          <li><a href="/proyectos/">Proyectos</a></li>
          <li><a href="/kit-digital/">Kit Digital</a></li>
          <li><a href="/contacto/">Contacto</a></li>
        </ul>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© <?= date('Y') ?> Atica Publicidad y Diseño · Agencia de publicidad y diseño web en Murcia y Alicante</p>
    <ul>
      <li><a href="/aviso-legal/">Aviso legal</a></li>
      <li><a href="/politica-de-privacidad/">Privacidad</a></li>
      <li><a href="/politica-de-cookies/">Cookies</a></li>
    </ul>
  </div>
</footer>

<a class="wa-float" href="https://wa.me/<?= WHATSAPP ?>?text=<?= rawurlencode('Hola, quiero información sobre ') ?>" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp">
  <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.7c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.7 10.7 0 1 1 16 26.7zm5.9-8c-.3-.2-1.9-1-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0a8.8 8.8 0 0 1-4.4-3.8c-.3-.6.3-.5 1-1.7.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.9 1 3.9.8a3.4 3.4 0 0 0 2.2-1.6 2.8 2.8 0 0 0 .2-1.6c-.1-.1-.3-.2-.6-.3z"/></svg>
</a>

<script src="<?= asset('vendor/gsap.min.js') ?>" defer></script>
<script src="<?= asset('vendor/ScrollTrigger.min.js') ?>" defer></script>
<script src="<?= asset('vendor/SplitText.min.js') ?>" defer></script>
<script src="<?= asset('vendor/lenis.min.js') ?>" defer></script>
<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
