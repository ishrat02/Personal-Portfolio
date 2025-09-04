document.addEventListener("DOMContentLoaded", function () {
  AOS.init({
  duration: 800,
  once: false,
  offset: 200
});
});

const textEl = document.getElementById('text_change');
const originalText = "Based in Bangladesh";
const changedText = "আপনাকে স্বাগতম 🤗!";

textEl.addEventListener('mouseenter', () => {
  if (!isTouchDevice()) textEl.textContent = changedText;
});

textEl.addEventListener('mouseleave', () => {
  if (!isTouchDevice()) textEl.textContent = originalText;
});

textEl.addEventListener('click', () => {
  if (isTouchDevice()) textEl.textContent = changedText;
});

document.addEventListener('click', (e) => {
  if (isTouchDevice() && !textEl.contains(e.target)) {
    textEl.textContent = originalText;
  }
});

function isTouchDevice() {
  return window.matchMedia("(pointer: coarse)").matches;
}
document.querySelectorAll(".portfolio-card").forEach(card => {
  card.style.opacity = 0;
  card.style.transform = "translateY(20px)";
  setTimeout(() => {
    card.style.opacity = 1;
    card.style.transform = "translateY(0)";
    card.style.transition = "all 0.6s ease";
  }, 200);
}); 
document.getElementById('contactForm').addEventListener('submit', function(e) {
    const checkboxes = document.querySelectorAll('input[name="services[]"]');
    let oneChecked = false;
    checkboxes.forEach(cb => {
        if (cb.checked) oneChecked = true;
    });

    if (!oneChecked) {
        e.preventDefault(); 
        alert("Please select at least one service.");
    }
});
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

  const newHeight = window.innerHeight - e.clientY;

  if (newHeight < 100) {
    sheetContent.style.height = `100px`; 
  } else if (newHeight > window.innerHeight) {
    sheetContent.style.height = `${window.innerHeight}px`; 
  } else {
    sheetContent.style.height = `${newHeight}px`;
  }
};
const dragStop = () => {
  isDragging = false;
  sheetContent.style.transition = "0.3s ease";
  const currentHeight = parseInt(sheetContent.style.height);

  if (currentHeight < window.innerHeight / 2) {
    bottomSheet.classList.remove("show");
    sheetContent.style.height = ""; 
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

    sheetTitle.textContent = title;
    sheetDesc.textContent = desc;
    sheetImg.src = img;
    sheetImg.alt = title;

    sheetTags.innerHTML = "";
    tags.split(",").forEach(tag => {
      const span = document.createElement("span");
      span.textContent = tag.trim();
      sheetTags.appendChild(span);
    });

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

dragIcon.addEventListener("touchstart", (e) => {
  isDragging = true;
  sheetContent.style.transition = "none";
}, { passive: true });

document.addEventListener("touchmove", (e) => {
  if (!isDragging) return;
  e.preventDefault(); 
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
