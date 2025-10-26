<?php
session_start();
require_once 'db_connect.php';

// Only allow users to access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
	header("Location: login.php");
	exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch cart items
try {
	$stmt = $pdo->prepare(
		"SELECT c.cart_id, c.product_id, c.quantity, c.total_price, p.name, p.category_id
		 FROM cart c
		 JOIN products p ON c.product_id = p.product_id
		 WHERE c.user_id = ?"
	);
	$stmt->execute([$user_id]);
	$cart_items = $stmt->fetchAll();

	$total_amount = 0;
	$cartProductIds = [];
	$cartCategoryIds = [];
	foreach ($cart_items as $item) {
		$total_amount += $item['total_price'];
		$cartProductIds[] = (int)$item['product_id'];
		$cartCategoryIds[] = (int)$item['category_id'];
	}

	$cartProductIds = array_values(array_unique($cartProductIds));
	$cartCategoryIds = array_values(array_unique($cartCategoryIds));

	// Build recommendations (category-based only - no purchase history)
	$recommendations = [];
	$selectedIds = [];
	if (!empty($cartCategoryIds) || !empty($cartProductIds)) {
		// 1) Same-category best-sellers first
		if (!empty($cartCategoryIds)) {
			$placeCat = implode(',', array_fill(0, count($cartCategoryIds), '?'));
			$params = $cartCategoryIds;
			$sql = "SELECT product_id, name, price, image_path, stock FROM products WHERE stock > 0 AND category_id IN ($placeCat)";
			if (!empty($cartProductIds)) {
				$placeCart = implode(',', array_fill(0, count($cartProductIds), '?'));
				$sql .= " AND product_id NOT IN ($placeCart)";
				$params = array_merge($params, $cartProductIds);
			}
			$sql .= " ORDER BY total_sales DESC, product_id DESC LIMIT 8";
			$catStmt = $pdo->prepare($sql);
			$catStmt->execute($params);
			$recommendations = $catStmt->fetchAll();
			foreach ($recommendations as $rec) { $selectedIds[] = (int)$rec['product_id']; }
		}

		// 2) Related categories mapping (cross-category complements) if still short
		if (count($recommendations) < 8 && !empty($cartCategoryIds)) {
			$placeCat = implode(',', array_fill(0, count($cartCategoryIds), '?'));
			$sql = "SELECT p.product_id, p.name, p.price, p.image_path, p.stock, rel.strength
					FROM products p
					JOIN (
						SELECT related_category_id, MAX(relation_strength) AS strength
						FROM category_relations
						WHERE category_id IN ($placeCat)
						GROUP BY related_category_id
					) rel ON p.category_id = rel.related_category_id
					WHERE p.stock > 0";
			$params = $cartCategoryIds;
			if (!empty($cartProductIds)) {
				$placeCart = implode(',', array_fill(0, count($cartProductIds), '?'));
				$sql .= " AND p.product_id NOT IN ($placeCart)";
				$params = array_merge($params, $cartProductIds);
			}
			if (!empty($selectedIds)) {
				$placeSel = implode(',', array_fill(0, count($selectedIds), '?'));
				$sql .= " AND p.product_id NOT IN ($placeSel)";
				$params = array_merge($params, $selectedIds);
			}
			$sql .= " ORDER BY rel.strength DESC, p.total_sales DESC, p.product_id DESC LIMIT 16";
			$relProd = $pdo->prepare($sql);
			$relProd->execute($params);
			$relProducts = $relProd->fetchAll();
			foreach ($relProducts as $prod) {
				if (count($recommendations) >= 8) break;
				$recommendations[] = $prod;
				$selectedIds[] = (int)$prod['product_id'];
			}
		}
	}

} catch (PDOException $e) {
	die("Error loading cart: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Your Cart - SUCHI</title>
	<link rel="stylesheet" href="css/cart_style.css">
	<link rel="stylesheet" href="css/shop_style.css">
	<style>
		/* Recommendation area spacing */
		.reco-section { margin-top: 28px; padding-top: 16px; border-top: 1px solid #e6ecf1; }
		.reco-title { font-size: 20px; margin: 0 0 10px; }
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

	<div class="cart-container">
		<?php if (isset($_SESSION['success'])): ?>
			<div class="alert success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
		<?php elseif (isset($_SESSION['error'])): ?>
			<div class="alert error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
		<?php endif; ?>

		<div class="cart-header">
			<h2>Your Shopping Cart</h2>
			<a href="shop.php" class="close-btn">❌</a>
		</div>

		<table class="cart-table">
			<thead>
				<tr>
					<th>Item</th>
					<th>Quantity</th>
					<th>Total Price</th>
					<th>Remove</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($cart_items)): ?>
					<tr><td colspan="4" class="empty">Your cart is empty.</td></tr>
				<?php else: ?>
					<?php foreach ($cart_items as $item): ?>
						<tr>
							<td><?= htmlspecialchars($item['name']) ?></td>
							<td><?= $item['quantity'] ?></td>
							<td>Rs <?= number_format($item['total_price'], 2) ?></td>
							<td>
								<form method="post" action="remove_from_cart.php" onsubmit="return confirm('Remove item from cart?')">
									<input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
									<button type="submit" class="delete-btn">🗑️</button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>

		<?php if (!empty($cart_items)): ?>
			<div class="checkout-section">
				<p><strong>Total:</strong> Rs <?= number_format($total_amount, 2) ?></p>
				<form action="checkout.php" method="post">
					<button type="submit" class="buy-button">🛒 Buy</button>
				</form>
			</div>
		<?php endif; ?>

		<?php /* recommendations moved outside of cart container for visual separation */ ?>
	</div>

	<?php if (!empty($recommendations)): ?>
		<section class="reco-outside" style="max-width: 1100px; margin: 26px auto; padding: 0 16px;">
			<h2 style="font-size: 28px; font-weight: 800; margin: 0 0 16px;">Recommended for you</h2>
			<div class="reco-inline" style="display:flex; flex-wrap:wrap; gap: 20px;">
				<?php foreach ($recommendations as $rec): ?>
					<div class="reco-item" data-id="<?= (int)$rec['product_id'] ?>" style="width: 260px;">
						<div style="border-radius: 10px; overflow:hidden;">
							<img src="<?= htmlspecialchars($rec['image_path']) ?>" alt="<?= htmlspecialchars($rec['name']) ?>" style="width:100%; height: 180px; object-fit: cover; cursor:pointer;" onclick="window.location.href='view_product_user.php?id=<?= (int)$rec['product_id'] ?>'">
						</div>
						<div style="padding: 8px 2px;">
							<div style="font-size: 18px; font-weight: 600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= htmlspecialchars($rec['name']) ?>"><?= htmlspecialchars($rec['name']) ?></div>
							<div style="font-size: 16px; color:#28a745; margin: 6px 0 10px;">Rs <?= number_format($rec['price'], 2) ?></div>
							<div class="qty-row" style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
								<button class="qty-minus" style="width:30px; height:30px; border:1px solid #ccc; background:#f8f8f8; border-radius:6px; cursor:pointer;">–</button>
								<input type="number" class="qty-input" value="1" min="1" max="<?= (int)$rec['stock'] ?>" style="width:60px; text-align:center; padding:6px; border:1px solid #ccc; border-radius:6px;">
								<button class="qty-plus" style="width:30px; height:30px; border:1px solid #ccc; background:#f8f8f8; border-radius:6px; cursor:pointer;">+</button>
							</div>
							<button class="reco-add" data-name="<?= htmlspecialchars($rec['name'], ENT_QUOTES) ?>" data-price="<?= (float)$rec['price'] ?>" style="width:100%; padding:10px 12px; border:none; background:#27ae60; color:#fff; border-radius:8px; cursor:pointer; font-weight:600;">Add to Cart</button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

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

			// Recommendation quantity controls and add-to-cart
			document.querySelectorAll('.reco-section .product-card').forEach(card => {
				const id = card.dataset.id;
				const minus = card.querySelector('.minus');
				const plus = card.querySelector('.plus');
				const qtyInput = card.querySelector('.quantity');
				const max = parseInt(qtyInput.max);
				minus.addEventListener('click', e => {
					e.stopPropagation();
					qtyInput.value = Math.max(1, parseInt(qtyInput.value) - 1);
				});
				plus.addEventListener('click', e => {
					e.stopPropagation();
					qtyInput.value = Math.min(max, parseInt(qtyInput.value) + 1);
				});
				card.querySelector('.add-cart').addEventListener('click', e => {
					e.stopPropagation();
					const productName = card.querySelector('h2').textContent;
					const productPrice = parseFloat(card.querySelector('.price').textContent.replace('Rs', '').replace(/,/g, '').trim());
					const quantity = parseInt(qtyInput.value);
					fetch('add_to_cart.php', {
						method: 'POST',
						headers: { 'Content-Type': 'application/json' },
						body: JSON.stringify({ product_id: id, name: productName, price: productPrice, quantity: quantity })
					})
					.then(res => res.json())
					.then(data => {
						if (data.success) {
							location.reload();
						} else {
							alert(data.message || 'No more stock available.');
						}
					})
					.catch(() => alert('Network error.'));
				});
			});
		});

		// Attach handlers for out-of-container recommendations
		document.querySelectorAll('.reco-outside .reco-item').forEach(item => {
			const minus = item.querySelector('.qty-minus');
			const plus = item.querySelector('.qty-plus');
			const input = item.querySelector('.qty-input');
			const max = parseInt(input.getAttribute('max')) || 1;
			minus.addEventListener('click', e => { e.preventDefault(); input.value = Math.max(1, parseInt(input.value||'1')-1); });
			plus.addEventListener('click', e => { e.preventDefault(); input.value = Math.min(max, parseInt(input.value||'1')+1); });
			input.addEventListener('change', () => {
				let v = parseInt(input.value||'1');
				if (isNaN(v) || v < 1) v = 1;
				if (v > max) v = max;
				input.value = v;
			});
			item.querySelector('.reco-add').addEventListener('click', () => {
				const productId = item.getAttribute('data-id');
				const name = item.querySelector('.reco-add').getAttribute('data-name');
				const price = parseFloat(item.querySelector('.reco-add').getAttribute('data-price'));
				const quantity = parseInt(input.value||'1');
				fetch('add_to_cart.php', {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify({ product_id: productId, name: name, price: price, quantity: quantity })
				})
				.then(r => r.json())
				.then(data => {
					if (data.success) { location.reload(); }
					else { alert(data.message || 'No more stock available.'); }
				})
				.catch(() => alert('Network error.'));
			});
		});
	</script>
</body>
</html>
