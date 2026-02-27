<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ensure terms were agreed
    if (!isset($_POST['terms'])) {
        $message = "You must agree to the terms and conditions.";
    } else {
        $username = trim($_POST["username"]);
        $email    = trim($_POST["email"]);
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $message = "Email already exists!";
        } else {
            $sql = "INSERT INTO users (username, email, password)
                    VALUES ('$username', '$email', '$password')";
            if (mysqli_query($conn, $sql)) {
                header("Location: login.php");
            } else {
                $message = "Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>DishCovery | Register</title>
    <link rel="stylesheet" href="style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">

            <!-- Left welcome panel -->
            <div class="welcome-panel">
                <h2>WELCOME!</h2>
            </div>

            <!-- Right form panel -->
            <div class="form-panel">
                <h2>Register</h2>

                <?php if (!empty($message)) : ?>
                    <div class="error show"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <form id="registerForm" method="POST" action="register.php">

                    <div class="form-group">
                        <label>Username</label>
                        <div class="input-box">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" name="username" required>
                        </div>
                    </div>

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

                    <div class="form-group terms-group">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">
                            I agree to the 
                            <a href="terms.php" target="_blank">Terms and Conditions</a>
                        </label>
                    </div>

                    <button type="submit">Register</button>

                    <p>
                        Already have an account?
                        <a href="login.php">Login</a>
                    </p>

                </form>
            </div>

        </div>
    </div>
</body>
</html>
