<?php
session_start();
require 'db.php';

$error = '';

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // REGISTRATION LOGIC
    if (isset($_POST['register'])) {
        $user = $_POST['username'];
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure hashing
        
        // Check if username exists
        $check = $conn->query("SELECT * FROM users WHERE username = '$user'");
        if ($check->num_rows > 0) {
            $error = "Username already exists!";
        } else {
            // Insert new customer
            $sql = "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', 'customer')";
            if ($conn->query($sql) === TRUE) {
                $error = "Registration successful! Please sign in.";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }

    // LOGIN LOGIC
    if (isset($_POST['login'])) {
        $user = $_POST['username'];
        $pass = $_POST['password'];

        $result = $conn->query("SELECT * FROM users WHERE username = '$user'");
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Verify password
            if (password_verify($pass, $row['password'])) {
                // Set Sessions
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];

                // Redirect based on role
                if ($row['role'] == 'admin') {
                    header("Location: admin.php");
                    exit();
                } else {
                    header("Location: index.php"); // Redirect to customizer
                    exit();
                }
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "User not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Oats To Go</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="login-body">

    <nav class="top-nav">
        <div class="nav-left">
            <div class="logo-circle">
                <img src="logo.png" alt="Oats To Go Logo" class="actual-logo">
            </div>
            <ul class="nav-links">
                <li><a href="index.php">HOME</a></li>
                <li><a href="index.php#menu">SIGNATURES</a></li>
                <li><a href="missdg.php#about">ABOUT</a></li>
                <li><a href="missdg.php#contact">CONTACT</a></li>
                <li><a href="missdg.php#sdg">SDG</a></li>
            </ul>
        </div>
    </nav>

    <main class="login-page">
        <!-- LEFT COLUMN: The Login Card -->
        <div class="login-left">
            <div class="flip-card-container">
                <div class="flip-card" id="authCard">
                    <div class="flip-card-inner">
                        <!-- Login Form (Front) -->
                        <div class="flip-card-front">
                            <h2 class="auth-title">SIGN IN</h2>
                            <?php if($error) echo "<p class='auth-error'>$error</p>"; ?>
                            <form method="POST" action="" class="auth-form">
                                <input type="text" name="username" placeholder="Username" required>
                                <input type="password" name="password" placeholder="Password" required>
                                <button type="submit" name="login" class="btn-solid">LOGIN</button>
                            </form>
                            <p class="auth-toggle" onclick="flipCard()">Need an account? Sign Up</p>
                        </div>

                        <!-- Register Form (Back) -->
                        <div class="flip-card-back">
                            <h2 class="auth-title">SIGN UP</h2>
                            <form method="POST" action="" class="auth-form">
                                <input type="text" name="username" placeholder="Choose a Username" required>
                                <input type="password" name="password" placeholder="Create a Password" required>
                                <button type="submit" name="register" class="btn-solid">REGISTER</button>
                            </form>
                            <p class="auth-toggle" onclick="flipCard()">Already have an account? Sign In</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Branding & Image Stack -->
        <div class="login-right">
            <h1 class="login-brand-title">OATS TO GO</h1>
            <p class="login-brand-subtitle">Your one stop hub for a healthy snack</p>
            
            <div class="login-image-stack">
                <img src="images/1.jpg" alt="Almonds" class="slice-img">
                <img src="images/5.jpg" alt="Blueberries" class="slice-img" style="object-position: center 30%;">
                <img src="images/11.jpg" alt="Bananas" class="slice-img" style="object-position: center 60%;">
                <img src="images/6.jpg" alt="Chocolate Chips" class="slice-img" style="object-position: center 80%;">
            </div>
        </div>
    </main>

    <script>
        function flipCard() {
            document.getElementById('authCard').classList.toggle('is-flipped');
        }
    </script>

</body>
</html>