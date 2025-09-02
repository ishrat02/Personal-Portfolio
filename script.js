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
// open bottom sheet 
const showModalBtns = document.querySelectorAll(".super-button"); // get all buttons
const bottomSheet = document.querySelector(".bottom-sheet");
const sheetOverlay = bottomSheet.querySelector(".sheet-overlay");
const sheetContent = bottomSheet.querySelector(".content");
const dragIcon = bottomSheet.querySelector(".drag-icon");
const sheetTitle = document.getElementById("sheetTitle");
const sheetDesc = document.getElementById("sheetDesc");
const sheetImg = document.getElementById("sheetImg");
const sheetTags = document.getElementById("sheetTags");
const sheetLinks = document.getElementById("sheetLinks");
let isDragging = false;
const showBottomSheet = () => {
  bottomSheet.classList.add("show");
};
const hideBottomSheet = () => {
  bottomSheet.classList.remove("show");
};
const dragStart = () => {
  isDragging = true;
};
const dragging = (e) => {
  if (!isDragging) return;
  
  // Calculate height relative to bottom
  const newHeight = window.innerHeight - e.clientY;

  // Prevent overflow (don’t let it go bigger than viewport)
  if (newHeight < 100) {
    sheetContent.style.height = `100px`; // minimum
  } else if (newHeight > window.innerHeight) {
    sheetContent.style.height = `${window.innerHeight}px`; // max
  } else {
    sheetContent.style.height = `${newHeight}px`;
  }
};
const dragStop = () => {
  isDragging = false;
  sheetContent.style.transition = "0.3s ease";
  const currentHeight = parseInt(sheetContent.style.height);

  if (currentHeight < window.innerHeight / 2) {
    // Close if sheet dragged more than halfway down
    bottomSheet.classList.remove("show");
    sheetContent.style.height = ""; // reset height
  }
};
document.addEventListener("mouseup", dragStop);
dragIcon.addEventListener("mousedown", dragStart);
document.addEventListener("mousemove", dragging);
showModalBtns.forEach(btn => {
  btn.addEventListener("click", () => {
    const title = btn.getAttribute("data-title");
    const desc = btn.getAttribute("data-desc");
    const tags = btn.getAttribute("data-tags");
    const img = btn.getAttribute("data-img");
    const github = btn.getAttribute("data-github");
    const demo = btn.getAttribute("data-demo");

    // Fill data
    sheetTitle.textContent = title;
    sheetDesc.textContent = desc;
    sheetImg.src = img;
    sheetImg.alt = title;

    // Tags
    sheetTags.innerHTML = "";
    tags.split(",").forEach(tag => {
      const span = document.createElement("span");
      span.textContent = tag.trim();
      sheetTags.appendChild(span);
    });

    // Links
    sheetLinks.innerHTML = "";
    if (github) {
  const btn = document.createElement("a");
  btn.href = github;
  btn.target = "_blank";
  btn.classList.add("btn-github");
  btn.innerHTML = `
    <span><i class="fa-brands fa-github"></i>View on GitHub</span>
  `;
  sheetLinks.appendChild(btn);
}

if (demo) {
  const btn = document.createElement("a");
  btn.href = demo;
  btn.target = "_blank";
  btn.classList.add("btn-demo");
  btn.innerHTML = `<span><i class="fa-solid fa-globe"></i> Live Demo</span>`;
  sheetLinks.appendChild(btn);
}
    bottomSheet.classList.add("show");
  });
});
sheetOverlay.addEventListener("click", hideBottomSheet);
// Touch events for mobile
dragIcon.addEventListener("touchstart", (e) => {
  isDragging = true;
  sheetContent.style.transition = "none";
}, { passive: true });

document.addEventListener("touchmove", (e) => {
  if (!isDragging) return;
  e.preventDefault(); // prevent scrolling
  const touchY = e.touches[0].clientY;
  const newHeight = window.innerHeight - touchY;

  const clampedHeight = Math.max(100, Math.min(newHeight, window.innerHeight));
  sheetContent.style.height = `${clampedHeight}px`;
}, { passive: false });

document.addEventListener("touchend", () => {
  if (!isDragging) return;
  isDragging = false;
  sheetContent.style.transition = "0.3s ease";

  const currentHeight = parseInt(sheetContent.style.height);

  if (currentHeight < window.innerHeight / 2) {
    bottomSheet.classList.remove("show");
    sheetContent.style.height = "";
  }
});
