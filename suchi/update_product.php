<?php
session_start();
require_once 'db_connect.php';

// Make sure the user is logged in and has the right role
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'employee'])) {
	die("Unauthorized access: User not logged in or insufficient privileges.");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id = $_POST['id'];
	$name = $_POST['name'];
	$description = $_POST['description'];
	$category_id = $_POST['category'];
	$stock = $_POST['quantity'];
	$price = $_POST['price'];

	// Handle image upload if new image is provided
	if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
		$target_dir = "uploads/";
		$image_path = $target_dir . basename($_FILES["image"]["name"]);
		move_uploaded_file($_FILES["image"]["tmp_name"], $image_path);

		$stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, category_id = ?, price = ?, stock = ?, image_path = ? WHERE product_id = ?");
		$stmt->execute([$name, $description, $category_id, $price, $stock, $image_path, $id]);
	} else {
		$stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, category_id = ?, price = ?, stock = ? WHERE product_id = ?");
		$stmt->execute([$name, $description, $category_id, $price, $stock, $id]);
	}

	// Log update
	$log = $pdo->prepare("INSERT INTO activity_logs (user_id, action, log_time) VALUES (?, ?, NOW())");
	$log->execute([$user_id, 'Product updated: ' . $name]);

	// Redirect based on role
	$redirect = ($_SESSION['role'] === 'employee') ? 'add_product_employee.php' : 'add_product.php';
	header("Location: {$redirect}?updated=1");
	exit();
}
?>
