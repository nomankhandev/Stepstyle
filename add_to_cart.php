<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    setFlash('error', 'Please login to add items to your cart.');
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int) $_POST['product_id'];
    $size = isset($_POST['size']) ? clean($conn, $_POST['size']) : null;
    $quantity = max(1, (int) $_POST['quantity']);
    $userId = $_SESSION['user_id'];

    // Check if same product+size already in cart -> update quantity instead of duplicate row
    $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND (size <=> ?)");
    $check->bind_param("iis", $userId, $productId, $size);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();

    if ($existing) {
        $newQty = $existing['quantity'] + $quantity;
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $newQty, $existing['id']);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, size, quantity) VALUES (?, ?, ?, ?)");
        $insert->bind_param("iisi", $userId, $productId, $size, $quantity);
        $insert->execute();
    }

    setFlash('success', 'Product added to cart successfully!');
    header("Location: cart.php");
    exit;
}
header("Location: shop.php");
