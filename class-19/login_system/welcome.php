<?php
session_start();

// লগইন করা না থাকলে আবার লগইন পেজে পাঠিয়ে দেবে
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php");
    exit;
}

// লগআউট বাটনে ক্লিক করলে
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box" style="text-align: center;">
        <h2>স্বাগতম, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p style="margin: 15px 0; color: #555;">আপনি সফলভাবে লগইন করেছেন।</p>
        <a href="?logout=true"><button style="background: #e53e3e;">লগআউট করুন</button></a>
    </div>
</body>
</html>
