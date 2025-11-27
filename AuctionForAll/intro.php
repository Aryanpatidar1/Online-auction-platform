<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Welcome to Auction</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .hero-bg {
            background: linear-gradient(to right, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.3)), url('https://source.unsplash.com/random/1600x900/?auction');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-md rounded-b-lg p-4">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-indigo-600">Auction</h1>
            <div class="flex space-x-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-gray-700">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="admin.php" class="text-indigo-600 hover:text-indigo-800">Admin Dashboard</a>
                    <?php else: ?>
                        <a href="user_dashboard.php" class="text-indigo-600 hover:text-indigo-800">My Dashboard</a>
                        <a href="list_item.php" class="text-indigo-600 hover:text-indigo-800">List Item</a>
                    <?php endif; ?>
                    <a href="logout.php" class="text-indigo-600 hover:text-indigo-800">Logout</a>
                <?php else: ?>
                    <a href="auctions.php" class="text-indigo-600 hover:text-indigo-800">Browse Auctions</a>
                    <a href="login.php" class="text-indigo-600 hover:text-indigo-800">Login</a>
                    <a href="register.php" class="text-indigo-600 hover:text-indigo-800">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-bg text-white py-24">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Discover Exciting Auctions</h2>
            <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto">
                Join our vibrant marketplace to bid on unique items or sell your treasures. Fast, secure, and easy to use.
            </p>
            <div class="flex justify-center space-x-4">
                <a href="index.php" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Browse Auctions
                </a>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-indigo-600 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Get Started
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="container mx-auto px-4 py-16">
        <h3 class="text-3xl font-bold text-gray-800 text-center mb-12">Why Choose Us?</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-indigo-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 3v18M3 3l18 18M21 3v18" />
                </svg>
                <h4 class="text-xl font-semibold text-gray-800 mb-2">Wide Variety</h4>
                <p class="text-gray-600">Explore a diverse range of items, from collectibles to everyday essentials.</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-indigo-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.1.9-2 2-2h4a2 2 0 012 2v4a2 2 0 01-2 2h-4a2 2 0 01-2-2v-4zm-8 0c0-1.1.9-2 2-2h4a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4z" />
                </svg>
                <h4 class="text-xl font-semibold text-gray-800 mb-2">Secure Bidding</h4>
                <p class="text-gray-600">Bid with confidence using our secure and transparent platform.</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-indigo-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h4 class="text-xl font-semibold text-gray-800 mb-2">Real-Time Updates</h4>
                <p class="text-gray-600">Stay informed with live auction updates and instant notifications.</p>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="bg-indigo-600 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h3 class="text-3xl font-bold mb-4">Ready to Start Bidding?</h3>
            <p class="text-lg mb-8 max-w-xl mx-auto">
                Sign up today to join thousands of users finding great deals and selling their items.
            </p>
            <a href="register.php" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-indigo-600 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Join Now
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white shadow-md py-6">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-600">&copy; <?php echo date('Y'); ?> Auction. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>