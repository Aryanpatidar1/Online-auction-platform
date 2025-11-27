<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

// Fetch items listed by user
$stmt = $pdo->prepare("SELECT items.*, 
    (SELECT MAX(amount) FROM bids WHERE bids.item_id = items.id) AS winning_bid,
    (SELECT users.username FROM bids JOIN users ON bids.user_id = users.id WHERE bids.item_id = items.id ORDER BY bids.amount DESC LIMIT 1) AS winner
    FROM items WHERE items.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$listed_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch items won by user with payment status
$stmt = $pdo->prepare("SELECT items.*, bids.amount AS winning_bid, p.payment_status
    FROM items
    JOIN bids ON items.id = bids.item_id
    LEFT JOIN payments p ON items.id = p.item_id AND p.winner_id = ?
    JOIN (
        SELECT item_id, MAX(amount) AS max_amount
        FROM bids
        GROUP BY item_id
    ) max_bids ON bids.item_id = max_bids.item_id AND bids.amount = max_bids.max_amount
    WHERE bids.user_id = ? AND items.end_time <= NOW()");
$stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
$won_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle messages
$success = isset($_SESSION['success']) ? $_SESSION['success'] : null;
$error = isset($_SESSION['error']) ? $_SESSION['error'] : null;
unset($_SESSION['success'], $_SESSION['error']);

// Prevent caching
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
    <title>My Dashboard - Auction</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .item-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .no-image {
            height: 200px;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Navigation -->
        <?php include 'navbar.php'; ?>

        <!-- Messages -->
        <?php if ($success): ?>
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-8 rounded-lg">
                <p class="text-green-700"><?php echo htmlspecialchars($success); ?></p>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-8 rounded-lg">
                <p class="text-red-700"><?php echo htmlspecialchars($error); ?></p>
            </div>
        <?php endif; ?>

        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 21h18M12 12h.01M12 6h.01M12 18h.01M6 12h.01M6 6h.01M6 18h.01M18 12h.01M18 6h.01M18 18h.01" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2 text-center">Your Dashboard</h1>
            <p class="text-center text-gray-500 mb-8">Manage your bids and items!</p>
        </div>

        <!-- My Listed Items -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">My Listed Items</h2>
            <?php if (empty($listed_items)): ?>
                <div class="bg-white rounded-2xl shadow-xl p-6 text-center">
                    <p class="text-gray-500">You haven't listed any items yet.</p>
                    <a href="list_item.php" class="mt-4 inline-flex items-center px-4 py-3 bg-indigo-600 text-white rounded-lg shadow-md hover:bg-indigo-700 hover:scale-105 transition duration-200">List an Item</a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($listed_items as $item): ?>
                        <?php $is_ended = strtotime($item['end_time']) <= time(); ?>
                        <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-shadow transform hover:-translate-y-1 transition-transform duration-200">
                            <?php if ($item['image']): ?>
                                <img src="Uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="item-image">
                            <?php else: ?>
                                <div class="no-image">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            <?php endif; ?>
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2"><?php echo htmlspecialchars($item['title']); ?></h3>
                                <p class="text-sm text-gray-600 mb-2">Status: 
                                    <span class="font-medium <?php echo $is_ended ? 'text-red-600' : 'text-green-600'; ?>">
                                        <?php echo $is_ended ? 'Ended' : 'Active'; ?>
                                    </span>
                                </p>
                                <?php if ($is_ended): ?>
                                    <?php if ($item['winning_bid']): ?>
                                        <p class="text-sm text-gray-600">Winner: <span class="font-medium"><?php echo htmlspecialchars($item['winner'] ?: 'N/A'); ?></span></p>
                                        <p class="text-sm text-gray-600">Winning Bid: <span class="font-medium text-indigo-600">₹<?php echo number_format($item['winning_bid'], 2); ?></span></p>
                                        <p class="text-sm text-gray-500 mt-2">Please contact the winner to arrange delivery.</p>
                                    <?php else: ?>
                                        <p class="text-sm text-gray-500">No bids received.</p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-sm text-gray-500">Ends: <?php echo htmlspecialchars($item['end_time']); ?></p>
                                <?php endif; ?>
                                <div class="mt-4 flex space-x-2">
                                    <a href="edit_item.php?id=<?php echo $item['id']; ?>" 
                                       class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg shadow-md hover:bg-indigo-700 hover:scale-105 transition duration-200 text-sm font-medium">
                                        Edit
                                    </a>
                                    <form action="delete_item.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                        <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" 
                                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg shadow-md hover:bg-red-700 hover:scale-105 transition duration-200 text-sm font-medium">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Items I Won -->
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Items I Won</h2>
            <?php if (empty($won_items)): ?>
                <div class="bg-white rounded-2xl shadow-xl p-6 text-center">
                    <p class="text-gray-500">You haven't won any items yet.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($won_items as $item): ?>
                        <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-shadow transform hover:-translate-y-1 transition-transform duration-200">
                            <?php if ($item['image']): ?>
                                <img src="Uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="item-image">
                            <?php else: ?>
                                <div class="no-image">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            <?php endif; ?>
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2"><?php echo htmlspecialchars($item['title']); ?></h3>
                                <p class="text-sm text-gray-600 mb-2">Your Winning Bid: <span class="font-medium text-indigo-600">₹<?php echo number_format($item['winning_bid'], 2); ?></span></p>
                                <p class="text-sm text-gray-500 mb-2">Please contact the seller to arrange payment and delivery.</p>
                                <div class="flex flex-col space-y-2">
                                    <a href="item.php?id=<?php echo $item['id']; ?>" 
                                       class="inline-flex items-center text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                        View Item
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                    <?php if ($item['payment_status'] === 'completed'): ?>
                                        <p class="text-sm text-green-600">Payment Completed</p>
                                    <?php else: ?>
                                        <a href="payment.php?item_id=<?php echo $item['id']; ?>" 
                                           class="x-pay-now inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg shadow-md hover:bg-green-700 hover:scale-105 transition duration-200 text-sm font-medium">
                                            Pay Now
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>