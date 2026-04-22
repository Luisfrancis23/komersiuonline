<?php
session_start();
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

$pdo = db_connect();
$message = '';
$cartItems = [];
$total = 0;

if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/user/login.php');
    exit;
}

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $productIds = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($productIds) - 1) . '?';

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($productIds);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']]['quantity'];
        if ($quantity > $product['stock']) {
            $message = "Not enough stock for {$product['name']}. Available: {$product['stock']}";
            break;
        }
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;

        $cartItems[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
} else {
    header('Location: ' . BASE_URL . '/cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($message)) {
    $shippingAddress = trim($_POST['shipping_address'] ?? '');

    if (empty($shippingAddress)) {
        $message = 'Shipping address is required.';
    } else {
        try {
            $pdo->beginTransaction();

            // Create order
            $stmt = $pdo->prepare('INSERT INTO orders (user_id, total_amount, shipping_address) VALUES (:user_id, :total_amount, :shipping_address)');
            $stmt->execute([
                'user_id' => $_SESSION['user']['id'],
                'total_amount' => $total,
                'shipping_address' => $shippingAddress
            ]);
            $orderId = $pdo->lastInsertId();

            // Create order items and update stock
            foreach ($cartItems as $item) {
                $stmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (:order_id, :product_id, :quantity, :unit_price)');
                $stmt->execute([
                    'order_id' => $orderId,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price']
                ]);

                $stmt = $pdo->prepare('UPDATE products SET stock = stock - :quantity WHERE id = :id');
                $stmt->execute(['quantity' => $item['quantity'], 'id' => $item['id']]);
            }

            $pdo->commit();

            // Clear cart
            unset($_SESSION['cart']);

            header('Location: ' . BASE_URL . '/order_success.php?order_id=' . $orderId);
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $message = 'Order failed: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="row mb-4">
    <div class="col-12">
        <h1 class="mb-3">Checkout</h1>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Shipping Information</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Shipping Address</label>
                        <textarea name="shipping_address" class="form-control" rows="4" required><?php echo htmlspecialchars($_POST['shipping_address'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Place Order</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Order Summary</h5>
            </div>
            <div class="card-body">
                <?php foreach ($cartItems as $item): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                        <span>$<?php echo number_format($item['subtotal'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong>$<?php echo number_format($total, 2); ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php';
