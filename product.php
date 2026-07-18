<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
$basePath = '';

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$stmt = $conn->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.slug = ? AND p.status='active'");
$stmt->bind_param("s", $slug);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header("Location: shop.php");
    exit;
}
$pageTitle = $product['name'] . " - StepStyle";

// Gallery images
$imgStmt = $conn->prepare("SELECT * FROM product_images WHERE product_id = ?");
$imgStmt->bind_param("i", $product['id']);
$imgStmt->execute();
$gallery = $imgStmt->get_result();

// Related products (same category)
$relStmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? AND status='active' LIMIT 4");
$relStmt->bind_param("ii", $product['category_id'], $product['id']);
$relStmt->execute();
$related = $relStmt->get_result();

$sizes = array_filter(explode(",", $product['sizes']));

require_once 'includes/header.php';
require_once 'includes/navbar.php';
showFlash();
?>

<div class="container py-5">
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="index.php" class="text-dark">Home</a></li>
      <li class="breadcrumb-item"><a href="shop.php" class="text-dark">Shop</a></li>
      <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
    </ol>
  </nav>

  <div class="row g-5">
    <!-- Gallery -->
    <div class="col-lg-6">
      <div class="border rounded-3 overflow-hidden mb-3" style="height:420px;">
        <img id="mainProductImage" src="images/<?php echo htmlspecialchars($product['main_image']); ?>" class="w-100 h-100" style="object-fit:cover;" alt="<?php echo htmlspecialchars($product['name']); ?>">
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <?php while ($img = $gallery->fetch_assoc()): ?>
          <img src="images/<?php echo htmlspecialchars($img['image_path']); ?>" class="thumb-img rounded-2 border" style="width:70px;height:70px;object-fit:cover;cursor:pointer;" alt="thumbnail">
        <?php endwhile; ?>
      </div>
    </div>

    <!-- Details -->
    <div class="col-lg-6">
      <span class="badge bg-dark mb-2"><?php echo htmlspecialchars($product['category_name']); ?></span>
      <h2 class="fw-bold"><?php echo htmlspecialchars($product['name']); ?></h2>
      <p class="text-muted"><?php echo htmlspecialchars($product['brand']); ?></p>
      <div class="rating mb-3"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> <span class="text-muted small">(128 reviews)</span></div>

      <div class="mb-3">
        <?php if ($product['discount_price']): ?>
          <span class="price-old me-2 fs-5"><?php echo formatPrice($product['price']); ?></span>
          <span class="price-new fs-3"><?php echo formatPrice($product['discount_price']); ?></span>
        <?php else: ?>
          <span class="price-new fs-3"><?php echo formatPrice($product['price']); ?></span>
        <?php endif; ?>
      </div>

      <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

      <p class="mb-2">
        <?php if ($product['stock'] > 0): ?>
          <span class="text-success"><i class="bi bi-check-circle"></i> In Stock (<?php echo $product['stock']; ?> available)</span>
        <?php else: ?>
          <span class="text-danger"><i class="bi bi-x-circle"></i> Out of Stock</span>
        <?php endif; ?>
      </p>

      <form action="add_to_cart.php" method="POST" class="mt-4">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

        <?php if (!empty($sizes)): ?>
        <div class="mb-3">
          <label class="form-label fw-semibold">Select Size (EU)</label>
          <div class="d-flex gap-2 flex-wrap">
            <?php foreach ($sizes as $i => $size): ?>
              <input type="radio" class="btn-check" name="size" id="size<?php echo $size; ?>" value="<?php echo trim($size); ?>" <?php echo $i === 0 ? 'checked' : ''; ?> required>
              <label class="btn btn-outline-dark btn-sm" for="size<?php echo $size; ?>"><?php echo trim($size); ?></label>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <div class="mb-4">
          <label class="form-label fw-semibold">Quantity</label>
          <input type="number" name="quantity" value="1" min="1" max="<?php echo max(1, $product['stock']); ?>" class="form-control qty-input">
        </div>

        <button type="submit" class="btn btn-gold btn-lg px-4" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
          <i class="bi bi-cart-plus"></i> Add to Cart
        </button>
      </form>
    </div>
  </div>

  <!-- Related products -->
  <?php if ($related->num_rows > 0): ?>
  <div class="mt-5">
    <h4 class="section-title">You May Also Like</h4>
    <div class="row g-4">
      <?php while ($p = $related->fetch_assoc()):
        $img = "images/" . htmlspecialchars($p['main_image']);
        $price = $p['discount_price'] ? $p['discount_price'] : $p['price'];
      ?>
      <div class="col-6 col-md-3">
        <div class="product-card">
          <a href="product.php?slug=<?php echo urlencode($p['slug']); ?>">
            <div class="product-img-wrap"><img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>"></div>
          </a>
          <div class="card-body">
            <h6 class="mb-1"><a href="product.php?slug=<?php echo urlencode($p['slug']); ?>" class="text-dark"><?php echo htmlspecialchars($p['name']); ?></a></h6>
            <span class="price-new"><?php echo formatPrice($price); ?></span>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
