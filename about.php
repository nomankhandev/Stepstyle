<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
$pageTitle = "About Us - StepStyle";
$basePath = '';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>
<div class="page-banner text-center"><div class="container"><h1 class="fw-bold">About StepStyle</h1><p class="mb-0">Crafting comfort, one step at a time</p></div></div>

<div class="container py-5">
  <div class="row align-items-center g-5">
    <div class="col-lg-6">
      <img src="https://placehold.co/600x420/1b1b1b/c9a24b?text=StepStyle+Store" class="img-fluid rounded-3" alt="About StepStyle">
    </div>
    <div class="col-lg-6">
      <h2 class="section-title">Our Story</h2>
      <p>StepStyle started with a simple idea: everyone deserves footwear that looks great and feels even better. What began as a small local shoe shop has grown into a trusted online destination for sneakers, running shoes, formal wear, boots, and sandals.</p>
      <p>We partner with quality manufacturers to bring you durable, stylish shoes at honest prices, backed by a team that genuinely cares about your comfort.</p>
    </div>
  </div>

  <div class="row text-center g-4 mt-5">
    <div class="col-md-4">
      <i class="bi bi-award fs-1 text-gold"></i>
      <h5 class="mt-3">Premium Quality</h5>
      <p class="text-muted small">Every pair is checked for quality and comfort before it reaches you.</p>
    </div>
    <div class="col-md-4">
      <i class="bi bi-people fs-1 text-gold"></i>
      <h5 class="mt-3">Customer First</h5>
      <p class="text-muted small">Our support team is always ready to help you find the perfect fit.</p>
    </div>
    <div class="col-md-4">
      <i class="bi bi-globe fs-1 text-gold"></i>
      <h5 class="mt-3">Nationwide Delivery</h5>
      <p class="text-muted small">We deliver across the country with reliable and fast shipping.</p>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
