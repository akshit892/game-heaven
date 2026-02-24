<?php
include 'includes/header.php';
?>
<main>
    <section class="hero">
        <div class="hero-slideshow">
            <img src="images/games/gta5.jpg" class="slide active">
            <img src="images/games/god_of_war_ragnarok.jpg" class="slide">
            <img src="images/games/elden_ring.jpg" class="slide">
            <img src="images/games/cyberpunk_2077.jpg" class="slide">
            <img src="images/games/spiderman_miles_morales.jpg" class="slide">
            <img src="images/games/rdr2.jpg" class="slide">
        </div>
        <div class="hero-content">
            <h1>Welcome to <span class="blue-text">Game</span>-Heaven</h1>
            <p>Discover, buy, and play the best games in a true gamer’s paradise. Experience a store with the vibe of Epic and Steam, but made just for you!</p>
            <a href="games.php" class="btn">Browse Games</a>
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
include 'includes/footer.php';
?> 