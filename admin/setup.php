<?php
/**
 * ONE-TIME SETUP SCRIPT
 * Run this once in the browser (http://localhost/stepstyle/admin/setup.php)
 * to create your first admin account, then DELETE this file.
 */
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

$message = '';
$done = false;

$check = $conn->query("SELECT COUNT(*) AS cnt FROM admins");
$adminExists = $check->fetch_assoc()['cnt'] > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$adminExists) {
    $name = clean($conn, $_POST['name']);
    $email = clean($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);
    $stmt->execute();
    $done = true;
    $message = "Admin account created! You can now delete this file and log in.";
}
?>
<!DOCTYPE html>
<html><head><title>StepStyle Admin Setup</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-5" style="max-width:500px;">
  <h3 class="mb-4">StepStyle - Admin Setup</h3>
  <?php if ($adminExists): ?>
    <div class="alert alert-warning">An admin account already exists. For security, please delete this file (admin/setup.php).</div>
    <a href="login.php" class="btn btn-dark">Go to Admin Login</a>
  <?php elseif ($done): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
    <a href="login.php" class="btn btn-dark">Go to Admin Login</a>
  <?php else: ?>
    <form method="POST">
      <div class="mb-3"><label class="form-label">Admin Name</label><input type="text" name="name" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Admin Email</label><input type="email" name="email" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required minlength="6"></div>
      <button class="btn btn-dark w-100">Create Admin Account</button>
    </form>
  <?php endif; ?>
</div>
</body></html>
