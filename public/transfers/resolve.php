<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require dirname(__DIR__, 2) . '/app/bootstrap.php';

$config = require APP_PATH . '/config.php';
$secret = trim((string) ($config['paystack_secret'] ?? ''));
$account = preg_replace('/\D/', '', (string) ($_GET['account'] ?? ''));
$bankCode = preg_replace('/\D/', '', (string) ($_GET['bank_code'] ?? ''));

if ($secret === '') {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'PAYSTACK_SECRET_KEY is not configured.']);
    exit;
}

if (strlen($account) !== 10 || strlen($bankCode) < 3) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Enter a valid 10-digit account number and select a bank.']);
    exit;
}

$name = (new App\Services\Paystack($secret))->resolve($account, $bankCode);
if (!$name) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Account could not be resolved.']);
    exit;
}

echo json_encode(['ok' => true, 'name' => $name], JSON_UNESCAPED_UNICODE);