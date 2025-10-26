<?php
session_start();

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['product_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$product_id = $data['product_id'];
$name = $data['name'];
$price = $data['price'];
$quantity = $data['quantity'];

// Initialize session cart if needed
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// If already in cart, increase quantity
if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id]['quantity'] += $quantity;
} else {
    $_SESSION['cart'][$product_id] = [
        'name' => $name,
        'price' => $price,
        'quantity' => $quantity
    ];
}

// Count total items
$total_items = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_items += $item['quantity'];
}

echo json_encode(['success' => true, 'total_items' => $total_items]);
