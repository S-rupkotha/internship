<?php
session_start();
$error = "";

// ডেমো ইউজারনেম এবং পাসওয়ার্ড (আপনি চাইলে পরিবর্তন করতে পারেন)
$valid_user = "admin";
$valid_pass = "12345";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $valid_user && $password === $valid_pass) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("Location: welcome.php"); // লগইন সফল হলে এই পেজে যাবে
        exit;
    } else {
        $error = "ভুল ইউজারনেম অথবা পাসওয়ার্ড দিয়েছেন!";
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <h2>লগইন করুন</h2>
        <?php if($error != "") { echo "<p class='error'>$error</p>"; } ?>
        <form method="POST" action="">
            <div class="input-group">
                <label>ইউজারনেম</label>
                <input type="text" name="username" placeholder="admin লিখুন" required>
            </div>
            <div class="input-group">
                <label>পাসওয়ার্ড</label>
                <input type="password" name="password" placeholder="12345 লিখুন" required>
            </div>
            <button type="submit">লগইন</button>
        </form>
    </div>
</body>
</html>
