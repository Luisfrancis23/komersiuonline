<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo = db_connect();
    $categories = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    $products = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();

    echo "Categories: $categories" . PHP_EOL;
    echo "Products: $products" . PHP_EOL;

    if ($products > 0) {
        $sample = $pdo->query('SELECT name, image FROM products LIMIT 3')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($sample as $i => $product) {
            echo "Product " . ($i+1) . ": " . $product['name'] . PHP_EOL;
            echo "Image: " . $product['image'] . PHP_EOL . PHP_EOL;
        }
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
?>