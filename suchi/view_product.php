<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'employee')) {
    echo "Unauthorized access. Please log in as admin or employee.";
    exit;
}

// Get all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY product_id");
$products = $stmt->fetchAll();

$current_id = isset($_GET['id']) ? intval($_GET['id']) : ($products[0]['product_id'] ?? 0);

// Find current index
$currentIndex = array_search($current_id, array_column($products, 'product_id'));
$currentProduct = $products[$currentIndex] ?? null;

// Determine next and previous
$prevIndex = ($currentIndex > 0) ? $currentIndex - 1 : null;
$nextIndex = ($currentIndex < count($products) - 1) ? $currentIndex + 1 : null;
// Determine back destination based on source or role
$source = isset($_GET['source']) ? $_GET['source'] : (($_SESSION['role'] ?? '') === 'employee' ? 'employee' : 'admin');
$backUrl = ($source === 'employee') ? 'add_product_employee.php' : 'add_product.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Product</title>
    <link rel="stylesheet" href="css/view_product_style.css">
</head>
<body>
    <div class="product-wrapper">
        <a href="<?= $backUrl ?>" class="close-btn" title="Back">&times;</a>

        <?php if ($currentProduct): ?>
            <div class="product-card">
                <img src="<?= htmlspecialchars($currentProduct['image_path']) ?>" alt="Product Image">
                <div class="product-info">
                    <h2><?= htmlspecialchars($currentProduct['name']) ?></h2>
                    <div class="price">Rs <?= number_format($currentProduct['price'], 2) ?></div>
                    <div class="stock">In Stock: <?= $currentProduct['stock'] ?></div>
                    <div class="description"><?= nl2br(htmlspecialchars($currentProduct['description'])) ?></div>

                    <div class="nav-buttons">
                        <?php if ($prevIndex !== null): ?>
                            <a href="?id=<?= $products[$prevIndex]['product_id'] ?>&source=<?= urlencode($source) ?>" class="nav-btn">⟵ Back</a>
                        <?php endif; ?>
                        <?php if ($nextIndex !== null): ?>
                            <a href="?id=<?= $products[$nextIndex]['product_id'] ?>&source=<?= urlencode($source) ?>" class="nav-btn">Next ⟶</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <p style="padding:16px;">No product found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
