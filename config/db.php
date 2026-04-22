<?php

function db_connect()
{
    $host = '127.0.0.1';
    $db   = 'ecommerce_db';
    $user = 'root';
    $pass = '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        initializeDatabase($pdo);
        return $pdo;
    } catch (PDOException $e) {
        if (stripos($e->getMessage(), 'Unknown database') !== false) {
            $pdo = new PDO("mysql:host=$host;charset=$charset", $user, $pass, $options);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo = new PDO($dsn, $user, $pass, $options);
            initializeDatabase($pdo);
            return $pdo;
        }

        exit('Database connection failed: ' . $e->getMessage());
    }
}

function initializeDatabase(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(150) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `role` ENUM('client','admin') NOT NULL DEFAULT 'client',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `categories` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `slug` VARCHAR(120) NOT NULL UNIQUE,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `products` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `category_id` INT UNSIGNED NOT NULL,
        `name` VARCHAR(150) NOT NULL,
        `slug` VARCHAR(180) NOT NULL UNIQUE,
        `description` TEXT,
        `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        `stock` INT UNSIGNED NOT NULL DEFAULT 0,
        `image` VARCHAR(255) DEFAULT 'assets/images/no-image.png',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `orders` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT UNSIGNED NOT NULL,
        `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        `shipping_address` TEXT,
        `status` ENUM('pending','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `order_items` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `order_id` INT UNSIGNED NOT NULL,
        `product_id` INT UNSIGNED NOT NULL,
        `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
        `unit_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB;");

    $adminExists = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    if ($adminExists === '0' || $adminExists === 0) {
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)');
        $stmt->execute([
            ':name' => 'Administrator',
            ':email' => 'admin@example.com',
            ':password' => $password,
            ':role' => 'admin',
        ]);
    }

    $categoryCount = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    if ($categoryCount === '0' || $categoryCount === 0) {
        $categories = [
            ['name' => 'Pokemon Cards', 'slug' => 'pokemon-cards'],
            ['name' => 'Rare Pokemon Cards', 'slug' => 'rare-pokemon-cards'],
            ['name' => 'Vintage Pokemon Cards', 'slug' => 'vintage-pokemon-cards'],
            ['name' => 'Pokemon Booster Packs', 'slug' => 'pokemon-booster-packs'],
            ['name' => 'Pokemon Card Sets', 'slug' => 'pokemon-card-sets'],
            ['name' => 'Pokemon Card Accessories', 'slug' => 'pokemon-card-accessories'],
        ];

        $stmt = $pdo->prepare('INSERT INTO categories (name, slug) VALUES (:name, :slug)');
        foreach ($categories as $category) {
            $stmt->execute($category);
        }
    }

    $productCount = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    if ($productCount === '0' || $productCount === 0) {
        $categories = $pdo->query('SELECT id, name FROM categories')->fetchAll(PDO::FETCH_ASSOC);

        // Combined images: laptops and pokemon cards
        $pokemonImages = [
            // Laptop images
            'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08227618.png',
            'https://pisces.bbystatic.com/image2/BestBuy_US/images/products/6510/6510531ld.jpg',
            'https://laptopmedia.com/wp-content/uploads/2025/01/2-65-e1737565103110.jpg',
            'https://electronikz.com/images/hp-2024-latest-15-6-touch-laptop-review_thumbnail.jpg',
            'https://laptopmedia.com/wp-content/uploads/2023/01/3-4-e1672813305688.jpg',
            'https://laptopmedia.com/wp-content/uploads/2023/01/1-4-e1672813274408.jpg',
            'https://laptopmedia.com/wp-content/uploads/2019/11/hp-na-gaming-laptop-original-imaftpesbvfxgw9t.jpeg',
            // Pokemon card images
            'https://wallpapers.com/images/hd/pokemon-card-pictures-effwysdgilnr4rt7.jpg',
            'https://wallpapers.com/images/hd/pokemon-card-background-2048-x-2048-o1biwtpymgo6vzv0.jpg',
            'https://assets-prd.ignimgs.com/2024/02/27/pokemon-cards-comparison-1709069990559.jpg'
        ];

        // Pokemon card data by category
        $categoryData = [
            1 => [ // Pokemon Cards
                'types' => ['Charizard', 'Pikachu', 'Blastoise', 'Venusaur', 'Dragonite', 'Mewtwo', 'Gyarados', 'Snorlax', 'Eevee', 'Lucario'],
                'rarities' => ['Common', 'Uncommon', 'Rare', 'Holographic'],
                'sets' => ['Base Set', 'Jungle', 'Fossil', 'Team Rocket', 'Gym Heroes'],
                'price_range' => [5, 50]
            ],
            2 => [ // Rare Pokemon Cards
                'types' => ['1st Edition Charizard', 'Pikachu Illustrator', 'Mewtwo EX', 'Rayquaza EX', 'Shiny Charizard', 'Full Art Pikachu'],
                'rarities' => ['Rare Holographic', 'Secret Rare', 'Ultra Rare', '1st Edition'],
                'sets' => ['Black Star Promo', 'No. 1 Trainer', 'Super Secret Battle', 'Celebrations'],
                'price_range' => [100, 1000]
            ],
            3 => [ // Vintage Pokemon Cards
                'types' => ['1st Edition Charizard', 'Pikachu', 'Mewtwo', 'Zapdos', 'Moltres', 'Articuno', 'Dragonite'],
                'rarities' => ['1st Edition', 'Shadowless', 'Unlimited'],
                'sets' => ['Base Set', 'Jungle', 'Fossil', 'Team Rocket'],
                'price_range' => [200, 2000]
            ],
            4 => [ // Pokemon Booster Packs
                'types' => ['Scarlet & Violet', 'Sword & Shield', 'Sun & Moon', 'XY', 'Black & White'],
                'rarities' => ['Booster Pack'],
                'sets' => ['Base Set', 'Jungle', 'Fossil', 'Team Rocket', 'Gym Heroes'],
                'price_range' => [4, 8]
            ],
            5 => [ // Pokemon Card Sets
                'types' => ['Complete Base Set', 'Complete Jungle Set', 'Complete Fossil Set', 'Complete Team Rocket Set'],
                'rarities' => ['Complete Set'],
                'sets' => ['Base Set', 'Jungle', 'Fossil', 'Team Rocket'],
                'price_range' => [100, 500]
            ],
            6 => [ // Pokemon Card Accessories
                'types' => ['Card Sleeves', 'Card Binder', 'Deck Box', 'Card Storage Box', 'Playmat', 'Card Protector'],
                'rarities' => ['Accessory'],
                'sets' => ['Standard', 'Premium', 'Collector'],
                'price_range' => [10, 50]
            ]
        ];

        $stmt = $pdo->prepare('INSERT INTO products (category_id, name, slug, description, price, stock, image) VALUES (:category_id, :name, :slug, :description, :price, :stock, :image)');

        // Create 20 products per category (120 total)
        foreach ($categories as $category) {
            $catId = $category['id'];
            $catData = $categoryData[$catId] ?? $categoryData[1]; // fallback to basic cards

            for ($i = 1; $i <= 20; $i++) {
                $type = $catData['types'][array_rand($catData['types'])];
                $rarity = $catData['rarities'][array_rand($catData['rarities'])];
                $set = $catData['sets'][array_rand($catData['sets'])];

                if ($catId <= 3) { // Individual cards
                    $name = $rarity . ' ' . $type . ' - ' . $set;
                    $description = "Authentic {$rarity} {$type} Pokemon card from the {$set} collection. Perfect for collectors and players.";
                } elseif ($catId == 4) { // Booster packs
                    $name = $type . ' Booster Pack - ' . $set;
                    $description = "Official {$type} booster pack containing 10 random cards from the {$set} collection. May contain rare cards!";
                } elseif ($catId == 5) { // Complete sets
                    $name = $type . ' (' . $rarity . ')';
                    $description = "Complete {$type} collection. All cards included for the ultimate Pokemon experience.";
                } else { // Accessories
                    $name = $type . ' - ' . $set;
                    $description = "High-quality {$type} designed for Pokemon card collectors and players. {$set} quality.";
                }

                $slug = strtolower(str_replace([' ', '/', '\\', '&', '-', '(', ')'], '-', $name)) . '-' . $catId . '-' . $i;
                $price = rand($catData['price_range'][0], $catData['price_range'][1]) + (rand(0, 99) / 100);
                $stock = rand(1, 50);
                $image = $pokemonImages[array_rand($pokemonImages)];

                $stmt->execute([
                    ':category_id' => $catId,
                    ':name' => $name,
                    ':slug' => $slug,
                    ':description' => $description,
                    ':price' => $price,
                    ':stock' => $stock,
                    ':image' => $image,
                ]);
            }
        }
    }
}
