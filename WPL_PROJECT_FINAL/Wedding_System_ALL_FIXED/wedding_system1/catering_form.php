<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Catering Form';
include 'includes/header.php';
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2>Catering Form</h2>
        <div class="muted">Same page for Add and Edit.</div>
      </div>
      <a class="btn btn-ghost" href="catering.php">← Back</a>
    </div>

<?php
$conn = db();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = null;

if ($id > 0) {
  $stmt = $conn->prepare("SELECT * FROM caterings WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  $data = $res->fetch_assoc();
  $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $catering_name = trim($_POST['catering_name'] ?? '');
  $menu_type = trim($_POST['menu_type'] ?? '');
  $price_per_guest = (int)($_POST['price_per_guest'] ?? 0);
  $contact = trim($_POST['contact'] ?? '');

  if ($catering_name === '' || $menu_type === '' || $price_per_guest <= 0) {
    echo '<div class="alert alert-error" style="display:block;margin-bottom:1rem;">Please fill required fields.</div>';
  } else {
    if ($id > 0) {
      $stmt = $conn->prepare("UPDATE caterings SET catering_name=?,menu_type=?,price_per_guest=?,contact=? WHERE id=?");
      $types = "ssis" . "i";
      $stmt->bind_param($types, $catering_name, $menu_type, $price_per_guest, $contact, $id);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Updated successfully.');
      $conn->close();
      redirect('catering.php');
    } else {
      $stmt = $conn->prepare("INSERT INTO caterings (catering_name, menu_type, price_per_guest, contact) VALUES (?,?,?,?)");
      $types = "ssis";
      $stmt->bind_param($types, $catering_name, $menu_type, $price_per_guest, $contact);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Added successfully.');
      $conn->close();
      redirect('catering.php');
    }
  }
}
?>

    <div class="summary-card">
      <form method="post">
        <div class="field-row">
          <div class="field-group">
            <label for="catering_name">Catering Name *</label>
            <input type="text" id="catering_name" name="catering_name" placeholder="e.g. ABC Caterers" value="<?php echo h($data['catering_name'] ?? ''); ?>" required>
          </div>

          <div class="field-group">
            <label for="menu_type">Menu Type *</label>
            <input type="text" id="menu_type" name="menu_type" placeholder="e.g. Desi / Continental" value="<?php echo h($data['menu_type'] ?? ''); ?>" required>
          </div></div>
<div class="field-row">
          <div class="field-group">
            <label for="price_per_guest">Price per Guest (Rs) *</label>
            <input type="number" id="price_per_guest" name="price_per_guest" placeholder="e.g. 1200" value="<?php echo h($data['price_per_guest'] ?? ''); ?>" required>
          </div>

          <div class="field-group">
            <label for="contact">Contact</label>
            <input type="text" id="contact" name="contact" placeholder="phone/email" value="<?php echo h($data['contact'] ?? ''); ?>" >
          </div></div>
        <button class="btn btn-primary" type="submit"><?php echo $id>0 ? 'Update' : 'Save'; ?></button>
      </form>
    </div>

<?php $conn->close(); ?>
  </div>
</section>


<?php include 'includes/footer.php'; ?>
