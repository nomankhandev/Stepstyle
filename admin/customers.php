<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
requireAdmin();
$pageTitle = "Manage Customers - Admin Panel";

if (isset($_GET['toggle_status'])) {
    $id = (int) $_GET['toggle_status'];
    $stmt = $conn->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user) {
        $newStatus = $user['status'] === 'active' ? 'blocked' : 'active';
        $update = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
        $update->bind_param("si", $newStatus, $id);
        $update->execute();
        setFlash('success', 'Customer status updated.');
    }
    header("Location: customers.php");
    exit;
}

$customers = $conn->query("SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count FROM users u ORDER BY u.created_at DESC");

require_once 'includes/admin_header.php';
require_once 'includes/admin_sidebar.php';
?>
<nav class="navbar bg-white border-bottom px-4 py-3"><span class="fw-bold fs-5">Manage Customers</span></nav>

<div class="container-fluid p-4">
  <?php showFlash(); ?>
  <div class="bg-white rounded-3 border p-3">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($c = $customers->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($c['full_name']); ?></td>
            <td><?php echo htmlspecialchars($c['email']); ?></td>
            <td><?php echo htmlspecialchars($c['phone']); ?></td>
            <td><?php echo $c['order_count']; ?></td>
            <td><?php echo date('d M Y', strtotime($c['created_at'])); ?></td>
            <td><span class="badge <?php echo $c['status'] === 'active' ? 'bg-success' : 'bg-danger'; ?>"><?php echo $c['status']; ?></span></td>
            <td>
              <a href="customers.php?toggle_status=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-dark" onclick="return confirm('Change status for this customer?')">
                <?php echo $c['status'] === 'active' ? 'Block' : 'Unblock'; ?>
              </a>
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
