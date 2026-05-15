<?php
session_start();

// Use require instead of require_once to force scope inclusion
require 'config/database.php';

// Ensure the connection is visible in this scope
global $conn;

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Initialize user data with defaults
$user = [
    'name' => 'User',
    'email' => '',
    'date' => date('Y-m-d H:i:s')
];

// Fetch latest user data from the database
if (isset($conn) && $conn) {
    $stmt = $conn->prepare("SELECT name, email, date FROM app_users WHERE id = ?");
    if (!$stmt) {
        die("Database error: " . $conn->error);
    }
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        $user = $row;
    } else {
        // If user record is missing, log them out
        session_destroy();
        header("Location: login.php");
        exit();
    }
    $stmt->close();
} else {
    die("Critical Error: Database connection is not available.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Dashboard - User Portal</title>
</head>

<body class="split-layout">
    <!-- Left side with branding/background -->
    <div class="left-panel red-and-orange-bg">
        <div class="left-content">
            <h1>User Portal</h1>
            <p>Welcome to your personal dashboard where you can manage your account and view your details.</p>
        </div>
    </div>

    <!-- Right side with dashboard content -->
    <div class="right-panel">
        <div class="glass-card">
            <h2 class="welcome-text">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h2>
            <p class="subtext">Here are your account details as stored in our secure system.</p>

            <div class="user-detail">
                <strong>Email Address</strong>
                <div><?php echo htmlspecialchars($user['email']); ?></div>
            </div>

            <div class="user-detail">
                <strong>Member Since</strong>
                <div><?php echo htmlspecialchars(date("F j, Y", strtotime($user['date']))); ?></div>
            </div>

            <div class="user-detail">
                <strong>Account Status</strong>
                <div>Active</div>
            </div>

            <a href="logout.php" class="button-primary logout-btn">Log Out</a>
        </div>
    </div>
</body>

</html>
