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