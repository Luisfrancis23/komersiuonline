<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/classes/Product.php';

$pdo = db_connect();
$productModel = new Product($pdo);
$products = $productModel->getAll();

include __DIR__ . '/includes/header.php';
?>
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="mb-3">Featured Luieste <3 Products</h1>
        <p>Browse the latest products and add them to your collection.</p>
    </div>
</div>
<div class="row">
    <?php foreach ($products as $product) : ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="<?php echo $product['image'] ? htmlspecialchars($product['image']) : 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="300" height="220" viewBox="0 0 300 220"><rect width="300" height="220" fill="#f8f9fa"/><text x="150" y="110" text-anchor="middle" font-family="Arial" font-size="16" fill="#6c757d">No Image</text></svg>'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                    <p class="card-text text-muted">$<?php echo number_format($product['price'], 2); ?></p>
                    <p class="card-text small"><?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...</p>
                    <div class="mt-auto">
                        <button class="btn btn-primary add-to-cart w-100" data-product-id="<?php echo $product['id']; ?>">Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php';
