<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Vendor Form';
include 'includes/header.php';
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2>Vendor Form</h2>
        <div class="muted">Same page for Add and Edit.</div>
      </div>
      <a class="btn btn-ghost" href="vendors.php">← Back</a>
    </div>

<?php
$conn = db();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = null;

if ($id > 0) {
  $stmt = $conn->prepare("SELECT * FROM vendors WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  $data = $res->fetch_assoc();
  $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $vendor_name = trim($_POST['vendor_name'] ?? '');
  $service_type = trim($_POST['service_type'] ?? '');
  $price = (int)($_POST['price'] ?? 0);
  $contact = trim($_POST['contact'] ?? '');

  if ($vendor_name === '' || $service_type === '' || $price <= 0) {
    echo '<div class="alert alert-error" style="display:block;margin-bottom:1rem;">Please fill required fields.</div>';
  } else {
    if ($id > 0) {
      $stmt = $conn->prepare("UPDATE vendors SET vendor_name=?,service_type=?,price=?,contact=? WHERE id=?");
      $types = "ssis" . "i";
      $stmt->bind_param($types, $vendor_name, $service_type, $price, $contact, $id);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Updated successfully.');
      $conn->close();
      redirect('vendors.php');
    } else {
      $stmt = $conn->prepare("INSERT INTO vendors (vendor_name, service_type, price, contact) VALUES (?,?,?,?)");
      $types = "ssis";
      $stmt->bind_param($types, $vendor_name, $service_type, $price, $contact);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Added successfully.');
      $conn->close();
      redirect('vendors.php');
    }
  }
}
?>

    <div class="summary-card">
      <form method="post">
        <div class="field-row">
          <div class="field-group">
            <label for="vendor_name">Vendor Name *</label>
            <input type="text" id="vendor_name" name="vendor_name" placeholder="e.g. Ali Photography" value="<?php echo h($data['vendor_name'] ?? ''); ?>" required>
          </div>

          <div class="field-group">
            <label for="service_type">Service Type *</label>
            <input type="text" id="service_type" name="service_type" placeholder="e.g. Photography / Decor" value="<?php echo h($data['service_type'] ?? ''); ?>" required>
          </div></div>
<div class="field-row">
          <div class="field-group">
            <label for="price">Price (Rs) *</label>
            <input type="number" id="price" name="price" placeholder="e.g. 100000" value="<?php echo h($data['price'] ?? ''); ?>" required>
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
