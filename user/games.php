<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/config.php';
include 'includes/header.php';

$result = $con->query("SELECT * FROM games");
?>
<main>
    <section class="games-section">
        <h2 class="allgames-title">All Games</h2>
        <div class="featured-games">
            <?php while ($game = $result->fetch_assoc()): ?>
            <div class="game-card">
                <a href="game-details.php?id=<?php echo $game['id']; ?>">
                    <img src="<?php echo $game['image']; ?>" alt="<?php echo htmlspecialchars($game['title']); ?>">
                    <h3><?php echo htmlspecialchars($game['title']); ?></h3>
                </a>
                <p class="price"><?php echo $game['price']; ?></p>
                <a href="buy_now.php?id=<?php echo $game['id']; ?>" class="buy-btn">Buy Now</a>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>
<?php
include 'includes/footer.php';
?>