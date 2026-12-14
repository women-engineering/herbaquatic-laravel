'use strict';



/**
 * add event listener on multiple elements
 */

const addEventOnElements = function (elements, eventType, callback) {
  for (let i = 0, len = elements.length; i < len; i++) {
    elements[i].addEventListener(eventType, callback);
  }
}



/**
 * NAVBAR TOGGLE FOR MOBILE
 */

const navbar = document.querySelector("[data-navbar]");
const navTogglers = document.querySelectorAll("[data-nav-toggler]");
const overlay = document.querySelector("[data-overlay]");

const toggleNavbar = function () {
  navbar.classList.toggle("active");
  overlay.classList.toggle("active");
  document.body.classList.toggle("nav-active");
}

addEventOnElements(navTogglers, "click", toggleNavbar);



/**
 * HEADER
 * active header when window scroll down to 100px
 */

const header = document.querySelector("[data-header]");

window.addEventListener("scroll", function () {
  if (window.scrollY > 100) {
    header.classList.add("active");
  } else {
    header.classList.remove("active");
  }
});



/**
 * SLIDER
 */

const sliders = document.querySelectorAll("[data-slider]");

const initSlider = function(currentSlider) {

  const sliderContainer = currentSlider.querySelector("[data-slider-container]");
  const sliderPrevBtn = currentSlider.querySelector("[data-slider-prev]");
  const sliderNextBtn = currentSlider.querySelector("[data-slider-next]");

  if (!sliderContainer) return;

  const items = sliderContainer.children;
  const totalSlides = items.length;
  let currentSlidePos = 0;
  let autoSlideTimer = null;

  // Set active class on initial slide
  for (let i = 0; i < totalSlides; i++) {
    if (i === 0) {
      items[i].classList.add("active");
    } else {
      items[i].classList.remove("active");
    }
  }

  const showSlide = function (index) {
    for (let i = 0; i < totalSlides; i++) {
      if (i === index) {
        items[i].classList.add("active");
      } else {
        items[i].classList.remove("active");
      }
    }
  }

  /**
   * NEXT SLIDE
   */
  const slideNext = function () {
    currentSlidePos = (currentSlidePos + 1) % totalSlides;
    showSlide(currentSlidePos);
  }

  /**
   * PREVIOUS SLIDE
   */
  const slidePrev = function () {
    currentSlidePos = (currentSlidePos - 1 + totalSlides) % totalSlides;
    showSlide(currentSlidePos);
  }

  // Manual Controls
  if (sliderNextBtn) {
    sliderNextBtn.addEventListener("click", function () {
      slideNext();
      resetAutoSlide();
    });
  }

  if (sliderPrevBtn) {
    sliderPrevBtn.addEventListener("click", function () {
      slidePrev();
      resetAutoSlide();
    });
  }

  // Autoplay functionality (every 4.5 seconds)
  const startAutoSlide = function () {
    if (!autoSlideTimer && totalSlides > 1) {
      autoSlideTimer = setInterval(slideNext, 4500);
    }
  }

  const stopAutoSlide = function () {
    if (autoSlideTimer) {
      clearInterval(autoSlideTimer);
      autoSlideTimer = null;
    }
  }

  const resetAutoSlide = function () {
    stopAutoSlide();
    startAutoSlide();
  }

  // Start autoplay initially
  startAutoSlide();

  // Pause on Hover
  const heroSection = currentSlider.closest('.immersive-hero') || currentSlider;
  heroSection.addEventListener("mouseenter", stopAutoSlide);
  heroSection.addEventListener("mouseleave", startAutoSlide);

  if (totalSlides <= 1) {
    if (sliderNextBtn) sliderNextBtn.style.display = "none";
    if (sliderPrevBtn) sliderPrevBtn.style.display = "none";
  }

}

for (let i = 0, len = sliders.length; i < len; i++) { initSlider(sliders[i]); }



/**
 * ACCORDION
 */

const accordions = document.querySelectorAll("[data-accordion]");

let lastActiveAccordion = accordions[0];

const initAccordion = function (currentAccordion) {

  const accordionBtn = currentAccordion.querySelector("[data-accordion-btn]");

  const expandAccordion = function () {
    if (lastActiveAccordion && lastActiveAccordion !== currentAccordion) {
      lastActiveAccordion.classList.remove("expanded");
    }

    currentAccordion.classList.toggle("expanded");

    lastActiveAccordion = currentAccordion;
  }

  accordionBtn.addEventListener("click", expandAccordion);

}

for (let i = 0, len = accordions.length; i < len; i++) { initAccordion(accordions[i]); }

/**
 * TOGGLE TEAM ACCORDION
 */
function toggleTeamList() {
  const btn = document.querySelector('.team-toggle-btn');
  const wrapper = document.getElementById('teamAccordionWrapper');
  if (wrapper && btn) {
    btn.classList.toggle('active');
    wrapper.classList.toggle('open');
  }
}


