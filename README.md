# Atica Publicidad: web nueva

Web en PHP sin WordPress, con animaciones GSAP. Pruebas en **web.aticapublicidad.com**.

## Subir al hosting
Sube todo el contenido de esta carpeta a la **raíz del subdominio** (no a una subcarpeta), por ejemplo por FTP.
Requisitos: PHP 8 y Apache con `mod_rewrite`.

## Archivos
- `index.php`: home
- `inc/config.php`: teléfonos, email, servicios, zonas y clientes (editar aquí)
- `inc/head.php`: SEO (title, description, schema)
- `assets/`: CSS, JS, imágenes, vídeo y fuentes
- `enviar.php`: formulario de contacto (envía a murcia@aticapublicidad.com y guarda copia en `data/contactos.csv`)

## Mientras esté en pruebas
`SITE_NOINDEX = true` en `inc/config.php` y `robots.txt` bloquean Google, para no duplicar contenido con aticapublicidad.com.
Al publicar en el dominio definitivo: cambiar `SITE_URL`, poner `SITE_NOINDEX = false` y actualizar `robots.txt`.
