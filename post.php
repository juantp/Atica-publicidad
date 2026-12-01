<?php
require __DIR__ . '/inc/config.php';
$b = get_post((string)($_GET['slug'] ?? ''));
if (!$b) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$others = array_slice(array_values(array_filter(get_posts(7), fn($x) => $x['id'] !== $b['id'])), 0, 6);
$url = SITE_URL . '/blog/' . $b['slug'] . '/';

// Servicios relacionados: los que se mencionan en el artículo (o los principales)
$hay = mb_strtolower($b['title'] . ' ' . strip_tags(render_body($b['body'])));
$keys = ['diseno-web' => ['web', 'tienda online'], 'software-a-medida' => ['software', 'aplicaci', 'gestión'], 'chatbot-ia' => ['chatbot', 'asistente'], 'automatizacion-ia' => ['automatiz'], 'apps-moviles' => ['app'], 'marketing-digital' => ['marketing', 'seo', 'google', 'redes sociales'], 'diseno-grafico' => ['logo', 'marca', 'branding', 'diseño gráfico'], 'imprenta-rotulacion' => ['imprenta', 'rótulo', 'impres'], 'audiovisual' => ['vídeo', 'fotograf'], 'hosting-dominios' => ['hosting', 'dominio']];
$rel = [];
foreach ($SERVICES as $s) foreach ($keys[$s['slug']] ?? [] as $k) if (str_contains($hay, $k)) { $rel[] = $s; break; }
if (count($rel) < 3) $rel = array_slice($SERVICES, 0, 4);
$rel = array_slice($rel, 0, 4);

// Título: primeras palabras en rojo
$words = explode(' ', $b['title']);
$cut = max(1, min(2, (int)floor(count($words) / 3)));
$titleHtml = '<span class="accent">' . e(implode(' ', array_slice($words, 0, $cut))) . '</span> ' . e(implode(' ', array_slice($words, $cut)));

$page = [
  'title' => $b['meta_title'] ?: $b['title'] . ' | Atica Publicidad',
  'description' => $b['meta_description'] ?: $b['excerpt'],
  'path' => '/blog/' . $b['slug'] . '/',
  'og_type' => 'article',
  'body_class' => 'page-post',
  'image' => $b['cover'] ? img_url($b['cover']) : null,
  'schema' => [
    ['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $b['title'], 'description' => $b['excerpt'],
     'image' => $b['cover'] ? SITE_URL . img_url($b['cover']) : null, 'datePublished' => date('c', strtotime($b['published_at'])),
     'dateModified' => date('c', strtotime($b['updated_at'] ?: $b['published_at'])), 'mainEntityOfPage' => $url, 'inLanguage' => 'es-ES',
     'wordCount' => str_word_count(strip_tags(render_body($b['body']))),
     'author' => ['@type' => 'Organization', 'name' => 'Atica Publicidad', 'url' => SITE_URL . '/'], 'publisher' => ['@id' => SITE_URL . '/#empresa']],
    breadcrumb_schema([['Inicio', '/'], ['Blog', '/blog/'], [$b['title'], '/blog/' . $b['slug'] . '/']]),
  ],
];
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
?>
<div class="read-progress" aria-hidden="true"><span data-progress></span></div>
<main id="main" class="bg-dark">
  <article>
    <header class="post-hero">
      <div class="wrap">
        <nav class="breadcrumbs" aria-label="Migas de pan" data-fade><a href="/">Inicio</a><span aria-hidden="true">/</span><a href="/blog/">Blog</a></nav>
        <h1 class="post-title" data-reveal><?= $titleHtml ?></h1>
        <p class="post-date" data-fade><time datetime="<?= e(substr($b['published_at'], 0, 10)) ?>"><?= e(fecha($b['published_at'])) ?></time> · <?= read_time($b['body']) ?> de lectura</p>
        <?php if ($b['excerpt']): ?><p class="post-intro" data-fade><?= e($b['excerpt']) ?></p><?php endif; ?>
      </div>
    </header>
    <?php if ($b['cover']): ?><figure class="post-cover wrap"><img src="<?= e(img_url($b['cover'])) ?>" alt="<?= e($b['title']) ?>" width="1400" height="800" fetchpriority="high"></figure><?php endif; ?>
    <div class="post-body"><div class="prose"><?= render_body($b['body']) ?></div></div>
  </article>

  <section class="post-related wrap">
    <p class="kicker">Servicios relacionados</p>
    <ul class="rel-services"><?php foreach ($rel as $s): ?><li><a href="/servicios/<?= e($s['slug']) ?>/"><span><?= e($s['name']) ?></span><i aria-hidden="true">↗</i></a></li><?php endforeach; ?></ul>
  </section>

  <section class="post-next wrap">
    <p class="kicker">Siguiente paso</p>
    <div class="post-next-grid">
      <h2 class="h2" data-reveal>Convirtamos esta idea<br>en una acción para <span class="accent">tu negocio.</span></h2>
      <div data-fade><p>Si este tema conecta con lo que necesitas, cuéntanos tu punto de partida y vemos qué tiene más sentido hacer.</p><a class="pill-btn pill-light" href="/contacto/" data-magnetic>Cuéntanos tu proyecto <span>→</span></a></div>
    </div>
  </section>

  <?php if ($others): ?>
  <section class="post-others">
    <div class="wrap">
      <h2 class="others-title" data-reveal>Otros<br>artículos<span class="accent">.</span></h2>
      <ol class="others-cols">
        <?php foreach ($others as $i => $o): ?>
        <li>
          <a href="/blog/<?= e($o['slug']) ?>/">
            <span class="oc-n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <span class="oc-card">
              <span class="oc-img"><?php if ($o['cover']): ?><img src="<?= e(img_url($o['cover'])) ?>" alt="<?= e($o['title']) ?>" loading="lazy" width="400" height="260"><?php endif; ?></span>
              <small><?= read_time($o['body']) ?></small>
              <b><?= e($o['title']) ?></b>
              <span class="news-btn">Leer artículo <i>→</i></span>
            </span>
          </a>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
