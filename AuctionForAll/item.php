<?php
session_start();
require 'db_connect.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT items.*, users.username FROM items JOIN users ON items.user_id = users.id WHERE items.id = ? AND items.status = 'approved'");
$stmt->execute([$_GET['id']]);
$item = $stmt->fetch();

if (!$item) {
    header("Location: index.php");
    exit;
}

// Fetch bids (highest first)
$stmt = $pdo->prepare("SELECT bids.*, users.username FROM bids JOIN users ON bids.user_id = users.id WHERE bids.item_id = ? ORDER BY bids.amount DESC, bids.bid_time DESC");
$stmt->execute([$item['id']]);
$bids = $stmt->fetchAll();

// Get current highest bid
$current_price = $item['starting_bid'];
if (!empty($bids)) {
    $current_price = $bids[0]['amount'];
}

// Check if auction has ended
$is_ended = strtotime($item['end_time']) <= time();

// Check if user is winner and payment status
$is_winner = false;
$payment_pending = false;
if ($is_ended && !empty($bids) && isset($_SESSION['user_id'])) {
    $is_winner = $bids[0]['user_id'] == $_SESSION['user_id'];
    if ($is_winner) {
        // Check for existing payment
        $stmt = $pdo->prepare("SELECT * FROM payments WHERE item_id = ? AND winner_id = ?");
        $stmt->execute([$item['id'], $_SESSION['user_id']]);
        $payment = $stmt->fetch();
        
        if ($payment) {
            $payment_pending = $payment['payment_status'] === 'pending';
        } else {
            // Insert pending payment only if none exists
            $stmt = $pdo->prepare("INSERT INTO payments (item_id, winner_id, seller_id, amount, payment_status) VALUES (?, ?, ?, ?, 'pending')");
            $stmt->execute([$item['id'], $_SESSION['user_id'], $item['user_id'], $current_price]);
            $payment_pending = true;
        }
    }
}

// Clear bid error if present
$bid_error = isset($_SESSION['bid_error']) ? $_SESSION['bid_error'] : null;
unset($_SESSION['bid_error']);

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
    <title><?php echo htmlspecialchars($item['title']); ?> - Auction</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
    <?php include 'navbar.php'; ?>
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-4"><?php echo htmlspecialchars($item['title']); ?></h1>
            <?php if ($item['image']): ?>
                <img src="Uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="h-80 object-cover w-full rounded-lg mb-6">
            <?php else: ?>
                <div class="h-80 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center rounded-lg mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            <?php endif; ?>
            <p class="text-gray-600 mb-6"><?php echo htmlspecialchars($item['description']); ?></p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Pricing</h3>
                    <div class="space-y-2">
                        <p class="flex justify-between">
                            <span class="text-gray-600">Starting Bid:</span>
                            <span class="font-medium">₹<?php echo number_format($item['starting_bid'], 2); ?></span>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-gray-600">Current Bid:</span>
                            <span class="text-lg font-bold text-indigo-600">₹<?php echo number_format($current_price, 2); ?></span>
                        </p>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Details</h3>
                    <div class="space-y-2">
                        <p class="flex justify-between">
                            <span class="text-gray-600">Seller:</span>
                            <span><?php echo htmlspecialchars($item['username']); ?></span>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-gray-600">Time Left:</span>
                            <span id="countdown" class="font-medium <?php echo $is_ended ? 'text-red-500' : ''; ?>"></span>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span id="status" class="font-medium <?php echo $is_ended ? 'text-red-500' : 'text-green-500'; ?>">
                                <?php echo $is_ended ? 'Ended' : 'Active'; ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'user'): ?>
                <?php if ($is_ended): ?>
                    <?php if ($is_winner): ?>
                        <div class="mt-6 bg-green-50 border-l-4 border-green-500 p-4">
                            <p class="text-green-700 font-medium">Congratulations! You won this auction!</p>
                            <?php if ($payment_pending): ?>
                                <a href="payment.php?item_id=<?php echo $item['id']; ?>" 
                                   class="mt-4 inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg shadow-md hover:bg-green-700 hover:scale-105 transition duration-200 text-sm font-medium">
                                    Pay Now
                                </a>
                            <?php else: ?>
                                <p class="text-green-600">Payment completed. Contact seller for delivery.</p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 mt-6 font-medium">This auction has ended.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <form method="POST" action="place_bid.php" class="mt-6">
                        <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                        <div class="flex flex-col space-y-4">
                            <label for="amount" class="text-lg font-medium text-gray-700">Place Your Bid</label>
                            <?php if ($bid_error): ?>
                                <p class="text-red-500"><?php echo htmlspecialchars($bid_error); ?></p>
                            <?php endif; ?>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500">₹</span>
                                <input type="number" name="amount" id="bid-input" step="0.01" min="<?php echo $current_price + 0.01; ?>" 
                                       class="flex-1 block w-full rounded-none border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                                       placeholder="<?php echo number_format($current_price + 0.01, 2); ?>" required>
                                <button type="submit" id="bid-button" 
                                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-r-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Submit Bid
                                </button>
                            </div>
                            <p class="text-sm text-gray-500">Minimum bid: ₹<?php echo number_format($current_price + 0.01, 2); ?></p>
                        </div>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <p class="text-gray-500 mt-6 font-medium">Please <a href="login.php" class="text-indigo-600 hover:text-indigo-800">log in</a> to place a bid.</p>
            <?php endif; ?>
        </div>
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Bid History</h2>
            <?php if (empty($bids)): ?>
                <p class="text-gray-500 italic">No bids yet. <?php echo $is_ended ? 'This auction has ended.' : 'Be the first to bid!'; ?></p>
            <?php else: ?>
                <div class="divide-y divide-gray-200">
                    <?php foreach ($bids as $bid): ?>
                        <div class="py-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-lg font-semibold text-indigo-600">₹<?php echo number_format($bid['amount'], 2); ?></p>
                                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($bid['username']); ?></p>
                                </div>
                                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($bid['bid_time']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function updateAuctionState() {
            const endTimeStr = '<?php echo $item['end_time']; ?>';
            const endTime = new Date(endTimeStr).getTime();
            const now = new Date().getTime();
            const distance = endTime - now;

            const countdownElement = document.getElementById('countdown');
            const statusElement = document.getElementById('status');
            const bidInput = document.getElementById('bid-input');
            const bidButton = document.getElementById('bid-button');

            if (isNaN(endTime)) {
                console.error('Invalid end_time:', endTimeStr);
                countdownElement.innerText = 'Error';
                return;
            }

            if (distance <= 0) {
                countdownElement.innerText = 'Auction Ended';
                countdownElement.classList.add('text-red-500');
                statusElement.innerText = 'Ended';
                statusElement.classList.remove('text-green-500');
                statusElement.classList.add('text-red-500');
                if (bidInput) {
                    bidInput.disabled = true;
                    bidInput.classList.add('bg-gray-200', 'cursor-not-allowed');
                }
                if (bidButton) {
                    bidButton.disabled = true;
                    bidButton.classList.add('bg-gray-400', 'cursor-not-allowed');
                    bidButton.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
                }
                // Reload page to show winner message
                if (!sessionStorage.getItem('auctionEnded_<?php echo $item['id']; ?>')) {
                    sessionStorage.setItem('auctionEnded_<?php echo $item['id']; ?>', 'true');
                    window.location.reload();
                }
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            countdownElement.innerText = `${days}d ${hours}h ${minutes}m ${seconds}s`;
        }

        updateAuctionState();
        setInterval(updateAuctionState, 1000);
    </script>
</body>
</html>