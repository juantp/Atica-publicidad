<?php
// Recibe el formulario de contacto y lo envía por email
require __DIR__ . '/inc/config.php';
header('Content-Type: application/json; charset=utf-8');

function respond(bool $ok, string $message): void {
    echo json_encode(['ok' => $ok, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

require __DIR__ . '/inc/antispam.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(false, 'Método no permitido.');
const OK_MSG = '¡Gracias! Te contestamos en menos de 24 horas.';

$clean = fn($k) => trim(str_replace(["\r", "\n"], ' ', (string)($_POST[$k] ?? '')));
$nombre   = $clean('nombre');
$telefono = $clean('telefono');
$email    = $clean('email');
$servicio = $clean('servicio');
$mensaje  = trim((string)($_POST['mensaje'] ?? ''));
// Campos extra del formulario de contacto completo
$extra = [];
foreach (['tipo' => 'Tipo de negocio', 'empresa' => 'Empresa', 'web' => 'Web actual', 'objetivo' => 'Objetivo', 'presupuesto' => 'Inversión orientativa'] as $k => $label) {
    if (($v = $clean($k)) !== '') $extra[] = "$label: $v";
}
if ($extra) $mensaje = trim(implode("\n", $extra) . "\n\n" . $mensaje);

if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) respond(false, 'Revisa tu nombre y tu email.');
if (empty($_POST['privacidad'])) respond(false, 'Debes aceptar la política de privacidad.');
$isKitList = $servicio === 'Kit Digital – lista de espera';
if ($isKitList) $mensaje = trim($mensaje . "\n\nQuiere que le avisemos cuando se abra la nueva convocatoria del Kit Digital.");
if (mb_strlen($mensaje) > 5000) respond(false, 'El mensaje es demasiado largo.');

// Antispam
$verdict = antispam_check($_POST, $mensaje, $nombre, $email);
if ($verdict === 'bot') respond(true, OK_MSG);   // se descarta sin dar pistas al robot
if ($verdict === 'rate') respond(false, 'Has enviado varios mensajes seguidos. Espera unos minutos o escríbenos por WhatsApp.');
if ($verdict === 'spam') {
    // Se guarda como Spam en el panel (por si fuera un mensaje real) y no se envía email
    try {
        db()->prepare("INSERT INTO leads (created_at, name, phone, email, service, message, page, status) VALUES (datetime('now','localtime'),?,?,?,?,?,?,'spam')")
            ->execute([$nombre, $telefono, $email, $servicio, $mensaje, (string)($_SERVER['HTTP_REFERER'] ?? '')]);
    } catch (Throwable $e) {}
    respond(true, OK_MSG);
}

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
if ($isKitList) respond(true, '¡Apuntado! Te avisaremos en cuanto se abra la nueva convocatoria del Kit Digital.');
respond(true, $sent ? '¡Gracias! Te contestamos en menos de 24 horas.' : '¡Recibido! Te contestamos en menos de 24 horas.');
