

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

  