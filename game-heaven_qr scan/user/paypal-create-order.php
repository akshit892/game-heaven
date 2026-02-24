<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
require_once __DIR__ . '/includes/config.php';

try {
    if (!isset($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    $amountRaw = isset($_POST['amount']) ? $_POST['amount'] : '0';
    $amount = (float)preg_replace('/[^0-9.]/', '', (string)$amountRaw);
    $currency = isset($_POST['currency']) ? strtoupper($_POST['currency']) : 'USD';
    $referenceId = isset($_POST['reference_id']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', $_POST['reference_id']) : ('order_' . time());
    if ($amount <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid amount']);
        exit;
    }

    $body = [
        'intent' => 'CAPTURE',
        'purchase_units' => [[
            'reference_id' => $referenceId,
            'amount' => [
                'currency_code' => $currency,
                'value' => number_format($amount, 2, '.', ''),
            ]
        ]],
        'application_context' => [
            'shipping_preference' => 'NO_SHIPPING'
        ]
    ];

    $res = paypalHttpPost('/v2/checkout/orders', $body);
    if ($res['status'] >= 200 && $res['status'] < 300 && !empty($res['json']['id'])) {
        echo json_encode(['id' => $res['json']['id']]);
        exit;
    }

    http_response_code(500);
    echo json_encode(['error' => 'Create order failed', 'details' => $res['raw']]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error', 'message' => $e->getMessage()]);
} 