<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
$pageTitle = "Stepvora - Premium Shoes Store";
$basePath = '';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
showFlash();

// Featured products
$featured = $conn->query("SELECT * FROM products WHERE is_featured = 1 AND status='active' LIMIT 8");
// New arrivals
$newArrivals = $conn->query("SELECT * FROM products WHERE is_new_arrival = 1 AND status='active' LIMIT 8");
// Best sellers
$bestSellers = $conn->query("SELECT * FROM products WHERE is_best_seller = 1 AND status='active' LIMIT 8");
// Categories
$categories = $conn->query("SELECT * FROM categories");

function renderProductCard($p, $basePath = '') {
    $img = $basePath . "images/" . htmlspecialchars($p['main_image']);
    $price = $p['discount_price'] ? $p['discount_price'] : $p['price'];
    echo '<div class="col-6 col-md-4 col-lg-3">';
    echo '<div class="product-card position-relative fade-in">';
    if ($p['discount_price']) {
        echo '<span class="badge bg-gold badge-tag">SALE</span>';
    } elseif ($p['is_new_arrival']) {
        echo '<span class="badge bg-dark badge-tag">NEW</span>';
    }
    echo '<a href="' . $basePath . 'product.php?slug=' . urlencode($p['slug']) . '">';
    echo '<div class="product-img-wrap"><img src="' . $img . '" alt="' . htmlspecialchars($p['name']) . '"></div>';
    echo '</a>';
    echo '<div class="card-body">';
    echo '<div class="rating mb-1"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>';
    echo '<h6 class="mb-1"><a href="' . $basePath . 'product.php?slug=' . urlencode($p['slug']) . '" class="text-dark">' . htmlspecialchars($p['name']) . '</a></h6>';
    echo '<div>';
    if ($p['discount_price']) {
        echo '<span class="price-old me-2">' . formatPrice($p['price']) . '</span>';
    }
    echo '<span class="price-new">' . formatPrice($price) . '</span>';
    echo '</div>';
    echo '<a href="' . $basePath . 'product.php?slug=' . urlencode($p['slug']) . '" class="btn btn-gold btn-sm w-100 mt-2">View Product</a>';
    echo '</div></div></div>';
}
?>

<!-- HERO BANNER -->
<section class="hero-banner">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <span class="text-gold fw-semibold text-uppercase small">New Season Collection</span>
        <h1 class="my-3">Step Into <span class="text-gold">style</span> &amp; Comfort</h1>
        <p>Discover premium sneakers, running shoes, formal wear and boots crafted for every step of your journey.</p>
        <a href="shop.php" class="btn btn-gold btn-lg mt-3 px-4">Shop Now <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="col-lg-6 text-center d-none d-lg-block">
        <img src="images/c:\xampp\htdocs\stepstyle\images\hero-shoe.png" class="hero-img" alt="Featured Shoe" onerror="this.src='https://placehold.co/500x400/1b1b1b/c9a24b?text=Stepvora'">
      </div>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="py-5">
  <div class="container">
    <h2 class="section-title text-center mx-auto" style="width:fit-content;">Shop by Category</h2>
    <div class="row g-4">
      <?php while ($cat = $categories->fetch_assoc()): ?>
        <div class="col-6 col-md-4 col-lg-2-4" style="flex:0 0 20%; max-width:20%;">
          <a href="shop.php?category=<?php echo urlencode($cat['slug']); ?>" class="text-decoration-none">
            <div class="category-card" style="background-image:url('images/cat-<?php echo htmlspecialchars($cat['slug']); ?>.jpg'), linear-gradient(135deg,#222,#444);">
              <div class="overlay"><?php echo htmlspecialchars($cat['name']); ?></div>
            </div>
          </a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title">Featured Products</h2>
    <div class="row g-4">
      <?php while ($p = $featured->fetch_assoc()) renderProductCard($p); ?>
    </div>
  </div>
</section>

<!-- NEW ARRIVALS -->
<section class="py-5">
  <div class="container">
    <h2 class="section-title">New Arrivals</h2>
    <div class="row g-4">
      <?php while ($p = $newArrivals->fetch_assoc()) renderProductCard($p); ?>
    </div>
  </div>
</section>

<!-- BEST SELLERS -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title">Best Selling Products</h2>
    <div class="row g-4">
      <?php while ($p = $bestSellers->fetch_assoc()) renderProductCard($p); ?>
    </div>
  </div>
</section>

<!-- USP STRIP -->
<section class="py-5">
  <div class="container">
    <div class="row text-center g-4">
      <div class="col-md-3"><i class="bi bi-truck fs-1 text-gold"></i><h6 class="mt-2">Fast Delivery</h6></div>
      <div class="col-md-3"><i class="bi bi-arrow-repeat fs-1 text-gold"></i><h6 class="mt-2">Easy Returns</h6></div>
      <div class="col-md-3"><i class="bi bi-shield-check fs-1 text-gold"></i><h6 class="mt-2">Secure Checkout</h6></div>
      <div class="col-md-3"><i class="bi bi-headset fs-1 text-gold"></i><h6 class="mt-2">24/7 Support</h6></div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
