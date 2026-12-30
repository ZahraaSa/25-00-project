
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

    <style>

        .hero {
            position: relative;
            width: 100%;
            height: 90vh;
            min-height: 550px;
            overflow: hidden;
            background: var(--color-bg);
        }

        .slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            transition: opacity 1s ease, visibility 1s ease;
            background-size: cover;
            background-position: center;
        }

        .slide.active {
            opacity: 1;
            visibility: visible;
        }

        .slide::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(
                    to top,
                    rgba(16, 16, 20, .95),
                    rgba(16, 16, 20, .15) 65%,
                    rgba(16, 16, 20, .55)
                );
        }

        .slide-content {
            position: absolute;
            z-index: 2;
            bottom: 15%;
            left: 8%;
            max-width: 650px;
        }

        .slide-subtitle {
            color: var(--color-gold);
            letter-spacing: 4px;
            text-transform: uppercase;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .slide-content h1 {
            font-family: var(--font-display);
            font-size: clamp(3rem, 7vw, 6rem);
            color: var(--color-text);
            margin-bottom: 20px;
        }

        .slide-content p {
            color: #ddd;
            font-size: 17px;
            max-width: 500px;
            margin-bottom: 30px;
        }

        .hero-btn {
            display: inline-block;
            padding: 13px 30px;
            background: var(--color-burgundy);
            color: var(--color-text);
            border: 1px solid var(--color-gold);
            transition: .3s ease;
        }

        .hero-btn:hover {
            background: var(--color-gold);
            color: var(--color-bg);
        }

       

        .slider-arrow {
            position: absolute;
            z-index: 5;
            top: 50%;
            transform: translateY(-50%);
            width: 48px;
            height: 48px;
            border: 1px solid rgba(255,255,255,.5);
            border-radius: 50%;
            background: rgba(0,0,0,.3);
            color: white;
            font-size: 25px;
            cursor: pointer;
            transition: .3s;
        }

        .slider-arrow:hover {
            background: var(--color-gold);
            color: var(--color-bg);
        }

        .prev {
            left: 30px;
        }

        .next {
            right: 30px;
        }

        .slider-dots {
            position: absolute;
            z-index: 5;
            bottom: 35px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }

        .dot {
            width: 9px;
            height: 9px;
            border: none;
            border-radius: 50%;
            background: rgba(255,255,255,.5);
            cursor: pointer;
        }

        .dot.active {
            background: var(--color-gold);
            width: 25px;
            border-radius: 10px;
        }

        /* 
           ABOUT SECTION
         */

        .about-section {
            padding: 100px 0;
            background: var(--color-bg);
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-image img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: var(--radius-md);
            border: 1px solid var(--color-border);
        }

        .section-label {
            color: var(--color-gold);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .about-text h2 {
            font-family: var(--font-display);
            font-size: 42px;
            margin-bottom: 20px;
        }

        .about-text p {
            color: var(--color-muted);
            margin-bottom: 20px;
            line-height: 1.9;
        }

        /* 
           NEWS SECTION
         */

        .news-section {
            padding: 90px 0;
            background: var(--color-surface);
        }

        .section-heading {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-heading h2 {
            font-family: var(--font-display);
            font-size: 42px;
            margin-bottom: 12px;
        }

        .section-heading p {
            color: var(--color-muted);
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .news-card {
            background: var(--color-card);
            border: 1px solid var(--color-border);
            overflow: hidden;
            transition: .3s;
        }

        .news-card:hover {
            transform: translateY(-7px);
            border-color: var(--color-gold);
        }

        .news-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .news-info {
            padding: 25px;
        }

        .news-info h3 {
            margin-bottom: 12px;
            color: var(--color-gold);
        }

        .news-info p {
            color: var(--color-muted);
            font-size: 14px;
        }

        /* 
           GALLERY
         */

        .gallery-section {
            padding: 90px 0;
            background: var(--color-bg);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .gallery-grid img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: .4s;
        }

        .gallery-grid img:hover {
            transform: scale(1.03);
            filter: brightness(.8);
        }

        /* 
           CONTACT
         */

        .contact-section {
            padding: 90px 0;
            background: var(--color-surface);
        }

        .contact-content {
            text-align: center;
        }

        .contact-content h2 {
            font-family: var(--font-display);
            font-size: 40px;
            margin-bottom: 15px;
        }

        .contact-content p {
            color: var(--color-muted);
            margin-bottom: 25px;
        }

        /* 
           RESPONSIVE
        */

        @media (max-width: 768px) {

            .hero {
                height: 75vh;
            }

            .slide-content {
                left: 7%;
                right: 7%;
                bottom: 15%;
            }

            .slide-content h1 {
                font-size: 42px;
            }

            .slide-content p {
                font-size: 14px;
            }

            .about-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .about-text h2,
            .section-heading h2 {
                font-size: 32px;
            }

            .news-grid,
            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .slider-arrow {
                width: 38px;
                height: 38px;
            }

            .prev {
                left: 10px;
            }

            .next {
                right: 10px;
            }
        }
    </style>
</head>

<body>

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

    <section class="contact-section" id="contact">

        <div class="container contact-content">

            <div class="section-label">Get In Touch</div>

            <h2>
                Your Next Experience
                <span class="gold-text">Starts Here.</span>
            </h2>

            <p>
                Have a question? We would love to hear from you.
            </p>

            <p>
                Email us at <a href="mailto:zahorty.1@gmail.com">
                    zahorty.1@gmail.com
                </a>
            </p>
            <p>
                Or call us at <a href="tel:+963-944-123456">
                    +963 944 123 456
                </a>
            </p>
            <p>
                Visit us at <a href="https://goo.gl/maps/your-location"
                    target="_blank" rel="noopener noreferrer">
                    Damascus, Syria
                </a>
            </p>

        </div>

    </section>


    <!-- 
         SLIDER JAVASCRIPT
     -->

    <script>

        const slides = document.querySelectorAll(".slide");
        const dotsContainer = document.getElementById("sliderDots");

        const prevBtn = document.getElementById("prevBtn");
        const nextBtn = document.getElementById("nextBtn");

        let currentSlide = 0;
        let sliderInterval;

        // Create dots
        slides.forEach((slide, index) => {

            const dot = document.createElement("button");

            dot.classList.add("dot");

            dot.setAttribute("aria-label", "Go to slide " + (index + 1));

            dot.addEventListener("click", () => {
                showSlide(index);
                restartSlider();
            });

            dotsContainer.appendChild(dot);

        });

        const dots = document.querySelectorAll(".dot");

        // Show selected slide
        function showSlide(index) {

            slides[currentSlide].classList.remove("active");
            dots[currentSlide].classList.remove("active");

            currentSlide = (index + slides.length) % slides.length;

            slides[currentSlide].classList.add("active");
            dots[currentSlide].classList.add("active");

        }

        // Next slide
        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        // Previous slide
        function previousSlide() {
            showSlide(currentSlide - 1);
        }

        // Restart automatic slider
        function restartSlider() {

            clearInterval(sliderInterval);

            sliderInterval = setInterval(nextSlide, 5000);

        }

        nextBtn.addEventListener("click", () => {
            nextSlide();
            restartSlider();
        });

        prevBtn.addEventListener("click", () => {
            previousSlide();
            restartSlider();
        });

        // Start slider
        showSlide(0);
        restartSlider();

    </script>

</body>
</html>
