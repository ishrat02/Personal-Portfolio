<?php
session_start(); // Start session at the top

// If already logged in in the same session, redirect
if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $valid_username = 'ishrat02';
    $valid_password = '1234';

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['username'] = $username; // Set session
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="admin-style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <p>Please enter your login details</p>
                <h1>Welcome Back</h1>
            </div>
            <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
            <form action="" method="POST" class="form-box">
                <div class="input-group">
                    <input type="text" name="username" id="uname" class="input-field" required>
                    <label for="uname" class="floating-label">Username</label>
                </div>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="input-field" required>
                    <label for="password" class="floating-label">Password</label>
                    <!-- <div class="eye-icon" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </div> -->
                </div>
                <button type="submit" class="form-btn form-btn--submit">Login</button>
            </form>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>
