<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Sanitize input
$amount = (int) ($_POST['amount'] ?? 0); // amount in paisa
$product_name = htmlspecialchars($_POST['product_name'] ?? 'Purchase');
$order_id = uniqid('ORD_');

// Basic customer info (you can fetch more from DB if needed)
$customer = [
    'name' => $_SESSION['username'],
    'email' => 'demo@example.com', // optionally fetch user's real email
    'phone' => '9800000000',        // optionally fetch from user profile
];

$payload = json_encode([
    "return_url" => "http://localhost/suchi/payment_sucess.php",
    "website_url" => "http://localhost/suchi/",
    "amount" => $amount,
    "purchase_order_id" => $order_id,
    "purchase_order_name" => $product_name,
    "customer_info" => $customer
]);

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => 'https://dev.khalti.com/api/v2/epayment/initiate/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => [
        'Authorization: key live_secret_key_68791341fdd94846a146f0457ff7b455',
        'Content-Type: application/json',
    ]
]);

$response = curl_exec($curl);
$error = curl_error($curl);
curl_close($curl);

if ($error) {
    echo json_encode(['error' => 'Curl error: ' . $error]);
} else {
    echo $response;
}
?>
