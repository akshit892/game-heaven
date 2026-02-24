<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("includes/config.php"); 
include("includes/header.php");

if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit;
}

// Get username from session
$username = $_SESSION['user'];

// Create a one-time payment token for CSRF/replay protection
if (!isset($_SESSION['payment_token'])) {
    $_SESSION['payment_token'] = bin2hex(random_bytes(16));
}

// Get user ID from username
$safe_username = mysqli_real_escape_string($con, $username);
$user_query = "SELECT id FROM user WHERE username = '$safe_username'";
$user_result = mysqli_query($con, $user_query);
if (!$user_result || mysqli_num_rows($user_result) === 0) {
    echo "<script>alert('User not found, please login again'); window.location='login.php';</script>";
    exit;
}
$user_data = mysqli_fetch_assoc($user_result);
$user_id = (int)$user_data['id'];

// Get game ID from query string
$game_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch game details
$game_query = "SELECT * FROM games WHERE id = $game_id";
$game_result = mysqli_query($con, $game_query);
$game = ($game_result) ? mysqli_fetch_assoc($game_result) : null;

// No client-side signature required for demo flow
?>
<main>
    <section class="buy-section">
        <div class="buy-container">
            <h2>Buy Now</h2>

            <?php if ($game): ?>
                <div class="game-image">
                    <img src="<?= !empty($game['image']) ? htmlspecialchars($game['image']) : 'images/games/default.jpg'; ?>" alt="<?= htmlspecialchars($game['title']) ?>" />
                </div>
                <div class="game-info">
                    <p><strong>Title:</strong> <?= htmlspecialchars($game['title']) ?></p>
                    <p><strong>Price:</strong> <?= $game['price'] ?></p>
                    <p><strong>Genre:</strong> <?= !empty($game['genre']) ? htmlspecialchars($game['genre']) : 'Not specified' ?></p>
                    <p><strong>Release Date:</strong> <?= !empty($game['release']) ? htmlspecialchars($game['release']) : 'Not specified' ?></p>
                    <p><strong>Developer:</strong> <?= !empty($game['developer']) ? htmlspecialchars($game['developer']) : 'Not specified' ?></p>
                    <p><strong>Description:</strong> <?= !empty($game['description']) ? htmlspecialchars($game['description']) : 'No description available' ?></p>
                </div>

                <form method="post" class="buy-form" action="confirm_payment.php">
                    <style>
                        .pay-box { background: var(--epic-card); border:1px solid var(--epic-border); border-radius:10px; padding:16px; margin-top:14px; }
                        .pay-row { display:flex; gap:12px; }
                        .pay-row > div { flex:1; }
                        .pay-box label { display:block; margin:8px 0 6px 0; color: var(--epic-text-secondary); }
                        .pay-box input, .pay-box select { width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--epic-border); background: var(--epic-bg-dark); color: var(--epic-text); }
                        .pay-box input:focus, .pay-box select:focus { outline:none; border-color: var(--epic-accent); }
                    </style>
                    <label for="payment_mode">Payment Method:</label>
                    <select name="payment_mode" id="payment_mode" required>
                        <option value="">--Choose Payment Method--</option>
                        <option value="PayPal">PayPal</option>
                    </select>
                    <div id="payment_details" class="pay-box" style="display:none;">
                        <div id="paypal_fields">
                            <label for="paypal_email">PayPal Email</label>
                            <input type="email" id="paypal_email" placeholder="your@email.com" autocomplete="off">
                        </div>
                    </div>
                    <input type="hidden" name="game_id" value="<?= (int)$game_id ?>">
                    <input type="hidden" name="payment_token" value="<?= htmlspecialchars($_SESSION['payment_token']) ?>">
                    <input type="hidden" name="payment_meta" id="payment_meta" value="">
                    <input type="hidden" name="gateway_meta" id="gateway_meta" value="">
                    
                    <button type="submit" class="btn">Confirm Purchase</button>
                </form>
            <?php else: ?>
                <div class="error-message">
                    <p>Invalid Game Selected</p>
                    <a href="games.php" class="btn">Back to Games</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include("includes/footer.php"); ?>
<script>
const mode = document.getElementById('payment_mode');
const details = document.getElementById('payment_details');
const paymentMeta = document.getElementById('payment_meta');

function showFields(value){
    details.style.display = value ? 'block' : 'none';
}

if (mode) {
    mode.addEventListener('change', function(){
        showFields(this.value);
    });
}

// Before submit, store masked method detail so server can save it
const form = document.querySelector('form.buy-form');
if (form) {
    form.addEventListener('submit', function(e){
        const choice = mode.value;
        let meta = '';
        if (choice === 'PayPal') {
            const email = (document.getElementById('paypal_email').value || '').trim();
            if (!email) { alert('Please enter your PayPal email'); e.preventDefault(); return; }
            meta = 'PayPal:' + email;
        }
        if (paymentMeta) paymentMeta.value = meta;
    });
}

</script>
