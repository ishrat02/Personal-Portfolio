const validUser = "ishrat02";
const validPass = "1234";

const form = document.getElementById("loginForm");
const uname = document.getElementById("uname");
const password = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");
const eyeIcon = togglePassword.querySelector("i");

// Login validation
form.addEventListener("submit", function (e) {
  e.preventDefault(); // prevent actual form submit

  if (uname.value === validUser && password.value === validPass) {
    window.location.href = "dashboard.php"; // go to dashboard
  } else {
    alert("Invalid Username or Password!");
  }
});

// Password toggle
togglePassword.addEventListener("click", function () {
  const type = password.getAttribute("type") === "password" ? "text" : "password";
  password.setAttribute("type", type);

  // toggle eye / eye-slash icon
  eyeIcon.classList.toggle("fa-eye");
  eyeIcon.classList.toggle("fa-eye-slash");
});