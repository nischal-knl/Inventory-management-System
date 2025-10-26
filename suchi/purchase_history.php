<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$stmt = $pdo->prepare(
    "SELECT ph.history_id, ph.product_id, ph.quantity, ph.unit_price, ph.total_amount, ph.purchased_at, ph.payment_ref,
            p.name AS product_name, p.image_path
     FROM purchase_history ph
     JOIN products p ON p.product_id = ph.product_id
     WHERE ph.user_id = ?
     ORDER BY ph.purchased_at DESC, ph.history_id DESC"
);
$stmt->execute([$user_id]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Purchases - Suchi</title>
  <link rel="stylesheet" href="css/shop_style.css">
  <style>
    body { background: #f7f9fc; }
    .container { max-width: 980px; margin: 20px auto; padding: 0 16px; }
    h1 { margin: 6px 0 16px; font-size: 24px; color: #222; }

    .card { display: flex; align-items: center; background: #fff; border: 1px solid #e6ecf1; border-radius: 10px; padding: 14px; margin-bottom: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.04); }
    .thumb { width: 96px; height: 96px; border-radius: 8px; object-fit: cover; background: #f0f0f0; border: 1px solid #eee; }
    .content { flex: 1; margin-left: 14px; display:flex; justify-content: space-between; gap: 12px; }
    .left { min-width: 0; }
    .title { font-size: 18px; margin: 0 0 6px; color: #111; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .meta { color: #555; font-size: 14px; margin: 2px 0; }
    .amount { text-align: right; }
    .amount .total { font-weight: 700; color: #1b6; font-size: 18px; }
    .amount .unit { color: #666; font-size: 13px; }
    .empty { text-align:center; color:#666; padding: 40px 0; }
    .chip { display:inline-block; background:#eef8ff; border:1px solid #d8ecff; color:#167; border-radius:999px; padding:2px 8px; font-size:12px; }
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
    <h1>My Purchases</h1>

    <?php if (!$history): ?>
      <div class="empty">No purchases yet.</div>
    <?php else: ?>
      <?php foreach ($history as $row): ?>
        <div class="card">
          <img class="thumb" src="<?= htmlspecialchars($row['image_path']) ?>" alt="<?= htmlspecialchars($row['product_name']) ?>">
          <div class="content">
            <div class="left">
              <div class="title"><?= htmlspecialchars($row['product_name']) ?></div>
              <div class="meta">Purchased: <?= htmlspecialchars((new DateTime($row['purchased_at']))->format('Y-m-d H:i')) ?></div>
              <div class="meta">Quantity: <?= (int)$row['quantity'] ?> <span class="chip">Ref: <?= htmlspecialchars($row['payment_ref'] ?? '-') ?></span></div>
            </div>
            <div class="amount">
              <div class="total">Rs <?= number_format((float)$row['total_amount'], 2) ?></div>
              <div class="unit">@ Rs <?= number_format((float)$row['unit_price'], 2) ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</body>
</html>
