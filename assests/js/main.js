document.addEventListener("DOMContentLoaded", function () {

    /* ============================
        MOBILE NAV
    ============================= */
    const navToggle = document.getElementById("navToggle");
    const mainNav = document.getElementById("mainNav");

    if (navToggle && mainNav) {
        navToggle.addEventListener("click", () => {
            mainNav.classList.toggle("open");
        });
    }


    /* ============================
        HERO SLIDER (UPDATED)
    ============================= */
    const heroSlides = document.querySelectorAll(".hero-slide");
    const heroDotsContainer = document.getElementById("heroDots");
    let heroIndex = 0;
    let heroTimer;

    if (heroSlides.length && heroDotsContainer) {

        // create dots dynamically
        heroSlides.forEach((_, i) => {
            const dot = document.createElement("button");
            dot.setAttribute("aria-label", "Go to slide " + (i + 1));

            dot.addEventListener("click", () => {
                heroIndex = i;
                updateHeroSlider();
                resetHeroTimer();
            });

            heroDotsContainer.appendChild(dot);
        });

        // update slider visuals
        function updateHeroSlider() {
            heroSlides.forEach((slide, i) => {
                slide.classList.toggle("active", i === heroIndex);
            });

            const dots = heroDotsContainer.querySelectorAll("button");
            dots.forEach((dot, i) => {
                dot.classList.toggle("active", i === heroIndex);
            });
        }

        // auto slide
        function nextHeroSlide() {
            heroIndex = (heroIndex + 1) % heroSlides.length;
            updateHeroSlider();
        }

        // reset timer when user clicks a dot
        function resetHeroTimer() {
            clearInterval(heroTimer);
            heroTimer = setInterval(nextHeroSlide, 7000);
        }

        updateHeroSlider(); // initial load
        heroTimer = setInterval(nextHeroSlide, 7000);
    }


    /* ============================
        LATEST INFO SLIDER
    ============================= */
    const infoSlides = document.querySelectorAll(".info-slide");
    const infoBtns = document.querySelectorAll(".info-slider-controls .slider-btn");
    let infoIndex = 0;

    function updateInfoSlider() {
        infoSlides.forEach((slide, i) => {
            slide.classList.toggle("active", i === infoIndex);
        });
    }

    if (infoSlides.length && infoBtns.length) {
        infoBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                const dir = btn.dataset.direction;
                if (dir === "next") {
                    infoIndex = (infoIndex + 1) % infoSlides.length;
                } else {
                    infoIndex = (infoIndex - 1 + infoSlides.length) % infoSlides.length;
                }
                updateInfoSlider();
            });
        });

        // set initial state
        updateInfoSlider();
    }
});
