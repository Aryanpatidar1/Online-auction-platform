<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = $_POST['item_id'];
    
    // Verify item belongs to user
    $stmt = $pdo->prepare("SELECT user_id FROM items WHERE id = ?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch();

    if ($item && $item['user_id'] == $_SESSION['user_id']) {
        try {
            $stmt = $pdo->prepare("DELETE FROM items WHERE id = ?");
            $stmt->execute([$item_id]);
            $_SESSION['success'] = "Item deleted successfully.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error deleting item: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Item not found or unauthorized.";
    }
}

header("Location: user_dashboard.php");
exit;
?>