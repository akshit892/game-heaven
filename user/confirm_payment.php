<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("includes/config.php");

// Require login
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit;
}

// Basic required fields
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<script>alert('Invalid request method'); window.location='index.php';</script>";
    exit;
}

$required = ['game_id', 'payment_mode', 'payment_token'];
foreach ($required as $key) {
    if (!isset($_POST[$key]) || $_POST[$key] === '') {
        echo "<script>alert('Missing payment details'); window.location='games.php';</script>";
        exit;
    }
}

// Validate anti-CSRF/payment token
if (!isset($_SESSION['payment_token']) || $_POST['payment_token'] !== $_SESSION['payment_token']) {
    echo "<script>alert('Invalid or expired payment token'); window.location='games.php';</script>";
    exit;
}

// One-time token - prevent replay
unset($_SESSION['payment_token']);

$username = $_SESSION['user'];
$game_id = (int)$_POST['game_id'];
$payment_mode = mysqli_real_escape_string($con, $_POST['payment_mode']);
$payment_meta = isset($_POST['payment_meta']) ? mysqli_real_escape_string($con, $_POST['payment_meta']) : '';
// No client signature used in demo; we verify via one-time token and server-side lookups

// Resolve user id
$user_result = mysqli_query($con, "SELECT id FROM user WHERE username='" . mysqli_real_escape_string($con, $username) . "'");
if (!$user_result || mysqli_num_rows($user_result) === 0) {
    echo "<script>alert('User not found'); window.location='login.php';</script>";
    exit;
}
$user = mysqli_fetch_assoc($user_result);
$user_id = (int)$user['id'];

// Fetch authoritative game details (price/title)
$game_result = mysqli_query($con, "SELECT id, title, price FROM games WHERE id=$game_id");
if (!$game_result || mysqli_num_rows($game_result) === 0) {
    echo "<script>alert('Invalid game selected'); window.location='games.php';</script>";
    exit;
}
$game = mysqli_fetch_assoc($game_result);

// In a real integration, verify payment server-side with the payment gateway webhook/SDK.
// For this demo, successful possession of a valid one-time token is treated as success.

// Prevent duplicate purchases
$exists_q = mysqli_query($con, "SELECT id FROM user_purchases WHERE user_id=$user_id AND game_id=" . (int)$game['id'] . " LIMIT 1");
if ($exists_q && mysqli_num_rows($exists_q) > 0) {
    echo "<script>alert('You already own this game!'); window.location='library.php';</script>";
    exit;
}

// Record purchase after successful verification
// Generate a mock transaction id (replace with gateway transaction id in real integration)
$transaction_id = 'TXN' . time() . rand(1000,9999);
$payment_status = 'SUCCESS';

// Ensure optional payment_details and gateway columns exist (avoid fatal if already exists)
$dbRes = mysqli_query($con, "SELECT DATABASE() AS db");
$dbRow = $dbRes ? mysqli_fetch_assoc($dbRes) : null;
$dbName = $dbRow ? $dbRow['db'] : '';

$colCheckSql = "SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA='" . mysqli_real_escape_string($con, $dbName) . "' AND TABLE_NAME='user_purchases' AND COLUMN_NAME='payment_details' LIMIT 1";
$colExistsRes = mysqli_query($con, $colCheckSql);
if (!$colExistsRes || mysqli_num_rows($colExistsRes) === 0) {
    mysqli_query($con, "ALTER TABLE user_purchases ADD COLUMN payment_details varchar(255) NULL");
}

$gatewayCheckSql = "SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA='" . mysqli_real_escape_string($con, $dbName) . "' AND TABLE_NAME='user_purchases' AND COLUMN_NAME='gateway' LIMIT 1";
$gatewayExistsRes = mysqli_query($con, $gatewayCheckSql);
if (!$gatewayExistsRes || mysqli_num_rows($gatewayExistsRes) === 0) {
    mysqli_query($con, "ALTER TABLE user_purchases ADD COLUMN gateway varchar(100) NULL");
}

// Try to insert with transaction fields if they exist
$insert = "INSERT INTO user_purchases (user_id, game_id, game_title, price, payment_mode, purchase_date, transaction_id, payment_status, payment_details) VALUES (?,?,?,?,?, NOW(), ?, ?, ?)";
$stmt = mysqli_prepare($con, $insert);
$game_title = $game['title'];
// Normalize price to numeric amount (strip currency symbols/commas; handle 'Free')
$rawPrice = trim((string)$game['price']);
if (strcasecmp($rawPrice, 'Free') === 0) {
    $price = 0.00;
} else {
    $numeric = preg_replace('/[^0-9.]/', '', str_replace(',', '', $rawPrice));
    $price = is_numeric($numeric) ? (float)$numeric : 0.00;
}
mysqli_stmt_bind_param($stmt, 'iisdssss', $user_id, $game_id, $game_title, $price, $payment_mode, $transaction_id, $payment_status, $payment_meta);
$ok = mysqli_stmt_execute($stmt);

if ($ok) {
    echo "<script>alert('Payment successful! Game added to your library.'); window.location='library.php';</script>";
    exit;
} else {
    echo "<script>alert('Failed to record purchase. Please contact support.'); window.location='games.php';</script>";
    exit;
}
?>


