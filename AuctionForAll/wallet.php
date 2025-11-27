<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $method = $_POST['method'] ?? '';
    if ($method == 'bank') {
        $account_number = trim($_POST['account_number'] ?? '');
        $ifsc_code = trim($_POST['ifsc_code'] ?? '');
        if (empty($account_number) || empty($ifsc_code)) {
            $errors[] = "All bank details are required.";
        }
    } elseif ($method == 'digital') {
        $paypal_email = trim($_POST['paypal_email'] ?? '');
        if (empty($paypal_email) || !filter_var($paypal_email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Valid PayPal email is required.";
        }
    } else {
        $errors[] = "Invalid withdrawal method.";
    }

    if (empty($errors)) {
        // Placeholder: Save withdrawal request
        $success = "Withdrawal request submitted! Processing...";
        header("Refresh: 2; url=wallet.php");
    }
}

// Fetch earnings
$stmt = $pdo->prepare("SELECT p.amount, i.title 
                       FROM payments p 
                       JOIN items i ON p.item_id = i.id 
                       WHERE p.seller_id = ? AND p.payment_status = 'completed'");
$stmt->execute([$user_id]);
$earnings = $stmt->fetchAll();
$total_earnings = array_sum(array_column($earnings, 'amount'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet - Auction</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 min-h-screen">
<div class="container mx-auto px-4 py-8">
<?php include 'navbar.php'; ?>
</div>
    <div class="container mx-auto px-4 py-10">
        <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-xl p-8">
            <div class="flex justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-4 text-center">Your Wallet</h2>
            <p class="text-center text-gray-500 mb-8">Manage your earnings</p>

            <?php if ($success): ?>
                <div class="bg-green-100 border-l-4 border-green-500 p-4 mb-6 rounded-lg">
                    <p class="text-green-700 font-medium"><?php echo htmlspecialchars($success); ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
                    <?php foreach ($errors as $error): ?>
                        <p class="text-red-700 font-medium"><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Earnings -->
            <div class="mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Earnings: ₹<?php echo number_format($total_earnings, 2); ?></h3>
                <?php if (empty($earnings)): ?>
                    <p class="text-gray-600">No earnings yet.</p>
                <?php else: ?>
                    <ul class="space-y-2">
                        <?php foreach ($earnings as $earning): ?>
                            <li class="text-gray-700">
                                <?php echo htmlspecialchars($earning['title']); ?>: ₹<?php echo number_format($earning['amount'], 2); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Withdrawal Form -->
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Withdraw Funds</h3>
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Withdrawal Method</label>
                    <select name="method" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required>
                        <option value="" disabled selected>Select Method</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="digital">PayPal</option>
                    </select>
                </div>
                <div id="bank-details" class="hidden space-y-4">
                    <div>
                        <label for="account_number" class="block text-sm font-medium text-gray-700">Account Number</label>
                        <input type="text" name="account_number" id="account_number" 
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                    </div>
                    <div>
                        <label for="ifsc_code" class="block text-sm font-medium text-gray-700">IFSC Code</label>
                        <input type="text" name="ifsc_code" id="ifsc_code" 
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                    </div>
                </div>
                <div id="digital-details" class="hidden">
                    <label for="paypal_email" class="block text-sm font-medium text-gray-700">PayPal Email</label>
                    <input type="email" name="paypal_email" id="paypal_email" 
                           class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                </div>
                <div>
                    <button type="submit" 
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                        Submit Withdrawal
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.querySelector('select[name="method"]').addEventListener('change', function() {
            document.getElementById('bank-details').classList.add('hidden');
            document.getElementById('digital-details').classList.add('hidden');
            if (this.value === 'bank') {
                document.getElementById('bank-details').classList.remove('hidden');
            } else if (this.value === 'digital') {
                document.getElementById('digital-details').classList.remove('hidden');
            }
        });
    </script>
</body>
</html>