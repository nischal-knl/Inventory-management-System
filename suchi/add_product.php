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
    $log->execute([$user_id, 'Product added: ' . $name]);

    header("Location: add_product.php?success=1");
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
    <link rel="stylesheet" href="css/add_product_style.css">
</head>
<body>
<div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <img src="uploads/logo.png" alt="Logo" class="logo">
        <h2>SUCHI</h2>
        <nav><br>
            <ul>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="add_employee.php">Add Employee</a></li>
                <li><a href="add_category.php">Add Category</a></li>
                 <li><a href="view_sales.php">View Sales</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
</aside>

    <!-- Main content -->
    <main class="content">
        <div class="card">
            <h2>Add New Product</h2>
            <?php if (isset($_GET['success'])) echo '<p class="success">✅ Product added successfully!</p>'; ?>
            <?php if (isset($_GET['updated'])) echo '<p class="success">✅ Product updated successfully!</p>'; ?>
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
                <input type="number" name="quantity" placeholder="Product Quantity" min ="1" required>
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
            <th>SN</th> <!-- Changed from ID to SN -->
            <th>Product Name</th>
            <th>Stock Left</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php $sn = 1; foreach ($products as $prod): ?> <!-- Start serial number counter -->
        <tr>
            <td><?= $sn++ ?></td> <!-- Display and increment SN -->
            <td><a href="view_product.php?id=<?= $prod['product_id'] ?>&source=admin"><?= htmlspecialchars($prod['name']) ?></a></td>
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
    </main>
</div>

<script src="js/scriptadd.js"></script>
</body>
</html>
