<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
$pageTitle = "FAQ - StepStyle";
$basePath = '';
require_once 'includes/header.php';
require_once 'includes/navbar.php';

$faqs = [
    ["How long does delivery take?", "Standard delivery takes 3-5 business days depending on your city. Major cities usually receive orders within 2-3 days."],
    ["What is your return policy?", "You can return unused items in original packaging within 7 days of delivery for a full refund or exchange."],
    ["Do you offer Cash on Delivery?", "Yes! Cash on Delivery (COD) is currently our primary payment method. Online payment options are coming soon."],
    ["How do I know my correct shoe size?", "Each product page lists available EU sizes. If you're unsure, our support team can help you find the right fit based on your measurements."],
    ["Can I cancel my order?", "Orders can be cancelled before they are shipped. Please contact our support team as soon as possible with your order number."],
    ["How can I track my order?", "You can view the live status of your order anytime from the 'My Orders' page after logging in."],
];
?>
<div class="page-banner text-center"><div class="container"><h1 class="fw-bold">Frequently Asked Questions</h1></div></div>

<div class="container py-5">
  <div class="accordion" id="faqAccordion">
    <?php foreach ($faqs as $i => $faq): ?>
      <div class="accordion-item mb-3 border rounded-3">
        <h2 class="accordion-header">
          <button class="accordion-button <?php echo $i !== 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $i; ?>">
            <?php echo htmlspecialchars($faq[0]); ?>
          </button>
        </h2>
        <div id="faq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-muted"><?php echo htmlspecialchars($faq[1]); ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
