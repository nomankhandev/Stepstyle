<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
requireAdmin();
$pageTitle = "Order Details - Admin Panel";

$id = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_status'])) {
    $newStatus = clean($conn, $_POST['order_status']);
    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $id);
    $stmt->execute();

    // Keep payments table status in sync for COD (paid once delivered)
    if ($newStatus === 'Delivered') {
        $pay = $conn->prepare("UPDATE payments SET status = 'paid' WHERE order_id = ?");
        $pay->bind_param("i", $id);
        $pay->execute();
    } elseif ($newStatus === 'Cancelled') {
        $pay = $conn->prepare("UPDATE payments SET status = 'failed' WHERE order_id = ?");
        $pay->bind_param("i", $id);
        $pay->execute();
    }

    setFlash('success', 'Order status updated to ' . $newStatus . '.');
    header("Location: view_order.php?id=" . $id);
    exit;
}

$stmt = $conn->prepare("SELECT o.*, u.full_name AS customer, u.email, u.phone AS user_phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) { header("Location: orders.php"); exit; }

$itemStmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemStmt->bind_param("i", $id);
$itemStmt->execute();
$items = $itemStmt->get_result();

$statuses = ['Pending','Confirmed','Processing','Shipped','Delivered','Cancelled'];

require_once 'includes/admin_header.php';
require_once 'includes/admin_sidebar.php';
?>
<nav class="navbar bg-white border-bottom px-4 py-3"><span class="fw-bold fs-5">Order #<?php echo $order['id']; ?></span></nav>

<div class="container-fluid p-4">
  <?php showFlash(); ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="bg-white rounded-3 border p-4 mb-4">
        <h6 class="fw-bold mb-3">Order Items</h6>
        <div class="table-responsive">
        <table class="table">
          <thead><tr><th>Product</th><th>Size</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
          <tbody>
          <?php while ($item = $items->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($item['product_name']); ?></td>
              <td><?php echo htmlspecialchars($item['size'] ?: '-'); ?></td>
              <td><?php echo formatPrice($item['price']); ?></td>
              <td><?php echo $item['quantity']; ?></td>
              <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
        </div>
        <div class="text-end fw-bold fs-5">Total: <?php echo formatPrice($order['total_amount']); ?></div>
      </div>

      <div class="bg-white rounded-3 border p-4">
        <h6 class="fw-bold mb-3">Update Order Status</h6>
        <form method="POST" class="d-flex gap-2">
          <select name="order_status" class="form-select">
            <?php foreach ($statuses as $s): ?>
              <option value="<?php echo $s; ?>" <?php echo $order['order_status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-gold px-4">Update</button>
        </form>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="bg-white rounded-3 border p-4">
        <h6 class="fw-bold mb-3">Customer Details</h6>
        <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($order['customer']); ?></p>
        <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
        <p class="mb-1"><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
        <p class="mb-1"><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
        <p class="mb-1"><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
        <p class="mb-1"><strong>Payment:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
        <p class="mb-0"><strong>Order Date:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
      </div>
    </div>
  </div>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
