<?php if (!isset($basePath)) { $basePath = ''; } ?>
<footer class="site-footer">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-md-3">
        <h4 class="footer-logo">Step<span class="text-gold">Style</span></h4>
        <p class="text-muted small">Premium footwear for every step of your journey. Quality, comfort and style — delivered to your door.</p>
        <div class="social-icons">
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-instagram"></i></a>
          <a href="#"><i class="bi bi-twitter-x"></i></a>
          <a href="#"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
      <div class="col-md-3">
        <h6 class="footer-heading">Quick Links</h6>
        <ul class="list-unstyled footer-links">
          <li><a href="<?php echo $basePath; ?>about.php">About Us</a></li>
          <li><a href="<?php echo $basePath; ?>contact.php">Contact Us</a></li>
          <li><a href="<?php echo $basePath; ?>faq.php">FAQ</a></li>
          <li><a href="<?php echo $basePath; ?>privacy.php">Privacy Policy</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6 class="footer-heading">Categories</h6>
        <ul class="list-unstyled footer-links">
          <li><a href="<?php echo $basePath; ?>shop.php?category=sneakers">Sneakers</a></li>
          <li><a href="<?php echo $basePath; ?>shop.php?category=running-shoes">Running Shoes</a></li>
          <li><a href="<?php echo $basePath; ?>shop.php?category=formal-shoes">Formal Shoes</a></li>
          <li><a href="<?php echo $basePath; ?>shop.php?category=boots">Boots</a></li>
          <li><a href="<?php echo $basePath; ?>shop.php?category=sandals">Sandals</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6 class="footer-heading">Newsletter</h6>
        <p class="text-muted small">Subscribe for exclusive deals and new arrivals.</p>
        <form class="newsletter-form" onsubmit="return subscribeNewsletter(event)">
          <div class="input-group">
            <input type="email" class="form-control" placeholder="Your email" required>
            <button class="btn btn-gold" type="submit">Join</button>
          </div>
        </form>
      </div>
    </div>
    <hr class="border-secondary">
    <p class="text-center text-muted small mb-0">&copy; <?php echo date('Y'); ?> StepStyle Shoes Store. All rights reserved.</p>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo $basePath; ?>js/script.js"></script>
</body>
</html>
