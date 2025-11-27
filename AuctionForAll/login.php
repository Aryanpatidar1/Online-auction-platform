<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
    } else {
        $error = "Invalid credentials";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Auction</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 flex items-center justify-center min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-xl p-8">
            <!-- Icon -->
            <div class="flex justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 21h18M12 12h.01M12 6h.01M12 18h.01M6 12h.01M6 6h.01M6 18h.01M18 12h.01M18 6h.01M18 18h.01" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2 text-center">Login</h2>
            <p class="text-center text-gray-500 mb-8">Sign in to start bidding!</p>
            <?php if (isset($error)) echo "<div class='bg-red-100 border-l-4 border-red-500 p-4 mb-6 rounded-lg'><p class='text-red-700 font-medium'>$error</p></div>"; ?>
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" name="username" placeholder="Username" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" placeholder="Password" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required>
                </div>
                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                        Login
                    </button>
                </div>
            </form>
            <p class="mt-6 text-center text-sm text-gray-600">
                Don't have an account? <a href="register.php" class="text-indigo-600 hover:text-indigo-800 font-medium">Register</a>
            </p>
        </div>
    </div>
</body>
</html>