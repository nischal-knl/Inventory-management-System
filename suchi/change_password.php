<?php
session_start();
require 'db_connect.php'; // This provides $pdo

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if new passwords match
    if ($new_password !== $confirm_password) {
        $error = "New passwords do not match.";
    } else {
        // Fetch user from the unified 'users' table
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :id AND username = :username");
        $stmt->execute([
            ':id' => $_SESSION['user_id'],
            ':username' => $username
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify current password
        if ($user && password_verify($current_password, $user['password'])) {
            // Hash new password and update
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            $update = $pdo->prepare("UPDATE users SET password = :password WHERE user_id = :id");
            $update->execute([
                ':password' => $hashed_password,
                ':id' => $_SESSION['user_id']
            ]);
            
            $success = "Password changed successfully!";
        } else {
            $error = "Incorrect username or current password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="css/change_password.css">
</head>
<body>

<div class="top-bar">
    <a href="view_product_user.php">←</a>
    <h4>ㅤㅤChange Password</h4>
</div>

<div class="container">
    <?php if ($success): ?>
        <p class="msg"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>

        <input type="submit" value="Change Password">
    </form>
</div>

</body>
</html>