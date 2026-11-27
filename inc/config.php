<?php
// Configuración general del sitio
const SITE_NAME   = 'Atica Publicidad';
const SITE_URL    = 'https://web.aticapublicidad.com';
// Mientras la web esté en pruebas, no indexar (evita contenido duplicado con aticapublicidad.com)
const SITE_NOINDEX = true;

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

// Servicios (se usan en menú, home, círculo y páginas de servicio)
$SERVICES = [
    ['slug' => 'diseno-web',          'name' => 'Diseño web',            'short' => 'Webs y tiendas online rápidas, a medida y preparadas para aparecer en Google.', 'img' => 'disenio_web2.webp', 'new' => false],
    ['slug' => 'aplicaciones-gestion','name' => 'Aplicaciones de gestión','short' => 'Software a medida: reservas, alquileres, inmuebles, hostelería. Tu empresa, en un panel.', 'img' => 'desarrollo_plataformas.webp', 'new' => true],
    ['slug' => 'chatbot-ia',          'name' => 'Chatbot con IA',        'short' => 'Un asistente que atiende a tus clientes 24/7 en tu web y WhatsApp, y te pasa los contactos.', 'img' => 'kit-digital.webp', 'new' => true],
    ['slug' => 'automatizacion-ia',   'name' => 'Automatización con IA', 'short' => 'Presupuestos, correos, facturas y tareas repetitivas que se hacen solas. Sin que sepas programar.', 'img' => 'services2-1.webp', 'new' => true],
    ['slug' => 'apps-moviles',        'name' => 'Apps móviles',          'short' => 'Tu app para iPhone y Android. Nosotros la diseñamos y publicamos; tú solo la usas.', 'img' => 'quienes_atica.webp', 'new' => true],
    ['slug' => 'marketing-digital',   'name' => 'Marketing digital y SEO','short' => 'Posicionamiento en Google, redes sociales y campañas para conseguir clientes.', 'img' => 'topproject.webp', 'new' => false],
    ['slug' => 'diseno-grafico',      'name' => 'Diseño gráfico y branding','short' => 'Logotipos, identidad corporativa y diseño editorial que hacen única tu marca.', 'img' => 'atica_disenio.webp', 'new' => false],
    ['slug' => 'imprenta-rotulacion', 'name' => 'Imprenta y rotulación', 'short' => 'Catálogos, flyers, tarjetas, rótulos, señalización y stands para ferias.', 'img' => 'disenio_editorial_atica.webp', 'new' => false],
    ['slug' => 'audiovisual',         'name' => 'Vídeo y fotografía',    'short' => 'Vídeo corporativo, spots para campañas y fotografía profesional de producto.', 'img' => 'hero-poster.webp', 'new' => false],
    ['slug' => 'hosting-dominios',    'name' => 'Hosting y dominios',    'short' => 'Alojamiento rápido y seguro para tu web y tu correo. Nos encargamos de todo.', 'img' => 'hosting_nube_atica.webp', 'new' => false],
];

// Zonas para SEO local
$ZONES_MURCIA   = ['Murcia', 'Cartagena', 'Torre Pacheco', 'San Javier', 'San Pedro del Pinatar', 'Los Alcázares', 'Fuente Álamo', 'Lorca', 'Molina de Segura', 'Mazarrón', 'Águilas', 'La Manga'];
$ZONES_ALICANTE = ['Alicante', 'Elche', 'Orihuela', 'Torrevieja', 'Pilar de la Horadada', 'Orihuela Costa', 'Benidorm', 'Santa Pola', 'Elda', 'Alcoy'];

$CLIENTS = [
    ['Ayuntamiento de Torre Pacheco', 'ayuntamientotp-atica.webp'],
    ['Florette', 'florette-atica.webp'],
    ['Hida', 'hida-atica.webp'],
    ['El Barranquillo', 'elbarranquillo-atica.webp'],
    ['Inmopolt', 'inmopolt-atica.webp'],
    ['OEL Construcciones', 'oel.webp'],
    ['Aquario Celebraciones', 'aquario_atica.webp'],
    ['Miramar La Ribera', 'miramar.webp'],
    ['La Tropical', 'tropical_atica.webp'],
    ['Prometeo', 'prometeo_atica.webp'],
];
