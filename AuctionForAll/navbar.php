<?php
session_start();
?>
<nav class="bg-white rounded-2xl shadow-xl p-6 mb-8">
    <div class="flex justify-between items-center">
        <a href="index.php" class="text-xl font-bold text-indigo-600 hover:text-indigo-800">Auction</a>
        <div class="flex space-x-4">
            <a href="welcome.php" class="text-indigo-600 hover:text-indigo-800 font-medium">|</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="text-gray-700">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="admin.php" class="text-indigo-600 hover:text-indigo-800 font-medium">Admin Dashboard</a>
                <?php else: ?>
                    <a href="user_dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-medium">My Dashboard</a>
                    <a href="list_item.php" class="text-indigo-600 hover:text-indigo-800 font-medium">List Item</a>
                    <a href="wallet.php" class="text-indigo-600 hover:text-indigo-800 font-medium">Wallet</a>
                <?php endif; ?>
                <a href="logout.php" class="text-indigo-600 hover:text-indigo-800 font-medium">Logout</a>
            <?php else: ?>
                <a href="login.php" class="text-indigo-600 hover:text-indigo-800 font-medium">Login</a>
                <a href="register.php" class="text-indigo-600 hover:text-indigo-800 font-medium">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>