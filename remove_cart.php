<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$cartId = (int) ($_POST['cart_id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $cartId, $_SESSION['user_id']);
$success = $stmt->execute();

echo json_encode(['success' => $success]);
