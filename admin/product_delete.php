<?php
session_start();
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Auth.php';

$pdo = db_connect();
$auth = new Auth($pdo);
$auth->requireAdmin();

$message = '';
$productId = $_GET['id'] ?? null;

if (!$productId) {
    header('Location: products.php');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->execute(['id' => $productId]);
    $product = $stmt->fetch();

    if (!$product) {
        $message = 'Product not found.';
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $productId]);
        header('Location: products.php?deleted=1');
        exit;
    }
} catch (Exception $e) {
    $message = 'Error: ' . $e->getMessage();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Product - Admin</title>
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
                <h1 class="h2">Delete Product</h1>
                <a href="products.php" class="btn btn-secondary">Back to Products</a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
            <?php elseif ($product): ?>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Are you sure you want to delete this product?</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid" alt="Product">
                            </div>
                            <div class="col-md-8">
                                <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                <p><?php echo htmlspecialchars($product['description']); ?></p>
                                <p><strong>Price:</strong> $<?php echo number_format($product['price'], 2); ?></p>
                                <p><strong>Stock:</strong> <?php echo $product['stock']; ?></p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <form method="post" class="d-inline">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">Yes, Delete</button>
                            </form>
                            <a href="products.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
