<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente
date_default_timezone_set('Europe/Madrid');
header_remove('X-Powered-By');
// Configuración general del sitio
const SITE_NAME   = 'Atica Publicidad';
// Dominio oficial (producción): todas las direcciones canónicas, el sitemap y Google apuntan aquí
const SITE_URL    = 'https://aticapublicidad.com';
// Mientras la web esté en pruebas, no indexar (evita contenido duplicado con aticapublicidad.com)
// Solo se indexa en el dominio oficial. En web.aticapublicidad.com (pruebas) o en local queda oculta a Google.
define('SITE_NOINDEX', !in_array(strtolower($_SERVER['HTTP_HOST'] ?? ''), ['aticapublicidad.com', 'www.aticapublicidad.com'], true));

// Analítica y publicidad. Déjalos vacíos si no los usas: solo se cargan si el visitante los acepta.
const GTM_ID        = '';   // Google Tag Manager (opcional). Si se usa, GA4 se configura dentro de GTM y GA4_ID se ignora
const GA4_ID        = 'G-P45ZT3BS1H'; // Google Analytics 4 (propiedad aticapublicidad.com)
const META_PIXEL_ID = '';   // Píxel de Meta (Facebook/Instagram), ej. '1234567890'
const COOKIE_CONSENT_VERSION = 1;
// Kit Digital: pon true cuando Red.es abra una nueva convocatoria (cambia los textos de la web)
const KIT_DIGITAL_OPEN = false;
// Perfiles en redes sociales y Google Business (ayuda a Google a relacionarlos con la empresa)
const SOCIAL_PROFILES = [
    'https://www.facebook.com/aticapublicidad',
    'https://www.instagram.com/aticapublicidad/',
    'https://x.com/aticapublicidad',
];
// Ficha de Google Business (enlace "Compartir" de la ficha), coordenadas y horario. Vacíos = no se muestran.
const GBP_URL = '';
const GEO_LAT = '';   // ej. '37.74350'
const GEO_LNG = '';   // ej. '-0.95390'
// Horario: [días, abre, cierra]. Ej.: [['Monday','Tuesday','Wednesday','Thursday','Friday'], '09:00', '14:00'], [[...], '16:30', '19:30']
const OPENING_HOURS = [
    [['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], '09:00', '14:00'],
    [['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], '16:00', '20:00'],
];
// Perfil personal del responsable (se indica a Google como fundador, no como cuenta de la empresa)
const FOUNDER_NAME     = 'Juan Albaladejo';
const FOUNDER_LINKEDIN = 'https://www.linkedin.com/in/juan-albaladejo-b7b4411b'; // súbelo si cambian las categorías: vuelve a pedir el consentimiento

const PHONE_MOBILE   = '+34 679 16 98 45';
const PHONE_MOBILE_T = '+34679169845';
const PHONE_FIXED    = '+34 968 58 57 66';
const PHONE_FIXED_T  = '+34968585766';
const WHATSAPP       = '34679169845';
const EMAIL          = 'murcia@aticapublicidad.com';
const ADDRESS_STREET = 'Vereda de Orihuela, 33';
const ADDRESS_CITY   = 'Torre Pacheco';
const ADDRESS_ZIP    = '30700';
const ADDRESS_REGION = 'Murcia';

function asset(string $path): string {
    $file = __DIR__ . '/../assets/' . $path;
    $v = is_file($file) ? filemtime($file) : 1;
    return '/assets/' . $path . '?v=' . $v;
}

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Servicios por defecto (la primera vez se copian a la base de datos; después se editan en el panel)
$SERVICES_DEFAULT = [
    ['slug' => 'diseno-web',          'name' => 'Diseño web',            'short' => 'Webs y tiendas online rápidas, a medida y preparadas para aparecer en Google.', 'img' => 'assets/img/disenio_web2.webp'],
    ['slug' => 'software-a-medida',    'name' => 'Software a medida','short' => 'Aplicaciones web para gestionar cualquier negocio: reservas, clientes, pedidos, alquileres, inmuebles...', 'img' => 'assets/img/desarrollo_plataformas.webp'],
    ['slug' => 'chatbot-ia',          'name' => 'Chatbot con IA',        'short' => 'Un asistente que atiende a tus clientes 24/7 en tu web y WhatsApp, y te pasa los contactos.', 'img' => 'assets/img/kit-digital.webp'],
    ['slug' => 'automatizacion-ia',   'name' => 'Automatización con IA', 'short' => 'Presupuestos, correos, facturas y tareas repetitivas que se hacen solas. Sin que sepas programar.', 'img' => 'assets/img/services2-1.webp'],
    ['slug' => 'apps-moviles',        'name' => 'Apps móviles',          'short' => 'Tu app para iPhone y Android. Nosotros la diseñamos y publicamos; tú solo la usas.', 'img' => 'assets/img/quienes_atica.webp'],
    ['slug' => 'marketing-digital',   'name' => 'Marketing digital y SEO','short' => 'Posicionamiento en Google, redes sociales y campañas para conseguir clientes.', 'img' => 'assets/img/topproject.webp'],
    ['slug' => 'diseno-grafico',      'name' => 'Diseño gráfico y branding','short' => 'Logotipos, identidad corporativa y diseño editorial que hacen única tu marca.', 'img' => 'assets/img/atica_disenio.webp'],
    ['slug' => 'imprenta-rotulacion', 'name' => 'Imprenta y rotulación', 'short' => 'Catálogos, flyers, tarjetas, rótulos, señalización y stands para ferias.', 'img' => 'assets/img/disenio_editorial_atica.webp'],
    ['slug' => 'hosting-dominios',    'name' => 'Hosting y dominios',    'short' => 'Alojamiento rápido y seguro para tu web y tu correo. Nos encargamos de todo.', 'img' => 'assets/img/hosting_nube_atica.webp'],
];

require_once __DIR__ . '/db.php';
$SERVICES = get_services();
require_once __DIR__ . '/seo.php';
