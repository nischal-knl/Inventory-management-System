<?php
session_start();
require_once 'db_connect.php';

// Ensure user is logged in and is a 'user'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

// Fetch categories for filter
$categories = $pdo->query("SELECT category_id, name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$selectedCategory = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Fetch products (filtered by category if provided)
if ($selectedCategory > 0) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE stock > 0 AND category_id = ?");
    $stmt->execute([$selectedCategory]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $products = $pdo->query("SELECT * FROM products WHERE stock > 0")->fetchAll(PDO::FETCH_ASSOC);
}
$username = $_SESSION['username'];

$cart_count = 0;
try {
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = (int) $stmt->fetchColumn();
} catch (PDOException $e) {
    $cart_count = 0; // fallback
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shop - Suchi</title>
  <link rel="stylesheet" href="css/shop_style.css">
</head>
<body>

  <!-- Top Menu -->
  <header class="top-menu">
    <div class="menu-left">
      <div class="logotext"><h1><a href="shop.php" style="text-decoration:none; color:white;">Suchi Shop</a></h1></div>
    </div>
    <div class="menu-right" style="display:flex; align-items:center; gap:16px;">
      <!-- Group: Search + Category Filter (pushed left) -->
      <div style="display:flex; align-items:center; gap:12px; margin-right:auto;">
        <!-- 🔍 Search Bar -->
        <input type="text" id="search-bar" placeholder="Search items..." style="margin-left:0; padding:6px 10px; border-radius:6px; border:1px solid #ccc;">
        <!-- 🧮 Category Filter -->
        <form method="get" id="category-filter-form" style="margin-left:0;">
          <select name="category" onchange="document.getElementById('category-filter-form').submit()" style="padding:6px 10px; border-radius:6px; border:1px solid #ccc; background:#fff; cursor:pointer;">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['category_id'] ?>" <?= ($selectedCategory === (int)$cat['category_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>

      <!-- 🧾 Purchase History -->
      <a href="purchase_history.php" class="history-icon" title="Purchase History" style="text-decoration:none; font-size:20px;"><img src="uploads/history.png" alt="History" class="icon"></a>

      <!-- 👤 User Menu -->
      <div class="user-menu">
        <img src="uploads/user_icon.png" alt="User" class="icon">
        <span><?= htmlspecialchars($username) ?></span>
        <div class="dropdown">
          <a href="change_password.php">Change Password</a>
          <a href="logout.php">Logout</a>
        </div>
      </div>

      <!-- 🛒 Cart -->
      <a href="cart.php" class="cart-icon">
        <img src="uploads/cart.png" alt="Cart" class="icon">
        <span class="cart-count"><?= $cart_count ?></span>
      </a>
    </div>
  </header>

  <!-- Product Grid -->
  <main class="product-grid">
    <?php foreach ($products as $prod): ?>
      <div class="product-card" data-id="<?= $prod['product_id'] ?>">
        <img src="<?= htmlspecialchars($prod['image_path']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>">
        <div class="info">
          <h2><?= htmlspecialchars($prod['name']) ?></h2>
          <p class="price">Rs <?= number_format($prod['price'], 2) ?></p>
        </div>
        <div class="quantity-controls">
          <button class="minus">–</button>
          <input type="number" class="quantity" min="1" max="<?= $prod['stock'] ?>" value="1", readonly>
          <button class="plus">+</button>
        </div>
        <div class="actions">
          <button class="add-cart">Add to Cart</button>
          
        </div>
      </div>
    <?php endforeach; ?>
  </main>

  <!-- JavaScript Files -->
  <script src="js/shop_script.js"></script>
  <script src="js/search_script.js"></script>
</body>
</html>
