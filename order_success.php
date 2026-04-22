<?php
session_start();
require_once __DIR__ . '/config/app.php';

if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/user/login.php');
    exit;
}

$orderId = $_GET['order_id'] ?? null;

include __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card text-center">
            <div class="card-body py-5">
                <div class="mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h2 class="card-title text-success mb-3">Order Placed Successfully!</h2>
                <p class="card-text mb-4">
                    Thank you for your order. Your order number is <strong>#<?php echo htmlspecialchars($orderId); ?></strong>.
                    You will receive an email confirmation shortly.
                </p>
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    <a href="<?php echo BASE_URL; ?>/orders.php" class="btn btn-primary">View My Orders</a>
                    <a href="<?php echo BASE_URL; ?>/" class="btn btn-outline-primary">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php';
