<?php
include 'includes/config.php';
include 'includes/header.php';

if (isset($_POST['btn_submit'])) {
    $nm = mysqli_real_escape_string($con, $_POST['username']);
    $em = mysqli_real_escape_string($con, $_POST['email']);
    $ps = mysqli_real_escape_string($con, $_POST['password']);
    $cps = mysqli_real_escape_string($con, $_POST['confirm_password']);

    if ($ps === $cps) {
        // Optional: Hash password for security
        // $hashed_ps = password_hash($ps, PASSWORD_DEFAULT);

        $insert = "INSERT INTO user (username, email, password) VALUES ('$nm', '$em', '$ps')";
        $q = mysqli_query($con, $insert);

        if ($q) {
            echo "<script>alert('Registration Successful!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error inserting record: " . mysqli_error($con) . "');</script>";
        }
    } else {
        echo "<script>alert('Passwords do not match.');</script>";
    }
}
?>

<main>
    <section class="register-section">
        <div class="register-container">
            <h2>Create Your Account</h2>
            <form action="" method="post" class="register-form">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>

                <button type="submit" class="btn" name="btn_submit">Register</button>
            </form>
            <p class="register-link">
                Already have an account? <a href="login.php">Login</a>
            </p>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
