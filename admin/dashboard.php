<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Auth.php';

$pdo = db_connect();
$auth = new Auth($pdo);
$auth->requireAdmin();

$adminName = $_SESSION['user']['name'] ?? 'Administrator';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block bg-dark sidebar text-white vh-100 p-3">
            <h4>Admin</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-2"><a class="nav-link text-white active" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white" href="products.php">Products</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white" href="categories.php">Categories</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white" href="orders.php">Orders</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white" href="users.php">Users</a></li>
            </ul>
        </nav>
        <main class="col-md-10 ms-sm-auto px-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2">Welcome, <?php echo htmlspecialchars($adminName); ?></h1>
                    <p class="text-muted">Manage products, categories, and orders from here.</p>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card shadow-sm p-3">
                        <h5>Products</h5>
                        <p class="mb-0">Manage your catalog and upload images.</p>
                        <a href="products.php" class="btn btn-primary mt-2">Manage Products</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm p-3">
                        <h5>Categories</h5>
                        <p class="mb-0">Create and maintain product categories.</p>
                        <a href="categories.php" class="btn btn-primary mt-2">Manage Categories</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm p-3">
                        <h5>Orders</h5>
                        <p class="mb-0">Track order status and shipping updates.</p>
                        <a href="orders.php" class="btn btn-primary mt-2">Manage Orders</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
