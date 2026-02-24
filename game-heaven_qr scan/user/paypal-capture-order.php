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

    $orderId = isset($_POST['order_id']) ? trim($_POST['order_id']) : '';
    $gameId = isset($_POST['game_id']) ? intval($_POST['game_id']) : 0;
    if ($orderId === '' || $gameId <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing order_id or game_id']);
        exit;
    }

    // Capture
    $res = paypalHttpPost('/v2/checkout/orders/' . urlencode($orderId) . '/capture');
    if (!($res['status'] >= 200 && $res['status'] < 300)) {
        http_response_code(500);
        echo json_encode(['error' => 'Capture failed', 'details' => $res['raw']]);
        exit;
    }

    $data = $res['json'];
    if (empty($data['status']) || $data['status'] !== 'COMPLETED') {
        http_response_code(422);
        echo json_encode(['error' => 'Order not completed', 'details' => $res['raw']]);
        exit;
    }

    // Resolve user and game
    $username = $_SESSION['user'];
    $userRow = mysqli_fetch_assoc(mysqli_query($con, "SELECT id FROM user WHERE username='" . mysqli_real_escape_string($con, $username) . "'"));
    if (!$userRow) {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
        exit;
    }
    $userId = intval($userRow['id']);

    $gameRes = mysqli_query($con, "SELECT * FROM games WHERE id=" . $gameId);
    $game = mysqli_fetch_assoc($gameRes);
    if (!$game) {
        http_response_code(404);
        echo json_encode(['error' => 'Game not found']);
        exit;
    }

    // Check ownership
    $check = mysqli_query($con, "SELECT id FROM user_purchases WHERE user_id='$userId' AND game_id='$gameId'");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['status' => 'already_owned']);
        exit;
    }

    // Insert purchase
    $title = mysqli_real_escape_string($con, $game['title']);
    $priceNumeric = (float)preg_replace('/[^0-9.]/', '', (string)$game['price']);
    $priceFormatted = number_format($priceNumeric, 2, '.', '');
    $insertSql = "INSERT INTO user_purchases (user_id, game_id, game_title, price, payment_mode, purchase_date) VALUES ('$userId', '$gameId', '$title', '$priceFormatted', 'PayPal', NOW())";
    $ok = mysqli_query($con, $insertSql);
    if (!$ok) {
        http_response_code(500);
        echo json_encode(['error' => 'DB insert failed', 'message' => mysqli_error($con)]);
        exit;
    }

    echo json_encode(['status' => 'success']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error', 'message' => $e->getMessage()]);
} 