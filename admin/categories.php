<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
requireAdmin();
$pageTitle = "Manage Categories - Admin Panel";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = clean($conn, $_POST['name']);
    $description = clean($conn, $_POST['description']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'));

    if (empty($name)) {
        $errors[] = "Category name is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $slug, $description);
        if ($stmt->execute()) {
            setFlash('success', 'Category added successfully!');
            header("Location: categories.php");
            exit;
        } else {
            $errors[] = "A category with this name may already exist.";
        }
    }
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlash('success', 'Category deleted.');
    header("Location: categories.php");
    exit;
}

$categories = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count FROM categories c ORDER BY c.id DESC");

require_once 'includes/admin_header.php';
require_once 'includes/admin_sidebar.php';
?>
<nav class="navbar bg-white border-bottom px-4 py-3"><span class="fw-bold fs-5">Manage Categories</span></nav>

<div class="container-fluid p-4">
  <?php showFlash(); ?>
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul></div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="bg-white rounded-3 border p-4">
        <h6 class="fw-bold mb-3">Add New Category</h6>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2"></textarea>
          </div>
          <button type="submit" name="add_category" class="btn btn-gold w-100">Add Category</button>
        </form>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="bg-white rounded-3 border p-3">
        <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>Name</th><th>Slug</th><th>Products</th><th>Actions</th></tr></thead>
          <tbody>
          <?php while ($c = $categories->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($c['name']); ?></td>
              <td><code><?php echo htmlspecialchars($c['slug']); ?></code></td>
              <td><?php echo $c['product_count']; ?></td>
              <td><a href="categories.php?delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category? All its products will be removed too.')"><i class="bi bi-trash"></i></a></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
