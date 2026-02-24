<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include("includes/config.php");

// Require login
if (!isset($_SESSION['user'])) {
    header('HTTP/1.1 401 Unauthorized');
    echo 'Please login';
    exit;
}

// Validate input
$gameId = isset($_GET['game_id']) ? (int)$_GET['game_id'] : 0;
if ($gameId <= 0) {
    header('HTTP/1.1 400 Bad Request');
    echo 'Invalid game id';
    exit;
}

// Ensure the logged-in user owns this game
$username = $_SESSION['user'];
$userRes = mysqli_query($con, "SELECT id FROM user WHERE username='" . mysqli_real_escape_string($con, $username) . "'");
if (!$userRes || mysqli_num_rows($userRes) === 0) { die('User not found'); }
$user = mysqli_fetch_assoc($userRes);
$userId = (int)$user['id'];

$ownRes = mysqli_query($con, "SELECT 1 FROM user_purchases WHERE user_id=$userId AND game_id=$gameId LIMIT 1");
if (!$ownRes || mysqli_num_rows($ownRes) === 0) {
    header('HTTP/1.1 403 Forbidden');
    echo 'You do not own this game';
    exit;
}

// Fetch game title
$gameRes = mysqli_query($con, "SELECT title FROM games WHERE id=$gameId");
if (!$gameRes || mysqli_num_rows($gameRes) === 0) { die('Game not found'); }
$game = mysqli_fetch_assoc($gameRes);
$title = $game['title'];

// Minimal Bencode encoder (string, int, list, dict) for simple .torrent
function bencode($value) {
    if (is_int($value)) {
        return 'i' . $value . 'e';
    } elseif (is_string($value)) {
        return strlen($value) . ':' . $value;
    } elseif (is_array($value)) {
        // Distinguish list vs dict
        $isList = array_keys($value) === range(0, count($value) - 1);
        if ($isList) {
            $out = 'l';
            foreach ($value as $v) { $out .= bencode($v); }
            return $out . 'e';
        } else {
            ksort($value, SORT_STRING);
            $out = 'd';
            foreach ($value as $k => $v) {
                $out .= bencode((string)$k) . bencode($v);
            }
            return $out . 'e';
        }
    }
    // Fallback empty string
    return '0:';
}

// Build minimal torrent metadata
// NOTE: This is a demo .torrent placeholder. In production, pieces should be SHA1 of content pieces.
$announce = 'http://tracker.game-heaven.local/announce';
$info = [
    'name' => $title,
    'piece length' => 262144,
    'pieces' => '',
    'length' => 0
];
$torrent = [
    'announce' => $announce,
    'creation date' => time(),
    'created by' => 'Game-Heaven Demo',
    'comment' => 'Placeholder torrent. Replace with real pieces/tracker for production.',
    'info' => $info
];

$filenameSafe = preg_replace('/[^A-Za-z0-9\-_. ]/', '', $title);
$filenameSafe = trim(preg_replace('/\s+/', ' ', $filenameSafe));
if ($filenameSafe === '') { $filenameSafe = 'game'; }
$outName = $filenameSafe . '.torrent';

$payload = bencode($torrent);

header('Content-Type: application/x-bittorrent');
header('Content-Disposition: attachment; filename="' . $outName . '"');
header('Content-Length: ' . strlen($payload));
echo $payload;
exit;
?>


