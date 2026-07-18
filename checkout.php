<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
requireLogin();
$pageTitle = "Checkout - StepStyle";
$basePath = '';

$userId = $_SESSION['user_id'];
$userStmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$userStmt->bind_param("i", $userId);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT cart.id AS cart_id, cart.quantity, cart.size, p.id AS product_id, p.name, p.main_image, p.price, p.discount_price, p.stock
                         FROM cart JOIN products p ON cart.product_id = p.id
                         WHERE cart.user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$items = $stmt->get_result();

$subtotal = 0;
$rows = [];
while ($row = $items->fetch_assoc()) {
    $price = $row['discount_price'] ? $row['discount_price'] : $row['price'];
    $row['line_total'] = $price * $row['quantity'];
    $subtotal += $row['line_total'];
    $rows[] = $row;
}
if (empty($rows)) {
    header("Location: cart.php");
    exit;
}
$shipping = 250;
$total = $subtotal + $shipping;

// ---------- Handle order placement ----------
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = clean($conn, $_POST['full_name'] ?? '');
    $phone = clean($conn, $_POST['phone'] ?? '');
    $address = clean($conn, $_POST['address'] ?? '');
    $city = clean($conn, $_POST['city'] ?? '');
    $paymentMethod = 'COD'; // Only COD active; structure supports more (see payments table)

    if (empty($fullName)) $errors[] = "Full name is required.";
    if (empty($phone)) $errors[] = "Phone number is required.";
    if (empty($address)) $errors[] = "Delivery address is required.";
    if (empty($city)) $errors[] = "City is required.";

    if (empty($errors)) {
        $conn->begin_transaction();
        try {
            $orderStmt = $conn->prepare("INSERT INTO orders (user_id, full_name, phone, address, city, total_amount, payment_method, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
            $orderStmt->bind_param("issssds", $userId, $fullName, $phone, $address, $city, $total, $paymentMethod);
            $orderStmt->execute();
            $orderId = $conn->insert_id;

            foreach ($rows as $r) {
                $price = $r['discount_price'] ? $r['discount_price'] : $r['price'];
                $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, size, price, quantity) VALUES (?, ?, ?, ?, ?, ?)");
                $itemStmt->bind_param("iissdi", $orderId, $r['product_id'], $r['name'], $r['size'], $price, $r['quantity']);
                $itemStmt->execute();

                // Reduce stock
                $stockStmt = $conn->prepare("UPDATE products SET stock = GREATEST(stock - ?, 0) WHERE id = ?");
                $stockStmt->bind_param("ii", $r['quantity'], $r['product_id']);
                $stockStmt->execute();
            }

            // Record payment (COD = pending until delivered)
            $payStmt = $conn->prepare("INSERT INTO payments (order_id, method, amount, status) VALUES (?, ?, ?, 'pending')");
            $payStmt->bind_param("isd", $orderId, $paymentMethod, $total);
            $payStmt->execute();

            // Clear cart
            $clearStmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
            $clearStmt->bind_param("i", $userId);
            $clearStmt->execute();

            $conn->commit();

            // ---- Notify store owner by email (best-effort, won't block the order) ----
            require_once 'includes/mail_config.php';
            $itemsHtml = '';
            foreach ($rows as $r) {
                $price = $r['discount_price'] ? $r['discount_price'] : $r['price'];
                $itemsHtml .= '<tr><td>' . htmlspecialchars($r['name']) . '</td><td>' . $r['quantity'] . '</td><td>' . formatPrice($price) . '</td></tr>';
            }
            $emailBody = "
                <h3>New Order Received — #$orderId</h3>
                <p><strong>Customer:</strong> " . htmlspecialchars($fullName) . " (" . htmlspecialchars($phone) . ")</p>
                <p><strong>Address:</strong> " . htmlspecialchars($address) . ", " . htmlspecialchars($city) . "</p>
                <p><strong>Payment Method:</strong> " . htmlspecialchars($paymentMethod) . "</p>
                <table border='1' cellpadding='6' cellspacing='0'><tr><th>Product</th><th>Qty</th><th>Price</th></tr>$itemsHtml</table>
                <p><strong>Total:</strong> " . formatPrice($total) . "</p>
            ";
            sendMail("New Order #$orderId - StepStyle", $emailBody);

            setFlash('success', 'Your order has been placed successfully! Order #' . $orderId);
            header("Location: orders.php");
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = "Something went wrong while placing your order. Please try again.";
        }
    }
}

require_once 'includes/header.php';
require_once 'includes/navbar.php';
showFlash();
?>

<div class="page-banner text-center">
  <div class="container"><h1 class="fw-bold">Checkout</h1></div>
</div>

<div class="container py-5">
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul></div>
  <?php endif; ?>
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="border rounded-3 p-4">
        <h5 class="fw-bold mb-3">Delivery Information</h5>
        <form method="POST" id="checkoutForm" onsubmit="return validateForm('checkoutForm')">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required value="<?php echo htmlspecialchars($user['full_name']); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" required value="<?php echo htmlspecialchars($user['phone']); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Delivery Address</label>
            <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" required value="<?php echo htmlspecialchars($user['city']); ?>">
          </div>

          <h5 class="fw-bold mt-4 mb-3">Payment Method</h5>
          <div class="border rounded-3 p-3 mb-2">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="payment_method" value="COD" checked>
              <label class="form-check-label fw-semibold"><i class="bi bi-cash-coin"></i> Cash on Delivery (COD)</label>
            </div>
          </div>
          <div class="border rounded-3 p-3 mb-4 text-muted small">
            <i class="bi bi-info-circle"></i> Online payments (Stripe, PayPal, JazzCash, Easypaisa) are coming soon.
          </div>

          <button type="submit" class="btn btn-gold btn-lg w-100">Place Order</button>
        </form>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="border rounded-3 p-4">
        <h5 class="fw-bold mb-3">Order Summary</h5>
        <?php foreach ($rows as $r): $price = $r['discount_price'] ? $r['discount_price'] : $r['price']; ?>
          <div class="d-flex justify-content-between small mb-2">
            <span><?php echo htmlspecialchars($r['name']); ?> x<?php echo $r['quantity']; ?><?php echo $r['size'] ? ' (Size ' . htmlspecialchars($r['size']) . ')' : ''; ?></span>
            <span><?php echo formatPrice($price * $r['quantity']); ?></span>
          </div>
        <?php endforeach; ?>
        <hr>
        <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><span><?php echo formatPrice($subtotal); ?></span></div>
        <div class="d-flex justify-content-between mb-2"><span>Shipping</span><span><?php echo formatPrice($shipping); ?></span></div>
        <hr>
        <div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span><?php echo formatPrice($total); ?></span></div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
