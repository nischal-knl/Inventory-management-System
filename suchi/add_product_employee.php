<?php
session_start();
require_once 'db_connect.php';

// Handle product addition
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category_id = $_POST['category'];
    $stock = $_POST['quantity'];
    $price = $_POST['price'];
    $image_path = '';

    // Handle image upload
    if ($_FILES['image']['error'] === 0) {
        $target_dir = "uploads/";
        $image_path = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image_path);
    }

    $stmt = $pdo->prepare("INSERT INTO products (name, description, category_id, price, stock, total_sales, image_path)
                           VALUES (?, ?, ?, ?, ?, 0, ?)");
    $stmt->execute([$name, $description, $category_id, $price, $stock, $image_path]);

    // Log action
    $user_id = $_SESSION['user_id'];
    $log = $pdo->prepare("INSERT INTO activity_logs (user_id, action, log_time) VALUES (?, ?, NOW())");
    $log->execute([$user_id, 'Employee added product: ' . $name]);

    header("Location: add_product_employee.php?success=1");
    exit();
}

// Fetch products
$products = $pdo->query("SELECT product_id, name, stock FROM products ORDER BY product_id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch categories
$categories = $pdo->query("SELECT category_id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - SUCHI</title>
    <link rel="stylesheet" href="css/add_product_employee_style.css">
</head>
<body>

<!-- Top bar with back arrow -->
<div class="topbar">
    <a href="employee_dashboard.php" class="back-arrow">←</a>
    <h2 class="page-title">Add Product</h2>
</div>

<div class="main-container">
    <div class="card">
        <?php if (isset($_GET['success'])) echo '<p class="success">✅ Product added successfully!</p>'; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Title" required>
            <textarea name="description" placeholder="Product Description" required></textarea>
            <select name="category" required>
                <option value="">Select Product Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="file" name="image" accept="image/*" required>
            <input type="number" name="quantity" placeholder="Product Quantity" min="1" required>
            <input type="number" name="price" placeholder="Selling Price" step="0.01" required>
            <button type="submit">Add Product</button>
        </form>
    </div>

    <div class="search-bar">
        <span id="noResultMsg" style="display: none; color: red; margin-right: auto; font-weight: 500;">
            No items found
        </span>
        <input type="text" id="searchInput" placeholder="Search by name...">
        <button type="button" id="searchIcon">🔍</button>
    </div>

    <table id="productTable">
        <thead>
            <tr>
                <th>SN</th>
                <th>Product Name</th>
                <th>Stock Left</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $sn = 1; foreach ($products as $prod): ?>
            <tr>
                <td><?= $sn++ ?></td>
                <td><a href="view_product.php?id=<?= $prod['product_id'] ?>&source=employee"><?= htmlspecialchars($prod['name']) ?></a></td>
                <td><?= $prod['stock'] ?></td>
                <td>
                    <button class="delete-btn" data-id="<?= $prod['product_id'] ?>">🗑️</button>
                    <button class="edit-btn" data-id="<?= $prod['product_id'] ?>">🗃️</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="js/scriptadd.js"></script>
</body>
</html>
