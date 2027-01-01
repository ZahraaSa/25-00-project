(() => {
    const slides = document.querySelectorAll('.slide');
    const dotsContainer = document.getElementById('sliderDots');
    const prevButton = document.getElementById('prevBtn');
    const nextButton = document.getElementById('nextBtn');

    if (!slides.length || !dotsContainer || !prevButton || !nextButton) {
        return;
    }

    let currentSlide = 0;
    let sliderInterval;

    const dots = Array.from(slides, (_, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'dot';
        dot.setAttribute('aria-label', `Go to slide ${index + 1}`);
        dot.addEventListener('click', () => {
            showSlide(index);
            restartSlider();
        });
        dotsContainer.appendChild(dot);
        return dot;
    });

    function showSlide(index) {
        currentSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === currentSlide;
            slide.classList.toggle('active', isActive);
            dots[slideIndex].classList.toggle('active', isActive);
            dots[slideIndex].setAttribute('aria-current', isActive ? 'true' : 'false');
        });
    }

    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    function restartSlider() {
        window.clearInterval(sliderInterval);
        sliderInterval = window.setInterval(nextSlide, 5000);
    }

    nextButton.addEventListener('click', () => {
        nextSlide();
        restartSlider();
    });

    prevButton.addEventListener('click', () => {
        showSlide(currentSlide - 1);
        restartSlider();
    });

    showSlide(0);
    restartSlider();
})();
