<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Guest Form';
include 'includes/header.php';

$conn = db();

$id = (int)($_GET['id'] ?? 0);
$guest_name = $phone = $status = '';
$booking_id = 0;

if ($id > 0) {
  $stmt = $conn->prepare("SELECT * FROM guests WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($res && $res->num_rows > 0) {
    $data = $res->fetch_assoc();
    $guest_name = $data['guest_name'];
    $phone = $data['phone'];
    $status = $data['status'];
    $booking_id = (int)$data['booking_id'];
  }
  $stmt->close();
}

$bookings = $conn->query("SELECT id, couple_name, wedding_date FROM bookings ORDER BY id DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $guest_name = trim($_POST['guest_name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $status = trim($_POST['status'] ?? 'Invited');
  $booking_id = (int)($_POST['booking_id'] ?? 0);

  if ($guest_name === '') {
    echo '<div class="alert alert-error" style="display:block;margin-bottom:1rem;">Guest name is required.</div>';
  } else {
    if ($id > 0) {
      $stmt = $conn->prepare("UPDATE guests SET booking_id=?, guest_name=?, phone=?, status=? WHERE id=?");
      $stmt->bind_param("isssi", $booking_id, $guest_name, $phone, $status, $id);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Guest updated successfully.');
    } else {
      $stmt = $conn->prepare("INSERT INTO guests (booking_id, guest_name, phone, status) VALUES (?,?,?,?)");
      $stmt->bind_param("isss", $booking_id, $guest_name, $phone, $status);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Guest added successfully.');
    }
    redirect('guests.php');
  }
}
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2><?php echo ($id>0) ? 'Edit Guest' : 'Add Guest'; ?></h2>
        <div class="muted">Same page for Add and Edit.</div>
      </div>
      <a class="btn btn-ghost" href="guests.php">← Back</a>
    </div>

    <div class="summary-card">
      <form method="post">
        <div class="grid-2">
          <div>
            <label>Guest Name *</label>
            <input type="text" name="guest_name" value="<?php echo h($guest_name); ?>" required>
          </div>
          <div>
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo h($phone); ?>">
          </div>
        </div>

        <div class="grid-2 mt-2">
          <div>
            <label>Status</label>
            <select name="status">
              <?php
                $opts = ['Invited','Confirmed','Declined','Attended'];
                foreach ($opts as $o) {
                  $sel = ($status === $o) ? 'selected' : '';
                  echo "<option value=\"".h($o)."\" $sel>".h($o)."</option>";
                }
              ?>
            </select>
          </div>
          <div>
            <label>Related Booking (optional)</label>
            <select name="booking_id">
              <option value="0">— None —</option>
              <?php if ($bookings): ?>
                <?php while($b = $bookings->fetch_assoc()): ?>
                  <option value="<?php echo (int)$b['id']; ?>" <?php echo ((int)$b['id']===$booking_id)?'selected':''; ?>>
                    <?php echo h($b['couple_name']).' ('.h($b['wedding_date']).')'; ?>
                  </option>
                <?php endwhile; ?>
              <?php endif; ?>
            </select>
          </div>
        </div>

        <div class="mt-3">
          <button class="btn btn-primary" type="submit"><?php echo ($id>0) ? 'Update' : 'Save'; ?></button>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
