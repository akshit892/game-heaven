<?php

include 'include/header.php';

// --- DASHBOARD STATISTICS CARDS --- //
include 'config.php';
// Total users
$res_users = mysqli_query($con, "SELECT COUNT(*) AS total_users FROM user");
$row_users = mysqli_fetch_assoc($res_users);
$total_users = $row_users['total_users'];
// Total games
$res_games = mysqli_query($con, "SELECT COUNT(*) AS total_games FROM games");
$row_games = mysqli_fetch_assoc($res_games);
$total_games = $row_games['total_games'];
// Total sales/count
$res_sales = mysqli_query($con, "SELECT COUNT(*) AS total_sales FROM user_purchases");
$row_sales = mysqli_fetch_assoc($res_sales);
$total_sales = $row_sales['total_sales'];
// Total revenue
$res_revenue = mysqli_query($con, "SELECT SUM(price) AS total_revenue FROM user_purchases");
$row_revenue = mysqli_fetch_assoc($res_revenue);
$total_revenue = $row_revenue['total_revenue'] ?? 0;
?>
<main>
    <style>
        :root {
            --epic-bg: #18181c;
            --epic-bg-dark: #121212;
            --epic-card: #23232b;
            --epic-text: #fff;
            --epic-text-secondary: #b0b3c6;
            --epic-accent: #339af0;
            --epic-accent-hover: #1c7ed6;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #000000 0%, #000000 75%, #4ea8de 100%);
            color: var(--epic-text);
            margin: 0;
            padding: 0;
        }
        main {
            padding: 0;
            margin: 0;
        }
        .hero {
            position: relative;
            min-height: 420px;
            padding: 120px 0 100px 0;
            overflow: hidden;
            background: transparent;
        }
        .hero-slideshow {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: 1;
        }
        .hero-slideshow .slide {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 0.7s;
        }
        .hero-slideshow .slide.active {
            opacity: 0.25;
            z-index: 2;
        }
        .hero-content {
            position: relative;
            z-index: 3;
            text-align: center;
            margin-top: 40px;
        }
        .hero-content h1 {
            font-size: 3em;
            margin-bottom: 16px;
            color: var(--epic-text);
            font-weight: 900;
        }
        .hero-content .blue-text {
            color: var(--epic-accent);
        }
        .hero-content p {
            font-size: 1.4em;
            margin-bottom: 22px;
            color: var(--epic-text-secondary);
        }
        .btn {
            display: inline-block;
            background: var(--epic-accent);
            color: var(--epic-text);
            border: none;
            padding: 14px 32px;
            border-radius: 24px;
            font-size: 1.1em;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            margin-top: 14px;
            transition: background 0.2s, color 0.2s, transform 0.18s;
            letter-spacing: 1px;
            box-shadow: none;
            border: 2px solid transparent;
        }
        .btn:hover {
            background: var(--epic-accent-hover);
            color: var(--epic-text);
            border: 2px solid var(--epic-accent-hover);
            transform: scale(1.08);
        }
        /* --- STAT CARDS CUSTOM STYLE --- */
        .stats-container {
            display: flex;
            justify-content: center;
            gap: 36px;
            margin-top: 40px;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }
        .stat-card {
            background: var(--epic-card);
            box-shadow: 0 4px 24px #0005;
            color: var(--epic-text);
            border-radius: 16px;
            padding: 36px 56px;
            min-width: 220px;
            text-align: center;
            transition: 0.3s;
            border: 2px solid var(--epic-border);
        }
        .stat-card .stat-label {
            font-size: 1.1em;
            color: var(--epic-text-secondary);
            letter-spacing: 1.1px;
            margin-bottom: 12px;
        }
        .stat-card .stat-value {
            font-size: 2.5em;
            font-weight: 900;
            color: var(--epic-accent);
        }
        .stat-card .stat-currency {
            font-size: 1em;
            color: var(--epic-accent-hover);
            margin-left: 2px;
        }
        .stat-card:hover {
            border-color: var(--epic-accent);
            transform: translateY(-5px) scale(1.03);
        }
        @media (max-width: 700px) {
            .hero-content h1 {
                font-size: 2em;
            }
            .hero-content p {
                font-size: 1em;
            }
            .hero {
                padding: 60px 0 60px 0;
            }
        }
        @media (max-width: 880px) {
          .stats-container { flex-direction: column; align-items: center; gap: 18px; }
        }
    </style>
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-label">Total Users</div>
            <div class="stat-value"><?php echo $total_users; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Games</div>
            <div class="stat-value"><?php echo $total_games; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Sales</div>
            <div class="stat-value"><?php echo $total_sales; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value">
              <?php echo number_format($total_revenue, 2); ?> <span class="stat-currency">&#8377;</span>
            </div>
        </div>
    </div>
    <section class="hero">
        <div class="hero-slideshow">
            <img src="images/gta5.jpg" class="slide active">
            <img src="images/god_of_war_ragnarok.jpg" class="slide">
            <img src="images/elden_ring.jpg" class="slide">
            <img src="images/cyberpunk_2077.jpg" class="slide">
            <img src="images/spiderman_miles_morales.jpg" class="slide">
            <img src="images/rdr2.jpg" class="slide">
        </div>
        <div class="hero-content">
            <h1>Welcome to <span class="blue-text">Game</span>-Heaven</h1>
            <p>Discover, buy, and play the best games in a true gamer’s paradise. Experience a store with the vibe of Epic and Steam, but made just for you!</p>
        </div>
    </section>
    <script>
        let slides = document.querySelectorAll('.hero-slideshow .slide');
        let current = 0;
        setInterval(() => {
            slides[current].classList.remove('active');
            current = (current + 1) % slides.length;
            slides[current].classList.add('active');
        }, 2500);
    </script>
</main>
<?php
include 'include/footer.php';?>