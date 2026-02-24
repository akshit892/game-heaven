<?php
include("config.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Game-Heaven</title>
    <link href="https://fonts.googleapis.com/css?family=Orbitron:700,900&display=swap" rel="stylesheet">
    <style>
        :root {
            --epic-bg: #18181c;
            --epic-bg-dark: #121212;
            --epic-card: #23232b;
            --epic-text: #fff;
            --epic-text-secondary: #b0b3c6;
            --epic-accent: #339af0;
            --epic-accent-hover: #1c7ed6;
            --epic-danger: #178fffff;
            --epic-success: #51cf66;
            --epic-border: #23232b;
        }

        body {
            background: linear-gradient(135deg, #000000 0%, #000000 75%, #4ea8de 100%);
            color: var(--epic-text);
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        header {
            background: var(--epic-bg-dark);
            border-bottom: 1px solid var(--epic-border);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .main-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 30px;
            background: var(--epic-card);
            flex-wrap: wrap;
        }

        .nav-left .admin-title {
            font-family: 'Orbitron', Arial, sans-serif;
            font-size: 2rem;
            color: var(--epic-accent);
            font-weight: 900;
            letter-spacing: 2px;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .nav-left .admin-title:hover {
            color: var(--epic-accent-hover);
        }

        .admin-heaven {
            color: var(--epic-danger);
        }

        .nav-center,
        .nav-right {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .nav-center a,
        .nav-right a {
            color: var(--epic-accent);
            text-decoration: none;
            font-weight: bold;
            font-size: 1.05rem;
            padding: 6px 10px;
            border-radius: 4px;
            transition: all 0.25s ease;
        }

        .nav-center a:hover,
        .nav-right a:hover {
            color: #fff;
            background-color: var(--epic-accent-hover);
            transform: translateY(-1px);
        }

        .btn-small {
            padding: 7px 16px;
            background: var(--epic-danger);
            color: #fff;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background 0.25s ease, transform 0.2s ease;
        }

        .btn-small:hover {
            background: var(--epic-accent-hover);
            transform: scale(1.08);
        }

        @media (max-width: 800px) {
            .main-nav {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px;
            }

            .nav-left {
                width: 100%;
                margin-bottom: 10px;
            }

            .nav-center,
            .nav-right {
                width: 100%;
                justify-content: flex-start;
                gap: 10px;
            }

            .nav-center a,
            .nav-right a {
                padding: 6px 8px;
                font-size: 1rem;
            }

            .btn-small {
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
<header>
    <nav class="main-nav">
        <div class="nav-left">
            <a href="dashboard.php" class="admin-title">Game-<span class="admin-heaven">Heaven</span></a>
        </div>
        <div class="nav-center">
            <a href="home.php">Dashboard</a>
            <a href="buyer.php">Payments</a>
            <a href="game_action.php">Games</a>
            <a href="c_action.php">Contacts</a>
            <a href="user_action.php">Users</a>
            <a href="feedback_action.php">Feedback</a>
        </div>
        <div class="nav-right">
            <?php if (isset($_SESSION['admin'])) { ?>
                <a href="logout.php" class="btn-small">Logout</a>
            <?php } else { ?>
                <a href="login.php" class="btn-small">Login</a>
            <?php } ?>
        </div>
    </nav>
</header>
