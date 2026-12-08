document.addEventListener('DOMContentLoaded', function () {

    const slides = document.querySelectorAll('.banner-slide');
    const dotsContainer = document.querySelector('.banner-dots');

    if (slides.length === 0) {
        return;
    }

    let currentSlide = 0;
    let autoplayInterval;

    // Show a particular banner
    function showSlide(index) {

        slides.forEach(slide => {
            slide.classList.remove('active');
        });

        const dots = document.querySelectorAll('.banner-dot');

        dots.forEach(dot => {
            dot.classList.remove('active');
        });

        currentSlide = index;

        slides[currentSlide].classList.add('active');

        if (dots[currentSlide]) {
            dots[currentSlide].classList.add('active');
        }
    }

    // Create navigation dots
    if (dotsContainer && slides.length > 1) {

        slides.forEach((slide, index) => {

            const dot = document.createElement('button');

            dot.type = 'button';
            dot.classList.add('banner-dot');
            dot.setAttribute('aria-label', 'Go to banner ' + (index + 1));

            dot.addEventListener('click', function () {
                showSlide(index);
                restartAutoplay();
            });

            dotsContainer.appendChild(dot);

        });

        // Previous button
        document.querySelector('.previous-banner')
            .addEventListener('click', function () {

                let nextIndex = currentSlide - 1;

                if (nextIndex < 0) {
                    nextIndex = slides.length - 1;
                }

                showSlide(nextIndex);
                restartAutoplay();

            });

        // Next button
        document.querySelector('.next-banner')
            .addEventListener('click', function () {

                let nextIndex = currentSlide + 1;

                if (nextIndex >= slides.length) {
                    nextIndex = 0;
                }

                showSlide(nextIndex);
                restartAutoplay();

            });

        // Automatic rotation
        function startAutoplay() {

            autoplayInterval = setInterval(function () {

                let nextIndex = currentSlide + 1;

                if (nextIndex >= slides.length) {
                    nextIndex = 0;
                }

                showSlide(nextIndex);

            }, 5000);

        }

        function restartAutoplay() {
            clearInterval(autoplayInterval);
            startAutoplay();
        }

        showSlide(0);
        startAutoplay();

    } else {

        showSlide(0);

    }
});