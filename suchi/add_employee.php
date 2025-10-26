<?php
session_start();
require_once 'db_connect.php';
date_default_timezone_set('Asia/Kathmandu');

// Message holders
$success = "";
$error = "";

// Handle deletion
if (isset($_GET['delete_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $delete_id = intval($_GET['delete_id']);
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ? AND role = 'employee'");
        if ($stmt->execute([$delete_id])) {
            $success = "Employee deleted successfully.";
        } else {
            $error = "Failed to delete employee.";
        }
    } else {
        $error = "Unauthorized action.";
    }
}

// Handle adding employee
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $username = trim($_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->rowCount() > 0) {
            $error = "Username already exists.";
        } else {
            $insert = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'employee')");
            if ($insert->execute([$username, $password])) {
                $success = "Employee added successfully.";
            } else {
                $error = "Failed to add employee.";
            }
        }
    } else {
        $error = "Only admins can add employees.";
    }
}

// Fetch employee list
$employees = $pdo->query("SELECT user_id, username FROM users WHERE role = 'employee'")->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee - Suchi</title>
    <link rel="stylesheet" href="css/addemp.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <img src="uploads/logo.png" alt="Suchi Logo">
            <h2>SUCHI</h2>
        </div>
        <nav>
            <ul>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="add_product.php">Add Product</a></li>
                <li><a href="view_sales.php">View Sales</a></li>
                <li><a href="add_category.php">Add Category</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <h1>Add New Employee</h1>

        <?php if ($success): ?>
    <p class="success-msg"><?= $success; ?></p>
<?php elseif ($error): ?>
    <p class="error-msg"><?= $error; ?></p>
<?php endif; ?>
 

        <form method="POST" class="emp-form">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Add Employee</button>
        </form>

      <h2>Current Employees</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($employees as $emp): ?>
            <tr>
                <td><?= $emp['user_id']; ?></td>
                <td><?= htmlspecialchars($emp['username']); ?></td>
                <td>
                    <a href="add_employee.php?delete_id=<?= $emp['user_id']; ?>" onclick="return confirm('Are you sure you want to delete this employee?');">🗑️</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

    </div>
</body>
</html>
