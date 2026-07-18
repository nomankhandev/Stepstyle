<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
requireAdmin();
$pageTitle = "Add Product - Admin Panel";
$errors = [];

$categories = $conn->query("SELECT * FROM categories");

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
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'));

    if (empty($name)) $errors[] = "Product name is required.";
    if ($price <= 0) $errors[] = "Price must be greater than 0.";

    // Handle main image upload
    $mainImage = '';
    if (!empty($_FILES['main_image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = "Main image must be JPG, PNG, or WEBP.";
        } else {
            $mainImage = $slug . '-' . time() . '.' . $ext;
            move_uploaded_file($_FILES['main_image']['tmp_name'], '../images/' . $mainImage);
        }
    } else {
        $errors[] = "Please upload a main product image.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO products (category_id, name, slug, description, price, discount_price, stock, brand, sizes, main_image, is_featured, is_new_arrival, is_best_seller) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $types = "issddisssiii";
        $stmt->bind_param($types, $categoryId, $name, $slug, $description, $price, $discountPrice, $stock, $brand, $sizes, $mainImage, $isFeatured, $isNewArrival, $isBestSeller);

        if ($stmt->execute()) {
            $productId = $conn->insert_id;

            // Gallery images
            if (!empty($_FILES['gallery_images']['name'][0])) {
                foreach ($_FILES['gallery_images']['name'] as $i => $fname) {
                    $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $galleryName = $slug . '-gallery-' . time() . '-' . $i . '.' . $ext;
                        move_uploaded_file($_FILES['gallery_images']['tmp_name'][$i], '../images/' . $galleryName);
                        $imgStmt = $conn->prepare("INSERT INTO product_images (product_id, image_path) VALUES (?, ?)");
                        $imgStmt->bind_param("is", $productId, $galleryName);
                        $imgStmt->execute();
                    }
                }
            }

            setFlash('success', 'Product added successfully!');
            header("Location: products.php");
            exit;
        } else {
            $errors[] = "Failed to save product. Please try again.";
        }
    }
}

require_once 'includes/admin_header.php';
require_once 'includes/admin_sidebar.php';
?>
<nav class="navbar bg-white border-bottom px-4 py-3"><span class="fw-bold fs-5">Add New Product</span></nav>

<div class="container-fluid p-4">
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul></div>
  <?php endif; ?>

  <div class="bg-white rounded-3 border p-4">
    <form method="POST" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Product Name</label>
          <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Category</label>
          <select name="category_id" class="form-select" required>
            <?php $categories->data_seek(0); while ($c = $categories->fetch_assoc()): ?>
              <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">Price (Rs.)</label>
          <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Discount Price (optional)</label>
          <input type="number" step="0.01" name="discount_price" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label">Stock Quantity</label>
          <input type="number" name="stock" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Brand</label>
          <input type="text" name="brand" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Available Sizes (comma separated, e.g. 40,41,42)</label>
          <input type="text" name="sizes" class="form-control" placeholder="40,41,42,43">
        </div>
        <div class="col-md-4">
          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured">
            <label class="form-check-label" for="isFeatured">Featured Product</label>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" name="is_new_arrival" id="isNewArrival">
            <label class="form-check-label" for="isNewArrival">New Arrival</label>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" name="is_best_seller" id="isBestSeller">
            <label class="form-check-label" for="isBestSeller">Best Seller</label>
          </div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Main Product Image</label>
          <input type="file" name="main_image" class="form-control" accept="image/*" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Gallery Images (optional, multiple)</label>
          <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-gold px-4">Save Product</button>
          <a href="products.php" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
