<?php
session_start();
require_once 'db_connect.php';
date_default_timezone_set('Asia/Kathmandu');

$success_msg = '';
$error_msg = '';

// Delete category if delete_id is set
if (isset($_GET['delete_id'])) {
	$delete_id = $_GET['delete_id'];
	try {
		$stmt = $pdo->prepare("DELETE FROM categories WHERE category_id = ?");
		$stmt->execute([$delete_id]);
		$success_msg = "Category deleted successfully.";
	} catch (PDOException $e) {
		$error_msg = "Error deleting category: " . $e->getMessage();
	}
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$name = trim($_POST['name']);
	$created_by = 'employee';
	$created_at = date('Y-m-d H:i:s');
	$related_category = isset($_POST['related_category']) && $_POST['related_category'] !== '' ? (int)$_POST['related_category'] : null;
	$relation_strength = isset($_POST['relation_strength']) ? (int)$_POST['relation_strength'] : 1;

	if (!empty($name)) {
		try {
			$stmt = $pdo->prepare("INSERT INTO categories (name, created_by, created_at) VALUES (?, ?, ?) ");
			$stmt->execute([$name, $created_by, $created_at]);
			$newCategoryId = (int)$pdo->lastInsertId();

			if ($related_category && $related_category !== $newCategoryId) {
				$rel = $pdo->prepare("INSERT INTO category_relations (category_id, related_category_id, relation_strength)
					VALUES (?, ?, ?)
					ON DUPLICATE KEY UPDATE relation_strength = VALUES(relation_strength)");
				$rel->execute([$newCategoryId, $related_category, $relation_strength]);
				$rel->execute([$related_category, $newCategoryId, $relation_strength]);
			}

			$success_msg = "Category '" . htmlspecialchars($name) . "' added successfully.";
		} catch (PDOException $e) {
			$error_msg = "Error: " . $e->getMessage();
		}
	} else {
		$error_msg = "Please fill in all fields.";
	}
}

// Fetch existing categories
try {
	$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC");
	$categories = $cat_stmt->fetchAll();
} catch (PDOException $e) {
	$error_msg = "Error fetching categories: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Add Category - SUCHI</title>
	<link rel="stylesheet" href="css/add_category_employee.css">
</head>
<body>
	<div class="top-bar">
		<a href="employee_dashboard.php" class="back-link">← Add Category</a>
	</div>

	<div class="container">
		<?php if ($success_msg): ?>
			<div class="success-msg"><?= htmlspecialchars($success_msg) ?></div>
		<?php elseif ($error_msg): ?>
			<div class="error-msg"><?= htmlspecialchars($error_msg) ?></div>
		<?php endif; ?>

		<form method="POST" class="category-form">
			<label for="name">Category Name</label>
			<input type="text" name="name" id="name" required>

			<!-- Related category mapping (optional) -->
			<label for="related_category">Related Category (optional)</label>
			<select name="related_category" id="related_category">
				<option value="">-- None --</option>
				<?php foreach ($categories as $cat): ?>
					<option value="<?= (int)$cat['category_id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
				<?php endforeach; ?>
			</select>

			<label for="relation_strength">Relation Strength</label>
			<input type="range" name="relation_strength" id="relation_strength" min="1" max="5" value="3" oninput="document.getElementById('relVal').textContent=this.value">
			<span id="relVal">3</span>

			<button type="submit">➕ Add Category</button>
		</form>

		<h2>📋 Available Categories</h2>
		<table>
			<thead>
				<tr>
					<th>SN</th>
					<th>Name</th>
					<th>Created By</th>
					<th>Created At</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php if (!empty($categories)): ?>
					<?php $sn = 1; ?>
					<?php foreach ($categories as $cat): ?>
						<tr>
							<td><?= $sn++ ?></td>
							<td><?= htmlspecialchars($cat['name']) ?></td>
							<td><?= htmlspecialchars($cat['created_by']) ?></td>
							<td><?= htmlspecialchars($cat['created_at']) ?></td>
							<td>
								<a href="?delete_id=<?= $cat['category_id'] ?>" onclick="return confirm('Are you sure you want to delete this category?');" class="delete-btn">🗑️</a>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else: ?>
					<tr><td colspan="5">No categories found.</td></tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</body>
</html>
                    