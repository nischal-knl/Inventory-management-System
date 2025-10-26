<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

// Ensure user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
	echo json_encode(['success' => false, 'message' => 'Not authorized']);
	exit;
}

$user_id = $_SESSION['user_id'];

// Read and decode JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (
	!$data || 
	!isset($data['product_id'], $data['quantity'], $data['price']) ||
	$data['quantity'] <= 0 || $data['price'] <= 0
) {
	echo json_encode(['success' => false, 'message' => 'Invalid input']);
	exit;
}

$product_id = (int)$data['product_id'];
$quantity = (int)$data['quantity'];
$price = (float)str_replace(',', '', $data['price']);
$total_price = $quantity * $price;

try {
	// Check current stock for the product
	$stockStmt = $pdo->prepare("SELECT stock FROM products WHERE product_id = ?");
	$stockStmt->execute([$product_id]);
	$product = $stockStmt->fetch();
	if (!$product) {
		echo json_encode(['success' => false, 'message' => 'Product not found']);
		exit;
	}
	$currentStock = (int)$product['stock'];

	// Check if product already exists in the user's cart
	$stmt = $pdo->prepare("SELECT cart_id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
	$stmt->execute([$user_id, $product_id]);
	$existing = $stmt->fetch();
	$existingQty = $existing ? (int)$existing['quantity'] : 0;

	$remaining = $currentStock - $existingQty;
	if ($remaining <= 0) {
		echo json_encode(['success' => false, 'message' => 'No more stock available for this item.']);
		exit;
	}
	if ($quantity > $remaining) {
		echo json_encode(['success' => false, 'message' => 'Only ' . $remaining . ' left in stock.']);
		exit;
	}

	if ($existing) {
		// Update quantity and total_price
		$new_quantity = $existingQty + $quantity;
		$new_total = $new_quantity * $price;

		$updateStmt = $pdo->prepare("UPDATE cart SET quantity = ?, total_price = ? WHERE cart_id = ?");
		$updateStmt->execute([$new_quantity, $new_total, $existing['cart_id']]);
	} else {
		// Insert new cart item
		$insertStmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity, total_price) VALUES (?, ?, ?, ?)");
		$insertStmt->execute([$user_id, $product_id, $quantity, $total_price]);
	}

	// Get total quantity of items in the user's cart
	$countStmt = $pdo->prepare("SELECT SUM(quantity) as total_items FROM cart WHERE user_id = ?");
	$countStmt->execute([$user_id]);
	$total_items = $countStmt->fetchColumn();

	echo json_encode(['success' => true, 'total_items' => $total_items]);

} catch (PDOException $e) {
	echo json_encode(['success' => false, 'message' => 'Database error', 'error' => $e->getMessage()]);
}
