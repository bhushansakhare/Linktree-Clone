<?php
include "../config/db.php"; // Database connection
$msg = "";

if (isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if username or email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Username or Email already exists.";
    } else {
        $sql = "INSERT INTO users (name, username, email, password) VALUES ('$name', '$username', '$email', '$password')";
        if (mysqli_query($conn, $sql)) {
            $msg = "Registration successful. You can now <a href='login.php'>login</a>.";
        } else {
            $msg = "Error occurred. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Linktree Style</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/register.css">
</head>
<body>
    <div class="register-container">
        <!-- Image Section -->
        <div class="image-section">
            <div class="image-content">
                <div class="image-item">
                    <img src="https://images.unsplash.com/photo-1662117940162-b666fea153cb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8Y3JlYXRpdmUlMjB3b3Jrc3BhY2V8ZW58MHx8MHx8fDA%3D" alt="Creative workspace">
                </div>
                <div class="image-item">
                    <img src="https://images.unsplash.com/photo-1760531963397-53ea8619a2a0?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NzZ8fERpZ2l0YWwlMjBsaW5rc3xlbnwwfHwwfHx8MA%3D%3D" alt="Digital links">
                </div>
                <div class="image-item">
                    <img src="https://images.unsplash.com/photo-1535303311164-664fc9ec6532?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTJ8fFNvY2lhbCUyMG1lZGlhfGVufDB8fDB8fHww" alt="Social media">
                </div>
                <div class="image-item">
                    <img src="https://images.unsplash.com/photo-1758273238263-c22668f8a3e0?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTkxfHxPbmxpbmUlMjBwcmVzZW5jZXxlbnwwfHwwfHx8MA%3D%3D" alt="Online presence">
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-container">
                <div class="form-header">
                    <h1>Create Your Account</h1>
                    <p>Join thousands of creators building their digital presence</p>
                </div>
                
                <!-- PHP Backend Form -->
                <form id="registerForm" method="post">
                    <?php if($msg != "") { echo "<p class='backend-msg'>$msg</p>"; } ?>
                    
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" id="name" placeholder="Enter your full name" required>
                        <div class="error-message" id="nameError">Please enter your full name</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" placeholder="Choose a username" required>
                        <div class="error-message" id="usernameError">Please choose a username</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" placeholder="Enter your email address" required>
                        <div class="error-message" id="emailError">Please enter a valid email address</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-with-icon">
                            <input type="password" name="password" id="password" placeholder="Create a strong password" required>
                            <button type="button" class="toggle-password" id="togglePassword">Show</button>
                        </div>
                        <div class="error-message" id="passwordError">Password must be at least 6 characters</div>
                    </div>
                    
                    <button type="submit" name="register" class="register-button" id="registerButton">Create Account</button>
                    
                    <div class="success-message" id="successMessage">
                        Account created successfully! Redirecting...
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        const registerForm = document.getElementById('registerForm');
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? 'Show' : 'Hide';
        });

        // Frontend validation can stay the same as before
    </script>
</body>
</html>
