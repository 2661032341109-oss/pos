<?php
require __DIR__ . '/../vendor/autoload.php';

// Setup Database and Tables
App\Database::setupTables();

// --- Seeding Data (for demonstration purposes) ---
function seedData() {
    $pdo = App\Database::getInstance();
    $stmt = $pdo->query("SELECT id FROM products LIMIT 1");
    if ($stmt->fetch()) {
        return; // Data already seeded
    }

    // 1. Create Users (Vendors)
    $pdo->exec("INSERT INTO users (username, email, password, role) VALUES ('cyber_dreams', 'vendor1@aetherium.io', 'pass123', 'vendor');");
    $vendor1Id = $pdo->lastInsertId();
    $pdo->exec("INSERT INTO users (username, email, password, role) VALUES ('future_tech', 'vendor2@aetherium.io', 'pass123', 'vendor');");
    $vendor2Id = $pdo->lastInsertId();

    // 2. Create Stores
    $pdo->exec("INSERT INTO stores (user_id, name, description) VALUES ($vendor1Id, 'Cyber Dreams Emporium', 'Curators of neo-cybernetic hardware and apparel.');");
    $store1Id = $pdo->lastInsertId();
    $pdo->exec("INSERT INTO stores (user_id, name, description) VALUES ($vendor2Id, 'FutureTech Innovations', 'Pioneering the next generation of personal technology.');");
    $store2Id = $pdo->lastInsertId();

    // 3. Create Products
    $products = [
        [$store1Id, 'Chrono-Gauntlet', 'A sleek wrist-mounted device that manipulates local time fields.', 1250.00, 50, 'https://source.unsplash.com/random/600x600/?smart,watch,future'],
        [$store1Id, 'Holographic Echo Pet', 'A customizable AI companion that projects a loyal, holographic pet.', 350.50, 200, 'https://source.unsplash.com/random/600x600/?hologram,pet,glowing'],
        [$store2Id, 'Zero-G Flight Pack', 'Personal anti-gravity pack for urban traversal. License required.', 8500.00, 15, 'https://source.unsplash.com/random/600x600/?jetpack,future,tech'],
        [$store2Id, 'Neural Interface Visor', 'Experience true augmented reality with this direct neural link visor.', 2800.00, 75, 'https://source.unsplash.com/random/600x600/?virtual,reality,visor'],
        [$store1Id, 'Kinetic Energy Absorbers (Boots)', 'Boots that capture and repurpose kinetic energy from movement.', 750.00, 120, 'https://source.unsplash.com/random/600x600/?futuristic,shoes'],
        [$store2Id, 'Plasma Cutter Multi-tool', 'A compact tool for all your high-energy cutting needs.', 550.00, 80, 'https://source.unsplash.com/random/600x600/?laser,tool']
    ];

    $stmt = $pdo->prepare("INSERT INTO products (store_id, name, description, price, stock, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($products as $product) {
        $stmt->execute($product);
    }
}

seedData();

// Fetch products to display
$pdo = App\Database::getInstance();
$stmt = $pdo->query("SELECT p.*, s.name as store_name FROM products p JOIN stores s ON p.store_id = s.id ORDER BY p.created_at DESC");
$products = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AETHERIUM - The Future of Commerce</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Manrope', sans-serif;
            background-color: #0D0C1D; /* Deep space blue */
            color: #E0E0E0;
        }
        .glass-card {
            background: rgba(23, 22, 49, 0.4); /* Semi-transparent darker blue */
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(132, 117, 255, 0.15);
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            background: rgba(23, 22, 49, 0.6);
            border: 1px solid rgba(132, 117, 255, 0.3);
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 40px rgba(0, 0, 0, 0.5);
        }
        .cyber-glow {
            text-shadow: 0 0 8px rgba(132, 117, 255, 0.8), 0 0 20px rgba(132, 117, 255, 0.5);
        }
        .hero-bg {
            background-image: linear-gradient(rgba(13, 12, 29, 0.8), rgba(13, 12, 29, 1)), url('https://source.unsplash.com/random/1600x900/?cyberpunk,city,night');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="min-h-screen">

    <div id="root">
        <!-- Header -->
        <header class="fixed top-0 left-0 right-0 z-50">
            <nav class="container mx-auto px-6 py-4 flex justify-between items-center glass-card rounded-b-2xl mt-2">
                <a href="#" class="text-2xl font-bold tracking-wider cyber-glow">AETHERIUM</a>
                <div class="hidden md:flex items-center space-x-8 text-lg">
                    <a href="#" class="hover:text-violet-300 transition-colors">Explore</a>
                    <a href="#" class="hover:text-violet-300 transition-colors">Top Vendors</a>
                    <a href="#" class="hover:text-violet-300 transition-colors">About</a>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="px-6 py-2 bg-violet-600 hover:bg-violet-500 rounded-full font-semibold transition-all">Sign In</button>
                    <button class="md:hidden text-2xl">&#9776;</button>
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <section class="hero-bg min-h-screen flex items-center justify-center pt-24">
            <div class="text-center container mx-auto px-6">
                <h1 class="text-5xl md:text-7xl font-bold leading-tight mb-4 cyber-glow">The Future of Commerce, Today.</h1>
                <p class="text-xl md:text-2xl text-gray-300 mb-8 max-w-3xl mx-auto">Discover unique items from independent creators in a decentralized, futuristic marketplace.</p>
                <div class="relative max-w-xl mx-auto">
                     <input type="search" placeholder="Search for chrono-gauntlets, hoverboards, AI pets..." class="w-full text-lg p-5 rounded-full bg-gray-900/50 border border-violet-800/50 focus:outline-none focus:ring-2 focus:ring-violet-500 text-white placeholder-gray-500">
                     <button class="absolute right-3 top-1/2 -translate-y-1/2 p-3 bg-violet-600 rounded-full hover:bg-violet-500 transition-all">
                         <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                     </button>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <main class="container mx-auto px-6 py-20">
            <h2 class="text-4xl font-bold text-center mb-12">Featured Products</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($products as $product): ?>
                <div class="glass-card rounded-2xl overflow-hidden group">
                    <div class="h-64 bg-cover bg-center" style="background-image: url('<?= htmlspecialchars($product['image_url']) ?>')"></div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2"><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="text-sm text-violet-300 mb-3">from <?= htmlspecialchars($product['store_name']) ?></p>
                        <p class="text-gray-400 mb-4 h-12 overflow-hidden"><?= htmlspecialchars($product['description']) ?></p>
                        <div class="flex justify-between items-center">
                            <span class="text-3xl font-bold text-violet-400 cyber-glow">$<?= number_format($product['price'], 2) ?></span>
                            <button class="px-6 py-3 bg-gray-800/70 hover:bg-violet-600 border border-violet-800/50 rounded-full font-semibold transition-all">Add to Cart</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>

        <!-- Footer -->
        <footer class="py-12 border-t border-violet-900/30 mt-20">
            <div class="container mx-auto px-6 text-center text-gray-500">
                <p>&copy; <?= date('Y') ?> AETHERIUM. All rights reserved. The future is now.</p>
            </div>
        </footer>

    </div>
</body>
</html>
