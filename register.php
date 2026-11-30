<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(trim($_POST["email"]));
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    if ($password !== $confirm_password) {
        $message = "<div class='error-message'>⚠️ Passwords do not match!</div>";
    } elseif (strlen($password) < 4) {
        $message = "<div class='error-message'>⚠️ Password must be at least 4 characters!</div>";
    } else {
        $check_sql = "SELECT user_id FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $message = "<div class='error-message'>⚠️ This email is already registered!</div>";
        } else {
            $insert_sql = "INSERT INTO users (email, password_hash, role, status) VALUES (?, ?, 'Customer', 'Active')";
            $ins_stmt = mysqli_prepare($conn, $insert_sql);
            mysqli_stmt_bind_param($ins_stmt, "ss", $email, $password);
            if (mysqli_stmt_execute($ins_stmt)) {
                $message = "<div class='success-message'>✅ Registration successful! You can now <a href='login.php?role=Customer' style='color:#0b6623; font-weight:bold;'>Login here</a>.</div>";
            } else {
                $message = "<div class='error-message'>❌ Registration failed. Try again.</div>";
            }
            mysqli_stmt_close($ins_stmt);
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration - Smart Hostel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-page">
    <div class="login-box">
        <div class="login-icon">📝</div>
        <h1>Student Sign Up</h1>
        <p>Create your new hostel account</p>

        <?php echo $message; ?>

        <form method="POST" action="register.php">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Create password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Re-enter password" required>

            <button type="submit" class="submit-button" style="background-color: #0b6623;">REGISTER</button>
        </form>

        <p style="margin-top: 15px; font-size: 14px;">Already have an account? <a href="login.php?role=Customer" style="color: #0d6efd; font-weight: bold;">Login Now</a></p>
        <a href="index.php" class="back-button">← Back to Home</a>
    </div>
</div>

</body>
</html>
