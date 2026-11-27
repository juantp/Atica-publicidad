<?php
// Recibe el formulario de contacto y lo envía por email
require __DIR__ . '/inc/config.php';
header('Content-Type: application/json; charset=utf-8');

function respond(bool $ok, string $message): void {
    echo json_encode(['ok' => $ok, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(false, 'Método no permitido.');
if (!empty($_POST['website'])) respond(true, '¡Gracias! Te contestamos en menos de 24 horas.'); // antispam

$clean = fn($k) => trim(str_replace(["\r", "\n"], ' ', (string)($_POST[$k] ?? '')));
$nombre   = $clean('nombre');
$telefono = $clean('telefono');
$email    = $clean('email');
$servicio = $clean('servicio');
$mensaje  = trim((string)($_POST['mensaje'] ?? ''));
// Campos extra del formulario de contacto completo
$extra = [];
foreach (['empresa' => 'Empresa', 'web' => 'Web actual', 'objetivo' => 'Objetivo', 'presupuesto' => 'Inversión orientativa'] as $k => $label) {
    if (($v = $clean($k)) !== '') $extra[] = "$label: $v";
}
if ($extra) $mensaje = implode("\n", $extra) . "\n\n" . $mensaje;

if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) respond(false, 'Revisa tu nombre y tu email.');
if (empty($_POST['privacidad'])) respond(false, 'Debes aceptar la política de privacidad.');
if (mb_strlen($mensaje) > 5000) respond(false, 'El mensaje es demasiado largo.');

$body = "Nuevo contacto desde la web\n\n"
      . "Nombre: $nombre\nTeléfono: $telefono\nEmail: $email\nServicio: $servicio\n\nMensaje:\n$mensaje\n\n"
      . "Página: " . ($_SERVER['HTTP_REFERER'] ?? '-') . "\nFecha: " . date('d/m/Y H:i');

$headers = [
    'From: Web Atica <no-reply@aticapublicidad.com>',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
];
$subject = '=?UTF-8?B?' . base64_encode("Nuevo contacto web: $servicio - $nombre") . '?=';

// Guardar en el panel (Contactos), aunque falle el correo
try {
    db()->prepare("INSERT INTO leads (created_at, name, phone, email, service, message, page) VALUES (datetime('now','localtime'),?,?,?,?,?,?)")
        ->execute([$nombre, $telefono, $email, $servicio, $mensaje, (string)($_SERVER['HTTP_REFERER'] ?? '')]);
} catch (Throwable $e) {
    error_log('Atica leads: ' . $e->getMessage());
}

$sent = @mail(EMAIL, $subject, $body, implode("\r\n", $headers));
respond(true, $sent ? '¡Gracias! Te contestamos en menos de 24 horas.' : '¡Recibido! Te contestamos en menos de 24 horas.');
