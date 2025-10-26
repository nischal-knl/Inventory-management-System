<?php
// admin_dashboard.php
require_once 'db_connect.php';
session_start();

date_default_timezone_set('Asia/Kathmandu'); // Set timezone to Nepal Standard Time

// Fetch dashboard metrics using PDO
$employeeCount = $pdo->query("SELECT COUNT(*) AS total FROM users WHERE role = 'employee'")->fetch()['total'];
$productStock = $pdo->query("SELECT SUM(stock) AS total FROM products")->fetch()['total'];
$totalSales = $pdo->query("SELECT COUNT(*) AS total FROM sales")->fetch()['total'];
$totalEarning = $pdo->query("SELECT SUM(amount) AS total FROM sales")->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Suchi</title>
    <link rel="stylesheet" href="css/adminstyle.css">
    <link rel="icon" type="image/png" href="uploads/logo.png">
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <img src="uploads/logo.png" alt="Suchi Logo">
            <h2>SUCHI</h2>
        </div>
        <nav>
            <ul>
                <li><a href="add_employee.php"><i class="icon"></i> Add Employee</a></li>
                <li><a href="add_product.php"><i class="icon"></i> Add Product</a></li>
                <li><a href="view_sales.php"><i class="icon"></i> View Sales</a></li>
                <li><a href="add_category.php"><i class="icon"></i> Add Category</a></li>
                <li><a href="logout.php"><i class="icon"></i> Logout</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <header>
            <h1>Admin Dashboard</h1>
            <p><?php echo date('F d, Y, h:i a'); ?></p>
        </header>

        <section class="dashboard-cards">
            <div class="card card-1">
                <div class="card-icon">👨‍💼</div>
                <div class="card-content">
                    <h2><?php echo $employeeCount; ?></h2>
                    <p>Active Employees</p>
                </div>
            </div>

            <div class="card card-2">
                <div class="card-icon">📦</div>
                <div class="card-content">
                    <h2><?php echo $productStock; ?></h2>
                    <p>Products in Stock</p>
                </div>
            </div>

            <div class="card card-3">
                <div class="card-icon">🛒</div>
                <div class="card-content">
                    <h2><?php echo $totalSales; ?></h2>
                    <p>Total Sales</p>
                </div>
            </div>

            <div class="card card-4">
                <div class="card-icon">💰</div>
                <div class="card-content">
                    <h2>Rs. <?php echo number_format($totalEarning, 2); ?></h2>
                    <p>Total Earnings</p>
                </div>
            </div>
        </section>
    </div>
</body>
</html>