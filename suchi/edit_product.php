<?php
session_start();
require_once 'db_connect.php';

if (!isset($_GET['id'])) {
    header("Location: add_product.php");
    exit();
}

$id = $_GET['id'];

// Fetch current product data
$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "Product not found.";
    exit();
}

// Fetch categories
$categories = $pdo->query("SELECT category_id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - SUCHI</title>
    <link rel="stylesheet" href="css/update_product_style.css">
</head>
<body>
<div class="container">
    <main class="content">
        <div class="card">
            <h2>Edit Product</h2>
            <form method="post" action="update_product.php" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $product['product_id'] ?>">

                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>

                <select name="category" required>
                    <option value="">Select Product Category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['category_id'] ?>" <?= $cat['category_id'] == $product['category_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="file" name="image" accept="image/*">
                <p>Current image: <?= htmlspecialchars($product['image_path']) ?></p><br>

                <input type="number" name="quantity" value="<?= $product['stock'] ?>" required>
                <input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" required>

                <button type="submit">Save Changes</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>
