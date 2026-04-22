<?php
session_start();
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/user/login.php');
    exit;
}

$pdo = db_connect();
$orders = [];

try {
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC');
    $stmt->execute(['user_id' => $_SESSION['user']['id']]);
    $orders = $stmt->fetchAll();
} catch (Exception $e) {
    $message = 'Error loading orders.';
}

include __DIR__ . '/includes/header.php';
?>
<div class="row mb-4">
    <div class="col-12">
        <h1 class="mb-3">My Orders</h1>
    </div>
</div>

<?php if (empty($orders)): ?>
    <div class="text-center py-5">
        <h3>No orders yet</h3>
        <p>Start shopping to see your orders here!</p>
        <a href="<?php echo BASE_URL; ?>/" class="btn btn-primary">Shop Now</a>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($orders as $order): ?>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Order #<?php echo $order['id']; ?></h5>
                            <span class="badge bg-<?php
                                echo match($order['status']) {
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'shipped' => 'primary',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger',
                                    default => 'secondary'
                                };
                            ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p><strong>Total:</strong> $<?php echo number_format($order['total_amount'], 2); ?></p>
                        <p><strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
                        <a href="<?php echo BASE_URL; ?>/order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php';
