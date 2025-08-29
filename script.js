document.addEventListener("DOMContentLoaded", function () {
  AOS.init();
});

const textEl = document.getElementById('text_change');
const originalText = "Based in Bangladesh";
const changedText = "আপনাকে স্বাগতম 🤗!";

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
//preventing from sending empty checkbox 
document.getElementById('contactForm').addEventListener('submit', function(e) {
    const checkboxes = document.querySelectorAll('input[name="services[]"]');
    let oneChecked = false;
    checkboxes.forEach(cb => {
        if (cb.checked) oneChecked = true;
    });

    if (!oneChecked) {
        e.preventDefault(); // prevent form submission
        alert("Please select at least one service.");
    }
});
// success message 
// const form = document.getElementById("contactForm");
// const popup = document.getElementById("popup");

// form.addEventListener("submit", function(e) {
//   e.preventDefault(); // prevent page reload
//   let formData = new FormData(form);

//   fetch("contact.php", {
//     method: "POST",
//     body: formData
//   })
//   .then(res => res.text())
//   .then(data => {
//     if(data.trim() === "success"){
//       popup.classList.add("open-popup"); 
//       form.reset();
//     } else {
//       alert("Something went wrong, please try again.");
//     }
//   })
//   .catch(err => console.error(err));
// });