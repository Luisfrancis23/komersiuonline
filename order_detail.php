<?php
session_start();
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/user/login.php');
    exit;
}

$pdo = db_connect();
$order = null;
$orderItems = [];

$orderId = $_GET['id'] ?? null;
if (!$orderId) {
    header('Location: ' . BASE_URL . '/orders.php');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id AND user_id = :user_id');
    $stmt->execute(['id' => $orderId, 'user_id' => $_SESSION['user']['id']]);
    $order = $stmt->fetch();

    if ($order) {
        $stmt = $pdo->prepare('
            SELECT oi.*, p.name as product_name, p.image as product_image
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = :order_id
        ');
        $stmt->execute(['order_id' => $orderId]);
        $orderItems = $stmt->fetchAll();
    }
} catch (Exception $e) {
    $message = 'Error loading order.';
}

include __DIR__ . '/includes/header.php';
?>
<div class="row mb-4">
    <div class="col-12">
        <h1 class="mb-3">Order #<?php echo htmlspecialchars($orderId); ?> Details</h1>
        <a href="<?php echo BASE_URL; ?>/orders.php" class="btn btn-secondary">Back to Orders</a>
    </div>
</div>

<?php if (!$order): ?>
    <div class="alert alert-danger">Order not found.</div>
<?php else: ?>
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo htmlspecialchars($item['product_image']); ?>" alt="Product" style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;">
                                                <?php echo htmlspecialchars($item['product_name']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>$<?php echo number_format($item['unit_price'], 2); ?></td>
                                        <td>$<?php echo number_format($item['quantity'] * $item['unit_price'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
                    <p><strong>Status:</strong>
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
                    </p>
                    <p><strong>Total Amount:</strong> $<?php echo number_format($order['total_amount'], 2); ?></p>
                    <p><strong>Order Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
                    <?php if ($order['shipping_address']): ?>
                        <p><strong>Shipping Address:</strong><br><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php';
