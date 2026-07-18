<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
if (isLoggedIn()) { header("Location: index.php"); exit; }
$pageTitle = "Login - StepStyle";
$basePath = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($conn, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'blocked') {
                $errors[] = "Your account has been blocked. Please contact support.";
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
                header("Location: index.php");
                exit;
            }
        } else {
            $errors[] = "Invalid email or password.";
        }
    }
}

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>
<div class="auth-wrapper">
  <div class="auth-card">
    <h3 class="fw-bold text-center mb-1">Welcome Back</h3>
    <p class="text-muted text-center mb-4">Login to your StepStyle account</p>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul></div>
    <?php endif; ?>

    <form method="POST" id="loginForm" onsubmit="return validateForm('loginForm')">
      <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      </div>
      <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-gold w-100">Login</button>
    </form>
    <p class="text-center mt-3 mb-0 small">Don't have an account? <a href="register.php" class="text-gold fw-semibold">Register here</a></p>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
