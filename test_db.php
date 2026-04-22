<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo = db_connect();
    $categories = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    $products = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();

    echo "Categories: $categories" . PHP_EOL;
    echo "Products: $products" . PHP_EOL;

    if ($products > 0) {
        $sample = $pdo->query('SELECT name, price FROM products LIMIT 1')->fetch();
        echo "Sample product: " . $sample['name'] . " - $" . $sample['price'] . PHP_EOL;
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
?>