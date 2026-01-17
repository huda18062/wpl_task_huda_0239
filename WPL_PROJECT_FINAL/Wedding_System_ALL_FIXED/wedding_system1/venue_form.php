<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Venue Form';
include 'includes/header.php';
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2>Venue Form</h2>
        <div class="muted">Same page for Add and Edit.</div>
      </div>
      <a class="btn btn-ghost" href="venues.php">← Back</a>
    </div>

<?php
$conn = db();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = null;

if ($id > 0) {
  $stmt = $conn->prepare("SELECT * FROM venues WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  $data = $res->fetch_assoc();
  $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $venue_name = trim($_POST['venue_name'] ?? '');
  $city = trim($_POST['city'] ?? '');
  $capacity = (int)($_POST['capacity'] ?? 0);
  $price = (int)($_POST['price'] ?? 0);
  $contact = trim($_POST['contact'] ?? '');

  if ($venue_name === '' || $city === '' || $capacity <= 0 || $price <= 0) {
    echo '<div class="alert alert-error" style="display:block;margin-bottom:1rem;">Please fill required fields.</div>';
  } else {
    if ($id > 0) {
      $stmt = $conn->prepare("UPDATE venues SET venue_name=?,city=?,capacity=?,price=?,contact=? WHERE id=?");
      $types = "ssiis" . "i";
      $stmt->bind_param($types, $venue_name, $city, $capacity, $price, $contact, $id);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Updated successfully.');
      $conn->close();
      redirect('venues.php');
    } else {
      $stmt = $conn->prepare("INSERT INTO venues (venue_name, city, capacity, price, contact) VALUES (?,?,?,?,?)");
      $types = "ssiis";
      $stmt->bind_param($types, $venue_name, $city, $capacity, $price, $contact);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Added successfully.');
      $conn->close();
      redirect('venues.php');
    }
  }
}
?>

    <div class="summary-card">
      <form method="post">
        <div class="field-row">
          <div class="field-group">
            <label for="venue_name">Venue Name *</label>
            <input type="text" id="venue_name" name="venue_name" placeholder="e.g. Pearl Banquet" value="<?php echo h($data['venue_name'] ?? ''); ?>" required>
          </div>

          <div class="field-group">
            <label for="city">City *</label>
            <input type="text" id="city" name="city" placeholder="e.g. Karachi" value="<?php echo h($data['city'] ?? ''); ?>" required>
          </div></div>
<div class="field-row">
          <div class="field-group">
            <label for="capacity">Capacity *</label>
            <input type="number" id="capacity" name="capacity" placeholder="e.g. 500" value="<?php echo h($data['capacity'] ?? ''); ?>" required>
          </div>

          <div class="field-group">
            <label for="price">Price (Rs) *</label>
            <input type="number" id="price" name="price" placeholder="e.g. 250000" value="<?php echo h($data['price'] ?? ''); ?>" required>
          </div></div>
<div class="field-row">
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
