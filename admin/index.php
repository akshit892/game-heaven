<?php
include("config.php");
session_start();

if (isset($_POST['btn_submit'])) {
    // Sanitize input to prevent SQL injection
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    // Query for admin
    $q = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
    $r = mysqli_query($con, $q);
    $count = mysqli_num_rows($r);

    if ($count == 1) {
        // Set session for logged in user
        $_SESSION['user'] = $username;
        $_SESSION['admin'] = true; // ✅ This line is critical

        // Handle "Remember Me" cookies
        if (!empty($_POST["remember"])) {
            setcookie("user_login", $username, time() + (365 * 24 * 60 * 60));
            setcookie("userpassword", $password, time() + (365 * 24 * 60 * 60));
        } else {
            if (isset($_COOKIE["user_login"])) {
                setcookie("user_login", "");
            }
            if (isset($_COOKIE["userpassword"])) {
                setcookie("userpassword", "");
            }
        }

        echo "<script>window.location='home.php'</script>";
    } else {
        echo "<script>alert('Invalid Username or Password')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ADMIN LOGIN</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
    /*  :root {
            --epic-bg: #18181c;
            --epic-bg-dark: #121212;
            --epic-card: #23232b;
            --epic-text: #fff;
            --epic-text-secondary: #b0b3c6;
            --epic-accent: #339af0;
            --epic-accent-hover: #1c7ed6;
            --epic-danger: #ff1744;
        }

        body.Login-body {
            background: linear-gradient(135deg, #000000 0%, #000000 75%, #4ea8de 100%);
            color: var(--epic-text);
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .login {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .wrapper {
            background: var(--epic-card);
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 24px #0005;
            width: 350px;
        }

        .login h1 {
            font-family: 'Orbitron', Arial, sans-serif;
            color: var(--epic-accent);
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .login h1 span {
            color: var(--epic-danger);
        }

        .input-box {
            position: relative;
            margin-bottom: 20px;
        }

        .input-box input {
            width: 100%;
            padding: 12px 40px 12px 12px;
            border: none;
            border-radius: 6px;
            background: var(--epic-bg-dark);
            color: var(--epic-text);
            font-size: 1rem;
            outline: none;
        }

        .input-box i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--epic-accent);
            font-size: 1.2rem;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.95rem;
            margin-bottom: 18px;
        }

        .remember-forgot label {
            color: var(--epic-text-secondary);
        }

        .remember-forgot a {
            color: var(--epic-accent);
            text-decoration: none;
            transition: color 0.2s;
        }

        .remember-forgot a:hover {
            color: var(--epic-danger);
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: var(--epic-accent);
            color: var(--epic-text);
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, transform 0.18s;
        }

        .btn:hover {
            background: var(--epic-accent-hover);
            color: var(--epic-text);
            transform: scale(1.05);
        }*/
             :root {
            --epic-bg: #18181c;
            --epic-bg-dark: #121212;
            --epic-card: #23232b;
            --epic-text: #fff;
            --epic-text-secondary: #b0b3c6;
            --epic-accent: #339af0;
            --epic-accent-hover: #1c7ed6;
            --epic-danger: #ff1744;
        }

        body.Login-body {
            background: linear-gradient(135deg, #000000 0%, #000000 75%, #4ea8de 100%);
            color: var(--epic-text);
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .login {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .wrapper {
            background: var(--epic-card);
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 24px #0005;
            width: 350px;
        }

        .login h1 {
            font-family: 'Orbitron', Arial, sans-serif;
            color: var(--epic-accent);
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .login h1 span {
            color: var(--epic-danger);
        }

        .input-box {
            position: relative;
            margin-bottom: 20px;
        }

        .input-box input {
            width: 86%;
            padding: 12px 40px 12px 12px;
            border: none;
            border-radius: 6px;
            background: var(--epic-bg-dark);
            color: var(--epic-text);
            font-size: 1rem;
            outline: none;
        }

        .input-box i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--epic-accent);
            font-size: 1.2rem;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.95rem;
            margin-bottom: 18px;
        }

        .remember-forgot label {
            color: var(--epic-text-secondary);
        }

        .remember-forgot a {
            color: var(--epic-accent);
            text-decoration: none;
            transition: color 0.2s;
        }

        .remember-forgot a:hover {
            color: var(--epic-danger);
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: var(--epic-accent);
            color: var(--epic-text);
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, transform 0.18s;
        }

        .btn:hover {
            background: var(--epic-accent-hover);
            color: var(--epic-text);
            transform: scale(1.05);
        }
    </style>
</head>
<body class="Login-body">
<section class="login">
    <div class="wrapper">
        <form action="" method="post">
            <h1><span>Admin</span> Login</h1>

            <div class="input-box">
                <input type="text" placeholder="Username" name="username"
                       value="<?php if (isset($_COOKIE["user_login"])) { echo $_COOKIE["user_login"]; } ?>" required>
                <i class='bx bxs-user'></i>
            </div>

            <div class="input-box">
                <input type="password" placeholder="Password" name="password"
                       value="<?php if (isset($_COOKIE["userpassword"])) { echo $_COOKIE["userpassword"]; } ?>" required>
                <i class='bx bxs-lock-alt'></i>
            </div>

            <div class="remember-forgot">
                <label>
                    <input type="checkbox" name="remember" <?php if (isset($_COOKIE["user_login"])) { echo "checked"; } ?>>
                    Remember Me
                </label>
                <a href="#">Forgot Password</a>
            </div>

            <button type="submit" class="btn" name="btn_submit">Login</button>
        </form>
    </div>
</section>
</body>
</html>
