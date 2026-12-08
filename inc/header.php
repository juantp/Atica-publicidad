<?php if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente ?>
<body class="<?= e($page['body_class'] ?? '') ?>">
<div class="curtain is-loading" aria-hidden="true" data-curtain><img src="/assets/img/atica_logo6.png" alt="" width="171" height="28"></div>
<script>setTimeout(function(){var c=document.querySelector('[data-curtain]');if(c)c.classList.remove('is-loading')},2500)</script>
<a class="skip" href="#main">Saltar al contenido</a>
<header class="site-header <?= !empty($page['header_light']) ? 'is-light' : '' ?>" data-header>
  <a class="brand" href="/" aria-label="Atica Publicidad, inicio">
    <img class="brand-white" src="/assets/img/atica_logo6.png" alt="Atica Publicidad" width="171" height="28">
  </a>
  <nav class="nav" aria-label="Principal" data-nav>
    <ul>
      <li><a href="/agencia/"<?= str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/agencia/') ? ' aria-current="page"' : '' ?>>Agencia</a></li>
      <li><a href="/servicios/"<?= str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/servicios/') ? ' aria-current="page"' : '' ?>>Servicios</a></li>
      <li><a href="/proyectos/"<?= str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/proyectos/') ? ' aria-current="page"' : '' ?>>Proyectos</a></li>
      <li><a href="/kit-digital/"<?= str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/kit-digital/') ? ' aria-current="page"' : '' ?>>Kit Digital</a></li>
      <li><a href="/blog/"<?= str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/blog/') ? ' aria-current="page"' : '' ?>>Blog</a></li>
      <li><a href="/contacto/"<?= str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/contacto/') ? ' aria-current="page"' : '' ?>>Contacto</a></li>
    </ul>
    <div class="nav-mobile-extra">
      <a href="tel:<?= PHONE_MOBILE_T ?>"><?= PHONE_MOBILE ?></a>
      <a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a>
    </div>
  </nav>
  <div class="header-actions">
    <a class="btn btn-sm" href="/contacto/" data-magnetic>Hablemos <span class="btn-dot" aria-hidden="true">→</span></a>
    <button class="burger" aria-label="Abrir menú" aria-expanded="false" data-burger><span></span><span></span></button>
  </div>
</header>
