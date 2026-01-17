<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Events';
include 'includes/header.php';
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2>Events</h2>
        <div class="muted">Events are linked with a Booking (booking_id).</div>
      </div>
      <a class="btn btn-primary" href="event_form.php">+ Add Event</a>
    </div>

<?php
$msg = flash_get('msg');
if ($msg) {
  echo '<div class="alert alert-success" style="display:block;margin-bottom:1rem;">'.h($msg).'</div>';
}

$conn = db();

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    flash_set('msg', 'Event deleted.');
    $conn->close();
    redirect('events.php');
  }
}

$sql = "SELECT e.*, b.couple_name
        FROM events e
        JOIN bookings b ON b.id = e.booking_id
        ORDER BY e.id DESC";
$result = $conn->query($sql);
?>

    <div class="summary-card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Booking</th>
              <th>Event Type</th>
              <th>Date</th>
              <th>Time</th>
              <th>Location</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo (int)$row['id']; ?></td>
              <td><?php echo h($row['couple_name']); ?></td>
              <td><?php echo h($row['event_type']); ?></td>
              <td><?php echo h($row['event_date']); ?></td>
              <td>
                <?php
                  $t1 = $row['start_time'] ? substr($row['start_time'],0,5) : '';
                  $t2 = $row['end_time'] ? substr($row['end_time'],0,5) : '';
                  echo h(trim($t1 . ' - ' . $t2, ' -'));
                ?>
              </td>
              <td><?php echo h($row['location'] ?: '—'); ?></td>
              <td>
                <div class="input-inline">
                  <a class="btn btn-ghost" href="event_form.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                  <a class="btn danger" href="events.php?delete=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this event?');">Delete</a>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <p class="mini-legend mt-2">
        First add a booking, then add events (Mehndi, Barat, Walima etc).
      </p>
    </div>

<?php $conn->close(); ?>
  </div>
</section>


<?php include 'includes/footer.php'; ?>
