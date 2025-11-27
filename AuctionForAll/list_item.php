<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $starting_bid = $_POST['starting_bid'];
    $end_time = $_POST['end_time'];
    $image_path = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024;
        $file_type = $_FILES['image']['type'];
        $file_size = $_FILES['image']['size'];

        if (in_array($file_type, $allowed_types) && $file_size <= $max_size) {
            $file_name = uniqid() . '_' . basename($_FILES['image']['name']);
            $target_path = 'Uploads/' . $file_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_path = $file_name;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid image type or size (max 2MB, JPEG/PNG/GIF only).";
        }
    }

    // Validate end_time (must be in the future)
    if (strtotime($end_time) <= time()) {
        $error = "End time must be in the future.";
    }

    if (!isset($error)) {
        $stmt = $pdo->prepare("INSERT INTO items (user_id, title, description, image, starting_bid, end_time) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $title, $description, $image_path, $starting_bid, $end_time]);
        $success = "Item listed successfully! Awaiting admin approval.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Item - Auction</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 flex items-center justify-center min-h-screen">
    <div class="container mx-auto px-4 py-8">
    <?php include 'navbar.php'; ?>
        <div class="bg-white rounded-2xl shadow-xl p-8 max-w-3xl mx-auto">
            <div class="flex justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 21h18M12 12h.01M12 6h.01M12 18h.01M6 12h.01M6 6h.01M6 18h.01M18 12h.01M18 6h.01M18 18h.01" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2 text-center">List a New Item</h2>
            <p class="text-center text-gray-500 mb-8">Add your item to the auction!</p>
            <?php if (isset($success)): ?>
                <div class="bg-green-100 border-l-4 border-green-500 p-4 mb-6 rounded-lg">
                    <p class="text-green-700 font-medium"><?php echo htmlspecialchars($success); ?></p>
                </div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
                    <p class="text-red-700 font-medium"><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                    <input type="text" name="title" id="title" placeholder="Item Title" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required>
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" placeholder="Item Description" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required></textarea>
                </div>
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700">Image</label>
                    <input type="file" name="image" id="image" accept="image/*" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                </div>
                <div>
                    <label for="starting_bid" class="block text-sm font-medium text-gray-700">Starting Bid</label>
                    <input type="number" name="starting_bid" id="starting_bid" placeholder="Starting Bid" step="0.01" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required>
                </div>
                <div>
                    <label for="end_time" class="block text-sm font-medium text-gray-700">Auction End Time</label>
                    <input type="datetime-local" name="end_time" id="end_time" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm py-3 text-base focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required>
                </div>
                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                        Submit
                    </button>
                </div>
            </form>
            <p class="mt-6 text-center text-sm text-gray-600">
                <a href="user_dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-medium">Back to Dashboard</a>
            </p>
        </div>
    </div>
</body>
</html>