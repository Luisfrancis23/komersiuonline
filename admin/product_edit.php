<?php
session_start();
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Auth.php';

$pdo = db_connect();
$auth = new Auth($pdo);
$auth->requireAdmin();

$message = '';
$product = null;
$categories = [];

try {
    $stmt = $pdo->query('SELECT * FROM categories ORDER BY name');
    $categories = $stmt->fetchAll();

    $productId = $_GET['id'] ?? null;
    if ($productId) {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $productId]);
        $product = $stmt->fetch();
        if (!$product) {
            $message = 'Product not found.';
        }
    }
} catch (Exception $e) {
    $message = 'Error: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $image = trim($_POST['image'] ?? '');

    if (empty($name) || $categoryId <= 0 || $price <= 0) {
        $message = 'Please fill in all required fields.';
    } else {
        try {
            if ($product) {
                // Update
                $stmt = $pdo->prepare('UPDATE products SET name = :name, category_id = :category_id, description = :description, price = :price, stock = :stock, image = :image WHERE id = :id');
                $stmt->execute([
                    'name' => $name,
                    'category_id' => $categoryId,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'image' => $image,
                    'id' => $product['id']
                ]);
                $message = 'Product updated successfully.';
            } else {
                // Insert
                $stmt = $pdo->prepare('INSERT INTO products (name, category_id, description, price, stock, image) VALUES (:name, :category_id, :description, :price, :stock, :image)');
                $stmt->execute([
                    'name' => $name,
                    'category_id' => $categoryId,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'image' => $image
                ]);
                $message = 'Product added successfully.';
            }
        } catch (Exception $e) {
            $message = 'Error saving product: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $product ? 'Edit' : 'Add'; ?> Product - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block bg-dark sidebar text-white vh-100 p-3">
            <h4>Admin</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-2"><a class="nav-link text-white" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white active" href="products.php">Products</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white" href="categories.php">Categories</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white" href="orders.php">Orders</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white" href="users.php">Users</a></li>
            </ul>
        </nav>
        <main class="col-md-10 ms-sm-auto px-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2"><?php echo $product ? 'Edit' : 'Add'; ?> Product</h1>
                <a href="products.php" class="btn btn-secondary">Back to Products</a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo strpos($message, 'success') !== false ? 'success' : 'info'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="post" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category *</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo ($product && $product['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Price *</label>
                    <input type="number" name="price" class="form-control" step="0.01" min="0" required value="<?php echo htmlspecialchars($product['price'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-control" min="0" value="<?php echo htmlspecialchars($product['stock'] ?? '0'); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Image URL</label>
                    <input type="url" name="image" class="form-control" value="<?php echo htmlspecialchars($product['image'] ?? BASE_URL . '/assets/images/no-image.png'); ?>">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><?php echo $product ? 'Update' : 'Add'; ?> Product</button>
                </div>
            </form>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
