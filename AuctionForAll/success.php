<?php
session_start();
require 'db_connect.php';

if (!isset($_GET['item_id']) || !isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$item_id = $_GET['item_id'];
$user_id = $_SESSION['user_id'];

// Verify winner and update payment
$stmt = $pdo->prepare("SELECT b.*, i.user_id AS seller_id, i.current_price 
                       FROM bids b 
                       JOIN items i ON b.item_id = i.id 
                       WHERE b.item_id = ? 
                       ORDER BY b.amount DESC LIMIT 1");
$stmt->execute([$item_id]);
$highest_bid = $stmt->fetch();

if ($highest_bid && $highest_bid['user_id'] == $user_id) {
    $stmt = $pdo->prepare("UPDATE payments SET payment_status = 'completed' 
                           WHERE item_id = ? AND winner_id = ?");
    $stmt->execute([$item_id, $user_id]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success - Auction</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 min-h-screen flex items-center">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto bg-white rounded-2xl shadow-xl p-8">
            <div class="flex justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-4 text-center">Payment Successful</h2>
            <p class="text-center text-gray-600 mb-6">Thank you for your payment! Contact the seller for delivery.</p>
            <a href="user_dashboard.php" 
               class="block text-center bg-indigo-600 text-white px-4 py-3 rounded-lg shadow-md hover:bg-indigo-700 hover:scale-105 transition duration-200">
                Back to Dashboard
            </a>
        </div>
    </div>
</body>
</html>