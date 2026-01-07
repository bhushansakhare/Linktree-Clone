<?php
session_start();
include "../config/db.php";

$error = "";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE email='$email' AND status=1 LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Wrong password";
        }
    } else {
        $error = "Admin not found or inactive";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * {margin:0;padding:0;box-sizing:border-box;}

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg,#f5f7fa,#e4edf9);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .login-container {
            width:100%;
            max-width:420px;
            background:#fff;
            padding:40px;
            border-radius:16px;
            box-shadow:0 10px 30px rgba(0,0,0,.08);
        }

        .logo {
            text-align:center;
            margin-bottom:30px;
        }

        .logo h1 {
            color:#2563eb;
            font-size:28px;
            font-weight:700;
        }

        .logo p {
            color:#64748b;
            margin-top:6px;
        }

        .input-group {
            margin-bottom:20px;
        }

        label {
            display:block;
            margin-bottom:6px;
            font-weight:600;
            font-size:14px;
        }

        input {
            width:100%;
            padding:14px;
            border-radius:12px;
            border:2px solid #e2e8f0;
            background:#f8fafc;
            font-size:15px;
        }

        input:focus {
            outline:none;
            border-color:#3b82f6;
            background:#fff;
        }

        .login-button {
            width:100%;
            padding:15px;
            border:none;
            border-radius:12px;
            background:#2563eb;
            color:#fff;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
        }

        .login-button:hover {
            background:#1d4ed8;
        }

        .error-message {
            background:#fef2f2;
            color:#dc2626;
            padding:12px;
            border-radius:10px;
            margin-bottom:18px;
            text-align:center;
            font-size:14px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo">
        <h1>Admin Panel</h1>
        <p>Sign in to your account</p>
    </div>

    <?php if ($error != "") { ?>
        <div class="error-message">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST">
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required placeholder="Enter email">
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Enter password">
        </div>

        <button class="login-button" name="login">Sign In</button>
    </form>
</div>

</body>
</html>
