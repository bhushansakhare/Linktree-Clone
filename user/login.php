<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../config/db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email == "" || $password == "") {
        $error = "All fields are required";
    } else {

        $stmt = $conn->prepare(
            "SELECT id, username, password, status 
             FROM users 
             WHERE email = ? OR username = ?"
        );

        $stmt->bind_param("ss", $email, $email);
        $stmt->execute();

        // 🔥 get_result() hata diya
        $stmt->bind_result($id, $username, $hashed_password, $status);

        if ($stmt->fetch()) {

            if ($status == 0) {
                $error = "Your account is blocked by admin.";
            }
            elseif (password_verify($password, $hashed_password)) {

                $_SESSION['user_id']  = $id;
                $_SESSION['username'] = $username;

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid password";
            }

        } else {
            $error = "User not found";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Linktree Style</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

<div class="login-container">
    <div class="logo">
        <div class="logo-icon">L</div>
        <h1>Linktree</h1>
    </div>

    <h2 class="welcome-text">Welcome back</h2>

    <?php if ($error): ?>
        <p style="color:red; margin-bottom:10px;"><?php echo $error; ?></p>
    <?php endif; ?>

    <!-- REAL FORM -->
  <form method="POST">

    <div class="input-group">
        <label for="email">Email or Username</label>
        <div class="input-with-icon">
            <input 
                type="text"
                id="email"
                name="email"
                placeholder="Enter your email or username"
                required
            >
        </div>
    </div>

    <div class="input-group">
        <label for="password">Password</label>
        <div class="input-with-icon">
            <input 
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >
            <button type="button"
                class="toggle-password"
                id="togglePassword">
                Show
            </button>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="error-message show"><?php echo $error; ?></div>
    <?php endif; ?>

    <button type="submit" class="login-button">Sign In</button>

</form>


    <p class="signup-link">
        Don't have an account? <a href="register.php">Sign up</a>
    </p>
</div>

</body>
</html>
