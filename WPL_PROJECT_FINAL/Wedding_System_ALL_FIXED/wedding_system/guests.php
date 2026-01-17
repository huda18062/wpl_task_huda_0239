<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Guests';
include 'includes/header.php';

$msg = flash_get('msg');
if ($msg) {
  echo '<div class="alert alert-success" style="display:block;margin:1rem auto;max-width:1100px;">'.h($msg).'</div>';
}

$conn = db();

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM guests WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    flash_set('msg', 'Guest deleted successfully.');
    redirect('guests.php');
  }
}

$sql = "SELECT g.*, b.couple_name 
        FROM guests g 
        LEFT JOIN bookings b ON g.booking_id = b.id
        ORDER BY g.id DESC";
$res = $conn->query($sql);
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2>Guests</h2>
        <div class="muted">Add, edit, delete guests with invitation status.</div>
      </div>
      <a class="btn btn-primary" href="guest_form.php">+ Add New</a>
    </div>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Guest Name</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Booking</th>
            <th>Created</th>
            <th style="width:160px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($res && $res->num_rows > 0): ?>
            <?php while($row = $res->fetch_assoc()): ?>
              <tr>
                <td><?php echo (int)$row['id']; ?></td>
                <td><?php echo h($row['guest_name']); ?></td>
                <td><?php echo h($row['phone']); ?></td>
                <td><span class="badge"><?php echo h($row['status']); ?></span></td>
                <td><?php echo h($row['couple_name'] ?? '—'); ?></td>
                <td><?php echo h($row['created_at']); ?></td>
                <td>
                  <a class="btn btn-small" href="guest_form.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                  <a class="btn btn-small danger" href="guests.php?delete=<?php echo (int)$row['id']; ?>"
                     onclick="return confirm('Delete this guest?');">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" class="muted">No guests found. Click “Add New”.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
