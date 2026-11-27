<body class="<?= e($page['body_class'] ?? '') ?>">
<a class="skip" href="#main">Saltar al contenido</a>
<header class="site-header" data-header>
  <a class="brand" href="/" aria-label="Atica Publicidad, inicio">
    <img src="/assets/img/atica_logo6.png" alt="Atica Publicidad" width="171" height="28">
  </a>
  <nav class="nav" aria-label="Principal" data-nav>
    <ul>
      <li><a href="/agencia/">Agencia</a></li>
      <li><a href="/servicios/">Servicios</a></li>
      <li><a href="/proyectos/">Proyectos</a></li>
      <li><a href="/kit-digital/">Kit Digital</a></li>
      <li><a href="/contacto/">Contacto</a></li>
    </ul>
    <div class="nav-mobile-extra">
      <a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a>
      <a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a>
    </div>
  </nav>
  <div class="header-actions">
    <a class="header-phone" href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a>
    <a class="btn btn-sm" href="#contacto" data-magnetic>Pide presupuesto</a>
    <button class="burger" aria-label="Abrir menú" aria-expanded="false" data-burger><span></span><span></span></button>
  </div>
</header>
