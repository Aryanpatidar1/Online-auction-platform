<?php
session_start();
require 'db_connect.php';
ini_set('session.cookie_samesite', 'Lax');
session_regenerate_id(true);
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
    <link rel="stylesheet" href="/css/tailwind.min.css" media="none" onload="this.media='all'">
    <style>
        .action-button {
            position: relative;
            z-index: 10;
        }
        .circle-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .circle-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-indigo-50 to-purple-50 shadow-2xl p-6 fixed top-0 left-0 right-0 z-50 rounded-b-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="welcome.php" class="text-2xl font-extrabold text-indigo-700 hover:text-indigo-900 transition-colors duration-200">Auction</a>
            <div class="flex space-x-6">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-gray-700 font-medium flex items-center">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="admin.php" class="text-indigo-600 hover:text-indigo-800 font-semibold hover:scale-105 transition-all duration-200">Admin Dashboard</a>
                    <?php else: ?>
                        <a href="user_dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-semibold hover:scale-105 transition-all duration-200">My Dashboard</a>
                        <a href="list_item.php" class="text-indigo-600 hover:text-indigo-800 font-semibold hover:scale-105 transition-all duration-200">List Item</a>
                    <?php endif; ?>
                    <a href="logout.php" class="text-indigo-600 hover:text-indigo-800 font-semibold hover:scale-105 transition-all duration-200">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="text-indigo-600 hover:text-indigo-800 font-semibold hover:scale-105 transition-all duration-200">Login</a>
                    <a href="register.php" class="text-indigo-600 hover:text-indigo-800 font-semibold hover:scale-105 transition-all duration-200">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Spacer for Fixed Navbar -->
    <div class="h-20"></div>

    <!-- Hero Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/20 to-pink-500/20"></div>
        <div class="container mx-auto px-4 py-16">
            <div class="flex flex-col items-center text-center">
                <!-- Icon -->
                <div class="mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 21h18M12 12h.01M12 6h.01M12 18h.01M6 12h.01M6 6h.01M6 18h.01M18 12h.01M18 6h.01M18 18h.01" />
                    </svg>
                </div>
                <!-- Header -->
                <h1 class="text-5xl font-extrabold text-gray-900 mb-4">
                    Welcome to Your Auction Adventure!
                </h1>
                <!-- Tagline -->
                <p class="text-xl text-gray-600 mb-8 max-w-2xl">
                    Discover, Bid, Win—Join the Ultimate Auction Experience!
                </p>
                <!-- Bid Icon with Link -->
                <a href="<?php echo isset($_SESSION['user_id']) ? 'index.php' : 'login.php'; ?>" 
                   class="flex items-center space-x-2 text-yellow-500 mb-10 hover:text-yellow-600 transition-colors duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10m0 0v10m0-10L7 17" />
                    </svg>
                    <span class="text-lg font-medium">Start Bidding Today</span>
                </a>
                <!-- Go to Auctions Button -->
                <div>
                    <a href="<?php echo isset($_SESSION['user_id']) ? 'index.php' : 'login.php'; ?>" 
                       class="action-button inline-flex items-center justify-center px-8 py-4 bg-indigo-600 text-white rounded-lg shadow-md hover:bg-indigo-700 transition-colors duration-200 text-lg font-medium">
                        Go to Auctions
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Why Choose Our Auction?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1: Easy Bidding -->
            <div class="circle-card flex flex-col items-center bg-white rounded-full shadow-lg p-8 h-64 w-64 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Easy Bidding</h3>
                <p class="text-gray-600 text-center text-sm">Place bids effortlessly and track your auctions in real-time.</p>
            </div>
            <!-- Feature 2: Secure Transactions -->
            <div class="circle-card flex flex-col items-center bg-white rounded-full shadow-lg p-8 h-64 w-64 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.1-.9-2-2-2H8V6h2c2.2 0 4 1.8 4 4v3h2v2h-2v3c0 2.2-1.8 4-4 4H8v-3h2c1.1 0 2-.9 2-2v-3H8v-2h4z" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Secure Transactions</h3>
                <p class="text-gray-600 text-center text-sm">Pay with confidence using Debit Card or UPI methods.</p>
            </div>
            <!-- Feature 3: Diverse Items -->
            <div class="circle-card flex flex-col items-center bg-white rounded-full shadow-lg p-8 h-64 w-64 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 21h18M12 12h.01M12 6h.01M12 18h.01M6 12h.01M6 6h.01M6 18h.01M18 12h.01M18 6h.01M18 18h.01" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Diverse Items</h3>
                <p class="text-gray-600 text-center text-sm">Explore a wide range of unique items up for auction.</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-indigo-900 text-white">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Logo and Branding -->
                <div class="flex flex-col items-center md:items-start">
                    <a href="index.php" class="text-2xl font-bold text-white hover:text-indigo-200 mb-4">Auction</a>
                    <p class="text-sm text-indigo-200 text-center md:text-left">Your ultimate destination for bidding and winning unique treasures!</p>
                </div>
                <!-- Navigation Links -->
                <div class="flex flex-col items-center">
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <div class="flex flex-col space-y-2">
                        <a href="index.php" class="text-indigo-200 hover:text-white">Home</a>
                        <a href="welcome.php" class="text-indigo-200 hover:text-white">Welcome</a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <a href="admin.php" class="text-indigo-200 hover:text-white">Admin Dashboard</a>
                            <?php else: ?>
                                <a href="user_dashboard.php" class="text-indigo-200 hover:text-white">My Dashboard</a>
                                <a href="list_item.php" class="text-indigo-200 hover:text-white">List Item</a>
                                <a href="wallet.php" class="text-indigo-200 hover:text-white">Wallet</a>
                            <?php endif; ?>
                            <a href="logout.php" class="text-indigo-200 hover:text-white">Logout</a>
                        <?php else: ?>
                            <a href="login.php" class="text-indigo-200 hover:text-white">Login</a>
                            <a href="register.php" class="text-indigo-200 hover:text-white">Register</a>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Contact and Social -->
                <div class="flex flex-col items-center md:items-end">
                    <h3 class="text-lg font-semibold mb-4">Get in Touch</h3>
                    <p class="text-indigo-200 text-sm mb-2">Email: support@auction.com</p>
                    <p class="text-indigo-200 text-sm mb-4">Phone: +1-800-AUCTION</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-indigo-200 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h16v16H4V4zm4 8a4 4 0 108 0 4 4 0 00-8 0z" />
                            </svg>
                        </a>
                        <a href="#" class="text-indigo-200 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2zm7 14v-3h4v-2h-4V9h4V7h-4a4 4 0 00-4 4v6h4z" />
                            </svg>
                        </a>
                        <a href="#" class="text-indigo-200 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3zm16 16V5H5v14h14zm-7-7a4 4 0 100-8 4 4 0 000 8zm0 2c-2.67 0-8 1.34-8 4v1h16v-1c0-2.66-5.33-4-8-4z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-8 text-center text-indigo-200 text-sm">
                © 2025 Auction. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>