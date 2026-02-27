<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user"] = $user["username"];
        header("Location: dashboard.php");
    } else {
        $message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>DishCovery | Login</title>
    <link rel="stylesheet" href="style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">

            <!-- Left welcome panel -->
            <div class="welcome-panel">
                <h2>WELCOME<br>BACK!</h2>
            </div>

            <!-- Right form panel -->
            <div class="form-panel">
                <h2>Login</h2>

                <form id="loginForm" method="POST" action="login.php">

                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-box">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" name="email" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-box">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password" required>
                        </div>
                    </div>

                    <button type="submit">Login</button>

                    <p>
                        Don’t have an account?
                        <a href="register.php">Sign up</a>
                    </p>

                </form>
            </div>

        </div>
    </div>
</body>
</html>