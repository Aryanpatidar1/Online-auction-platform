<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_id = $_POST['item_id'];
    $amount = $_POST['amount'];

    // Fetch item details
    $stmt = $pdo->prepare("SELECT starting_bid, end_time FROM items WHERE id = ? AND status = 'approved'");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch();

    if (!$item) {
        $error = "Item not found or not approved.";
    } elseif (strtotime($item['end_time']) <= time()) {
        $error = "This auction has ended. No further bids are accepted.";
    } else {
        // Get highest bid
        $stmt = $pdo->prepare("SELECT MAX(amount) as max_bid FROM bids WHERE item_id = ?");
        $stmt->execute([$item_id]);
        $max_bid = $stmt->fetch()['max_bid'] ?: $item['starting_bid'];

        if ($amount <= $max_bid) {
            $error = "Your bid must be higher than the current highest bid ($" . number_format($max_bid, 2) . ").";
        } else {
            $stmt = $pdo->prepare("INSERT INTO bids (item_id, user_id, amount) VALUES (?, ?, ?)");
            $stmt->execute([$item_id, $_SESSION['user_id'], $amount]);
            header("Location: item.php?id=$item_id");
            exit;
        }
    }

    // Store error in session for display
    $_SESSION['bid_error'] = $error;
    header("Location: item.php?id=$item_id");
    exit;
}
?>