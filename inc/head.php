<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente
/** @var array $page title, description, path, schema (array opcional) */
$canonical = SITE_URL . ($page['path'] ?? '/');
$ogImage   = SITE_URL . ($page['image'] ?? '/assets/img/hero-poster.jpg');
// Facebook, WhatsApp y LinkedIn no siempre muestran WebP: servir la versión JPG de las imágenes subidas
if (preg_match('~^' . preg_quote(SITE_URL, '~') . '/(uploads/.+\.webp)$~', $ogImage, $m)) $ogImage = SITE_URL . '/img-jpg.php?f=' . rawurlencode($m[1]);
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['description']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (SITE_NOINDEX): ?><meta name="robots" content="noindex, nofollow"><?php elseif (!empty($page['noindex'])): ?><meta name="robots" content="noindex, follow"><?php else: ?><meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1"><?php endif; ?>

<meta name="geo.region" content="ES-MU">
<meta name="geo.placename" content="Torre Pacheco, Murcia">
<meta name="theme-color" content="#111111">

<meta property="og:type" content="<?= e($page['og_type'] ?? 'website') ?>">
<meta property="og:locale" content="es_ES">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:alt" content="<?= e($page['title']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@aticapublicidad">
<meta name="twitter:title" content="<?= e($page['title']) ?>">
<meta name="twitter:description" content="<?= e($page['description']) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">

<link rel="alternate" type="application/rss+xml" title="Blog de Atica Publicidad" href="<?= SITE_URL ?>/blog/feed.xml">
<link rel="icon" href="/assets/img/logo-icon.png" type="image/png">
<link rel="apple-touch-icon" href="/assets/img/logo-icon.png">
<link rel="preload" href="/assets/fonts/satoshi.woff2" as="font" type="font/woff2" crossorigin>
<?php if (!empty($page['preload_poster'])): ?><link rel="preload" href="/assets/img/hero-trabajos.webp" as="image" fetchpriority="high"><?php endif; ?>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<script>document.documentElement.classList.add('js');
window.ATICA_COOKIES = { v: <?= COOKIE_CONSENT_VERSION ?>, gtm: <?= json_encode(SITE_NOINDEX ? '' : GTM_ID) ?>, ga: <?= json_encode(SITE_NOINDEX ? '' : GA4_ID) ?>, meta: <?= json_encode(SITE_NOINDEX ? '' : META_PIXEL_ID) ?> };
window.dataLayer = window.dataLayer || []; function gtag(){ dataLayer.push(arguments); }
gtag('consent', 'default', { ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied', functionality_storage: 'granted', security_storage: 'granted', wait_for_update: 500 });</script>

<?php
// Datos estructurados: empresa local (se repite en todas las páginas)
$org = [
  '@context' => 'https://schema.org',
  '@type' => ['ProfessionalService', 'AdvertisingAgency'],
  '@id' => SITE_URL . '/#empresa',
  'name' => 'Atica Publicidad y Diseño',
  'alternateName' => 'Atica Publicidad',
  'url' => SITE_URL . '/',
  'logo' => ['@type' => 'ImageObject', 'url' => SITE_URL . '/assets/img/atica_logo6.png', 'width' => 342, 'height' => 56],
  'image' => $ogImage,
  'description' => 'Agencia de publicidad, diseño web, software a medida e inteligencia artificial para empresas de toda España, con sede en Torre Pacheco (Murcia).',
  'telephone' => PHONE_MOBILE_T,
  'email' => EMAIL,
  'priceRange' => '€€',
  'foundingDate' => '2002',
  ...(GEO_LAT !== '' ? ['geo' => ['@type' => 'GeoCoordinates', 'latitude' => GEO_LAT, 'longitude' => GEO_LNG]] : []),
  ...(OPENING_HOURS ? ['openingHoursSpecification' => array_map(fn($h) => ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $h[0], 'opens' => $h[1], 'closes' => $h[2]], OPENING_HOURS)] : []),
  'hasMap' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(ADDRESS_STREET . ', ' . ADDRESS_ZIP . ' ' . ADDRESS_CITY),
  'contactPoint' => [['@type' => 'ContactPoint', 'telephone' => PHONE_MOBILE_T, 'email' => EMAIL, 'contactType' => 'customer service', 'availableLanguage' => ['es'], 'areaServed' => 'ES']],
  'sameAs' => array_values(array_filter(array_merge(SOCIAL_PROFILES, [GBP_URL]))),
  'founder' => ['@type' => 'Person', 'name' => FOUNDER_NAME, 'sameAs' => [FOUNDER_LINKEDIN]],
  'taxID' => 'B73177990',
  'address' => [
    '@type' => 'PostalAddress',
    'streetAddress' => ADDRESS_STREET,
    'addressLocality' => ADDRESS_CITY,
    'postalCode' => ADDRESS_ZIP,
    'addressRegion' => ADDRESS_REGION,
    'addressCountry' => 'ES',
  ],
  'areaServed' => array_merge(
    array_map(fn($n) => ['@type' => 'City', 'name' => $n], ['Torre Pacheco', 'Murcia', 'Cartagena', 'Alicante', 'Elche', 'Torrevieja', 'Orihuela', 'San Javier', 'Los Alcázares']),
    [['@type' => 'AdministrativeArea', 'name' => 'Región de Murcia'], ['@type' => 'AdministrativeArea', 'name' => 'Provincia de Alicante'], ['@type' => 'Country', 'name' => 'España']]
  ),
  'knowsAbout' => array_map(fn($s) => $s['name'], $GLOBALS['SERVICES']),
];
$schemas = array_merge([$org], $page['schema'] ?? []);
foreach ($schemas as $s): ?>
<script type="application/ld+json"><?= json_encode($s, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endforeach; ?>
</head>
