<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente
// Plantilla común de las páginas legales. Antes de incluirla, definir $legalPath.
require_once __DIR__ . '/config.php';
$GLOBALS['__phone'] = PHONE_MOBILE . ' / ' . PHONE_FIXED;
$docs = require __DIR__ . '/legal-texts.php';
[$legalTitle, $legalBody] = $docs[$legalPath];
$page = array_merge(page_meta($legalPath), ['noindex' => true, 'body_class' => 'page-legal', 'schema' => [breadcrumb_schema([['Inicio', '/'], [$legalTitle, $legalPath]])]]);
require __DIR__ . '/head.php';
require __DIR__ . '/header.php';
?>
<main id="main">
  <section class="page-hero legal-hero">
    <div class="wrap">
      <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><span><?= e($legalTitle) ?></span></nav>
      <h1 class="h1" data-fade><?= e($legalTitle) ?></h1>
      <p class="lead" data-fade>Última actualización: <?= e(fecha(date('Y-m-d', filemtime(__DIR__ . '/legal-texts.php')))) ?></p>
    </div>
  </section>
  <section class="section bg-white">
    <div class="wrap legal-grid">
      <nav class="legal-nav" aria-label="Textos legales">
        <?php foreach ($docs as $p => [$t]): ?><a href="<?= $p ?>" <?= $p === $legalPath ? 'aria-current="page"' : '' ?>><?= e($t) ?></a><?php endforeach; ?>
      </nav>
      <div class="prose"><?= md($legalBody) ?>
        <?php if ($legalPath === '/politica-de-cookies/'): ?><p class="cookie-cta"><button type="button" class="pill-btn" data-cookies-open>Cambiar mi configuración de cookies <span>→</span></button></p><?php endif; ?>
      </div>
    </div>
  </section>
</main>
<?php $page['no_cta'] = true; require __DIR__ . '/footer.php'; ?>
