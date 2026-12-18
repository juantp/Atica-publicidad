<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente
/**
 * Títulos y descripciones para Google de las páginas fijas.
 * Estos son los valores por defecto; desde el panel (SEO) se pueden cambiar sin tocar código.
 */
function seo_defaults(): array {
    static $list = null;
    if ($list) return $list;
    $list = [
        '/' => ['Inicio', 'Diseño Web, Software a Medida e IA en Murcia | Atica', 'Diseño web, software a medida e inteligencia artificial para empresas de Murcia y Alicante. Desde Torre Pacheco, más de 20 años creando webs y aplicaciones.'],
        '/agencia/' => ['Agencia', 'Agencia de Publicidad en Torre Pacheco desde 2002 · Atica', 'Agencia de publicidad, diseño y tecnología en Torre Pacheco (Murcia) desde 2002. Creamos marcas, webs y software para empresas de toda España.'],
        '/servicios/' => ['Servicios', 'Servicios de Diseño Web, Software e IA en Murcia | Atica', 'Diseño web, software a medida, IA, apps, marketing, diseño gráfico, imprenta y hosting. Todo lo que tu empresa necesita en una sola agencia.'],
        '/proyectos/' => ['Proyectos', 'Proyectos de Diseño Web, Branding y Software | Atica', 'Webs, tiendas online, aplicaciones a medida, identidad corporativa y campañas que hemos realizado para empresas y ayuntamientos. Descubre nuestros trabajos.'],
        '/blog/' => ['Blog', 'Blog de Marketing, Diseño Web e IA | Atica Publicidad', 'Consejos prácticos sobre diseño web, marketing digital, SEO, software a medida e inteligencia artificial para pymes y autónomos.'],
        '/kit-digital/' => ['Kit Digital', 'Kit Digital: Agente Digitalizador Oficial | Atica Publicidad', 'Kit Digital 2026: estado de las ayudas. Somos Agente Digitalizador oficial; apúntate y te avisamos cuando se abra la nueva convocatoria de Red.es.'],
        '/contacto/' => ['Contacto', 'Contacto y Presupuesto sin Compromiso | Atica Publicidad', 'Cuéntanos tu proyecto de diseño web, software, IA o marketing y te respondemos en menos de 24 horas. Teléfono, WhatsApp, email y formulario.'],
        '/aviso-legal/' => ['Aviso legal', 'Aviso Legal | Atica Publicidad', 'Aviso legal y condiciones de uso del sitio web de Atica Publicidad y Diseño.'],
        '/politica-de-privacidad/' => ['Privacidad', 'Política de Privacidad | Atica Publicidad', 'Cómo tratamos tus datos personales en Atica Publicidad y Diseño y cómo ejercer tus derechos.'],
        '/politica-de-cookies/' => ['Cookies', 'Política de Cookies | Atica Publicidad', 'Información sobre las cookies que utiliza el sitio web de Atica Publicidad y Diseño.'],
    ];
    foreach (zones() as $slug => $z) $list['/' . $slug . '/'] = ['Zona: ' . (isset($z['topic']) ? $z['topic'] . ' en ' : '') . $z['name'], $z['seo_title'], $z['seo_desc']];
    foreach (require __DIR__ . '/services-content.php' as $slug => $c) {
        $name = '';
        foreach ($GLOBALS['SERVICES_DEFAULT'] as $s) if ($s['slug'] === $slug) $name = $s['name'];
        $list['/servicios/' . $slug . '/'] = ['Servicio: ' . $name, $c['seo_title'], $c['seo_desc']];
    }
    return $list;
}

/** Título y descripción de una página fija (valor del panel si existe, si no el de por defecto) */
function page_meta(string $path): array {
    $d = seo_defaults()[$path] ?? ['', SITE_NAME, ''];
    $title = $d[1]; $desc = $d[2];
    try {
        $st = db()->prepare('SELECT title, description FROM seo_pages WHERE path = ?');
        $st->execute([$path]);
        if ($o = $st->fetch()) {
            if (trim($o['title']) !== '') $title = $o['title'];
            if (trim($o['description']) !== '') $desc = $o['description'];
        }
    } catch (Throwable $e) {}
    return ['title' => $title, 'description' => $desc, 'path' => $path];
}

/** Migas de pan en formato schema.org */
function breadcrumb_schema(array $items): array {
    $list = [];
    foreach (array_values($items) as $i => [$name, $url]) {
        $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => SITE_URL . $url];
    }
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

/** Páginas de zona (SEO local) */
function zones(): array {
    static $z = null;
    return $z ??= require __DIR__ . '/zones-content.php';
}

/** Solo las páginas de ciudad (sin las de servicio + ciudad, como «Software a medida en Murcia») */
function city_zones(): array {
    return array_filter(zones(), fn($z) => !isset($z['topic']));
}
