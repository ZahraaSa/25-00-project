let slides = document.querySelectorAll('.slide');
let prevButton = document.getElementById('prevBtn');
let nextButton = document.getElementById('nextBtn');

let currentSlide = 0;
let sliderInterval;

function showSlide(index) {
    
    if (index >= slides.length) {
        currentSlide = 0;
    } else if (index < 0) {
        currentSlide = slides.length - 1;
    } else {
        currentSlide = index;
    }

  
    for (let i = 0; i < slides.length; i++) {
        slides[i].classList.remove('active');
    }

   
    slides[currentSlide].classList.add('active');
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