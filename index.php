<?php
$conn = mysqli_connect('localhost', 'root', '', 'portfolio2') or die('connection failed');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name  = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    $services   = isset($_POST['services']) ? implode(", ", $_POST['services']) : '';
    $message    = mysqli_real_escape_string($conn, $_POST['message']);

    $insert = mysqli_query($conn, "INSERT INTO contacts(first_name, last_name, email, phone, services, message) 
              VALUES('$first_name','$last_name','$email','$phone','$services','$message')") or die('query failed');
    if ($insert) {
        // $toast_message = "<span style='color:green;'>Message sent successfully!</span>";
        $first_name = $last_name = $email = $phone = $message = '';
        $services = [];
        echo "success";
    } else {
        echo "error";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ishrat Binte Ahmed</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-K5m8m7u..." crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav data-aos="zoom-in" data-aos-duration="1000">
    <div class="navbar">
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#projects">Projects</a>
      <a href="#contact">Contact</a>
    </div>
  </nav>
  <!-- home section starts -->
  <section class="home" id="home">
    <div class="hero">
        <div class="profile">
          <img src="photo.jpg" alt="Profile" class="avatar" />
          <div class="info">
            <h2>Ishrat Binte Ahmed<span class="flag"><img src="images.png" alt="Bangladesh" /><span class="based" id="text_change">Based in Bangladesh</span></span></h2>
          </div>
        </div>
        <h1 class="headline">Where <span class="home_gradient">Creativity</span> Flows<br/>Into Every Line of <span class="home_gradient">Code</span></h1>
        <button class="cssbuttons-io-button" onclick="document.getElementById('projects').scrollIntoView({ behavior: 'smooth' })">
          Explore Projects
          <div class="icon">
            <svg height="24" width="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0h24v24H0z" fill="none"></path>
            <path d="M16.172 11l-5.364-5.364 1.414-1.414L20 12l-7.778 7.778-1.414-1.414L16.172 13H4v-2z" fill="currentColor"></path>
            </svg>
          </div>
        </button>
    </div>
  </section>
  <!-- skills section starts  -->
    <section class="tech-section" id="about">
      <h2>Tech Stack</h2>
      <p>I'm proficient in a range of modern technologies that empower me to build highly functional solutions. These are some of my main technologies.</p>

      <div class="tech-grid">
        <div class="tech-card">
          <img src="python-svgrepo-com.svg" alt="Python">
          <div class="tech-info">
            <strong>Python</strong>
            <span>Programming Language</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="Java_Logo.svg" alt="Java">
          <div class="tech-info">
            <strong>Java</strong>
            <span>Programming Language</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="html-icon.svg" alt="HTML">
          <div class="tech-info">
            <strong>HTML</strong>
            <span>Markup Language</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="css-3.svg" alt="CSS">
          <div class="tech-info">
            <strong>CSS</strong>
            <span>Style Sheet Language</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="javascript-logo-svgrepo-com.svg" alt="JavaScript">
          <div class="tech-info">
            <strong>JavaScript</strong>
            <span>Programming Language</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="Bootstrap_logo.svg.svg" alt="Bootstrap">
          <div class="tech-info">
            <strong>Bootstrap</strong>
            <span>CSS Framework</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="php-icon.svg" alt="PHP">
          <div class="tech-info">
            <strong>PHP</strong>
            <span>Backend Language</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="react-svgrepo-com.svg" alt="React">
          <div class="tech-info">
            <strong>React</strong>
            <span>JavaScript Library</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="nodejs-icon-svgrepo-com.svg" alt="NodeJS">
          <div class="tech-info">
            <strong>NodeJS</strong>
            <span>JavaScript Runtime</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="icons8-express-js.svg" alt="Express">
          <div class="tech-info">
            <strong>Express</strong>
            <span>Web Framework</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="firebase-icon.svg" alt="Firebase">
          <div class="tech-info">
            <strong>Firebase</strong>
            <span>Backend-as-a-Service</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="mysql-logo-svgrepo-com.svg" alt="MySQL">
          <div class="tech-info">
            <strong>MySQL</strong>
            <span>Relational Database</span>
          </div>
        </div>
        <div class="tech-card">
          <img src="Android_Studio_icon_(2023).svg.png" alt="Android Studio">
          <div class="tech-info">
            <strong>Android Studio</strong>
            <span>Android Dev IDE</span>
          </div>
        </div>
      </div>
      <div class="experiences">
        <h2>Experiences</h2>
        <p>I am currently pursuing a Bachelor of Science in <strong>Computer Science and Engineering</strong> at <strong>Khulna University of Engineering & Technology (KUET)</strong>. While I do not have any formal job experience yet, I am actively building a strong foundation through my academic studies and personal projects. I am eager to apply my knowledge and skills in practical, real-world environments and continuously strive to grow as a learner and future professional.</p>
      </div>
    </section>
    <section class="portfolio" id="projects">
      <div class="section-title">
        <h2>Featured Projects</h2>
        <!-- <hr> -->
      </div>
      <div class="portfolio-card">
        <div class="card-text">
          <p class="card-category">Android App Development <span>•</span> 2024</p>
          <h3 class="card-title">Productive Panda</h3>
          <p class="card-description">
            Boost your productivity with <strong>Productive Panda</strong>, the simple app for managing tasks, goals, and daily to-dos—all in one place.
          </p>
          <div class="card-tags">
            <span>Android Studio</span>
            <span>Firebase</span>
            <span>Java</span>
          </div>
          <button class="super-button" 
          data-title="Productive Panda"
          data-desc="Boost your productivity with Productive Panda. Manage tasks, goals, and daily to-dos—all in one place."
          data-tags="Android Studio, Firebase, Java"
          data-img="things-34-workflow-automation-hero.jpg"
          data-github="https://github.com/ishrat02/Productive-Panda">
            <span>View Project</span>
            <svg fill="none" viewBox="0 0 24 24" class="arrow">
              <path
                stroke-linejoin="round"
                stroke-linecap="round"
                stroke-width="2"
                stroke="currentColor"
                d="M5 12h14M13 6l6 6-6 6"
              ></path>
            </svg>
          </button>
        </div>
        <div class="card-image">
          <img
            src="things-34-workflow-automation-hero.jpg"
            alt="Productive Panda"
          />
        </div>
      </div>
      <div class="portfolio-card">
        <div class="card-text">
          <p class="card-category">Android App Development <span>•</span> 2024</p>
          <h3 class="card-title">Tic Tac Toe</h3>
          <p class="card-description">
            Play classic Tic Tac Toe with a friend on the same device. No internet needed—just quick, fun matches anytime!
          </p>
          <div class="card-tags">
            <span>Android Studio</span>
            <span>Java</span>
          </div>
          <button class="super-button"
          data-title="Tic Tac Toe"
          data-desc="Play classic Tic Tac Toe with your friend offline. Simple, fun, and lightweight!"
          data-tags="Android Studio, Java"
          data-img="maxresdefault.jpg"
          data-github="https://github.com/ishrat02/Tic-Tac-Toe-Android-Application">
            <span>View Project</span>
            <svg fill="none" viewBox="0 0 24 24" class="arrow">
              <path
                stroke-linejoin="round"
                stroke-linecap="round"
                stroke-width="2"
                stroke="currentColor"
                d="M5 12h14M13 6l6 6-6 6"
              ></path>
            </svg>
          </button>
        </div>
        <div class="card-image">
          <img
            src="maxresdefault.jpg"
            alt="Modern E-commerce"
          />
        </div>
      </div>
      <div class="portfolio-card">
        <div class="card-text">
          <p class="card-category">Web Development <span>•</span> 2025</p>
          <h3 class="card-title">Personal portfolio</h3>
          <p class="card-description">
            A basic portfolio website built with HTML, CSS, and JavaScript to practice layout, styling, and responsive design.
          </p>
          <div class="card-tags">
            <span>HTML</span>
            <span>CSS</span>
            <span>JavaScript</span>
            <span>PHP</span>
          </div> 
          <button class="super-button" 
          data-title="Personal Portfolio"
          data-desc="My first portfolio website. Fully responsive with HTML, CSS, JavaScript, and PHP for backend."
          data-tags="HTML, CSS, JavaScript, PHP"
          data-img="b7b6b186-4008-41a5-b239-88f420c754e3.png"
          data-github="https://github.com/ishrat02/personal-portfolio"
          data-demo="https://yourdomain.com">
            <span>View Project</span>
            <svg fill="none" viewBox="0 0 24 24" class="arrow">
              <path
                stroke-linejoin="round"
                stroke-linecap="round"
                stroke-width="2"
                stroke="currentColor"
                d="M5 12h14M13 6l6 6-6 6"
              ></path>
            </svg>
          </button>
        </div>
        <div class="card-image">
          <img
            src="b7b6b186-4008-41a5-b239-88f420c754e3.png"
            alt="Modern E-commerce"
          />
        </div>
      </div>
    </section>
    <div class="bottom-sheet" id="bottomSheet">
  <div class="sheet-overlay"></div>
  <div class="content">
    <div class="header">
      <div class="drag-icon"><span></span></div>
    </div>
    <div class="body">
      <h2 id="sheetTitle">Project Title</h2>
      <img id="sheetImg" src="" alt="" style="width:100%;border-radius:8px;margin:15px 0;">
      <p id="sheetDesc"></p>
      <div id="sheetTags" class="card-tags"></div>
      <div id="sheetLinks" style="margin-top:15px; display:flex; gap:10px; flex-wrap:wrap;"></div>
    </div>
  </div>
</div>
  <section class="contact-section" id="contact">
    <div class="contact_container">
      <h2>Let’s Work Together</h2>
      <p>Have a project, idea, or opportunity? Feel free to reach out!</p>

      <form class="contact-form" method="POST" id="contactForm">
        <input type="text" name="first_name" placeholder="First Name*" required>
        <input type="text" name="last_name" placeholder="Last Name*" required>
        <input type="email" name="email" placeholder="Email*" required>
        <input type="number" name="phone" placeholder="Phone Number*" required>

        <p class="question" style="font-size:22px;">What would you like to collaborate on?*</p>
        <div class="checkbox-list">
          <label><input type="checkbox" name="services[]" value="Mobile App Design"> Mobile App Design</label>
          <label><input type="checkbox" name="services[]" value="Android Development"> Android Development</label>
          <label><input type="checkbox" name="services[]" value="Branding"> Branding</label>
          <label><input type="checkbox" name="services[]" value="Website"> Website</label>
          <label><input type="checkbox" name="services[]" value="UX/UI Design"> UX/UI Design</label>
        </div>

        <textarea name="message" placeholder="Your Message*" required></textarea>

        <button type="submit" name="send">Send Message
          <img src="arrow-up-right-circle-fill.svg" alt="arrow" class="btn-icon">
        </button>
      </form>
      <div class="popup" id="popup">
        <img src="404-tick.png" alt="tick">
        <h2>Thank You!</h2>
        <p>Your message has been successfully submitted.</p>
        <button type="button" onclick="closePopup()">OK</button>
      </div>
    </div>
  </section>
  <footer class="footer">
    <div class="footer-left">
      <h2>Ishrat Binte Ahmed</h2>
      <p>© 2025 | All rights reserved.</p>
    </div>

    <div class="footer-links">
      <div>
        <h3>Navigate</h3>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#projects">Projects</a></li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="admin.php" style="text-decoration: underline;">Login</a></li>
        </ul>
      </div>
      <div>
        <h3>Socials</h3>
        <ul>
          <li><a href="https://www.linkedin.com/in/ishrat-binte-ahmed/">LinkedIn</a></li>
          <li><a href="https://github.com/ishrat02/">GitHub</a></li>
        </ul>
      </div>
    </div>
  </footer>
  <script>
    let popup = document.getElementById("popup");
let form = document.getElementById("contactForm");

function openPopup() {
  popup.classList.add("open-popup");
}
function closePopup() {
  popup.classList.remove("open-popup");
}

form.addEventListener("submit", function(e) {
  e.preventDefault(); // prevent page reload

  let formData = new FormData(form);

  fetch("", { // send to same PHP file
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    if (data.trim() === "success") {
      openPopup();  // show popup **after successful DB insert**
      form.reset(); // clear form
    } else {
      alert("Something went wrong!");
    }
  })
  .catch(err => console.error(err));
});
  </script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script src="script.js"></script>
</body>
</html>
