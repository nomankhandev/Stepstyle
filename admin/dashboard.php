<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
requireAdmin();
$pageTitle = "Dashboard - Admin Panel";

$totalOrders = $conn->query("SELECT COUNT(*) AS cnt FROM orders")->fetch_assoc()['cnt'];
$totalRevenue = $conn->query("SELECT COALESCE(SUM(total_amount),0) AS rev FROM orders WHERE order_status != 'Cancelled'")->fetch_assoc()['rev'];
$totalCustomers = $conn->query("SELECT COUNT(*) AS cnt FROM users")->fetch_assoc()['cnt'];
$totalProducts = $conn->query("SELECT COUNT(*) AS cnt FROM products")->fetch_assoc()['cnt'];
$recentOrders = $conn->query("SELECT o.*, u.full_name AS customer FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 8");
$lowStock = $conn->query("SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5");

require_once 'includes/admin_header.php';
require_once 'includes/admin_sidebar.php';
?>
<nav class="navbar bg-white border-bottom px-4 py-3">
  <span class="fw-bold fs-5">Dashboard</span>
  <span class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
</nav>

<div class="container-fluid p-4">
  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="stat-card" style="background:#111;">
        <i class="bi bi-receipt"></i>
        <h3 class="mt-2 mb-0"><?php echo $totalOrders; ?></h3>
        <span>Total Orders</span>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card" style="background:linear-gradient(135deg,#c9a24b,#e2c274); color:#111;">
        <i class="bi bi-cash-stack"></i>
        <h3 class="mt-2 mb-0"><?php echo formatPrice($totalRevenue); ?></h3>
        <span>Total Revenue</span>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card" style="background:#2b2b2b;">
        <i class="bi bi-people"></i>
        <h3 class="mt-2 mb-0"><?php echo $totalCustomers; ?></h3>
        <span>Total Customers</span>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card" style="background:#444;">
        <i class="bi bi-bag-check"></i>
        <h3 class="mt-2 mb-0"><?php echo $totalProducts; ?></h3>
        <span>Total Products</span>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="bg-white rounded-3 p-4 border">
        <h6 class="fw-bold mb-3">Recent Orders</h6>
        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead><tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            <?php while ($o = $recentOrders->fetch_assoc()): ?>
              <tr>
                <td><a href="view_order.php?id=<?php echo $o['id']; ?>">#<?php echo $o['id']; ?></a></td>
                <td><?php echo htmlspecialchars($o['customer']); ?></td>
                <td><?php echo formatPrice($o['total_amount']); ?></td>
                <td><span class="badge bg-dark"><?php echo htmlspecialchars($o['order_status']); ?></span></td>
                <td><?php echo date('d M Y', strtotime($o['created_at'])); ?></td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="bg-white rounded-3 p-4 border">
        <h6 class="fw-bold mb-3">Low Stock Alert</h6>
        <?php if ($lowStock->num_rows === 0): ?>
          <p class="text-muted small mb-0">All products are well stocked.</p>
        <?php endif; ?>
        <?php while ($p = $lowStock->fetch_assoc()): ?>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small"><?php echo htmlspecialchars($p['name']); ?></span>
            <span class="badge bg-danger"><?php echo $p['stock']; ?> left</span>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
