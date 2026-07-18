<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
requireAdmin();
$pageTitle = "Manage Products - Admin Panel";

// Handle quick delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlash('success', 'Product deleted successfully.');
    header("Location: products.php");
    exit;
}

$search = $_GET['search'] ?? '';
$sql = "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id";
if ($search) {
    $sql .= " WHERE p.name LIKE '%" . $conn->real_escape_string($search) . "%'";
}
$sql .= " ORDER BY p.id DESC";
$products = $conn->query($sql);

require_once 'includes/admin_header.php';
require_once 'includes/admin_sidebar.php';
?>
<nav class="navbar bg-white border-bottom px-4 py-3 d-flex justify-content-between">
  <span class="fw-bold fs-5">Manage Products</span>
  <a href="add_product.php" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg"></i> Add Product</a>
</nav>

<div class="container-fluid p-4">
  <?php showFlash(); ?>
  <form method="GET" class="mb-3">
    <div class="input-group" style="max-width:350px;">
      <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
      <button class="btn btn-dark"><i class="bi bi-search"></i></button>
    </div>
  </form>

  <div class="bg-white rounded-3 border p-3">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($p = $products->fetch_assoc()): ?>
          <tr>
            <td><img src="../images/<?php echo htmlspecialchars($p['main_image']); ?>" style="width:50px;height:50px;object-fit:cover;border-radius:8px;"></td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo htmlspecialchars($p['category_name']); ?></td>
            <td><?php echo formatPrice($p['discount_price'] ?: $p['price']); ?></td>
            <td><?php echo $p['stock']; ?></td>
            <td><span class="badge <?php echo $p['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>"><?php echo $p['status']; ?></span></td>
            <td>
              <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-pencil"></i></a>
              <a href="products.php?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')"><i class="bi bi-trash"></i></a>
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
