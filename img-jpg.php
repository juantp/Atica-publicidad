<?php
// Devuelve una imagen de /uploads en JPG (Instagram no acepta WebP al publicar automáticamente). Se guarda en caché.
$f = (string)($_GET['f'] ?? '');
$root = realpath(__DIR__ . '/uploads');
$src = realpath(__DIR__ . '/' . ltrim($f, '/'));
if (!$src || !$root || !str_starts_with($src, $root) || !preg_match('~\.(webp|png|jpe?g)$~i', $src)) { http_response_code(404); exit; }
$cacheDir = __DIR__ . '/uploads/_jpg';
if (!is_dir($cacheDir)) @mkdir($cacheDir, 0755, true);
$out = $cacheDir . '/' . md5($src . filemtime($src)) . '.jpg';
if (!is_file($out)) {
    $im = match (strtolower(pathinfo($src, PATHINFO_EXTENSION))) {
        'webp' => @imagecreatefromwebp($src), 'png' => @imagecreatefrompng($src), default => @imagecreatefromjpeg($src),
    };
    if (!$im) { http_response_code(500); exit; }
    $bg = imagecreatetruecolor(imagesx($im), imagesy($im));
    imagefill($bg, 0, 0, imagecolorallocate($bg, 255, 255, 255));
    imagecopy($bg, $im, 0, 0, 0, 0, imagesx($im), imagesy($im));
    imagejpeg($bg, $out, 88);
}
header('Content-Type: image/jpeg');
header('Cache-Control: public, max-age=31536000');
readfile($out);
