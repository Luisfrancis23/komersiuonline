<?php
session_start();
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

$pdo = db_connect();
$cartItems = [];
$total = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $productIds = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($productIds) - 1) . '?';

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($productIds);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']]['quantity'];
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;

        $cartItems[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="row mb-4">
    <div class="col-12">
        <h1 class="mb-3">Shopping Cart</h1>
    </div>
</div>

<?php if (empty($cartItems)): ?>
    <div class="text-center py-5">
        <h3>Your cart is empty</h3>
        <p>Add some products to get started!</p>
        <a href="<?php echo BASE_URL; ?>/" class="btn btn-primary">Continue Shopping</a>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Cart Items</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="row mb-3 align-items-center">
                            <div class="col-md-2">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" class="img-fluid" alt="Product">
                            </div>
                            <div class="col-md-4">
                                <h6><?php echo htmlspecialchars($item['name']); ?></h6>
                            </div>
                            <div class="col-md-2">
                                <span>$<?php echo number_format($item['price'], 2); ?></span>
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control quantity-input" data-product-id="<?php echo $item['id']; ?>" value="<?php echo $item['quantity']; ?>" min="1">
                            </div>
                            <div class="col-md-2">
                                <span class="subtotal">$<?php echo number_format($item['subtotal'], 2); ?></span>
                                <button class="btn btn-sm btn-outline-danger ms-2 remove-item" data-product-id="<?php echo $item['id']; ?>">Remove</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span id="cart-total">$<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <span>$0.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong id="cart-total-final">$<?php echo number_format($total, 2); ?></strong>
                    </div>
                    <a href="<?php echo BASE_URL; ?>/checkout.php" class="btn btn-success w-100">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update quantity
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.dataset.productId;
            const quantity = parseInt(this.value);

            fetch(window.BASE_URL + '/ajax/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&quantity=' + quantity + '&action=update'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Simple reload for now
                }
            });
        });
    });

    // Remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;

            fetch(window.BASE_URL + '/ajax/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&quantity=0&action=remove'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php';
