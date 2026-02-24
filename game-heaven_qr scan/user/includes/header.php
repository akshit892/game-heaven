<?php
include_once("includes/config.php"); 
?>
<?php
// Start session at the top (safe guard)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game-Heaven</title>
    <link href="https://fonts.googleapis.com/css?family=Orbitron:700,900&display=swap" rel="stylesheet">
    <!-- Use relative path for CSS so it works from /user/index.php -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <nav class="main-nav">
        <div class="nav-left">
            <a href="index.php" class="site-title">Game-<span class="heaven">Heaven</span></a>
        </div>
        <div class="nav-center">
            <a href="index.php">Home</a>
            <a href="games.php">All Games</a>
            <a href="contact.php">Contact</a>
            <a href="about.php">About</a>
            <a href="library.php">Library</a>
        </div>
        <div class="nav-right">
             <?php if (isset($_SESSION['user'])) { ?>
                <a href="logout.php"class="btn-small">Logout</a>
            <?php } else { ?>
                <a href="login.php" class="btn-small">Login</a>
            <?php } ?>
        </div>
    </nav>
</header>