<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT SUM(total_price) as total FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);
$total = $stmt->fetchColumn();

if (!$total) {
    die("Cart is empty.");
}

// Redirect to Khalti
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => 'https://dev.khalti.com/api/v2/epayment/initiate/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode([
        "return_url" => "http://localhost/suchi/payment_sucess.php",
        "website_url" => "http://localhost/suchi/",
        "amount" => $total * 100, // paisa
        "purchase_order_id" => uniqid("CART_"),
        "purchase_order_name" => "Cart Checkout",
        "customer_info" => [
            "name" => $_SESSION['username'],
            "email" => "test@example.com",
            "phone" => "9800000000"
        ]
    ]),
    CURLOPT_HTTPHEADER => [
        "Authorization:key live_secret_key_68791341fdd94846a146f0457ff7b455",
        "Content-Type: application/json"
    ]
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if (isset($data['payment_url'])) {
    header("Location: " . $data['payment_url']);
    exit;
} else {
    echo "Failed to initiate payment.";
    var_dump($data);
}
