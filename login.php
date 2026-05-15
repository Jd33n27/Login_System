<?php
session_start();
require 'config/database.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, password FROM app_users WHERE email = ?");
        if (!$stmt) {
            die("Database error: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                // Password is correct, set session variables
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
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
    <link rel="stylesheet" href="styles.css">
    <title>Login - User Portal</title>
</head>

<body class="split-layout">
    <div class="left-panel red-and-blue-bg">
        <div class="left-content">
            <h1>Login Portal</h1>
            <p>Enter your credentials to access your private dashboard and member features.</p>
        </div>
    </div>

    <div class="right-panel">
        <div class="glass-card">
            <h2 class="welcome-text">Login</h2>
            <p class="subtext">Please sign in to continue to your account.</p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <input type="email" placeholder="Email Address" name="email" required>
                <input type="password" placeholder="Password" name="password" required>
                <button type="submit" class="button-primary">Sign In</button>
            </form>
            
            <p class="link-text">
                Don't have an account? <a href="signUp.php">Sign Up</a>
            </p>
        </div>
    </div>
</body>

</html>
