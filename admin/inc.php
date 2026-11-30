<?php
// Utilidades del panel: sesión, seguridad, subida de imágenes y plantilla
require_once __DIR__ . '/../inc/config.php';

session_name('atica_admin');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
header('X-Robots-Tag: noindex, nofollow');

const LEAD_STATUSES = [
    'nuevo' => 'Nuevo', 'contactado' => 'Contactado', 'presupuesto' => 'Presupuesto enviado',
    'cliente' => 'Cliente', 'descartado' => 'Descartado',
];

function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }
function check_csrf(): void {
    if (!hash_equals(csrf(), $_POST['csrf'] ?? '')) { http_response_code(400); exit('Sesión caducada. Vuelve atrás y recarga la página.'); }
}
function json_out(array $data): void { header('Content-Type: application/json; charset=utf-8'); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function user(): ?array { return $_SESSION['user'] ?? null; }
function flash(?string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $m;
}
function go(string $q): void { header('Location: /admin/?' . $q); exit; }
function post(string $k, string $d = ''): string { return trim((string)($_POST[$k] ?? $d)); }

/** Código de instalación: se genera en el servidor (data/) y no está en el repositorio */
function setup_code(): string {
    $f = __DIR__ . '/../data/codigo-instalacion.txt';
    if (!is_file($f)) file_put_contents($f, strtoupper(bin2hex(random_bytes(4))) . "\n");
    return trim(file_get_contents($f));
}

/**
 * Sube una imagen, la convierte a WebP y la redimensiona.
 * Devuelve la ruta relativa (uploads/...) o null si no se subió nada.
 */
function upload_image(array $f, string $folder, int $maxW = 1800): ?string {
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Error al subir la imagen (código ' . $f['error'] . '). Puede que sea demasiado grande.');
    $info = @getimagesize($f['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) {
        throw new RuntimeException('Formato no válido. Usa JPG, PNG o WebP.');
    }
    $dir = __DIR__ . '/../uploads/' . $folder;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $base = slugify(pathinfo($f['name'], PATHINFO_FILENAME)) . '-' . substr(bin2hex(random_bytes(3)), 0, 6);

    if (function_exists('imagewebp')) {
        $src = match ($info[2]) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($f['tmp_name']),
            IMAGETYPE_PNG  => imagecreatefrompng($f['tmp_name']),
            IMAGETYPE_WEBP => imagecreatefromwebp($f['tmp_name']),
            IMAGETYPE_GIF  => imagecreatefromgif($f['tmp_name']),
        };
        [$w, $h] = [$info[0], $info[1]];
        if ($w > $maxW) {
            $nh = (int)round($h * $maxW / $w);
            $dst = imagecreatetruecolor($maxW, $nh);
            imagealphablending($dst, false); imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxW, $nh, $w, $h);
            $src = $dst;
        } else {
            imagepalettetotruecolor($src); imagealphablending($src, false); imagesavealpha($src, true);
        }
        imagewebp($src, "$dir/$base.webp", 80);
        return "uploads/$folder/$base.webp";
    }
    $ext = image_type_to_extension($info[2], false);
    move_uploaded_file($f['tmp_name'], "$dir/$base.$ext");
    return "uploads/$folder/$base.$ext";
}

/** Reorganiza $_FILES['x'] múltiple en una lista de ficheros */
function files_list(string $key): array {
    if (empty($_FILES[$key]['name']) || !is_array($_FILES[$key]['name'])) return [];
    $out = [];
    foreach ($_FILES[$key]['name'] as $i => $n) {
        $out[] = ['name' => $n, 'tmp_name' => $_FILES[$key]['tmp_name'][$i], 'error' => $_FILES[$key]['error'][$i], 'size' => $_FILES[$key]['size'][$i]];
    }
    return $out;
}

function delete_upload(?string $file): void {
    if (!$file || !str_starts_with($file, 'uploads/')) return;
    $path = realpath(__DIR__ . '/../' . $file);
    $root = realpath(__DIR__ . '/../uploads');
    if ($path && $root && str_starts_with($path, $root)) @unlink($path);
}

function unique_slug(string $table, string $slug, int $id = 0): string {
    $base = $slug; $n = 2;
    while (true) {
        $st = db()->prepare("SELECT COUNT(*) FROM $table WHERE slug = ? AND id <> ?");
        $st->execute([$slug, $id]);
        if (!$st->fetchColumn()) return $slug;
        $slug = $base . '-' . $n++;
    }
}

function layout_start(string $title, string $active = ''): void {
    $newLeads = user() ? (int)db()->query("SELECT COUNT(*) FROM leads WHERE status = 'nuevo'")->fetchColumn() : 0;
    $nav = [
        'dashboard' => ['Inicio', ''], 'leads' => ['Contactos', $newLeads ?: ''], 'projects' => ['Trabajos', ''],
        'categories' => ['Categorías', ''], 'services' => ['Servicios', ''], 'clients' => ['Logos de clientes', ''], 'posts' => ['Blog', ''], 'seo' => ['SEO', ''],
    ];
    ?><!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow"><title><?= e($title) ?> · Panel Atica</title>
<link rel="icon" href="/assets/img/logo-icon.png"><link rel="stylesheet" href="/admin/admin.css?v=<?= filemtime(__DIR__ . '/admin.css') ?>"></head>
<body class="<?= user() ? 'in' : 'out' ?>">
<?php if (user()): ?>
<aside class="side">
  <a class="side-brand" href="/admin/"><img src="/assets/img/atica_logo6.png" alt="Atica"><span>Panel</span></a>
  <nav><?php foreach ($nav as $k => [$label, $badge]): ?>
    <a href="/admin/?p=<?= $k ?>" class="<?= $active === $k ? 'on' : '' ?>"><?= $label ?><?php if ($badge): ?><b><?= $badge ?></b><?php endif; ?></a>
  <?php endforeach; ?></nav>
  <div class="side-foot">
    <a href="/" target="_blank">Ver la web ↗</a>
    <a href="/admin/?p=account">Mi cuenta</a>
    <a href="/admin/?p=logout">Salir</a>
  </div>
</aside>
<?php endif; ?>
<main class="main">
<?php if ($m = flash()): ?><div class="flash"><?= e($m) ?></div><?php endif;
}

function layout_end(): void { ?>
</main>
<script>
document.querySelectorAll('[data-confirm]').forEach(el => el.addEventListener('click', e => { if (!confirm(el.dataset.confirm)) e.preventDefault(); }));
document.querySelectorAll('[data-slug-from]').forEach(slug => {
  const src = document.querySelector(slug.dataset.slugFrom); if (!src) return;
  let touched = slug.value !== '';
  slug.addEventListener('input', () => touched = true);
  src.addEventListener('input', () => { if (!touched) slug.value = src.value.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); });
});
// Aviso flotante
const toast = (msg, ok = true) => {
  let t = document.querySelector('.toast'); if (!t) { t = document.createElement('div'); t.className = 'toast'; document.body.append(t); }
  t.textContent = msg; t.classList.toggle('err', !ok); t.classList.add('show'); clearTimeout(t._h); t._h = setTimeout(() => t.classList.remove('show'), 2200);
};
const post = (data) => { const fd = new FormData(); fd.append('csrf', '<?= csrf() ?>'); Object.entries(data).forEach(([k, v]) => [].concat(v).forEach(x => fd.append(k + (Array.isArray(v) ? '[]' : ''), x)));
  return fetch('/admin/', { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } }).then(r => r.json()); };

// Botones que guardan al momento (categorías, destacado, publicado)
document.addEventListener('click', e => {
  const b = e.target.closest('[data-ajax]'); if (!b) return;
  e.preventDefault(); b.disabled = true;
  post({ action: b.dataset.ajax, id: b.dataset.id, cat: b.dataset.cat || '', field: b.dataset.field || '' }).then(r => {
    b.classList.toggle('on', r.on);
    if (b.dataset.on) b.textContent = r.on ? b.dataset.on : b.dataset.off;
    if (b.dataset.field === 'published') b.closest('.pcard').classList.toggle('off', !r.on);
    toast(r.msg);
  }).catch(() => toast('No se ha podido guardar', false)).finally(() => b.disabled = false);
});

// Ordenar arrastrando (trabajos y logos)
const sortBox = document.querySelector('[data-sort]');
if (sortBox) {
  const js = document.createElement('script'); js.src = '/admin/vendor/Sortable.min.js';
  js.onload = () => Sortable.create(sortBox, {
    animation: 220, easing: 'cubic-bezier(.22,1,.36,1)', ghostClass: 'sort-ghost', chosenClass: 'sort-chosen', dragClass: 'sort-drag',
    filter: 'button', preventOnFilter: false, delayOnTouchOnly: true, delay: 150,
    onEnd: (ev) => { if (ev.oldIndex === ev.newIndex) return;
      post({ action: sortBox.dataset.sort, order: [...sortBox.children].map(c => c.dataset.id) }).then(r => toast(r.msg)).catch(() => toast('No se ha podido guardar el orden', false)); },
  });
  document.head.append(js);
}

// Editor de texto con formato (negrita, cursiva, títulos, listas, enlaces)
if (document.querySelector('[data-editor]')) {
  const css = document.createElement('link'); css.rel = 'stylesheet'; css.href = '/admin/vendor/quill.snow.css'; document.head.append(css);
  const js = document.createElement('script'); js.src = '/admin/vendor/quill.js';
  js.onload = () => document.querySelectorAll('[data-editor]').forEach(el => {
    const field = el.parentNode.querySelector('textarea[name="' + el.dataset.editor + '"]');
    const q = new Quill(el, {
      theme: 'snow',
      placeholder: 'Escribe o pega aquí el texto…',
      modules: { toolbar: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline'], [{ list: 'ordered' }, { list: 'bullet' }], ['blockquote', 'link'], ['clean']] },
      formats: ['header', 'bold', 'italic', 'underline', 'strike', 'list', 'blockquote', 'link'],
    });
    el.closest('form').addEventListener('submit', () => { field.value = q.getLength() > 1 ? q.getSemanticHTML() : ''; });
  });
  document.head.append(js);
}
document.querySelectorAll('input[type=file][data-preview]').forEach(inp => inp.addEventListener('change', () => {
  const box = document.querySelector(inp.dataset.preview); if (!box) return; box.innerHTML = '';
  [...inp.files].forEach(f => { const i = new Image(); i.src = URL.createObjectURL(f); box.append(i); });
}));
</script>
</body></html>
<?php }
