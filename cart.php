<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
requireLogin();
$pageTitle = "Shopping Cart - StepStyle";
$basePath = '';

$stmt = $conn->prepare("SELECT cart.id AS cart_id, cart.quantity, cart.size, p.name, p.slug, p.main_image, p.price, p.discount_price, p.stock
                         FROM cart JOIN products p ON cart.product_id = p.id
                         WHERE cart.user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$items = $stmt->get_result();

$subtotal = 0;
$rows = [];
while ($row = $items->fetch_assoc()) {
    $price = $row['discount_price'] ? $row['discount_price'] : $row['price'];
    $row['line_total'] = $price * $row['quantity'];
    $subtotal += $row['line_total'];
    $rows[] = $row;
}
$shipping = $subtotal > 0 ? 250 : 0;
$total = $subtotal + $shipping;

require_once 'includes/header.php';
require_once 'includes/navbar.php';
showFlash();
?>

<div class="page-banner text-center">
  <div class="container"><h1 class="fw-bold">Shopping Cart</h1></div>
</div>

<div class="container py-5">
  <?php if (empty($rows)): ?>
    <div class="text-center py-5">
      <i class="bi bi-cart-x fs-1 text-muted"></i>
      <h5 class="mt-3">Your cart is empty</h5>
      <a href="shop.php" class="btn btn-gold mt-3">Continue Shopping</a>
    </div>
  <?php else: ?>
  <div class="row">
    <div class="col-lg-8">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($rows as $r):
            $price = $r['discount_price'] ? $r['discount_price'] : $r['price'];
          ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-3">
                  <img src="images/<?php echo htmlspecialchars($r['main_image']); ?>" class="cart-item-img">
                  <div>
                    <a href="product.php?slug=<?php echo urlencode($r['slug']); ?>" class="text-dark fw-semibold"><?php echo htmlspecialchars($r['name']); ?></a>
                    <?php if ($r['size']): ?><div class="small text-muted">Size: <?php echo htmlspecialchars($r['size']); ?></div><?php endif; ?>
                  </div>
                </div>
              </td>
              <td><?php echo formatPrice($price); ?></td>
              <td>
                <input type="number" class="form-control qty-input" min="1" max="<?php echo $r['stock']; ?>" value="<?php echo $r['quantity']; ?>"
                       onchange="updateCartQty(<?php echo $r['cart_id']; ?>, this.value)">
              </td>
              <td class="fw-semibold"><?php echo formatPrice($r['line_total']); ?></td>
              <td><button class="btn btn-sm btn-outline-danger" onclick="removeCartItem(<?php echo $r['cart_id']; ?>)"><i class="bi bi-trash"></i></button></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </div>
      <a href="shop.php" class="btn btn-outline-gold"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
    </div>

    <div class="col-lg-4">
      <div class="border rounded-3 p-4">
        <h5 class="fw-bold mb-3">Order Summary</h5>
        <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><span><?php echo formatPrice($subtotal); ?></span></div>
        <div class="d-flex justify-content-between mb-2"><span>Shipping</span><span><?php echo formatPrice($shipping); ?></span></div>
        <hr>
        <div class="d-flex justify-content-between fw-bold fs-5 mb-3"><span>Total</span><span><?php echo formatPrice($total); ?></span></div>
        <a href="checkout.php" class="btn btn-gold w-100">Proceed to Checkout</a>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
