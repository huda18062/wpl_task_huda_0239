<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Payment Form';
include 'includes/header.php';

$conn = db();

$id = (int)($_GET['id'] ?? 0);
$booking_id = 0;
$amount = 0;
$method = 'Cash';
$status = 'Pending';
$paid_on = date('Y-m-d');
$notes = '';

if ($id > 0) {
  $stmt = $conn->prepare("SELECT * FROM payments WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($res && $res->num_rows > 0) {
    $data = $res->fetch_assoc();
    $booking_id = (int)$data['booking_id'];
    $amount = (int)$data['amount'];
    $method = $data['method'];
    $status = $data['status'];
    $paid_on = $data['paid_on'];
    $notes = $data['notes'];
  }
  $stmt->close();
}

$bookings = $conn->query("SELECT id, couple_name, wedding_date FROM bookings ORDER BY id DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $booking_id = (int)($_POST['booking_id'] ?? 0);
  $amount = (int)($_POST['amount'] ?? 0);
  $method = trim($_POST['method'] ?? 'Cash');
  $status = trim($_POST['status'] ?? 'Pending');
  $paid_on = trim($_POST['paid_on'] ?? date('Y-m-d'));
  $notes = trim($_POST['notes'] ?? '');

  if ($booking_id <= 0 || $amount <= 0) {
    echo '<div class="alert alert-error" style="display:block;margin-bottom:1rem;">Booking and Amount are required.</div>';
  } else {
    if ($id > 0) {
      $stmt = $conn->prepare("UPDATE payments SET booking_id=?, amount=?, method=?, status=?, paid_on=?, notes=? WHERE id=?");
      $stmt->bind_param("iissssi", $booking_id, $amount, $method, $status, $paid_on, $notes, $id);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Payment updated successfully.');
    } else {
      $stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, method, status, paid_on, notes) VALUES (?,?,?,?,?,?)");
      $stmt->bind_param("iissss", $booking_id, $amount, $method, $status, $paid_on, $notes);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Payment added successfully.');
    }
    redirect('payments.php');
  }
}
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2><?php echo ($id>0) ? 'Edit Payment' : 'Add Payment'; ?></h2>
        <div class="muted">Same page for Add and Edit.</div>
      </div>
      <a class="btn btn-ghost" href="payments.php">← Back</a>
    </div>

    <div class="summary-card">
      <form method="post">
        <label>Booking *</label>
        <select name="booking_id" required>
          <option value="0">— Select Booking —</option>
          <?php if ($bookings): ?>
            <?php while($b = $bookings->fetch_assoc()): ?>
              <option value="<?php echo (int)$b['id']; ?>" <?php echo ((int)$b['id']===$booking_id)?'selected':''; ?>>
                <?php echo h($b['couple_name']).' ('.h($b['wedding_date']).')'; ?>
              </option>
            <?php endwhile; ?>
          <?php endif; ?>
        </select>

        <div class="grid-2 mt-2">
          <div>
            <label>Amount (Rs) *</label>
            <input type="number" name="amount" value="<?php echo (int)$amount; ?>" required>
          </div>
          <div>
            <label>Paid On</label>
            <input type="date" name="paid_on" value="<?php echo h($paid_on); ?>">
          </div>
        </div>

        <div class="grid-2 mt-2">
          <div>
            <label>Method</label>
            <select name="method">
              <?php
                $methods = ['Cash','Bank Transfer','Card','JazzCash','EasyPaisa'];
                foreach ($methods as $m) {
                  $sel = ($method === $m) ? 'selected' : '';
                  echo "<option value=\"".h($m)."\" $sel>".h($m)."</option>";
                }
              ?>
            </select>
          </div>
          <div>
            <label>Status</label>
            <select name="status">
              <?php
                $st = ['Pending','Partial','Paid'];
                foreach ($st as $s) {
                  $sel = ($status === $s) ? 'selected' : '';
                  echo "<option value=\"".h($s)."\" $sel>".h($s)."</option>";
                }
              ?>
            </select>
          </div>
        </div>

        <label class="mt-2">Notes</label>
        <textarea name="notes" rows="4"><?php echo h($notes); ?></textarea>

        <div class="mt-3">
          <button class="btn btn-primary" type="submit"><?php echo ($id>0) ? 'Update' : 'Save'; ?></button>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
