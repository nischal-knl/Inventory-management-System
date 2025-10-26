<?php
// view_sales.php

// Database connection settings
$host = 'localhost';
$db   = 'suchi';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Handle date filter inputs
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

$today = date('Y-m-d');
if ($to > $today) {
    $to = $today;
}

$sales = [];

if ($from || $to) {
    // Append times for full day coverage
    $fromDate = !empty($from) ? $from . ' 00:00:00' : null;
    $toDate = !empty($to) ? $to . ' 23:59:59' : null;

    $sql = "SELECT 
                p.product_id,
                p.name AS product_name,
                c.name AS category_name,
                SUM(s.quantity) AS products_sold,
                SUM(s.amount) AS earnings
            FROM sales s
            INNER JOIN products p ON s.product_id = p.product_id
            INNER JOIN categories c ON p.category_id = c.category_id";

    $params = [];

    if ($fromDate && $toDate) {
        $sql .= " WHERE s.sale_date BETWEEN :from AND :to";
        $params = ['from' => $fromDate, 'to' => $toDate];
    } elseif ($fromDate) {
        $sql .= " WHERE s.sale_date >= :from";
        $params = ['from' => $fromDate];
    } elseif ($toDate) {
        $sql .= " WHERE s.sale_date <= :to";
        $params = ['to' => $toDate];
    }

    $sql .= " GROUP BY p.product_id, p.name, c.name ORDER BY p.name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $sales = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>View Sales</title>
    <link rel="stylesheet" href="css/view_sales_style.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
</head>
<body>
    <div class="sidebar">
        <img src="uploads/logo.png" class="logo" alt="Logo" />
        <h2>SUCHI</h2>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="add_employee.php">Add Employee</a>
        <a href="add_product.php">Add Product</a>
        <a href="add_category.php">Add Category</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main-content">
        <h1>Sales Report</h1>

        <div class="controls-card">
            <form id="dateFilterForm" method="get" action="view_sales.php">
                <label for="from">From:</label>
                <input type="date" id="from" name="from" value="<?= htmlspecialchars($from) ?>" max="<?= $today ?>" />
                <label for="to">To:</label>
                <input type="date" id="to" name="to" value="<?= htmlspecialchars($to) ?>" max="<?= $today ?>" />
                <button type="submit">Filter</button>
                <button type="button" id="todaySales" onclick="window.location.href='view_sales.php?from=<?= $today ?>&to=<?= $today ?>'">Today's Sales</button>
            </form>

            <div class="sort-controls">
                <label for="sort">Sort By:</label>
                <select id="sort">
                    <option value="default">Default</option>
                   
                    <option value="mostSold">Most Sold</option>
                    <option value="leastSold">Least Sold</option>
                    <option value="highestEarning">Highest Earning</option>
                    <option value="lowestEarning">Lowest Earning</option>
                </select>
                <button id="downloadPDF">Download as PDF</button>
            </div>
        </div>

        <table id="salesTable">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>No. of Products Sold</th>
                    <th>Earning</th>
                </tr>
            </thead>
            <tbody id="salesData">
                <?php if (count($sales) > 0): ?>
                    <?php $sn = 1; ?>
                    <?php foreach ($sales as $row): ?>
                        <tr>
                            <td><?= $sn++ ?></td>
                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                            <td><?= htmlspecialchars($row['category_name']) ?></td>
                            <td><?= htmlspecialchars($row['products_sold']) ?></td>
                            <td><?= htmlspecialchars(number_format($row['earnings'], 2)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            <?= ($from || $to) ? 'No sales data found for the selected date range.' : 'Please select a date range to view sales data.' ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="js/sales_sort.js"></script>
    <script src="js/sales_export.js"></script>
</body>
</html>
