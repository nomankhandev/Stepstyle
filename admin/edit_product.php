<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
requireAdmin();
$pageTitle = "Edit Product - Admin Panel";
$errors = [];

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) { header("Location: products.php"); exit; }

$categories = $conn->query("SELECT * FROM categories");
$gallery = $conn->query("SELECT * FROM product_images WHERE product_id = " . $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($conn, $_POST['name']);
    $categoryId = (int) $_POST['category_id'];
    $description = clean($conn, $_POST['description']);
    $price = (float) $_POST['price'];
    $discountPrice = !empty($_POST['discount_price']) ? (float) $_POST['discount_price'] : null;
    $stock = (int) $_POST['stock'];
    $brand = clean($conn, $_POST['brand']);
    $sizes = clean($conn, $_POST['sizes']);
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $isNewArrival = isset($_POST['is_new_arrival']) ? 1 : 0;
    $isBestSeller = isset($_POST['is_best_seller']) ? 1 : 0;
    $status = $_POST['status'] === 'active' ? 'active' : 'inactive';

    if (empty($name)) $errors[] = "Product name is required.";
    if ($price <= 0) $errors[] = "Price must be greater than 0.";

    $mainImage = $product['main_image'];
    if (!empty($_FILES['main_image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $mainImage = $product['slug'] . '-' . time() . '.' . $ext;
            move_uploaded_file($_FILES['main_image']['tmp_name'], '../images/' . $mainImage);
        }
    }

    if (empty($errors)) {
        $update = $conn->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, discount_price=?, stock=?, brand=?, sizes=?, main_image=?, is_featured=?, is_new_arrival=?, is_best_seller=?, status=? WHERE id=?");
        $types = "issddisssiiisi";
        $update->bind_param($types, $categoryId, $name, $description, $price, $discountPrice, $stock, $brand, $sizes, $mainImage, $isFeatured, $isNewArrival, $isBestSeller, $status, $id);
        $update->execute();

        setFlash('success', 'Product updated successfully!');
        header("Location: products.php");
        exit;
    }
}

require_once 'includes/admin_header.php';
require_once 'includes/admin_sidebar.php';
?>
<nav class="navbar bg-white border-bottom px-4 py-3"><span class="fw-bold fs-5">Edit Product</span></nav>

<div class="container-fluid p-4">
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul></div>
  <?php endif; ?>

  <div class="bg-white rounded-3 border p-4">
    <form method="POST" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Product Name</label>
          <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Category</label>
          <select name="category_id" class="form-select" required>
            <?php while ($c = $categories->fetch_assoc()): ?>
              <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $product['category_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['name']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">Price (Rs.)</label>
          <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo $product['price']; ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Discount Price</label>
          <input type="number" step="0.01" name="discount_price" class="form-control" value="<?php echo $product['discount_price']; ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Stock Quantity</label>
          <input type="number" name="stock" class="form-control" required value="<?php echo $product['stock']; ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Brand</label>
          <input type="text" name="brand" class="form-control" value="<?php echo htmlspecialchars($product['brand']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Available Sizes</label>
          <input type="text" name="sizes" class="form-control" value="<?php echo htmlspecialchars($product['sizes']); ?>">
        </div>
        <div class="col-md-3">
          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" <?php echo $product['is_featured'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="isFeatured">Featured</label>
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" name="is_new_arrival" id="isNewArrival" <?php echo $product['is_new_arrival'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="isNewArrival">New Arrival</label>
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" name="is_best_seller" id="isBestSeller" <?php echo $product['is_best_seller'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="isBestSeller">Best Seller</label>
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="active" <?php echo $product['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo $product['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Current Image</label><br>
          <img src="../images/<?php echo htmlspecialchars($product['main_image']); ?>" style="width:80px;height:80px;object-fit:cover;border-radius:8px;" class="mb-2">
          <input type="file" name="main_image" class="form-control" accept="image/*">
          <small class="text-muted">Upload a new image only if you want to replace the current one.</small>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-gold px-4">Update Product</button>
          <a href="products.php" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
