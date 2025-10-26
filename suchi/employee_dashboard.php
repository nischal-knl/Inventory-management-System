<?php
session_start();
require 'db_connect.php'; // You are using PDO and the variable is $pdo

// Get product and category counts using PDO
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
    $productCount = $stmt->fetch()['count'];

    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $categoryCount = $stmt->fetch()['count'];
} catch (PDOException $e) {
    echo "Error fetching data: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="css/employee_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="topbar">
    <img src="uploads/logo.png" class="logo" alt="Logo">
    
    <div class="top-links">
        <a href="add_product_employee.php">Add Product</a>
        <a href="add_category_employee.php">Add Category</a>
    </div>

    <div class="profile-dropdown">
        <i class="fas fa-user-circle profile-icon" id="profileBtn"></i>
        <div class="dropdown-content" id="dropdownMenu">
            <a href="change_password_employee.php">Change Password</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>


  <div class="main-content">
    <div class="card">
        <h3>📦 Total Products</h3>
        <p><?php echo $productCount; ?></p>
    </div>
    <div class="card">
        <h3>🗂️ Total Categories</h3>
        <p><?php echo $categoryCount; ?></p>
    </div>
</div>


    <script>
        const profileBtn = document.getElementById("profileBtn");
        const dropdownMenu = document.getElementById("dropdownMenu");

        profileBtn.addEventListener("click", () => {
            dropdownMenu.classList.toggle("show");
        });

        window.addEventListener("click", (e) => {
            if (!profileBtn.contains(e.target)) {
                dropdownMenu.classList.remove("show");
            }
        });
    </script>
</body>
</html>
