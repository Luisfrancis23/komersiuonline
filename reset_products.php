<?php
require_once __DIR__ . '/config/db.php';

try {
    $pdo = db_connect();
    $pdo->exec('DELETE FROM products');
    $pdo->exec('DELETE FROM categories');
    $pdo->exec('ALTER TABLE products AUTO_INCREMENT = 1');
    $pdo->exec('ALTER TABLE categories AUTO_INCREMENT = 1');
    echo 'Database cleared successfully. Products and categories have been removed.' . PHP_EOL;
    echo 'Refresh any page to regenerate the new laptop products with updated images.' . PHP_EOL;
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
?>