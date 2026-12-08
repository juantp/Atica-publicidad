<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente
/**
 * Correos de los formularios con diseño (HTML + texto plano de respaldo).
 * - mail_lead_internal(): aviso a Atica con todos los datos.
 * - mail_lead_client(): confirmación al cliente. Por seguridad NO repite el mensaje que escribió
 *   (evita que alguien use el formulario para enviar spam a terceros).
 */

function mail_send(string $to, string $subject, string $html, string $text, string $replyTo = ''): bool {
    $boundary = 'atica_' . bin2hex(random_bytes(8));
    $headers = [
        'MIME-Version: 1.0',
        'From: =?UTF-8?B?' . base64_encode('Atica Publicidad') . '?= <' . EMAIL . '>',
        'Reply-To: ' . ($replyTo ?: EMAIL),
        'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
        'X-Mailer: Atica Web',
    ];
    $body = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
          . chunk_split(base64_encode($text))
          . "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
          . chunk_split(base64_encode($html))
          . "--$boundary--";
    $subj = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    // -f: remitente del sobre = el del dominio (mejor entrega y menos spam)
    return @mail($to, $subj, $body, implode("\r\n", $headers), '-f' . EMAIL);
}

/** Plantilla común: cabecera oscura con logo, contenido y pie con datos de contacto */
function mail_layout(string $preheader, string $content): string {
    $logo = SITE_URL . '/assets/img/atica_logo6.png';
    $e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    return '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Atica Publicidad</title></head>
<body style="margin:0;padding:0;background:#f4f1ec;font-family:Helvetica,Arial,sans-serif;color:#141414;">
<span style="display:none!important;opacity:0;color:transparent;max-height:0;overflow:hidden;">' . $e($preheader) . '</span>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f1ec;padding:28px 12px;"><tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:18px;overflow:hidden;">
  <tr><td style="background:#111111;padding:26px 32px;">
    <a href="' . $e(SITE_URL) . '" style="text-decoration:none;"><img src="' . $e($logo) . '" width="150" alt="Atica Publicidad" style="display:block;border:0;width:150px;height:auto;"></a>
  </td></tr>
  <tr><td style="height:4px;background:#e0362c;font-size:0;line-height:0;">&nbsp;</td></tr>
  <tr><td style="padding:34px 32px 10px;">' . $content . '</td></tr>
  <tr><td style="padding:22px 32px 30px;border-top:1px solid #ece8e2;font-size:13px;line-height:1.6;color:#67645f;">
    <strong style="color:#141414;">Atica Publicidad y Diseño</strong><br>
    ' . $e(ADDRESS_STREET) . ' · ' . $e(ADDRESS_ZIP . ' ' . ADDRESS_CITY) . ' (' . $e(ADDRESS_REGION) . ')<br>
    <a href="tel:' . $e(PHONE_MOBILE_T) . '" style="color:#141414;text-decoration:none;">' . $e(PHONE_MOBILE) . '</a> · <a href="tel:' . $e(PHONE_FIXED_T) . '" style="color:#141414;text-decoration:none;">' . $e(PHONE_FIXED) . '</a> · <a href="mailto:' . $e(EMAIL) . '" style="color:#141414;text-decoration:none;">' . $e(EMAIL) . '</a><br>
    Lunes a viernes, de 9:00 a 14:00 y de 16:00 a 20:00 · <a href="' . $e(SITE_URL) . '" style="color:#e0362c;text-decoration:none;">aticapublicidad.com</a>
  </td></tr>
</table>
</td></tr></table></body></html>';
}

function mail_button(string $href, string $label, string $bg = '#e0362c'): string {
    return '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '" style="display:inline-block;background:' . $bg . ';color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:13px 22px;border-radius:999px;margin:0 8px 10px 0;">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</a>';
}

/** Aviso interno a Atica */
function mail_lead_internal(array $d, int $leadId): bool {
    $e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    $isKit = !empty($d['kit']);
    $title = $isKit ? 'Nueva persona en la lista de espera del Kit Digital' : 'Nuevo contacto desde la web';
    $rows = [];
    $add = function ($label, $value, $html = null) use (&$rows, $e) {
        if (trim((string)$value) === '') return;
        $rows[] = '<tr><td style="padding:10px 0;border-bottom:1px solid #ece8e2;width:150px;color:#67645f;font-size:14px;vertical-align:top;">' . $e($label) . '</td><td style="padding:10px 0;border-bottom:1px solid #ece8e2;font-size:15px;color:#141414;">' . ($html ?? nl2br($e($value))) . '</td></tr>';
    };
    $add('Nombre', $d['nombre']);
    $add('Empresa', $d['empresa'] ?? '');
    $add('Email', $d['email'], '<a href="mailto:' . $e($d['email']) . '" style="color:#e0362c;">' . $e($d['email']) . '</a>');
    $add('Teléfono', $d['telefono'], '<a href="tel:' . $e(preg_replace('/[^\d+]/', '', $d['telefono'])) . '" style="color:#141414;">' . $e($d['telefono']) . '</a>');
    $add('Tipo de negocio', $d['tipo'] ?? '');
    $add('Le interesa', $isKit ? '' : ($d['servicio'] ?? ''));
    $add('Mensaje', $d['mensaje'] ?? '');
    $add('Enviado desde', $d['pagina'] ?? '');
    $add('Fecha', date('d/m/Y H:i'));

    $wa = preg_replace('/\D/', '', $d['telefono']);
    if (strlen($wa) === 9) $wa = '34' . $wa;
    $buttons = mail_button('mailto:' . $d['email'] . '?subject=' . rawurlencode('Tu consulta a Atica Publicidad'), 'Responder por email')
             . ($wa ? mail_button('https://wa.me/' . $wa, 'WhatsApp', '#25a35a') : '')
             . mail_button(SITE_URL . '/admin/?p=lead&id=' . $leadId, 'Ver en el panel', '#141414');

    $content = '<p style="margin:0 0 6px;font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:#e0362c;font-weight:bold;">' . ($isKit ? 'Kit Digital' : 'Formulario de contacto') . '</p>
      <h1 style="margin:0 0 22px;font-size:26px;line-height:1.2;color:#141414;">' . $e($title) . '</h1>
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . implode('', $rows) . '</table>
      <p style="margin:26px 0 8px;">' . $buttons . '</p>';

    $text = $title . "\n\n" . 'Nombre: ' . $d['nombre'] . "\n"
          . (!empty($d['empresa']) ? 'Empresa: ' . $d['empresa'] . "\n" : '')
          . 'Email: ' . $d['email'] . "\n"
          . ($d['telefono'] !== '' ? 'Teléfono: ' . $d['telefono'] . "\n" : '')
          . (!empty($d['tipo']) ? 'Tipo de negocio: ' . $d['tipo'] . "\n" : '')
          . (!$isKit && !empty($d['servicio']) ? 'Le interesa: ' . $d['servicio'] . "\n" : '')
          . (!empty($d['mensaje']) ? "\nMensaje:\n" . $d['mensaje'] . "\n" : '')
          . "\nEnviado desde: " . ($d['pagina'] ?: '-') . "\nFecha: " . date('d/m/Y H:i')
          . "\n\nVer en el panel: " . SITE_URL . '/admin/?p=lead&id=' . $leadId;

    $subject = $isKit ? 'Lista de espera Kit Digital: ' . $d['nombre']
                      : 'Nuevo contacto web: ' . $d['nombre'] . (!empty($d['servicio']) ? ' (' . $d['servicio'] . ')' : '');
    return mail_send(EMAIL, $subject, mail_layout($title . ': ' . $d['nombre'], $content), $text, $d['email']);
}

/** Confirmación al cliente (texto fijo, sin repetir lo que escribió) */
function mail_lead_client(array $d): bool {
    $e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    $isKit = !empty($d['kit']);
    $first = trim(explode(' ', trim($d['nombre']))[0] ?? '');
    $first = mb_substr(preg_replace('/[^\p{L}\p{M}\'-]/u', '', $first), 0, 30);
    $hola = $first !== '' ? 'Hola, ' . $first : 'Hola';

    if ($isKit) {
        $title = 'Te avisaremos cuando se abra el Kit Digital';
        $p1 = 'Ya estás en nuestra lista de espera. En cuanto Red.es publique una nueva convocatoria del Kit Digital, te escribiremos para revisar si tu negocio puede pedir la ayuda y preparar la solicitud contigo.';
        $p2 = 'Si mientras tanto quieres avanzar con tu web, tu tienda online o cualquier otro proyecto, escríbenos o llámanos: también te ayudamos sin esperar a la ayuda.';
        $subject = 'Estás en la lista de espera del Kit Digital · Atica Publicidad';
    } else {
        $title = 'Hemos recibido tu mensaje';
        $p1 = 'Gracias por escribirnos. Vamos a revisar lo que nos cuentas y te responderemos en menos de 24 horas laborables con una primera orientación' . (!empty($d['servicio']) ? ' sobre ' . mb_strtolower($d['servicio']) : '') . '.';
        $p2 = 'Si es algo urgente o prefieres hablarlo directamente, llámanos o escríbenos por WhatsApp y lo vemos al momento.';
        $subject = 'Hemos recibido tu mensaje · Atica Publicidad';
    }
    $content = '<h1 style="margin:0 0 18px;font-size:26px;line-height:1.2;color:#141414;">' . $e($title) . '</h1>
      <p style="margin:0 0 14px;font-size:16px;line-height:1.6;color:#141414;">' . $e($hola) . ',</p>
      <p style="margin:0 0 14px;font-size:16px;line-height:1.6;color:#3c3a37;">' . $e($p1) . '</p>
      <p style="margin:0 0 22px;font-size:16px;line-height:1.6;color:#3c3a37;">' . $e($p2) . '</p>
      <p style="margin:0 0 8px;">' . mail_button('https://wa.me/' . WHATSAPP, 'Escribir por WhatsApp', '#25a35a') . mail_button('tel:' . PHONE_MOBILE_T, 'Llamar: ' . PHONE_MOBILE, '#141414') . '</p>
      <p style="margin:18px 0 0;font-size:16px;line-height:1.6;color:#141414;">Un saludo,<br><strong>El equipo de Atica Publicidad</strong></p>
      <p style="margin:22px 0 0;font-size:12px;line-height:1.5;color:#9a958e;">Recibes este correo porque has enviado un formulario en aticapublicidad.com. Si no has sido tú, puedes ignorarlo.</p>';
    $text = "$hola,\n\n$p1\n\n$p2\n\nTeléfono: " . PHONE_MOBILE . "\nWhatsApp: https://wa.me/" . WHATSAPP . "\nWeb: " . SITE_URL
          . "\n\nUn saludo,\nEl equipo de Atica Publicidad\n\nRecibes este correo porque has enviado un formulario en aticapublicidad.com. Si no has sido tú, puedes ignorarlo.";
    return mail_send($d['email'], $subject, mail_layout($title, $content), $text, EMAIL);
}
