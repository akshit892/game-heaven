<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("includes/config.php"); 
include_once("includes/header.php");

if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit;
}

// Get username from session
$username = $_SESSION['user'];

// Get user ID from username
$user_query = "SELECT id FROM user WHERE username = '$username'";
$user_result = mysqli_query($con, $user_query);
$user_data = mysqli_fetch_assoc($user_result);
$user_id = $user_data['id'];

// Get game ID from query string
$game_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch game details
$game_query = "SELECT * FROM games WHERE id = $game_id";
$game_result = mysqli_query($con, $game_query);
$game = mysqli_fetch_assoc($game_result);

// Handle Purchase Submit
if (isset($_POST['buy'])) {
    $payment_mode = mysqli_real_escape_string($con, $_POST['payment_mode']);
    
    // Check if user already owns this game
    $check_query = "SELECT id FROM user_purchases WHERE user_id = '$user_id' AND game_id = '$game_id'";
    $check_result = mysqli_query($con, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('You already own this game! Check your library.'); window.location='library.php';</script>";
    } else {
        // Insert into user_purchases table
        $insert = "INSERT INTO user_purchases (user_id, game_id, game_title, price, payment_mode, purchase_date)
                   VALUES ('$user_id', '$game_id', '" . mysqli_real_escape_string($con, $game['title']) . "', '" . $game['price'] . "', '$payment_mode', NOW())";
        $res = mysqli_query($con, $insert);

        if ($res) {
            echo "<script>alert('Purchase Successful!'); window.location='library.php';</script>";
        } else {
            echo "<script>alert('Error in purchase: " . mysqli_error($con) . "');</script>";
        }
    }
}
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

                <div class="buy-form" style="margin: 10px 0 0 0;">
                    <p><strong>Proceed to pay using the option below:</strong></p>
                </div>

                <?php 
                    $priceNumeric = (float)preg_replace('/[^0-9.]/', '', (string)$game['price']);
                    $hasClient = defined('PAYPAL_CLIENT_ID') && PAYPAL_CLIENT_ID && strpos(PAYPAL_CLIENT_ID, 'REPLACE_WITH_YOUR_PAYPAL_CLIENT_ID') === false;
                    $upiVpa = defined('UPI_VPA') ? UPI_VPA : '';
                    $upiName = defined('UPI_NAME') ? UPI_NAME : 'Merchant';
                    $upiAmount = number_format((float)$priceNumeric, 2, '.', '');
                    $upiNote = rawurlencode('Order for Game ID ' . (int)$game_id);
                    $upiLink = 'upi://pay?pa=' . rawurlencode($upiVpa) . '&pn=' . rawurlencode($upiName) . '&am=' . $upiAmount . '&cu=INR&tn=' . $upiNote;
                    $qrUrl = 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=' . urlencode($upiLink) . '&choe=UTF-8';
                    $qrLocal = defined('UPI_QR_IMAGE') ? UPI_QR_IMAGE : '';
                    $qrSrc = !empty($qrLocal) ? $qrLocal : $qrUrl;
                    $paypalQr = defined('PAYPAL_QR_IMAGE') ? PAYPAL_QR_IMAGE : '';
                ?>
                <div style="margin: 20px 0; display:flex; gap:18px; flex-wrap:wrap;">
                    <div id="purchase-complete-wrap" style="display:none;width:100%;text-align:center;margin:10px 0;">
                        <button id="purchase-complete" class="btn" style="padding:10px 16px;font-weight:600;display:inline-block;">Purchase</button>
                    </div>
                    <?php if ($hasClient && $priceNumeric > 0): ?>
                        <div style="flex:0 0 auto;">
                            <p style="margin-bottom:8px;"><strong>Pay with PayPal (Checkout):</strong></p>
                            <div id="paypal-button-container"></div>
                            <script src="https://www.paypal.com/sdk/js?client-id=<?= urlencode(PAYPAL_CLIENT_ID) ?>&currency=USD"></script>
                            <script>
                                (function() {
                                    const gameId = <?= (int)$game_id ?>;
                                    const amount = parseFloat("<?= number_format((float)$priceNumeric, 2, '.', '') ?>");

                                    if (typeof paypal !== 'undefined' && paypal.Buttons) {
                                        paypal.Buttons({
                                            createOrder: function(data, actions) {
                                                return fetch('paypal-create-order.php', {
                                                    method: 'POST',
                                                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                                    body: new URLSearchParams({ amount: amount.toFixed(2), currency: 'USD', reference_id: 'game_' + gameId })
                                                })
                                                .then(res => res.json())
                                                .then(data => {
                                                    if (data && data.id) return data.id;
                                                    throw new Error('Failed to create order');
                                                });
                                            },
                                            onApprove: function(data, actions) {
                                                return fetch('paypal-capture-order.php', {
                                                    method: 'POST',
                                                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                                    body: new URLSearchParams({ order_id: data.orderID, game_id: String(gameId) })
                                                })
                                                .then(res => res.json())
                                                .then(result => {
                                                    if (result.status === 'success' || result.status === 'already_owned') {
                                                        alert('Purchase Successful!');
                                                        window.location = 'library.php?purchased=1&game_id=' + String(gameId);
                                                    } else {
                                                        alert('Payment capture failed');
                                                        console.error(result);
                                                    }
                                                })
                                                .catch(err => {
                                                    alert('Payment error');
                                                    console.error(err);
                                                });
                                            },
                                            onError: function(err) {
                                                console.error('PayPal Buttons error', err);
                                                alert('PayPal error');
                                            }
                                        }).render('#paypal-button-container');
                                    }
                                })();
                            </script>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($paypalQr)): ?>
                        <div class="paypal-qr-box" style="padding:12px;border:1px solid #333;border-radius:8px;max-width:340px;flex:0 0 auto;">
                            <p style="margin:0 0 8px 0;"><strong>Pay with PayPal (QR)</strong></p>
                            <img src="<?= htmlspecialchars($paypalQr) ?>" alt="PayPal QR" style="width:300px;height:300px;display:block;border-radius:6px;object-fit:contain;background:#fff;" />
                            <p style="margin:8px 0 10px 0;font-size:12px;">Scan using PayPal app</p>
                            <button data-mode="PayPal QR" class="btn paypal-qr-confirm" style="padding:8px 12px;">I have paid via PayPal QR</button>
                        </div>
                        <script>
                            (function(){
                                var btns = document.querySelectorAll('.paypal-qr-confirm');
                                btns.forEach(function(btn){
                                    btn.addEventListener('click', function(){
                                        btn.disabled = true;
                                        fetch('upi-confirm.php', {
                                            method: 'POST',
                                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                            body: new URLSearchParams({ game_id: String(<?= (int)$game_id ?>), payment_mode: 'PayPal QR' })
                                        })
                                        .then(r => r.json())
                                        .then(j => {
                                            if (j.status === 'success' || j.status === 'already_owned') {
                                                alert('Purchase recorded!');
                                                window.location = 'library.php?purchased=1&game_id=' + String(<?= (int)$game_id ?>);
                                            } else {
                                                alert('Could not record purchase');
                                                console.error(j);
                                            }
                                        })
                                        .catch(e => { alert('Network error'); console.error(e); })
                                        .finally(() => { btn.disabled = false; });
                                    });
                                });
                            })();
                        </script>
                    <?php endif; ?>

                    <?php if (!empty($upiVpa) && $priceNumeric > 0): ?>
                        <div class="upi-box" style="padding:12px;border:1px solid #333;border-radius:8px;max-width:340px;flex:0 0 auto;">
                            <p style="margin:0 0 8px 0;"><strong>Pay via UPI QR</strong></p>
                            <div id="upi-qr" style="width:300px;height:300px;border-radius:6px;background:#fff;display:block;cursor:pointer;"></div>
                            <img id="upi-qr-fallback" src="<?= htmlspecialchars($qrSrc) ?>" alt="UPI QR Fallback" style="width:300px;height:300px;display:none;border-radius:6px;object-fit:contain;background:#fff;cursor:pointer;" />
                            
                            <p style="margin:6px 0 0 0;font-size:12px;">VPA: <strong><?= htmlspecialchars($upiVpa) ?></strong></p>
                            <p style="margin:2px 0 10px 0;font-size:12px;">Amount: <strong>₹<?= htmlspecialchars($upiAmount) ?></strong></p>
                            <p style="margin:8px 0 0 0;font-size:12px;opacity:0.8;">Tap the QR after scanning to enable Purchase.</p>
                        </div>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
                        <script>
                            (function(){
                                try {
                                    var upiText = <?= json_encode($upiLink, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
                                    var container = document.getElementById('upi-qr');
                                    if (container && window.QRCode) {
                                        new QRCode(container, {
                                            text: upiText,
                                            width: 300,
                                            height: 300,
                                            correctLevel: QRCode.CorrectLevel.M
                                        });
                                    } else {
                                        // Show fallback image if library missing
                                        var img = document.getElementById('upi-qr-fallback');
                                        if (img) img.style.display = 'block';
                                    }
                                } catch (e) {
                                    var img2 = document.getElementById('upi-qr-fallback');
                                    if (img2) img2.style.display = 'block';
                                }

                                function revealPurchase() {
                                    var wrap = document.getElementById('purchase-complete-wrap');
                                    var btn = document.getElementById('purchase-complete');
                                    if (wrap && btn) {
                                        wrap.style.display = 'block';
                                        if (!btn.dataset.bound) {
                                            btn.dataset.bound = '1';
                                            btn.addEventListener('click', function(){
                                                btn.disabled = true;
                                                fetch('upi-confirm.php', {
                                                    method: 'POST',
                                                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                                    body: new URLSearchParams({ game_id: String(<?= (int)$game_id ?>), payment_mode: 'UPI' })
                                                })
                                                .then(r => r.json())
                                                .then(j => {
                                                    if (j.status === 'success' || j.status === 'already_owned') {
                                                        window.location = 'library.php?purchased=1&game_id=' + String(<?= (int)$game_id ?>);
                                                    } else {
                                                        alert('Could not record purchase');
                                                        console.error(j);
                                                    }
                                                })
                                                .catch(e => { alert('Network error'); console.error(e); })
                                                .finally(() => { btn.disabled = false; });
                                            });
                                        }
                                    }
                                }
                                var qr = document.getElementById('upi-qr');
                                var qri = document.getElementById('upi-qr-fallback');
                                var box = document.querySelector('.upi-box');
                                function bindChildClicks(){
                                    try {
                                        if (!qr) return;
                                        var child = qr.firstElementChild;
                                        if (child && !child.dataset.revealBound) {
                                            child.dataset.revealBound = '1';
                                            child.style.cursor = 'pointer';
                                            child.addEventListener('click', revealPurchase);
                                            child.addEventListener('keydown', function(e){ if (e.key === 'Enter') revealPurchase(); });
                                            child.tabIndex = 0;
                                        }
                                    } catch(_) {}
                                }
                                if (qr) {
                                    qr.addEventListener('click', revealPurchase);
                                    // observe DOM changes inside qr container
                                    try {
                                        var mo = new MutationObserver(function(){ bindChildClicks(); });
                                        mo.observe(qr, { childList: true });
                                    } catch(_) {
                                        setTimeout(bindChildClicks, 300);
                                    }
                                    // also try binding immediately
                                    bindChildClicks();
                                }
                                if (qri) qri.addEventListener('click', revealPurchase);
                                if (box) box.addEventListener('click', function(ev){
                                    // only when clicking near QR area
                                    var t = ev.target;
                                    if (t === box) return; // ignore container whitespace
                                    revealPurchase();
                                });
                            })();
                        </script>
                    <?php endif; ?>

                    <?php if (!$hasClient && empty($paypalQr) && (empty($upiVpa) || $priceNumeric <= 0)): ?>
                        <div class="error-message" style="padding:10px;">
                            <p><strong>No payment method configured.</strong> Set PAYPAL_CLIENT_ID or PAYPAL_QR_IMAGE, or set UPI_VPA.</p>
                        </div>
                    <?php endif; ?>
                </div>

                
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
