<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
requireAdmin();
$pageTitle = "Contact Messages - Admin Panel";

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: messages.php");
    exit;
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");

require_once 'includes/admin_header.php';
require_once 'includes/admin_sidebar.php';
?>
<nav class="navbar bg-white border-bottom px-4 py-3"><span class="fw-bold fs-5">Contact Messages</span></nav>

<div class="container-fluid p-4">
  <div class="bg-white rounded-3 border p-3">
    <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th></th></tr></thead>
      <tbody>
      <?php while ($m = $messages->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($m['name']); ?></td>
          <td><?php echo htmlspecialchars($m['email']); ?></td>
          <td><?php echo htmlspecialchars($m['subject']); ?></td>
          <td style="max-width:300px;"><?php echo htmlspecialchars(mb_strimwidth($m['message'], 0, 80, '...')); ?></td>
          <td><?php echo date('d M Y', strtotime($m['created_at'])); ?></td>
          <td><a href="messages.php?delete=<?php echo $m['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this message?')"><i class="bi bi-trash"></i></a></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
