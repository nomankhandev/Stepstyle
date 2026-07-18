<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
$pageTitle = "Shop All Shoes - StepStyle";
$basePath = '';

// ---------- Filters ----------
$categorySlug = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

$sql = "SELECT p.* FROM products p JOIN categories c ON p.category_id = c.id WHERE p.status='active'";
$params = [];
$types = "";

if (!empty($categorySlug)) {
    $sql .= " AND c.slug = ?";
    $params[] = $categorySlug;
    $types .= "s";
}
if (!empty($search)) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.brand LIKE ?)";
    $likeTerm = "%" . $search . "%";
    $params[] = $likeTerm; $params[] = $likeTerm; $params[] = $likeTerm;
    $types .= "sss";
}
switch ($sort) {
    case 'price_asc': $sql .= " ORDER BY p.price ASC"; break;
    case 'price_desc': $sql .= " ORDER BY p.price DESC"; break;
    case 'newest': $sql .= " ORDER BY p.created_at DESC"; break;
    default: $sql .= " ORDER BY p.id DESC";
}

$stmt = $conn->prepare($sql);
if ($types) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$products = $stmt->get_result();

$categories = $conn->query("SELECT * FROM categories");

require_once 'includes/header.php';
require_once 'includes/navbar.php';
showFlash();
?>

<div class="page-banner text-center">
  <div class="container">
    <h1 class="fw-bold">Shop All Shoes</h1>
    <p class="text-muted mb-0">Browse our full collection of premium footwear</p>
  </div>
</div>

<div class="container py-5">
  <div class="row">
    <!-- Sidebar filters -->
    <div class="col-lg-3 mb-4">
      <div class="border rounded-3 p-3 mb-3">
        <h6 class="fw-bold mb-3">Categories</h6>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="shop.php" class="<?php echo empty($categorySlug) ? 'text-gold fw-bold' : 'text-dark'; ?>">All Products</a></li>
          <?php while ($c = $categories->fetch_assoc()): ?>
            <li class="mb-2">
              <a href="shop.php?category=<?php echo urlencode($c['slug']); ?>" class="<?php echo $categorySlug === $c['slug'] ? 'text-gold fw-bold' : 'text-dark'; ?>">
                <?php echo htmlspecialchars($c['name']); ?>
              </a>
            </li>
          <?php endwhile; ?>
        </ul>
      </div>
      <form method="GET" class="border rounded-3 p-3">
        <?php if (!empty($categorySlug)): ?><input type="hidden" name="category" value="<?php echo htmlspecialchars($categorySlug); ?>"><?php endif; ?>
        <h6 class="fw-bold mb-3">Search</h6>
        <div class="input-group">
          <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search shoes...">
          <button class="btn btn-gold"><i class="bi bi-search"></i></button>
        </div>
      </form>
    </div>

    <!-- Products grid -->
    <div class="col-lg-9">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="text-muted"><?php echo $products->num_rows; ?> products found</span>
        <form method="GET" class="d-flex align-items-center gap-2">
          <?php if (!empty($categorySlug)): ?><input type="hidden" name="category" value="<?php echo htmlspecialchars($categorySlug); ?>"><?php endif; ?>
          <?php if (!empty($search)): ?><input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>"><?php endif; ?>
          <label class="small text-muted mb-0">Sort:</label>
          <select name="sort" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="">Default</option>
            <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
            <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
          </select>
        </form>
      </div>

      <div class="row g-4">
        <?php if ($products->num_rows === 0): ?>
          <p class="text-muted">No products matched your search. Try a different keyword or category.</p>
        <?php endif; ?>
        <?php while ($p = $products->fetch_assoc()):
          $img = "images/" . htmlspecialchars($p['main_image']);
          $price = $p['discount_price'] ? $p['discount_price'] : $p['price'];
        ?>
        <div class="col-6 col-md-4">
          <div class="product-card position-relative fade-in">
            <?php if ($p['discount_price']): ?><span class="badge bg-gold badge-tag">SALE</span><?php endif; ?>
            <a href="product.php?slug=<?php echo urlencode($p['slug']); ?>">
              <div class="product-img-wrap"><img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>"></div>
            </a>
            <div class="card-body">
              <h6 class="mb-1"><a href="product.php?slug=<?php echo urlencode($p['slug']); ?>" class="text-dark"><?php echo htmlspecialchars($p['name']); ?></a></h6>
              <div>
                <?php if ($p['discount_price']): ?><span class="price-old me-2"><?php echo formatPrice($p['price']); ?></span><?php endif; ?>
                <span class="price-new"><?php echo formatPrice($price); ?></span>
              </div>
              <a href="product.php?slug=<?php echo urlencode($p['slug']); ?>" class="btn btn-gold btn-sm w-100 mt-2">View Product</a>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
