<?php
session_start();
if (isset($_SESSION['username']) || isset($_COOKIE['username'])) {
    // If only cookie exists, restore session
    if (!isset($_SESSION['username']) && isset($_COOKIE['username'])) {
        $_SESSION['username'] = $_COOKIE['username'];
    }
    header('Location: dashboard.php');
    exit;
}
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
} else {
    $error = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $valid_username = 'ishrat02';
    $valid_password = '1234';

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['username'] = $username;
        setcookie("username", $username, time() + (86400 * 30), "/"); 
        header('Location: dashboard.php');
        exit;
    } else {
        $_SESSION['error'] = "Invalid username or password";
        header("Location: admin.php");
        exit;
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
                    <input type="text" name="username" id="uname" class="input-field" placeholder=" " required>
                    <label for="uname" class="floating-label">Username</label>
                </div>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="input-field" placeholder=" " required>
                    <label for="password" class="floating-label">Password</label>
                </div>
                <button type="submit" class="form-btn form-btn--submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
