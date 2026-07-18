<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
requireLogin();
$pageTitle = "My Orders - StepStyle";
$basePath = '';
$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$orders = $stmt->get_result();

function statusBadgeClass($status) {
    return match ($status) {
        'Pending' => 'bg-secondary',
        'Confirmed' => 'bg-info',
        'Processing' => 'bg-warning text-dark',
        'Shipped' => 'bg-primary',
        'Delivered' => 'bg-success',
        'Cancelled' => 'bg-danger',
        default => 'bg-secondary',
    };
}

require_once 'includes/header.php';
require_once 'includes/navbar.php';
showFlash();
?>
<div class="page-banner text-center"><div class="container"><h1 class="fw-bold">My Orders</h1></div></div>

<div class="container py-5">
  <?php if ($orders->num_rows === 0): ?>
    <div class="text-center py-5">
      <i class="bi bi-bag-x fs-1 text-muted"></i>
      <h5 class="mt-3">You haven't placed any orders yet</h5>
      <a href="shop.php" class="btn btn-gold mt-3">Start Shopping</a>
    </div>
  <?php else: ?>
    <?php while ($order = $orders->fetch_assoc()):
      $itemStmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
      $itemStmt->bind_param("i", $order['id']);
      $itemStmt->execute();
      $orderItems = $itemStmt->get_result();
    ?>
    <div class="border rounded-3 p-4 mb-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
          <h6 class="fw-bold mb-1">Order #<?php echo $order['id']; ?></h6>
          <span class="text-muted small">Placed on <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></span>
        </div>
        <span class="badge <?php echo statusBadgeClass($order['order_status']); ?> px-3 py-2"><?php echo htmlspecialchars($order['order_status']); ?></span>
      </div>
      <div class="table-responsive">
      <table class="table table-sm mb-3">
        <tbody>
        <?php while ($item = $orderItems->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($item['product_name']); ?><?php echo $item['size'] ? ' (Size ' . htmlspecialchars($item['size']) . ')' : ''; ?></td>
            <td>Qty: <?php echo $item['quantity']; ?></td>
            <td class="text-end"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
      </div>
      <div class="d-flex justify-content-between">
        <span class="text-muted small"><?php echo htmlspecialchars($order['payment_method']); ?> &bull; <?php echo htmlspecialchars($order['city']); ?></span>
        <span class="fw-bold">Total: <?php echo formatPrice($order['total_amount']); ?></span>
      </div>
    </div>
    <?php endwhile; ?>
  <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
