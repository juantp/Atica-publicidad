<?php
// Canal RSS del blog (lo usan herramientas como Make, Zapier, Buffer o IFTTT para publicar en redes)
require __DIR__ . '/inc/config.php';
header('Content-Type: application/rss+xml; charset=utf-8');
header('X-Robots-Tag: noindex, follow');
$posts = get_posts(20);
$x = fn($s) => htmlspecialchars((string)$s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:media="http://search.yahoo.com/mrss/">
<channel>
  <title>Blog de Atica Publicidad</title>
  <link><?= $x(SITE_URL . '/blog/') ?></link>
  <atom:link href="<?= $x(SITE_URL . '/blog/feed.xml') ?>" rel="self" type="application/rss+xml"/>
  <description>Marketing, diseño web, software e inteligencia artificial para pymes.</description>
  <language>es-ES</language>
<?php foreach ($posts as $b):
  $url = SITE_URL . '/blog/' . $b['slug'] . '/';
  $img = $b['cover'] ? SITE_URL . img_url($b['cover']) : '';
  $jpg = $b['cover'] ? SITE_URL . '/img-jpg.php?f=' . rawurlencode($b['cover']) : '';
?>
  <item>
    <title><?= $x($b['title']) ?></title>
    <link><?= $x($url) ?></link>
    <guid isPermaLink="true"><?= $x($url) ?></guid>
    <pubDate><?= date(DATE_RSS, strtotime($b['published_at'])) ?></pubDate>
    <description><?= $x($b['excerpt']) ?></description>
<?php if ($img): ?>
    <enclosure url="<?= $x($jpg) ?>" type="image/jpeg" length="0"/>
    <media:content url="<?= $x($jpg) ?>" medium="image" type="image/jpeg"/>
<?php endif; ?>
  </item>
<?php endforeach; ?>
</channel>
</rss>
