<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente
/**
 * Antispam del formulario de contacto (sin captchas molestos para el cliente):
 *  1. Dos campos trampa invisibles (los bots los rellenan).
 *  2. Ficha firmada con la hora de carga: rechaza envíos en menos de 4 s o con la ficha manipulada/caducada.
 *  3. Comprobación de JavaScript: solo un navegador real que interactúa rellena el campo "js".
 *  4. Límite de envíos por IP (3 cada 10 minutos, 10 al día).
 *  5. Filtro de contenido: demasiados enlaces, código, idiomas/alfabetos extraños o palabras típicas de spam.
 *     Estos se guardan en el panel como «Spam» (por si alguno fuera real) y no se envía email.
 */

function antispam_secret(): string {
    $f = __DIR__ . '/../data/secret.key';
    if (!is_file($f)) { @mkdir(dirname($f), 0750, true); file_put_contents($f, bin2hex(random_bytes(32))); }
    return trim(file_get_contents($f));
}

function form_token(): string {
    $payload = time() . '.' . bin2hex(random_bytes(6));
    return $payload . '.' . substr(hash_hmac('sha256', $payload, antispam_secret()), 0, 32);
}

/** Campos ocultos que hay que poner dentro del <form> */
function antispam_fields(): string {
    return '<div class="hp" aria-hidden="true"><label>Web <input name="website" tabindex="-1" autocomplete="off"></label>'
         . '<label>Confirma tu email <input name="email_confirm" tabindex="-1" autocomplete="off"></label></div>'
         . '<input type="hidden" name="ft" value="' . form_token() . '"><input type="hidden" name="js" value="" data-js-check>';
}

/** Devuelve '' si es correcto, 'bot' (descartar en silencio), 'rate' (demasiados envíos) o 'spam' (guardar como spam) */
function antispam_check(array $in, string $text, string $name, string $email): string {
    // 1. Trampas
    if (!empty($in['website']) || !empty($in['email_confirm'])) return 'bot';
    // 2. Ficha firmada y tiempo de relleno
    $parts = explode('.', (string)($in['ft'] ?? ''));
    if (count($parts) !== 3) return 'bot';
    [$ts, $nonce, $sig] = $parts;
    if (!hash_equals(substr(hash_hmac('sha256', "$ts.$nonce", antispam_secret()), 0, 32), $sig)) return 'bot';
    $age = time() - (int)$ts;
    if ($age < 4 || $age > 172800) return 'bot';
    // 3. JavaScript e interacción real
    if (!preg_match('/^h\d{10,}$/', (string)($in['js'] ?? ''))) return 'bot';
    // 4. Límite por IP
    $ip = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . antispam_secret());
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS form_hits (ip TEXT, created_at INTEGER)");
    $pdo->prepare('DELETE FROM form_hits WHERE created_at < ?')->execute([time() - 86400]);
    $q = $pdo->prepare('SELECT COUNT(*) FROM form_hits WHERE ip = ? AND created_at > ?');
    $q->execute([$ip, time() - 600]); $last10 = (int)$q->fetchColumn();
    $q->execute([$ip, time() - 86400]); $lastDay = (int)$q->fetchColumn();
    $pdo->prepare('INSERT INTO form_hits (ip, created_at) VALUES (?, ?)')->execute([$ip, time()]);
    if ($last10 >= 3 || $lastDay >= 10) return 'rate';
    // 5. Contenido
    $all = "$name $email $text";
    if (preg_match_all('~(https?://|www\.)~i', $text) > 2) return 'spam';
    if (preg_match('~(https?://|www\.|<a\s|\[url)~i', $name)) return 'spam';
    if (preg_match('~(<a\s|\[url=|\[/url\]|<script)~i', $all)) return 'spam';
    $letters = preg_match_all('/\p{L}/u', $text);
    if ($letters > 20 && preg_match_all('/[\p{Cyrillic}\p{Han}\p{Hiragana}\p{Katakana}\p{Hangul}\p{Arabic}\p{Thai}]/u', $text) / $letters > 0.3) return 'spam';
    $words = ['viagra', 'cialis', 'casino', 'porn', 'xxx', 'crypto', 'bitcoin', 'forex', 'loan offer', 'backlink', 'guest post',
              'rank your website', 'seo services', 'first page of google', 'increase your traffic', 'web traffic', 'unsubscribe',
              'telegram', 'whatsapp me', 'investment opportunity', 'dear sir', 'dear owner'];
    $low = mb_strtolower($all);
    foreach ($words as $w) if (str_contains($low, $w)) return 'spam';
    return '';
}
