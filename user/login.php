<?php 
include("includes/config.php"); 
include("includes/header.php"); 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$msg = ""; // Initialize the message variable
?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    // User Login Check Only
    $user_query = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
    $user_result = mysqli_query($con, $user_query);

    if ($user_result && mysqli_num_rows($user_result) === 1) {
        $_SESSION['user'] = $username;

        if (!empty($_POST["remember"])) {
            setcookie("user_login", $username, time() + (365 * 24 * 60 * 60));
            setcookie("userpassword", $password, time() + (365 * 24 * 60 * 60));
        } else {
            setcookie("user_login", "", time() - 3600);
            setcookie("userpassword", "", time() - 3600);
        }

        echo "<script>window.location='index.php';</script>";
        exit;
    }

    // If login fails
    $msg = "Invalid Username or Password";
}
?>

<body>
    <main>
        <section class="login-section">
            <div class="login-container">
                <h2>Login to Game-Heaven</h2>

                <?php if (!empty($msg)): ?>
                    <p class="error" style="color: red;"><?= $msg ?></p>
                <?php endif; ?>

                <form action="#" method="post" class="login-form">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" 
                           value="<?= isset($_COOKIE['user_login']) ? $_COOKIE['user_login'] : '' ?>" 
                           required>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" 
                           value="<?= isset($_COOKIE['userpassword']) ? $_COOKIE['userpassword'] : '' ?>" 
                           required>

                    <div class="remember-container">
                        <input type="checkbox" id="remember" name="remember" 
                               <?= isset($_COOKIE['user_login']) ? 'checked' : '' ?>>
                        <label for="remember">Remember Me</label>
                    </div>

                    <button type="submit" class="btn">Login</button>
                </form>

                <p class="register-link">
                    Don't have an account? <a href="register.php">Register</a>
                </p>
            </div>
        </section>
    </main>
</body>

<?php include("includes/footer.php"); ?>
