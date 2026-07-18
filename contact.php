<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
$pageTitle = "Contact Us - StepStyle";
$basePath = '';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($conn, $_POST['name'] ?? '');
    $email = clean($conn, $_POST['email'] ?? '');
    $subject = clean($conn, $_POST['subject'] ?? '');
    $message = clean($conn, $_POST['message'] ?? '');

    if (empty($name)) $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($message)) $errors[] = "Message cannot be empty.";

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        $stmt->execute();

        // ---- Email the message straight to the store owner's inbox ----
        require_once 'includes/mail_config.php';
        $emailBody = "
            <h3>New Contact Message — StepStyle</h3>
            <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
            <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
            <p><strong>Subject:</strong> " . htmlspecialchars($subject ?: '(no subject)') . "</p>
            <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
        ";
        sendMail('New Contact Message: ' . ($subject ?: 'StepStyle Inquiry'), $emailBody, $email, $name);

        $success = true;
    }
}

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>
<div class="page-banner text-center"><div class="container"><h1 class="fw-bold">Contact Us</h1><p class="mb-0">We'd love to hear from you</p></div></div>

<div class="container py-5">
  <div class="row g-5">
    <div class="col-lg-5">
      <h4 class="section-title">Get in Touch</h4>
      <p class="text-muted"><i class="bi bi-geo-alt text-gold me-2"></i>North Nazimabad Karachi  Block R </p>
      <p class="text-muted"><i class="bi bi-telephone text-gold me-2"></i>+92 03192635035</p>
      <p class="text-muted"><i class="bi bi-envelope text-gold me-2"></i>nomankhanaptech@gmail.com</p>
      <p class="text-muted"><i class="bi bi-clock text-gold me-2"></i>Mon - Sat: 10:00 AM - 8:00 PM</p>
    </div>
    <div class="col-lg-7">
      <?php if ($success): ?>
        <div class="alert alert-success">Thank you! Your message has been sent. We'll get back to you soon.</div>
      <?php endif; ?>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul></div>
      <?php endif; ?>
      <form method="POST" id="contactForm" onsubmit="return validateForm('contactForm')">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="col-12">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control">
          </div>
          <div class="col-12">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="5" required></textarea>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-gold px-4">Send Message</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
