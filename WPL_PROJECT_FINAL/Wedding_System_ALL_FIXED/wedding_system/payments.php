<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Payments';
include 'includes/header.php';

$msg = flash_get('msg');
if ($msg) {
  echo '<div class="alert alert-success" style="display:block;margin:1rem auto;max-width:1100px;">'.h($msg).'</div>';
}

$conn = db();

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM payments WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    flash_set('msg', 'Payment deleted successfully.');
    redirect('payments.php');
  }
}

$sql = "SELECT p.*, b.couple_name
        FROM payments p
        LEFT JOIN bookings b ON p.booking_id = b.id
        ORDER BY p.id DESC";
$res = $conn->query($sql);
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2>Payments</h2>
        <div class="muted">Track payments for bookings.</div>
      </div>
      <a class="btn btn-primary" href="payment_form.php">+ Add New</a>
    </div>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Booking</th>
            <th>Amount</th>
            <th>Method</th>
            <th>Status</th>
            <th>Paid On</th>
            <th style="width:160px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($res && $res->num_rows > 0): ?>
            <?php while($row = $res->fetch_assoc()): ?>
              <tr>
                <td><?php echo (int)$row['id']; ?></td>
                <td><?php echo h($row['couple_name'] ?? '—'); ?></td>
                <td>Rs <?php echo (int)$row['amount']; ?></td>
                <td><?php echo h($row['method']); ?></td>
                <td><span class="badge"><?php echo h($row['status']); ?></span></td>
                <td><?php echo h($row['paid_on']); ?></td>
                <td>
                  <a class="btn btn-small" href="payment_form.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                  <a class="btn btn-small danger" href="payments.php?delete=<?php echo (int)$row['id']; ?>"
                     onclick="return confirm('Delete this payment?');">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" class="muted">No payments found. Click “Add New”.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
