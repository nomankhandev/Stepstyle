<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
requireLogin();
$pageTitle = "My Profile - StepStyle";
$basePath = '';
$userId = $_SESSION['user_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = clean($conn, $_POST['full_name'] ?? '');
    $phone = clean($conn, $_POST['phone'] ?? '');
    $address = clean($conn, $_POST['address'] ?? '');
    $city = clean($conn, $_POST['city'] ?? '');

    if (empty($fullName)) $errors[] = "Full name is required.";

    if (empty($errors)) {
        $update = $conn->prepare("UPDATE users SET full_name=?, phone=?, address=?, city=? WHERE id=?");
        $update->bind_param("ssssi", $fullName, $phone, $address, $city, $userId);
        $update->execute();
        $_SESSION['user_name'] = $fullName;
        setFlash('success', 'Profile updated successfully!');
        header("Location: profile.php");
        exit;
    }

    // Password change (optional fields)
    if (!empty($_POST['new_password'])) {
        if ($_POST['new_password'] !== $_POST['confirm_new_password']) {
            $errors[] = "New passwords do not match.";
        } elseif (strlen($_POST['new_password']) < 6) {
            $errors[] = "New password must be at least 6 characters.";
        } else {
            $hashed = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
            $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $update->bind_param("si", $hashed, $userId);
            $update->execute();
            setFlash('success', 'Password updated successfully!');
            header("Location: profile.php");
            exit;
        }
    }
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

require_once 'includes/header.php';
require_once 'includes/navbar.php';
showFlash();
?>
<div class="page-banner text-center"><div class="container"><h1 class="fw-bold">My Profile</h1></div></div>

<div class="container py-5">
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul></div>
  <?php endif; ?>
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="border rounded-3 p-4 mb-4">
        <h5 class="fw-bold mb-3">Personal Information</h5>
        <form method="POST" id="profileForm" onsubmit="return validateForm('profileForm')">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required value="<?php echo htmlspecialchars($user['full_name']); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($user['address']); ?></textarea>
          </div>
          <div class="mb-4">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city']); ?>">
          </div>
          <button type="submit" class="btn btn-gold">Save Changes</button>
        </form>
      </div>

      <div class="border rounded-3 p-4">
        <h5 class="fw-bold mb-3">Change Password</h5>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="new_password" class="form-control" minlength="6">
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="confirm_new_password" class="form-control" minlength="6">
          </div>
          <button type="submit" class="btn btn-outline-gold">Update Password</button>
        </form>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="border rounded-3 p-4 text-center">
        <i class="bi bi-person-circle" style="font-size:5rem;color:var(--gold);"></i>
        <h5 class="mt-3 mb-0"><?php echo htmlspecialchars($user['full_name']); ?></h5>
        <p class="text-muted small"><?php echo htmlspecialchars($user['email']); ?></p>
        <p class="text-muted small">Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
        <a href="orders.php" class="btn btn-gold w-100 mt-2">View My Orders</a>
      </div>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
