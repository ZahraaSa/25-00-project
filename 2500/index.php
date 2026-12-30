
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>25:00 | Beyond the Ordinary Hour</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/homepage.css">
    <link rel="stylesheet" href="assets/css/site-layout.css">
    
</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <!-- 
         HERO SLIDER
     -->

    <section class="hero">

        <div class="slide active"
             style="background-image: url('assets/images/hero-1.jpeg');">

            <div class="slide-content">
                <div class="slide-subtitle">Beyond the Ordinary</div>

                <h1>25:00 Cinema</h1>

                <p>
                    More than a movie. An extraordinary private cinema
                    experience made for unforgettable moments.
                </p>

                <a href="products.php" class="hero-btn">
                    Explore Our Halls
                </a>
            </div>
        </div>

        <div class="slide"
             style="background-image: url('assets/images/hero-2.jpeg');">

            <div class="slide-content">
                <div class="slide-subtitle">Your Private Escape</div>

                <h1>Feel Every Moment</h1>

                <p>
                    Discover a world of comfort, luxury and cinematic magic.
                </p>

                <a href="products.php" class="hero-btn">
                    Discover More
                </a>
            </div>
        </div>

        <div class="slide"
             style="background-image: url('assets/images/hero-3.jpeg');">

            <div class="slide-content">
                <div class="slide-subtitle">Make It Memorable</div>

                <h1>Your Time. Your Story.</h1>

                <p>
                    Celebrate special moments in your own private cinema.
                </p>

                <a href="products.php" class="hero-btn">
                    Book Your Experience
                </a>
            </div>
        </div>

        <button class="slider-arrow prev" id="prevBtn"
                aria-label="Previous slide">&#10094;</button>

        <button class="slider-arrow next" id="nextBtn"
                aria-label="Next slide">&#10095;</button>

        <div class="slider-dots" id="sliderDots"></div>

    </section>


    <!-- 
         ABOUT
     -->

    <section class="about-section" id="about">

        <div class="container about-content">

            <div class="about-image">
                <img src="assets/images/about-cinema.jpg"
                     alt="Luxury private cinema">
            </div>

            <div class="about-text">

                <div class="section-label">Discover 25:00</div>

                <h2>
                    An Extra Hour.
                    <span class="gold-text">A Different World.</span>
                </h2>

                <p>
                    At 25:00, cinema becomes more than watching a movie.
                    It becomes a private experience designed around you.
                </p>

                <p lang="ar" dir="rtl">
                    في 25:00، كل لحظة إلها طابعها الخاص.
                    عيش تجربة سينمائية مختلفة، ضمن أجواء من الراحة والفخامة.
                </p>

                <a href="products.php" class="hero-btn">
                    Explore Our Halls
                </a>

            </div>

        </div>

    </section>


    <!-- 
         LATEST NEWS
     -->

    <section class="news-section" id="news">

        <div class="container">

            <div class="section-heading">

                <div class="section-label">What's New</div>

                <h2>Latest <span class="gold-text">News</span></h2>

                <p>Discover what's happening at 25:00.</p>

            </div>

            <div class="news-grid">

                <article class="news-card">

                    <img src="assets/images/news-1.jpg"
                         alt="Cinema experience">

                    <div class="news-info">
                        <h3>A New Cinema Experience</h3>
                        <p>
                            Discover a different way to enjoy your favorite movies.
                        </p>
                    </div>

                </article>

                <article class="news-card">

                    <img src="assets/images/news-2.jpg"
                         alt="Private cinema">

                    <div class="news-info">
                        <h3>Moments Worth Celebrating</h3>
                        <p>
                            Make your special occasions unforgettable.
                        </p>
                    </div>

                </article>

                <article class="news-card">

                    <img src="assets/images/news-3.jpg"
                         alt="Luxury cinema hall">

                    <div class="news-info">
                        <h3>Explore Our Private Halls</h3>
                        <p>
                            Find the perfect space for your next experience.
                        </p>
                    </div>

                </article>

            </div>

        </div>

    </section>


    <!-- 
         GALLERY
     -->

    <section class="gallery-section" id="gallery">

        <div class="container">

            <div class="section-heading">

                <div class="section-label">Our Atmosphere</div>

                <h2>Experience <span class="gold-text">25:00</span></h2>

                <p>A glimpse into our cinematic world.</p>

            </div>

            <div class="gallery-grid">

                <img src="assets/images/gallery-1.jpg"
                     alt="Cinema gallery image 1">

                <img src="assets/images/gallery-2.jpg"
                     alt="Cinema gallery image 2">

                <img src="assets/images/gallery-3.jpg"
                     alt="Cinema gallery image 3">

            </div>

        </div>

    </section>


    <!-- 
         CONTACT
     -->

    
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <!-- 
         SLIDER JAVASCRIPT
     -->
<script src="assets/js/homepage.js"></script>

</body>
</html>
