document.addEventListener("DOMContentLoaded", function () {
  AOS.init();
});

const textEl = document.getElementById('text_change');
const originalText = "Based in Bangladesh";
const changedText = "স্বাগতম";

// Change on hover (optional: handled with CSS)
textEl.addEventListener('mouseenter', () => {
  if (!isTouchDevice()) textEl.textContent = changedText;
});

textEl.addEventListener('mouseleave', () => {
  if (!isTouchDevice()) textEl.textContent = originalText;
});

    // Change on touch or click (mobile)
textEl.addEventListener('click', () => {
  if (isTouchDevice()) textEl.textContent = changedText;
});

    // Revert text when clicking/tapping outside
document.addEventListener('click', (e) => {
  if (isTouchDevice() && !textEl.contains(e.target)) {
    textEl.textContent = originalText;
  }
});

function isTouchDevice() {
  return window.matchMedia("(pointer: coarse)").matches;
}

// carousel
var swiper = new Swiper(".swiper", {
  effect: "coverflow",
  grabCursor: true,
  centeredSlides: true,
  slidesPerView: "auto",
  coverflowEffect: {
    rotate: 0,
    stretch: 0,
    depth: 100,
    modifier: 2,
    slideShadows: true
  },
  keyboard: {
    enabled: true
  },
  mousewheel: {
    forceToAxis: true,
    sensitivity: 1,
    thresholdDelta: 70
  },
  spaceBetween: 30,
  loop: true,
  pagination: {
    el: ".swiper-pagination",
    clickable: true
  }
});
// Optional: Fade-in effect for cards
document.querySelectorAll(".portfolio-card").forEach(card => {
  card.style.opacity = 0;
  card.style.transform = "translateY(20px)";
  setTimeout(() => {
    card.style.opacity = 1;
    card.style.transform = "translateY(0)";
    card.style.transition = "all 0.6s ease";
  }, 200);
});
