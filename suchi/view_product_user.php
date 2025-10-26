<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: shop.php");
    exit;
}

$product_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: shop.php");
    exit;
}

$username = $_SESSION['username'];

// Build recommendations for "People also view" section
$recommendations = [];
$selectedIds = [(int)$product_id]; // Exclude current product

try {
    // 1) Same-category best-sellers first
    $category_id = $product['category_id'];
    $sql = "SELECT product_id, name, price, image_path, stock FROM products WHERE stock > 0 AND category_id = ? AND product_id != ?";
    $sql .= " ORDER BY total_sales DESC, product_id DESC LIMIT 6";
    $catStmt = $pdo->prepare($sql);
    $catStmt->execute([$category_id, $product_id]);
    $recommendations = $catStmt->fetchAll();
    foreach ($recommendations as $rec) { $selectedIds[] = (int)$rec['product_id']; }

    // 2) Related categories mapping (cross-category complements) if still short
    if (count($recommendations) < 6) {
        $sql = "SELECT p.product_id, p.name, p.price, p.image_path, p.stock, rel.strength
                FROM products p
                JOIN (
                    SELECT related_category_id, MAX(relation_strength) AS strength
                    FROM category_relations
                    WHERE category_id = ?
                    GROUP BY related_category_id
                ) rel ON p.category_id = rel.related_category_id
                WHERE p.stock > 0 AND p.product_id NOT IN (" . implode(',', array_fill(0, count($selectedIds), '?')) . ")
                ORDER BY rel.strength DESC, p.total_sales DESC, p.product_id DESC LIMIT 12";
        $relProd = $pdo->prepare($sql);
        $params = array_merge([$category_id], $selectedIds);
        $relProd->execute($params);
        $relProducts = $relProd->fetchAll();
        foreach ($relProducts as $prod) {
            if (count($recommendations) >= 6) break;
            $recommendations[] = $prod;
            $selectedIds[] = (int)$prod['product_id'];
        }
    }

    // 3) General best-sellers from any category if still short
    if (count($recommendations) < 6) {
        $sql = "SELECT product_id, name, price, image_path, stock FROM products WHERE stock > 0 AND product_id NOT IN (" . implode(',', array_fill(0, count($selectedIds), '?')) . ")";
        $sql .= " ORDER BY total_sales DESC, product_id DESC LIMIT 12";
        $genStmt = $pdo->prepare($sql);
        $genStmt->execute($selectedIds);
        $genProducts = $genStmt->fetchAll();
        foreach ($genProducts as $prod) {
            if (count($recommendations) >= 6) break;
            $recommendations[] = $prod;
        }
    }

} catch (PDOException $e) {
    // If there's an error with recommendations, just continue without them
    $recommendations = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($product['name']) ?> - Product View</title>
  <link rel="stylesheet" href="css/shop_style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f7f7f7;
      margin: 0;
    }
    .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; position: relative; }
    .close-btn { position:absolute; top:-8px; right:16px; font-size:28px; text-decoration:none; color:#ccc; z-index:2; }
    .close-btn:hover { color:#e33; }
    .detail-card { display:flex; gap: 20px; background:#fff; border:1px solid #e6ecf1; border-radius:12px; padding:18px; box-shadow:0 2px 6px rgba(0,0,0,0.06); }
    .detail-card .left { flex: 0 0 420px; }
    .detail-card .left img { width: 100%; height: auto; max-height: 480px; object-fit: cover; border-radius: 10px; border:1px solid #eee; background:#fafafa; }
    .detail-card .right { flex: 1; display:flex; flex-direction:column; }
    .detail-card h2 { margin: 0 0 8px; font-size: 26px; color:#222; }
    .detail-card .price { font-size: 20px; color:#28a745; margin: 4px 0 16px; }
    .detail-card .description { font-size: 15px; color:#444; line-height: 1.6; white-space: pre-wrap; }
    
    /* Recommendation cards styling */
    .rec-item:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    @media (max-width: 800px) {
      .detail-card { flex-direction: column; }
      .detail-card .left { flex-basis: auto; }
      .recommendations-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)) !important; }
    }
  </style>
</head>
<body>

  <!-- Top Menu (minimal) -->
  <header class="top-menu">
    <div class="menu-left">
      <div class="logotext"><h1><a href="shop.php" style="text-decoration:none; color:white;">Suchi Shop</a></h1></div>
    </div>
    <div class="menu-right">
      <div class="user-menu">
        <img src="uploads/user_icon.png" alt="User" class="icon">
        <span><?= htmlspecialchars($username) ?></span>
        <div class="dropdown">
          <a href="change_password.php">Change Password</a>
          <a href="logout.php">Logout</a>
        </div>
      </div>
    </div>
  </header>

  <div class="container">
    <a href="shop.php" class="close-btn" title="Back to shop">&times;</a>
    <div class="detail-card">
      <div class="left">
        <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
      </div>
      <div class="right">
        <h2><?= htmlspecialchars($product['name']) ?></h2>
        <div class="price">Rs <?= number_format($product['price'], 2) ?></div>
        <div class="description"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
      </div>
    </div>

    <?php if (!empty($recommendations)): ?>
    <section class="people-also-view" style="margin-top: 32px;">
      <h2 style="font-size: 24px; font-weight: 700; margin: 0 0 20px; color: #333;">People also view</h2>
      <div class="recommendations-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px;">
        <?php foreach ($recommendations as $rec): ?>
          <div class="rec-item" data-id="<?= (int)$rec['product_id'] ?>" style="background: #fff; border: 1px solid #e6ecf1; border-radius: 10px; overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; cursor: pointer;" onclick="window.location.href='view_product_user.php?id=<?= (int)$rec['product_id'] ?>'">
            <div style="height: 140px; overflow: hidden;">
              <img src="<?= htmlspecialchars($rec['image_path']) ?>" alt="<?= htmlspecialchars($rec['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div style="padding: 12px;">
              <div style="font-size: 14px; font-weight: 600; color: #333; margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($rec['name']) ?>"><?= htmlspecialchars($rec['name']) ?></div>
              <div style="font-size: 16px; color: #28a745; font-weight: 600;">Rs <?= number_format($rec['price'], 2) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>
  </div>

  <script>
    // Minimal dropdown toggle for this page
    document.addEventListener('DOMContentLoaded', function () {
      const userMenu = document.querySelector('.user-menu');
      const dropdown = document.querySelector('.dropdown');
      if (userMenu && dropdown) {
        userMenu.addEventListener('click', () => {
          dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });
        document.addEventListener('click', e => {
          if (!userMenu.contains(e.target)) dropdown.style.display = 'none';
        });
      }
    });
  </script>
</body>
</html>
