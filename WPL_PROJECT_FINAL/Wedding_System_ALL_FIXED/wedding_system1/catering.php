<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Catering';
include 'includes/header.php';
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2>Catering</h2>
        <div class="muted">Add, edit, delete in a beginner-friendly way.</div>
      </div>
      <a class="btn btn-primary" href="catering_form.php">+ Add New</a>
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
    $stmt = $conn->prepare("DELETE FROM caterings WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    flash_set('msg', 'Deleted successfully.');
    $conn->close();
    redirect('catering.php');
  }
}

$result = $conn->query("SELECT * FROM caterings ORDER BY id DESC");
?>

    <div class="summary-card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Catering</th>
              <th>Menu Type</th>
              <th>Price/Guest</th>
              <th>Contact</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo (int)$row['id']; ?></td>
              <td><?php echo h($row['catering_name']); ?></td>
              <td><?php echo h($row['menu_type']); ?></td>
              <td><?php echo h($row['price_per_guest']); ?></td>
              <td><?php echo h($row['contact']); ?></td>
              <td>
                <div class="input-inline">
                  <a class="btn btn-ghost" href="catering_form.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                  <a class="btn danger" href="catering.php?delete=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this item?');">Delete</a>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

<?php $conn->close(); ?>
  </div>
</section>


<?php include 'includes/footer.php'; ?>
