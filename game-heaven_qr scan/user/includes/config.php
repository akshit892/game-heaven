
<?php

$con = mysqli_connect("localhost", "root", "", "game_heaven_1");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// PayPal configuration
// Set your PayPal REST API credentials. Use Sandbox keys for testing.
// You can create an app at https://developer.paypal.com/ to get these values.
if (!defined('PAYPAL_ENV')) {
    define('PAYPAL_ENV', 'sandbox'); // 'sandbox' or 'live'
}
if (!defined('PAYPAL_CLIENT_ID')) {
    define('PAYPAL_CLIENT_ID', 'REPLACE_WITH_YOUR_PAYPAL_CLIENT_ID');
}
if (!defined('PAYPAL_CLIENT_SECRET')) {
    define('PAYPAL_CLIENT_SECRET', 'REPLACE_WITH_YOUR_PAYPAL_CLIENT_SECRET');
}
if (!defined('PAYPAL_API_BASE')) {
    define('PAYPAL_API_BASE', PAYPAL_ENV === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com');
}

function getPaypalAccessToken() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!empty($_SESSION['paypal_access_token']) && !empty($_SESSION['paypal_access_token_exp']) && time() < $_SESSION['paypal_access_token_exp']) {
        return $_SESSION['paypal_access_token'];
    }

    $ch = curl_init(PAYPAL_API_BASE . '/v1/oauth2/token');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, PAYPAL_CLIENT_ID . ':' . PAYPAL_CLIENT_SECRET);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'Accept-Language: en_US'
    ]);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    if (defined('CURL_IPRESOLVE_V4')) {
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    }
    $tokenResponse = curl_exec($ch);
    if ($tokenResponse === false) {
        $err = curl_error($ch);
        curl_close($ch);
        throw new Exception('PayPal token error: ' . $err);
    }
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $tokenData = json_decode($tokenResponse, true);
    if ($status < 200 || $status >= 300 || empty($tokenData['access_token'])) {
        throw new Exception('PayPal token failure: HTTP ' . $status . ' - ' . $tokenResponse);
    }

    $accessToken = $tokenData['access_token'];
    $expiresIn = isset($tokenData['expires_in']) ? (int)$tokenData['expires_in'] : 300;
    $_SESSION['paypal_access_token'] = $accessToken;
    $_SESSION['paypal_access_token_exp'] = time() + max(60, $expiresIn - 60);

    return $accessToken;
}

function paypalHttpPost(string $urlPath, array $body = null) {
    $url = PAYPAL_API_BASE . $urlPath;
    $accessToken = getPaypalAccessToken();

    $ch2 = curl_init($url);
    curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch2, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $accessToken
    ]);
    curl_setopt($ch2, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch2, CURLOPT_TIMEOUT, 25);
    if (defined('CURL_IPRESOLVE_V4')) {
        curl_setopt($ch2, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    }

    if ($body !== null) {
        curl_setopt($ch2, CURLOPT_POST, true);
        curl_setopt($ch2, CURLOPT_POSTFIELDS, json_encode($body));
    }

    $resp = curl_exec($ch2);
    if ($resp === false) {
        $err = curl_error($ch2);
        curl_close($ch2);
        throw new Exception('PayPal API error: ' . $err);
    }
    $http = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
    curl_close($ch2);

    return [
        'status' => $http,
        'json' => json_decode($resp, true),
        'raw' => $resp
    ];
}

// UPI fallback configuration
if (!defined('UPI_VPA')) {
    // Example: 'merchant@upi'
    define('UPI_VPA', 'REPLACE_WITH_YOUR_UPI_ID');
}
if (!defined('UPI_NAME')) {
    define('UPI_NAME', 'Game Heaven');
}
// Optional: local static QR image path relative to /user. Example: 'images/upi_qr.png'
if (!defined('UPI_QR_IMAGE')) {
    define('UPI_QR_IMAGE', '');
}

// Optional: local PayPal QR image path relative to /user. Example: 'images/paypal_qr.png'
if (!defined('PAYPAL_QR_IMAGE')) {
    define('PAYPAL_QR_IMAGE', '');
}
?>
