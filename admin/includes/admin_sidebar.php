<?php
$current = basename($_SERVER['PHP_SELF']);
function navActive($file, $current) { return $file === $current ? 'active' : ''; }
?>
<div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>
<div class="d-flex">
  <div class="admin-sidebar" id="adminSidebar" style="width:250px;">
    <h4>Step<span class="text-gold">Style</span> <small class="d-block fs-6 text-muted">Admin Panel</small></h4>
    <a href="dashboard.php" class="<?php echo navActive('dashboard.php', $current); ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="products.php" class="<?php echo navActive('products.php', $current); ?>"><i class="bi bi-bag me-2"></i>Products</a>
    <a href="categories.php" class="<?php echo navActive('categories.php', $current); ?>"><i class="bi bi-tags me-2"></i>Categories</a>
    <a href="orders.php" class="<?php echo navActive('orders.php', $current); ?>"><i class="bi bi-receipt me-2"></i>Orders</a>
    <a href="customers.php" class="<?php echo navActive('customers.php', $current); ?>"><i class="bi bi-people me-2"></i>Customers</a>
    <a href="messages.php" class="<?php echo navActive('messages.php', $current); ?>"><i class="bi bi-envelope me-2"></i>Messages</a>
    <hr class="border-secondary">
    <a href="../index.php" target="_blank"><i class="bi bi-globe me-2"></i>View Website</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
  </div>
  <div class="flex-grow-1">
