<?php
session_start();
require_once 'db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ensure request is POST and cart_id is present
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id'])) {
    $cart_id = intval($_POST['cart_id']);

    try {
        // Delete only if this cart item belongs to the logged-in user
        $stmt = $pdo->prepare("DELETE FROM cart WHERE cart_id = ? AND user_id = ?");
        $stmt->execute([$cart_id, $user_id]);

        // Optionally check if anything was deleted
        if ($stmt->rowCount() > 0) {
            $_SESSION['success'] = 'Item removed from cart.';
        } else {
            $_SESSION['error'] = 'Item not found or access denied.';
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Error removing item: ' . $e->getMessage();
    }
}

// Redirect back to cart page
header("Location: cart.php");
exit;
