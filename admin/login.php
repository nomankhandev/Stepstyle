<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
if (isAdminLoggedIn()) { header("Location: dashboard.php"); exit; }
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($conn, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header("Location: dashboard.php");
        exit;
    } else {
        $errors[] = "Invalid admin credentials.";
    }
}
?>
<!DOCTYPE html>
<html><head><title>Admin Login - StepStyle</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="auth-wrapper" style="background:#111;">
  <div class="auth-card">
    <h3 class="fw-bold text-center mb-1">Step<span class="text-gold">Style</span></h3>
    <p class="text-muted text-center mb-4">Admin Panel Login</p>
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger"><?php foreach ($errors as $e) echo htmlspecialchars($e); ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Admin Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-gold w-100">Login</button>
    </form>
    <p class="text-center mt-3 mb-0 small">First time? Run <a href="setup.php" class="text-gold">setup.php</a> to create an admin account.</p>
  </div>
</div>
</body></html>
