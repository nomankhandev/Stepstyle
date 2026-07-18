<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
requireAdmin();
$pageTitle = "Manage Orders - Admin Panel";

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlash('success', 'Order deleted successfully.');
    header("Location: orders.php");
    exit;
}

$statusFilter = $_GET['status'] ?? '';
$sql = "SELECT o.*, u.full_name AS customer, u.email FROM orders o JOIN users u ON o.user_id = u.id";
if ($statusFilter) {
    $sql .= " WHERE o.order_status = '" . $conn->real_escape_string($statusFilter) . "'";
}
$sql .= " ORDER BY o.created_at DESC";
$orders = $conn->query($sql);

$statuses = ['Pending','Confirmed','Processing','Shipped','Delivered','Cancelled'];

function statusBadge($status) {
    return match ($status) {
        'Pending' => 'bg-secondary', 'Confirmed' => 'bg-info', 'Processing' => 'bg-warning text-dark',
        'Shipped' => 'bg-primary', 'Delivered' => 'bg-success', 'Cancelled' => 'bg-danger', default => 'bg-secondary',
    };
}

require_once 'includes/admin_header.php';
require_once 'includes/admin_sidebar.php';
?>
<nav class="navbar bg-white border-bottom px-4 py-3"><span class="fw-bold fs-5">Manage Orders</span></nav>

<div class="container-fluid p-4">
  <?php showFlash(); ?>
  <div class="mb-3 d-flex gap-2 flex-wrap">
    <a href="orders.php" class="btn btn-sm <?php echo empty($statusFilter) ? 'btn-dark' : 'btn-outline-dark'; ?>">All</a>
    <?php foreach ($statuses as $s): ?>
      <a href="orders.php?status=<?php echo urlencode($s); ?>" class="btn btn-sm <?php echo $statusFilter === $s ? 'btn-dark' : 'btn-outline-dark'; ?>"><?php echo $s; ?></a>
    <?php endforeach; ?>
  </div>

  <div class="bg-white rounded-3 border p-3">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($o = $orders->fetch_assoc()): ?>
          <tr>
            <td>#<?php echo $o['id']; ?></td>
            <td><?php echo htmlspecialchars($o['customer']); ?><br><span class="text-muted small"><?php echo htmlspecialchars($o['email']); ?></span></td>
            <td><?php echo formatPrice($o['total_amount']); ?></td>
            <td><?php echo htmlspecialchars($o['payment_method']); ?></td>
            <td><span class="badge <?php echo statusBadge($o['order_status']); ?>"><?php echo htmlspecialchars($o['order_status']); ?></span></td>
            <td><?php echo date('d M Y', strtotime($o['created_at'])); ?></td>
            <td>
              <a href="view_order.php?id=<?php echo $o['id']; ?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-eye"></i></a>
              <a href="orders.php?delete=<?php echo $o['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this order permanently?')"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
      </div>
    </div>
  </div>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
