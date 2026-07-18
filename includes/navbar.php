<?php
// Responsive navigation bar
// Expects $basePath to be set ('' for root pages, '../' for admin, etc.)
if (!isset($basePath)) { $basePath = ''; }
$cartCount = isset($conn) ? getCartCount($conn) : 0;
?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top main-navbar">
  <div class="container">
    <a class="navbar-brand" href="<?php echo $basePath; ?>index.php">Step<span class="text-gold">Style</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>shop.php">Shop</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categories</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?php echo $basePath; ?>shop.php?category=sneakers">Sneakers</a></li>
            <li><a class="dropdown-item" href="<?php echo $basePath; ?>shop.php?category=running-shoes">Running Shoes</a></li>
            <li><a class="dropdown-item" href="<?php echo $basePath; ?>shop.php?category=formal-shoes">Formal Shoes</a></li>
            <li><a class="dropdown-item" href="<?php echo $basePath; ?>shop.php?category=boots">Boots</a></li>
            <li><a class="dropdown-item" href="<?php echo $basePath; ?>shop.php?category=sandals">Sandals</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>about.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>faq.php">FAQ</a></li>
      </ul>
      <form class="d-flex me-3" action="<?php echo $basePath; ?>shop.php" method="GET">
        <input class="form-control form-control-sm search-input" type="search" name="search" placeholder="Search shoes...">
        <button class="btn btn-sm btn-gold ms-1" type="submit"><i class="bi bi-search"></i></button>
      </form>
      <ul class="navbar-nav align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link position-relative" href="<?php echo $basePath; ?>cart.php">
            <i class="bi bi-cart3 fs-5"></i>
            <?php if ($cartCount > 0): ?>
              <span class="badge rounded-pill bg-gold cart-badge"><?php echo $cartCount; ?></span>
            <?php endif; ?>
          </a>
        </li>
        <?php if (isLoggedIn()): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle fs-5"></i></a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?php echo $basePath; ?>profile.php">My Profile</a></li>
              <li><a class="dropdown-item" href="<?php echo $basePath; ?>orders.php">My Orders</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?php echo $basePath; ?>logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo $basePath; ?>login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
