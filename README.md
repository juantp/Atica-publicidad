# Atica Publicidad: web nueva

Web en PHP (sin WordPress) con animaciones GSAP y panel de gestión propio.
Pruebas en **web.aticapublicidad.com**.

## Subir al hosting (Plesk)
- Git → repositorio `juantp/atica-publicidad`, rama `main`, ruta de implementación = **raíz del subdominio**.
- Requisitos: PHP 8.1 o superior con SQLite y GD (vienen activados en Plesk), Apache con `mod_rewrite`.
- La carpeta `data/` (base de datos) y `uploads/` necesitan permiso de escritura para PHP (en Plesk ya lo tienen por defecto).

## Panel de gestión: `/admin/`
**Primer acceso:**
1. Entra en `https://web.aticapublicidad.com/admin/`.
2. En Plesk → Administrador de archivos, abre `data/codigo-instalacion.txt` y copia el código.
3. Pégalo en el formulario, pon tu email y una contraseña (mín. 10 caracteres).

**Qué gestiona:**
- **Contactos:** cada formulario de la web llega aquí (además de por email). Estados: nuevo, contactado, presupuesto, cliente, descartado; notas internas, exportación a Excel.
- **Trabajos:** título, textos, imagen principal, galería, categorías, ⭐ destacado en portada y orden.
- **Categorías** de trabajos.
- **Logos de clientes:** subir, ocultar y ordenar arrastrando.
- **Blog:** artículos con imagen, fecha (se pueden programar) y datos SEO.

La primera vez que se abre la web se crea la base de datos con los 29 trabajos, 18 logos, 5 categorías y 3 artículos de la web actual (`inc/seed.json`).

## Archivos
- `index.php` home · `proyectos.php` / `proyecto.php` · `blog.php` / `post.php` · `contacto.php` · `404.php` · `sitemap.php` (`/sitemap.xml`)
- `inc/config.php`: teléfonos, email, servicios · `inc/db.php`: base de datos · `inc/head.php`: SEO y schema
- `admin/`: panel · `enviar.php`: formulario de contacto
- `assets/`: CSS, JS, imágenes, vídeo y fuente Satoshi

## Mientras esté en pruebas
`SITE_NOINDEX = true` en `inc/config.php` y `robots.txt` bloquean Google.
Al publicar en el dominio definitivo: cambiar `SITE_URL`, poner `SITE_NOINDEX = false` y en `robots.txt` permitir todo y añadir `Sitemap: https://aticapublicidad.com/sitemap.xml`.

## SEO
- **Título y descripción de cada página fija** (inicio, agencia, servicios, cada servicio, Kit Digital, contacto, blog, legales): Panel → **SEO**. Si dejas un campo vacío se usa el texto por defecto (`inc/seo.php` y `inc/services-content.php`).
- **Trabajos y artículos:** apartado SEO dentro de cada uno en el panel.
- **Schema (datos estructurados):** automático. Empresa local en todas las páginas; Service + FAQPage en cada servicio; BlogPosting en artículos; CreativeWork en trabajos; BreadcrumbList en todas.
- **Mapa del sitio:** `/sitemap.xml`, se genera solo.

## Cookies
- Aviso con **Aceptar todas / Rechazar todas / Configurar** (mismo peso visual, criterio AEPD) y panel por categorías: necesarias, análisis, publicidad y contenido de terceros.
- La decisión se guarda 12 meses en la cookie `atica_consent`; se reabre desde «Configurar cookies» en el pie o en la política de cookies.
- Cada decisión queda registrada (fecha, elección e IP anonimizada). Exportable desde el panel → Inicio → «Consentimientos de cookies».
- Para activar Google Analytics o el píxel de Meta: rellena `GA4_ID` o `META_PIXEL_ID` en `inc/config.php`. Solo se cargan si el visitante lo acepta (Google Consent Mode v2 incluido).
- Títulos y descripciones SEO iniciales de trabajos y artículos: `inc/seo-content.php` (se copian una vez a la base de datos, solo en campos vacíos).
- `robots.txt` es dinámico (`robots.php`): bloquea Google mientras `SITE_NOINDEX = true` y lo abre con el sitemap al publicar.
- Redes sociales de la empresa para Google: `SOCIAL_PROFILES` en `inc/config.php`.

## Antispam del formulario
Campos trampa, ficha firmada con tiempo mínimo de relleno, comprobación de interacción real, límite de envíos por IP y filtro de contenido. Los mensajes sospechosos se guardan en Contactos → «Spam» y no envían email.

## Kit Digital
- `KIT_DIGITAL_OPEN` en `inc/config.php`: `false` = sin convocatoria (muestra la lista de espera); `true` = convocatoria abierta (cambia los textos y el botón).
- Los inscritos llegan a Contactos con el servicio «Kit Digital – lista de espera». En el panel: aviso con acceso directo a la lista, «Copiar emails» (para pegarlos en CCO) y exportación a Excel solo de esa lista.
