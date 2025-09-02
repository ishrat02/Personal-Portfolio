// hover er js
let list = document.querySelectorAll('.navigation li');
function activeLink() {
    list.forEach((item) => item.classList.remove('hovered'));
    this.classList.add('hovered');
}
list.forEach((item) => item.addEventListener('mouseover', activeLink));
// toggle button 
let toggle = document.querySelector(".toggle");
let navigation = document.querySelector(".navigation");
let main = document.querySelector(".main");
let closeBtn = document.querySelector('.close-btn');

function toggleNav() {
    navigation.classList.toggle('active');
    main.classList.toggle('active');
    document.body.classList.toggle('navigation-open');
}

toggle.addEventListener('click', toggleNav);
closeBtn.addEventListener('click', toggleNav);
// Section toggling
const sections = document.querySelectorAll('.section');
const navLinks = document.querySelectorAll('.navigation ul li a');

function showSection(sectionId) {
    sections.forEach(sec => sec.classList.remove('active'));
    document.getElementById(sectionId).classList.add('active');
}

// Map nav index to section IDs
const sectionMap = {
    0: 'dashboard-section',
    1: 'inbox-section',
    2: 'edit-section',
    3: 'signout-section'
};

// Add click event to nav links
navLinks.forEach((link, idx) => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        showSection(sectionMap[idx]);
    });
});

// Default section
showSection('inbox-section');
let messageIds = [];
let currentIndex = -1;

document.querySelectorAll('.message-row').forEach((row, index) => {
  const id = row.getAttribute('data-id');
  messageIds.push(id);

  row.addEventListener('click', function(e) {
    if (e.target.type === 'checkbox') return; // ignore checkbox clicks
    currentIndex = index;
    openMessage(id);
  });
});

function openMessage(id) {
  fetch('message-details.php?id=' + id)
    .then(res => res.json())
    .then(data => {
      document.getElementById('modalName').textContent = data.first_name + " " + data.last_name;
      document.getElementById('modalEmail').textContent = data.email;
      document.getElementById('modalPhone').textContent = data.phone;
      document.getElementById('modalServices').textContent = data.services;
      document.getElementById('modalMessage').textContent = data.message;
      document.getElementById('modalDate').textContent = data.date;
      document.getElementById('messageModal').style.display = 'flex';

      // Enable/disable nav buttons
      document.getElementById('prevMsg').disabled = (currentIndex <= 0);
      document.getElementById('nextMsg').disabled = (currentIndex >= messageIds.length - 1);
    });
}

document.getElementById('prevMsg').addEventListener('click', () => {
  if (currentIndex > 0) {
    currentIndex--;
    openMessage(messageIds[currentIndex]);
  }
});

document.getElementById('nextMsg').addEventListener('click', () => {
  if (currentIndex < messageIds.length - 1) {
    currentIndex++;
    openMessage(messageIds[currentIndex]);
  }
});

// Close modal
document.querySelector('.close-modal').onclick = function() {
  document.getElementById('messageModal').style.display = 'none';
};
window.onclick = function(event) {
  if (event.target.id === 'messageModal') {
    document.getElementById('messageModal').style.display = 'none';
  }
};
//toggle logic in edit projects section
document.getElementById("addProjectCard").onclick = () => {
  document.getElementById("addProjectForm").style.display = "block";
  document.getElementById("modifyProjectsList").style.display = "none";
};

document.getElementById("modifyProjectCard").onclick = () => {
  document.getElementById("modifyProjectsList").style.display = "block";
  document.getElementById("addProjectForm").style.display = "none";
};
//newly added js
const addCard = document.getElementById("addProjectCard");
const modifyCard = document.getElementById("modifyProjectCard");
const addForm = document.getElementById("addProjectForm");
const modifyList = document.getElementById("modifyProjectsList");
const options = document.getElementById("projectOptions");
const backBtn = document.getElementById("backBtn");
const title = document.getElementById("editSectionTitle");

addCard.addEventListener("click", () => {
  options.style.display = "none";
  addForm.style.display = "block";
  title.textContent = "Add Project";
  backBtn.style.display = "inline-block";
});

modifyCard.addEventListener("click", () => {
  options.style.display = "none";
  modifyList.style.display = "block";
  title.textContent = "Modify Project";
  backBtn.style.display = "inline-block";
});

backBtn.addEventListener("click", () => {
  addForm.style.display = "none";
  modifyList.style.display = "none";
  options.style.display = "flex";
  title.textContent = "Edit Projects";
  backBtn.style.display = "none";
});

const modifyBtns = document.querySelectorAll(".modifyBtn");
const modifyModal = document.getElementById("modifyModal");
const modifyModalBody = document.getElementById("modifyModalBody");
const closeModal = modifyModal.querySelector(".close-modal");

modifyBtns.forEach(btn => {
  btn.addEventListener("click", () => {
    const id = btn.getAttribute("data-id");
    fetch(`projects-handler.php?action=edit&id=${id}`)
      .then(res => res.text())
      .then(html => {
        modifyModalBody.innerHTML = html;
        modifyModal.style.display = "block";
      });
  });
});

closeModal.addEventListener("click", () => {
  modifyModal.style.display = "none";
});
