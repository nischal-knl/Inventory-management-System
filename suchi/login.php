<?php
session_start();
require_once 'db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Fetch user by username and role
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = ?");
    $stmt->execute([$username, $role]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // ✅ Credentials valid - set session
        $_SESSION['user_id'] = $user['user_id'];  // ✅ Add this
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;

        // Redirect based on role
        if ($role === 'user') {
            header("Location: shop.php");
        } elseif ($role === 'admin') {
            header("Location: admin_dashboard.php");
        } elseif ($role === 'employee') {
            header("Location: employee_dashboard.php");
        } else {
            $error = "Invalid role selected.";
        }
        exit;
    } else {
        $error = "Login failed. Incorrect username, password or role.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login - Suchi</title>
    <link rel="stylesheet" href="css/logincss.css" />
</head>
<body>
    <div class="container">
        <h2>Login to Suchi</h2>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required />
            <input type="password" name="password" placeholder="Password" required />
            <select name="role" required>
                <option value="user" selected>User</option>
                <option value="employee">Employee</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit">Login</button>
        </form>
        <a class ="registering" href="register.php">Sign up </a>
    </div>
</body>
</html>
