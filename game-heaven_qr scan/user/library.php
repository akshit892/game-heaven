<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include("includes/config.php");
include("includes/header.php");

$username = trim($_SESSION['user']);

$userQuery = mysqli_query($con, "SELECT id FROM user WHERE LOWER(username) = LOWER('$username')");
if (!$userQuery || mysqli_num_rows($userQuery) == 0) {
    die("User not found.");
}
$userRow = mysqli_fetch_assoc($userQuery);
$user_id = $userRow['id'];

// Join with games table to get actual game details and prevent duplicates
$query = "SELECT DISTINCT up.*, g.image, g.price as actual_price 
          FROM user_purchases up 
          LEFT JOIN games g ON up.game_id = g.id 
          WHERE up.user_id = $user_id 
          GROUP BY up.game_id 
          ORDER BY up.purchase_date DESC";
$result = mysqli_query($con, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($con));
}
?>

<main>
    <section class="library-section">
        <h2>Your Game Library</h2>
        <?php
        $purchasedFlag = isset($_GET['purchased']) ? $_GET['purchased'] : '';
        $purchasedGameId = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;
        if ($purchasedFlag !== '' && $purchasedGameId > 0) {
            echo '<div class="notice success" style="margin:10px 0;padding:10px;border:1px solid #2e7d32;background:#e8f5e9;border-radius:6px;">'
               . '<strong>Payment successful.</strong> Your game has been added to the library. '
               . 'Find it below and download if available.</div>';
        }
        ?>
        
        <div class="game-list">
        <?php
        if (mysqli_num_rows($result) == 0) {
            echo "<p class='no-games'>You haven't purchased any games yet.</p>";
        }
        while ($row = mysqli_fetch_assoc($result)) {
            $title = htmlspecialchars($row['game_title']);
            // Use actual_price from games table if available, otherwise use purchase price
            $price = !empty($row['actual_price']) ? $row['actual_price'] : $row['price'];
            $purchase_date = $row['purchase_date'];
            
            // Use the image from the games table
            $imagePath = !empty($row['image']) ? $row['image'] : 'images/games/default.jpg';
            $gid = intval($row['game_id']);
            $downloadPath = 'downloads/' . $gid . '.zip';
            $hasDownload = file_exists(__DIR__ . '/' . $downloadPath);

            echo "
            <div class='library-game-card'>
                <img src='$imagePath' alt='$title' onerror=\"this.src='images/games/default.jpg'\">
                <h3>$title</h3>
                <p>Price: $price</p>
                <p>Purchased on: $purchase_date</p>
                " . ($hasDownload ? "<a class='btn' href='$downloadPath' download>Download</a>" : "<span style='font-size:12px;opacity:0.8;'>Download not available</span>") . "
            </div>
            ";
        }
        ?>
        </div>
    </section>
</main>
<?php include("includes/footer.php"); ?>

