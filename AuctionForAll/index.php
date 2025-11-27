<?php
session_start();
require 'db_connect.php';

// Fetch all approved items
$stmt = $pdo->query("SELECT items.*, users.username FROM items JOIN users ON items.user_id = users.id WHERE items.status = 'approved'");
$items = $stmt->fetchAll();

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
    <title>Auction</title>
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

        <!-- Header and List Item Button -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 21h18M12 12h.01M12 6h.01M12 18h.01M6 12h.01M6 6h.01M6 18h.01M18 12h.01M18 6h.01M18 18h.01" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2 text-center">Current Auctions</h2>
            <p class="text-center text-gray-500 mb-8">Browse items up for bid!</p>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'user'): ?>
                <div class="flex justify-center">
                    <a href="list_item.php" class="inline-flex items-center px-4 py-3 border border-transparent text-base font-medium rounded-lg shadow-md text-white bg-indigo-600 hover:bg-indigo-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        List Item
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Empty State -->
        <?php if (empty($items)): ?>
            <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No auctions available</h3>
                <p class="mt-1 text-gray-500">Check back later or list your own item.</p>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <div class="mt-6">
                        <a href="register.php" class="inline-flex items-center px-4 py-3 border border-transparent text-base font-medium rounded-lg shadow-md text-white bg-indigo-600 hover:bg-indigo-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                            Register to sell items
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Item Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($items as $item): ?>
                    <?php $is_ended = strtotime($item['end_time']) <= time(); ?>
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-shadow transform hover:-translate-y-1 transition-transform duration-200">
                        <!-- Item Image -->
                        <?php if ($item['image']): ?>
                            <img src="Uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                 class="item-image">
                        <?php else: ?>
                            <div class="no-image">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        <?php endif; ?>
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-1"><?php echo htmlspecialchars($item['title']); ?></h3>
                                    <p class="text-sm text-gray-500 mb-2">Seller: <?php echo htmlspecialchars($item['username']); ?></p>
                                </div>
                                <span id="badge-<?php echo $item['id']; ?>" class="px-2 py-1 text-xs font-medium rounded-full <?php echo $is_ended ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'; ?>">
                                    <?php echo $is_ended ? 'Ended' : 'Active'; ?>
                                </span>
                            </div>
                            <p class="text-gray-600 mb-4 line-clamp-2"><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="flex justify-between items-center mb-4">
                                <div>
                                    <p class="text-xs text-gray-500">Starting Bid</p>
                                    <p class="text-lg font-bold text-indigo-600">₹<?php echo number_format($item['starting_bid'], 2); ?></p>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-between items-center">
                                <a href="item.php?id=<?php echo $item['id']; ?>" 
                                   class="inline-flex items-center text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                    View Details
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                        <!-- Real-time badge update -->
                        <script>
                            function updateBadge_<?php echo $item['id']; ?>() {
                                const endTime = new Date('<?php echo $item['end_time']; ?>').getTime();
                                const now = new Date().getTime();
                                const distance = endTime - now;

                                const badge = document.getElementById('badge-<?php echo $item['id']; ?>');

                                if (distance <= 0) {
                                    badge.innerText = 'Ended';
                                    badge.classList.remove('bg-green-100', 'text-green-800');
                                    badge.classList.add('bg-red-100', 'text-red-800');
                                } else {
                                    badge.innerText = 'Active';
                                    badge.classList.remove('bg-red-100', 'text-red-800');
                                    badge.classList.add('bg-green-100', 'text-green-800');
                                }
                            }

                            updateBadge_<?php echo $item['id']; ?>();
                            setInterval(updateBadge_<?php echo $item['id']; ?>, 1000);
                        </script>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </body>
</html>