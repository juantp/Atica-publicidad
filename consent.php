<?php
// Registro de consentimientos de cookies (prueba del consentimiento, RGPD art. 7.1).
// Guarda la elección, la fecha y la IP anonimizada. No guarda datos personales identificables.
require __DIR__ . '/inc/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
$raw = file_get_contents('php://input', false, null, 0, 2000);
$c = json_decode($raw ?: '', true);
if (!is_array($c) || empty($c['id'])) { http_response_code(400); exit; }
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$ip = str_contains($ip, ':') ? implode(':', array_slice(explode(':', $ip), 0, 3)) . '::' : preg_replace('/\.\d+$/', '.0', $ip);
try {
    db()->prepare("INSERT INTO cookie_consents (created_at, consent_id, version, analytics, marketing, external, ip, user_agent) VALUES (datetime('now','localtime'),?,?,?,?,?,?,?)")
        ->execute([substr((string)$c['id'], 0, 40), (int)($c['v'] ?? 0), !empty($c['analytics']) ? 1 : 0, !empty($c['marketing']) ? 1 : 0, !empty($c['external']) ? 1 : 0, $ip, substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 200)]);
} catch (Throwable $e) { error_log('consent: ' . $e->getMessage()); }
http_response_code(204);
