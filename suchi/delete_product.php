<?php
session_start();
require_once 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete the product
    $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->execute([$id]);

    // Log deletion
    $user_id = $_SESSION['user_id'];
    $log = $pdo->prepare("INSERT INTO activity_logs (user_id, action, log_time) VALUES (?, ?, NOW())");
    $log->execute([$user_id, 'Product deleted: ID ' . $id]);
}

header("Location: add_product.php");
exit();
?>
