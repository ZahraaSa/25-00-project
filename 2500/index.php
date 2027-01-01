<?php
session_start();

require_once __DIR__ . '/config/database.php';

$newsItems = $pdo->query(
    'SELECT title, content, image FROM news ORDER BY created_at DESC LIMIT 3'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>25:00 | Beyond the Ordinary Hour</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/homepage.css">
    <link rel="stylesheet" href="assets/css/site-layout.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main>
        <section class="hero" aria-label="Featured cinema experiences">
            <div class="slide active" style="background-image: url('assets/images/hero-1.jpeg');">
                <div class="slide-content">
                    <div class="slide-subtitle">Beyond the Ordinary</div>
                    <h1>25:00 Cinema</h1>
                    <p>More than a movie. An extraordinary private cinema experience made for unforgettable moments.</p>
                    <a href="products.php" class="hero-btn">Explore Our Halls</a>
                </div>
            </div>

            <div class="slide" style="background-image: url('assets/images/hero-2.jpeg');">
                <div class="slide-content">
                    <div class="slide-subtitle">Your Private Escape</div>
                    <h1>Feel Every Moment</h1>
                    <p>Discover a world of comfort, luxury and cinematic magic.</p>
                    <a href="products.php" class="hero-btn">Discover More</a>
                </div>
            </div>

            <div class="slide" style="background-image: url('assets/images/hero-3.jpeg');">
                <div class="slide-content">
                    <div class="slide-subtitle">Make It Memorable</div>
                    <h1>Your Time. Your Story.</h1>
                    <p>Celebrate special moments in your own private cinema.</p>
                    <a href="products.php" class="hero-btn">Book Your Experience</a>
                </div>
            </div>

            <button class="slider-arrow prev" id="prevBtn" type="button" aria-label="Previous slide">&#10094;</button>
            <button class="slider-arrow next" id="nextBtn" type="button" aria-label="Next slide">&#10095;</button>
            <div class="slider-dots" id="sliderDots" aria-label="Choose a slide"></div>
        </section>

        <section class="about-section" id="about">
            <div class="container about-content">
                <div class="about-text">
                    <div class="section-label">The Story Behind the Extra Hour</div>
                    <h2>An Extra Hour. <span class="gold-text">A Different World.</span></h2>
                    <p>
                        We named it 25:00 because the best nights never fit into an ordinary schedule.
                        Built for those who want more than a seat in a crowded theater, 25:00 reimagines
                        cinema as a private, intimate escape. From the moment you step inside, every
                        detail revolves around you—the movie on the screen, the tone of the lights,
                        the playlist before the opening scene, and the snacks delivered quietly to your seat.
                        It isn’t just about watching a film; it’s about owning the moment.
                    </p>
                    <a href="products.php" class="hero-btn">Explore Our Halls</a>
                </div>
            </div>
        </section>

        <section class="news-section" id="news">
            <div class="container">
                <div class="section-heading">
                    <div class="section-label">What's New</div>
                    <h2>Latest <span class="gold-text">News</span></h2>
                    <p>Discover what's happening at 25:00.</p>
                </div>

                <div class="news-grid">
                    <?php if ($newsItems): ?>
                        <?php foreach ($newsItems as $item): ?>
                            <article class="news-card">
                                <img
                                    src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>"
                                    loading="lazy"
                                >
                                <div class="news-info">
                                    <h3><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p><?= htmlspecialchars($item['content'], ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No news available yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="gallery-section" id="gallery">
            <div class="container">
                <div class="section-heading">
                    <div class="section-label">Our Atmosphere</div>
                    <h2>Experience <span class="gold-text">25:00</span></h2>
                    <p>A glimpse into our cinematic world.</p>
                </div>

                <div class="gallery-grid">
                    <img src="assets/images/gallery-1.jpg" alt="Cinema gallery image 1" loading="lazy">
                    <img src="assets/images/gallery-2.jpg" alt="Cinema gallery image 2" loading="lazy">
                    <img src="assets/images/gallery-3.jpg" alt="Cinema gallery image 3" loading="lazy">
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>

    <script src="assets/js/homepage.js" defer></script>
</body>
</html>
