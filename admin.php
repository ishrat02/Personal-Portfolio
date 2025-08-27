<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="admin-style.css">
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <p>Please enter your login details</p>
                <h1>Welcome Back</h1>
            </div>
            <form action="dashboard.php" class="form-box">
                <div class="input-group">
                    <input type="text" id="uname" placeholder="" class="input-field" required>
                    <label for="uname" class="floating-label">Username</label>
                </div>
                <div class="input-group">
                    <input type="password" id="password" placeholder="" class="input-field" required>
                    <label for="password" class="floating-label">Password</label>
                    <div class="eye-icon" id="togglePassword">
                        <!-- <i class="fas fa-eye"></i> -->
                    </div>
                </div>
                <button type="submit" class="form-btn form-btn--submit">Login</button>
            </form>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>