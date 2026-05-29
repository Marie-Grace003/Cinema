document.addEventListener("DOMContentLoaded", () => {
    const carousel = document.getElementById("carouselInner");
    const slides = Array.from(carousel.children);
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    let currentIndex = 0;
    const totalSlides = slides.length;

    // Fixe les dimensions de manière propre
    carousel.style.width = `${100 * totalSlides}%`;
    slides.forEach((slide) => {
        slide.style.width = `${100 / totalSlides}%`;
        slide.style.flexShrink = "0";
    });

    function updateCarousel() {
        const offset = -(100 / totalSlides) * currentIndex;
        carousel.style.transform = `translateX(${offset}%)`;
    }

    nextBtn.addEventListener("click", () => {
        currentIndex = (currentIndex + 1) % totalSlides;
        updateCarousel();
    });

    prevBtn.addEventListener("click", () => {
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        updateCarousel();
    });

    updateCarousel();

    // Autoplay
    setInterval(() => {
        currentIndex = (currentIndex + 1) % totalSlides;
        updateCarousel();
    }, 4000);
});
