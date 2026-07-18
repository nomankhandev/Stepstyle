<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
$pageTitle = "Privacy Policy - StepStyle";
$basePath = '';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>
<div class="page-banner text-center"><div class="container"><h1 class="fw-bold">Privacy Policy</h1></div></div>

<div class="container py-5">
  <div class="mx-auto" style="max-width:800px;">
    <p class="text-muted">Last updated: <?php echo date('F Y'); ?></p>

    <h5 class="fw-bold mt-4">1. Information We Collect</h5>
    <p class="text-muted">We collect information you provide when creating an account, placing an order, or contacting us — including your name, email, phone number, and delivery address.</p>

    <h5 class="fw-bold mt-4">2. How We Use Your Information</h5>
    <p class="text-muted">Your information is used to process orders, provide customer support, improve our services, and send updates about your orders. We never sell your personal data to third parties.</p>

    <h5 class="fw-bold mt-4">3. Data Security</h5>
    <p class="text-muted">Passwords are securely hashed and never stored in plain text. We use industry-standard practices to protect your data from unauthorized access.</p>

    <h5 class="fw-bold mt-4">4. Cookies</h5>
    <p class="text-muted">We use session cookies to keep you logged in and to maintain your shopping cart during your visit.</p>

    <h5 class="fw-bold mt-4">5. Your Rights</h5>
    <p class="text-muted">You may update or delete your account information at any time from your Profile page, or by contacting our support team.</p>

    <h5 class="fw-bold mt-4">6. Contact Us</h5>
    <p class="text-muted">For any privacy-related questions, please reach out via our <a href="contact.php" class="text-gold">Contact Us</a> page.</p>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
