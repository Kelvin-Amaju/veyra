<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$config = require APP_PATH . '/config.php';
$secret = trim((string) ($config['paystack_secret'] ?? ''));

if ($secret === '') {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'PAYSTACK_SECRET_KEY is not configured.', 'banks' => []]);
    exit;
}

$paystack = new App\Services\Paystack($secret);
$result = $paystack->banks('nigeria', false);

if (!$result['ok']) {
    http_response_code(502);
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
