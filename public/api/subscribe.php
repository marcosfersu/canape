
<?php

header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', '0');
ini_set('log_errors', '1');

function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function sendResendEmail(string $apiKey, array $payload): bool
{
    $ch = curl_init('https://api.resend.com/emails');

    if ($ch === false) {
        error_log('Canape Journal: cURL initialization failed.');
        return false;
    }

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
        error_log('Canape Journal: cURL request failed: ' . curl_error($ch));
        curl_close($ch);
        return false;
    }

    curl_close($ch);

    if ($httpCode < 200 || $httpCode >= 300) {
        error_log('Canape Journal: Resend returned HTTP ' . $httpCode);
        return false;
    }

    return true;
}

try {

    // Only POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        respond(405, ['success' => false]);
    }

    // Read request
    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        respond(400, ['success' => false]);
    }

    // Email
    $email = trim($data['email'] ?? '');

    // Honeypot anti-spam
    if (!empty($data['website'])) {
        respond(200, ['success' => true]);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(400, ['success' => false]);
    }

    // External configuration
    $configPath = dirname(__DIR__, 2) . '/resend-config.php';

    if (!file_exists($configPath)) {
        error_log('Canape Journal: configuration file not found.');
        respond(500, ['success' => false]);
    }

    $config = require $configPath;

    if (!is_array($config)) {
        error_log('Canape Journal: invalid configuration format.');
        respond(500, ['success' => false]);
    }

    $apiKey = trim($config['api_key'] ?? '');
    $from = trim($config['from'] ?? '');
    $to = trim($config['to'] ?? '');

    if ($apiKey === '' || $from === '' || $to === '') {
        error_log('Canape Journal: incomplete configuration.');
        respond(500, ['success' => false]);
    }

    if (!function_exists('curl_init')) {
        error_log('Canape Journal: cURL extension unavailable.');
        respond(500, ['success' => false]);
    }

    // 1. Notification email
    $notification = sendResendEmail($apiKey, [
        'from' => $from,
        'to' => [$to],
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

    if (!$notification) {
        respond(502, ['success' => false]);
    }

    // 2. Welcome email
    $welcome = sendResendEmail($apiKey, [
        'from' => $from,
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

    if (!$welcome) {
        respond(502, ['success' => false]);
    }

    // Success
    respond(200, ['success' => true]);

} catch (Throwable $error) {

    error_log('Canape Journal: internal processing error: ' . $error->getMessage());

    respond(500, ['success' => false]);
}
