<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Event Form';
include 'includes/header.php';
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2><?php echo isset($_GET['id']) ? 'Edit Event' : 'Add Event'; ?></h2>
        <div class="muted">Select booking → add event details.</div>
      </div>
      <a class="btn btn-ghost" href="events.php">← Back</a>
    </div>

<?php
$conn = db();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = null;

$bookings = [];
$resB = $conn->query("SELECT id, couple_name FROM bookings ORDER BY id DESC");
while ($r = $resB->fetch_assoc()) { $bookings[] = $r; }

if ($id > 0) {
  $stmt = $conn->prepare("SELECT * FROM events WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  $data = $res->fetch_assoc();
  $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $booking_id = (int)($_POST['booking_id'] ?? 0);
  $event_type = trim($_POST['event_type'] ?? '');
  $event_date = trim($_POST['event_date'] ?? '');
  $start_time = trim($_POST['start_time'] ?? '');
  $end_time = trim($_POST['end_time'] ?? '');
  $location = trim($_POST['location'] ?? '');
  $notes = trim($_POST['notes'] ?? '');

  if ($booking_id<=0 || $event_type==='' || $event_date==='') {
    echo '<div class="alert alert-error" style="display:block;margin-bottom:1rem;">Please fill required fields.</div>';
  } else {
    if ($id > 0) {
      $stmt = $conn->prepare("UPDATE events SET booking_id=?, event_type=?, event_date=?, start_time=?, end_time=?, location=?, notes=? WHERE id=?");
      $stmt->bind_param("issssssi", $booking_id, $event_type, $event_date, $start_time, $end_time, $location, $notes, $id);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Event updated.');
      $conn->close();
      redirect('events.php');
    } else {
      $stmt = $conn->prepare("INSERT INTO events (booking_id,event_type,event_date,start_time,end_time,location,notes) VALUES (?,?,?,?,?,?,?)");
      $stmt->bind_param("issssss", $booking_id, $event_type, $event_date, $start_time, $end_time, $location, $notes);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Event added.');
      $conn->close();
      redirect('events.php');
    }
  }
}
?>

    <div class="summary-card">
      <?php if (count($bookings)===0): ?>
        <div class="alert alert-error" style="display:block;">
          No bookings found. Please <a href="booking_form.php"><strong>add a booking</strong></a> first.
        </div>
      <?php endif; ?>

      <form method="post">
        <div class="field-row">
          <div class="field-group">
            <label>Booking *</label>
            <select name="booking_id" required>
              <option value="">Select booking</option>
              <?php
                $selBooking = $data['booking_id'] ?? 0;
                foreach ($bookings as $b) {
                  $sel = ((int)$selBooking === (int)$b['id']) ? 'selected' : '';
                  echo '<option value="'.(int)$b['id'].'" '.$sel.'>'.h($b['couple_name']).' (ID '.(int)$b['id'].')</option>';
                }
              ?>
            </select>
          </div>

          <div class="field-group">
            <label>Event Type *</label>
            <input type="text" name="event_type" placeholder="e.g. Mehndi / Barat / Walima" value="<?php echo h($data['event_type'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="field-row">
          <div class="field-group">
            <label>Event Date *</label>
            <input type="date" name="event_date" value="<?php echo h($data['event_date'] ?? ''); ?>" required>
          </div>
          <div class="field-group">
            <label>Location</label>
            <input type="text" name="location" placeholder="e.g. Banquet Hall" value="<?php echo h($data['location'] ?? ''); ?>">
          </div>
        </div>

        <div class="field-row">
          <div class="field-group">
            <label>Start Time</label>
            <input type="time" name="start_time" value="<?php echo h($data['start_time'] ?? ''); ?>">
          </div>
          <div class="field-group">
            <label>End Time</label>
            <input type="time" name="end_time" value="<?php echo h($data['end_time'] ?? ''); ?>">
          </div>
        </div>

        <div class="field-group">
          <label>Notes</label>
          <textarea name="notes" placeholder="Extra notes..."><?php echo h($data['notes'] ?? ''); ?></textarea>
        </div>

        <button class="btn btn-primary" type="submit"><?php echo $id>0 ? 'Update Event' : 'Save Event'; ?></button>
      </form>
    </div>

<?php $conn->close(); ?>
  </div>
</section>


<?php include 'includes/footer.php'; ?>
