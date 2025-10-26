<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$token = $_GET['pidx'] ?? null;

if (!$token) {
    die("Missing payment token.");
}

// Step 1: Verify Khalti Payment
$verifyCurl = curl_init();
curl_setopt_array($verifyCurl, [
    CURLOPT_URL => "https://dev.khalti.com/api/v2/epayment/lookup/",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(["pidx" => $token]),
    CURLOPT_HTTPHEADER => [
        "Authorization: key live_secret_key_68791341fdd94846a146f0457ff7b455",
        "Content-Type: application/json"
    ]
]);
$response = curl_exec($verifyCurl);
curl_close($verifyCurl);

$data = json_decode($response, true);

// Step 2: Check payment status
if (!isset($data['status']) || $data['status'] !== 'Completed') {
    die("Payment not completed.");
}

try {
    $pdo->beginTransaction();

    $nepalTime = new DateTime("now", new DateTimeZone("Asia/Kathmandu"));
    $sale_date = $nepalTime->format('Y-m-d H:i:s');

    // Process Cart Items (same as in your original checkout.php)
    $stmt = $pdo->prepare("SELECT c.product_id, c.quantity, p.price, p.stock FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$cartItems) {
        throw new Exception("Cart is empty.");
    }

    foreach ($cartItems as $item) {
        if ($item['quantity'] <= 0 || $item['quantity'] > $item['stock']) {
            throw new Exception("Invalid quantity or out of stock for product ID " . $item['product_id']);
        }

        $unit_price = $item['price'];
        $amount = $unit_price * $item['quantity'];

        $insert = $pdo->prepare("INSERT INTO sales (product_id, user_id, quantity, sale_date, amount) VALUES (?, ?, ?, ?,?)");
        $insert->execute([$item['product_id'], $user_id, $item['quantity'], $sale_date, $amount]);

        $history = $pdo->prepare("INSERT INTO purchase_history (user_id, product_id, quantity, unit_price, total_amount, purchased_at, payment_ref) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $history->execute([$user_id, $item['product_id'], $item['quantity'], $unit_price, $amount, $sale_date, $token]);

        $updateStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");
        $updateStock->execute([$item['quantity'], $item['product_id']]);
    }

    $clearCart = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $clearCart->execute([$user_id]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    die("Payment verified, but checkout failed: " . htmlspecialchars($e->getMessage()));
}
?>

<!-- Display success UI -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Payment Success</title>
  <style>
    body {
      background-color: #f0fff0;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      height: 100vh;
      font-family: Arial, sans-serif;
    }
    .message {
      font-size: 24px;
      color: #28a745;
      margin-top: 20px;
    }
  </style>
  <script>
    setTimeout(() => {
      window.location.href = "shop.php";
    }, 1500);
  </script>
</head>
<body>
  <img src="uploads/tick.gif" alt="Success" width="150" />
  <div class="message">Payment Verified & Items Bought Successfully!</div>
</body>
</html>
