<?php
// Recibe el formulario de contacto y lo envía por email
require __DIR__ . '/inc/config.php';
header('Content-Type: application/json; charset=utf-8');

function respond(bool $ok, string $message): void {
    echo json_encode(['ok' => $ok, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

require __DIR__ . '/inc/antispam.php';
require __DIR__ . '/inc/mailer.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(false, 'Método no permitido.');
const OK_MSG = '¡Gracias! Te contestamos en menos de 24 horas.';

$clean = fn($k) => trim(str_replace(["\r", "\n"], ' ', (string)($_POST[$k] ?? '')));
$nombre   = $clean('nombre');
$telefono = $clean('telefono');
$email    = $clean('email');
$servicio = $clean('servicio');
$empresa  = mb_substr($clean('empresa'), 0, 120);
$tipo     = mb_substr($clean('tipo'), 0, 60);
$mensaje  = trim((string)($_POST['mensaje'] ?? ''));
$textoCliente = $mensaje; // lo que escribió, sin añadidos
// Solo se aceptan servicios de la lista (evita textos inventados)
$validos = array_merge(array_column($SERVICES, 'name'), ['Kit Digital', 'No lo tengo claro', 'Kit Digital – lista de espera']);
if (!in_array($servicio, $validos, true)) $servicio = '';
// Campos extra del formulario de contacto completo
$extra = [];
foreach (['tipo' => 'Tipo de negocio', 'empresa' => 'Empresa'] as $k => $label) {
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

// Guardar en el panel (Contactos), aunque falle el correo
$pagina = (string)(parse_url((string)($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_PATH) ?: '');
$leadId = 0;
try {
    db()->prepare("INSERT INTO leads (created_at, name, phone, email, service, message, page) VALUES (datetime('now','localtime'),?,?,?,?,?,?)")
        ->execute([$nombre, $telefono, $email, $servicio, $mensaje, $pagina]);
    $leadId = (int)db()->lastInsertId();
} catch (Throwable $e) {
    error_log('Atica leads: ' . $e->getMessage());
}

$datos = ['nombre' => $nombre, 'email' => $email, 'telefono' => $telefono, 'empresa' => $empresa, 'tipo' => $tipo,
          'servicio' => $isKitList ? '' : $servicio, 'mensaje' => $textoCliente, 'pagina' => $pagina, 'kit' => $isKitList];
$sent = mail_lead_internal($datos, $leadId);
mail_lead_client($datos);
if ($isKitList) respond(true, '¡Apuntado! Te avisaremos en cuanto se abra la nueva convocatoria del Kit Digital.');
respond(true, $sent ? '¡Gracias! Te contestamos en menos de 24 horas.' : '¡Recibido! Te contestamos en menos de 24 horas.');
