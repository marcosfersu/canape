
<?php

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['error' => 'Método no permitido.']);
}

// Leer datos
$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    respond(400, ['error' => 'Solicitud inválida.']);
}

// Email
$email = trim($data['email'] ?? '');

// Honeypot anti-spam
if (!empty($data['website'])) {
    respond(200, ['success' => true]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(400, ['error' => 'Correo electrónico inválido.']);
}

// Configuración externa
$configPath = dirname(__DIR__, 2) . '/resend-config.php';

error_log('Canape: iniciando procesamiento POST');

error_log('Canape: config existe: ' . (file_exists($configPath) ? 'SI' : 'NO'));

if (!file_exists($configPath)) {
    error_log('Canape: no se encuentra el archivo de configuración: ' . $configPath);
    respond(500, ['error' => 'Error de configuración.']);
}

$config = require $configPath;
$apiKey = trim($config['api_key'] ?? '');

error_log('Canape: API key cargada: ' . (!empty($apiKey) ? 'SI' : 'NO'));

if ($apiKey === '') {
    respond(500, ['error' => 'API Key no configurada.']);
}

// Comprobar cURL
if (!function_exists('curl_init')) {
    respond(500, ['error' => 'cURL no está disponible.']);
}

error_log('Canape: cURL disponible: ' . (function_exists('curl_init') ? 'SI' : 'NO'));

// Enviar email mediante Resend
function sendResendEmail(string $apiKey, array $payload): array
{
    $ch = curl_init('https://api.resend.com/emails');

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE
        ),
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        $error = curl_error($ch);
        curl_close($ch);

        error_log('Resend CURL error: ' . $error);

        return ['success' => false];
    }

    curl_close($ch);

    if ($httpCode < 200 || $httpCode >= 300) {
        error_log('Resend error: ' . $response);
        return ['success' => false];
    }

    return ['success' => true];
}

try {

    // 1. Notificación para Canapé
    $notification = sendResendEmail($apiKey, [
        'from' => 'Canapé Journal <journal@holacanape.com>',
        'to' => ['contacto@holacanape.com'],
        'reply_to' => $email,
        'subject' => 'Nueva suscripción - Canapé Journal',
        'html' => '
            <div style="font-family: sans-serif; padding: 24px;">
                <h2>Nueva suscripción a Canapé Journal</h2>
                <p>Una persona se ha suscrito:</p>
                <p><strong>Email:</strong> '
                . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') .
                '</p>
            </div>
        ',
    ]);

    if (!$notification['success']) {
        respond(502, [
            'error' => 'No se pudo enviar la notificación.'
        ]);
    }

    // 2. Bienvenida para el suscriptor
    $welcome = sendResendEmail($apiKey, [
        'from' => 'Canapé Journal <journal@holacanape.com>',
        'to' => [$email],
        'subject' => 'Welcome to Canapé Journal',
        'html' => '
            <div style="font-family: sans-serif; max-width: 600px; margin: auto; padding: 24px; color: #333;">
                <h1>Welcome to Canapé Journal.</h1>

                <p>
                    Thank you for joining our community.
                </p>

                <p>
                    We are happy to have you here.
                    Stay tuned for what is coming next.
                </p>

                <p style="margin-top: 40px; font-size: 12px; color: #999;">
                    Canapé Journal — Canapé
                </p>
            </div>
        ',
    ]);

    if (!$welcome['success']) {
        respond(502, [
            'error' => 'No se pudo enviar el correo de bienvenida.'
        ]);
    }

    respond(200, [
        'success' => true,
        'message' => 'Suscripción completada.'
    ]);

} catch (Throwable $error) {

    error_log('Canapé Journal: ' . $error->getMessage());

    respond(500, [
        'error' => 'Error interno al procesar la suscripción.'
    ]);
}
