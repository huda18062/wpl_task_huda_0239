<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Bookings';
include 'includes/header.php';
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2>Bookings</h2>
        <div class="muted">Full CRUD: Add / Edit / Delete (database).</div>
      </div>
      <a class="btn btn-primary" href="booking_form.php">+ Add Booking</a>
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
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    flash_set('msg', 'Booking deleted.');
    $conn->close();
    redirect('bookings.php');
  }
}

$result = $conn->query("SELECT * FROM bookings ORDER BY id DESC");
?>

    <div class="summary-card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Couple</th>
              <th>Date</th>
              <th>Guests</th>
              <th>Package</th>
              <th>Add-ons</th>
              <th>Budget</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo (int)$row['id']; ?></td>
              <td><?php echo h($row['couple_name']); ?></td>
              <td><?php echo h($row['wedding_date']); ?></td>
              <td><?php echo (int)$row['guests']; ?></td>
              <td><?php echo h(ucfirst($row['package_type'])); ?></td>
              <td><?php echo h($row['addons'] ?: '—'); ?></td>
              <td><?php echo 'Rs ' . number_format((int)$row['budget']); ?></td>
              <td>
                <div class="input-inline">
                  <a class="btn btn-ghost" href="booking_form.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                  <a class="btn danger" href="bookings.php?delete=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this booking?');">Delete</a>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <p class="mini-legend mt-2">
        All data is coming from MySQL (phpMyAdmin).
      </p>
    </div>

<?php $conn->close(); ?>
  </div>
</section>


<?php include 'includes/footer.php'; ?>
