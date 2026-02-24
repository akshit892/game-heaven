<?php
include 'includes/config.php';
include 'includes/header.php';

echo '<a href="games.php" class="back-arrow-btn">&larr; Back</a>';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $con->prepare("SELECT * FROM games WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();
?>
<main>
  <?php if ($game): ?>
    <div class="game-details-container">
      <div class="game-details-banner">
        <img src="<?php echo $game['image']; ?>" alt="<?php echo htmlspecialchars($game['title']); ?>">
      </div>
      <div class="game-details-info">
        <h1><?php echo htmlspecialchars($game['title']); ?></h1>
        <p class="game-details-meta">Genre: <?php echo htmlspecialchars($game['genre']); ?> | Release: <?php echo htmlspecialchars($game['release']); ?> | Developer: <?php echo htmlspecialchars($game['developer']); ?></p>
        <p class="game-details-desc"><?php echo htmlspecialchars($game['description']); ?></p>
        <p class="game-details-price"><?php echo $game['price']; ?></p>
        <a href="buy_now.php?id=<?php echo $game['id']; ?>" class="buy-btn">Buy Now</a>
      </div>
    </div>
  <?php else: ?>
    <div class="game-details-container">
      <h2>Game not found.</h2>
    </div>
  <?php endif; ?>
</main>
<?php
include 'includes/footer.php';
?> 