<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Booking Form';
include 'includes/header.php';
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2><?php echo isset($_GET['id']) ? 'Edit Booking' : 'Add Booking'; ?></h2>
        <div class="muted">Budget is auto-calculated in PHP (simple logic).</div>
      </div>
      <a class="btn btn-ghost" href="bookings.php">← Back</a>
    </div>

<?php
$conn = db();

$PACKAGE_PRICES = [
  'silver' => 300000,
  'gold' => 500000,
  'platinum' => 800000
];
$PER_GUEST_COST = 2000;
$ADDON_PRICE = 80000;

function calc_budget($package, $guests, $addonsCount, $PACKAGE_PRICES, $PER_GUEST_COST, $ADDON_PRICE) {
  $base = $PACKAGE_PRICES[$package] ?? 0;
  return $base + ($guests * $PER_GUEST_COST) + ($addonsCount * $ADDON_PRICE);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = null;

if ($id > 0) {
  $stmt = $conn->prepare("SELECT * FROM bookings WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  $data = $res->fetch_assoc();
  $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $couple_name = trim($_POST['couple_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $wedding_date = trim($_POST['wedding_date'] ?? '');
  $guests = (int)($_POST['guests'] ?? 0);
  $package_type = trim($_POST['package_type'] ?? '');
  $addons = $_POST['addons'] ?? [];
  if (!is_array($addons)) $addons = [];
  $addons_str = implode(', ', $addons);
  $notes = trim($_POST['notes'] ?? '');

  if ($couple_name==='' || $email==='' || $phone==='' || $wedding_date==='' || $guests<=0 || $package_type==='') {
    echo '<div class="alert alert-error" style="display:block;margin-bottom:1rem;">Please fill all required fields.</div>';
  } else {
    $budget = calc_budget($package_type, $guests, count($addons), $PACKAGE_PRICES, $PER_GUEST_COST, $ADDON_PRICE);

    if ($id > 0) {
      $stmt = $conn->prepare("UPDATE bookings SET couple_name=?, email=?, phone=?, wedding_date=?, guests=?, package_type=?, addons=?, budget=?, notes=? WHERE id=?");
      $stmt->bind_param("ssssissisi", $couple_name, $email, $phone, $wedding_date, $guests, $package_type, $addons_str, $budget, $notes, $id);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Booking updated.');
      $conn->close();
      redirect('bookings.php');
    } else {
      $stmt = $conn->prepare("INSERT INTO bookings (couple_name,email,phone,wedding_date,guests,package_type,addons,budget,notes) VALUES (?,?,?,?,?,?,?,?,?)");
      $stmt->bind_param("ssssissis", $couple_name, $email, $phone, $wedding_date, $guests, $package_type, $addons_str, $budget, $notes);
      $stmt->execute();
      $stmt->close();
      flash_set('msg', 'Booking added.');
      $conn->close();
      redirect('bookings.php');
    }
  }
}

$selectedAddons = [];
if ($data && !empty($data['addons'])) {
  $selectedAddons = array_map('trim', explode(',', $data['addons']));
}
?>

    <div class="summary-card">
      <form method="post">
        <div class="field-row">
          <div class="field-group">
            <label>Couple Name *</label>
            <input type="text" name="couple_name" placeholder="e.g. Ali & Ayesha" value="<?php echo h($data['couple_name'] ?? ''); ?>" required>
          </div>
          <div class="field-group">
            <label>Email *</label>
            <input type="email" name="email" placeholder="couple@example.com" value="<?php echo h($data['email'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="field-row">
          <div class="field-group">
            <label>Phone *</label>
            <input type="text" name="phone" placeholder="+92-300-1234567" value="<?php echo h($data['phone'] ?? ''); ?>" required>
          </div>
          <div class="field-group">
            <label>Wedding Date *</label>
            <input type="date" name="wedding_date" value="<?php echo h($data['wedding_date'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="field-row">
          <div class="field-group">
            <label>Guests *</label>
            <input type="number" name="guests" min="20" max="2000" step="10" placeholder="150" value="<?php echo h($data['guests'] ?? ''); ?>" required>
          </div>

          <div class="field-group">
            <label>Package *</label>
            <select name="package_type" required>
              <option value="">Select package</option>
              <?php
                $pkg = $data['package_type'] ?? '';
                foreach (['silver','gold','platinum'] as $p) {
                  $sel = ($pkg === $p) ? 'selected' : '';
                  echo "<option value=\"$p\" $sel>" . ucfirst($p) . "</option>";
                }
              ?>
            </select>
          </div>
        </div>

        <div class="field-group">
          <label>Add-ons</label>
          <div class="extras-grid">
            <?php
              $addonList = ['photography'=>'Photography','decor'=>'Decor','catering'=>'Catering','music'=>'Music/DJ'];
              foreach ($addonList as $key=>$label) {
                $checked = in_array($key, $selectedAddons) ? 'checked' : '';
                echo "<label><input type=\"checkbox\" name=\"addons[]\" value=\"$key\" $checked> $label</label>";
              }
            ?>
          </div>
          <p class="help-text mt-1">Each selected add-on adds Rs 80,000 (you can change in PHP).</p>
        </div>

        <div class="field-group">
          <label>Notes</label>
          <textarea name="notes" placeholder="Special requirements..."><?php echo h($data['notes'] ?? ''); ?></textarea>
        </div>

        <button class="btn btn-primary" type="submit"><?php echo $id>0 ? 'Update Booking' : 'Save Booking'; ?></button>
      </form>

      <p class="mini-legend mt-2">
        <strong>Budget Logic:</strong> base package + (guests × 2000) + (addons × 80000).
      </p>
    </div>

<?php $conn->close(); ?>
  </div>
</section>


<?php include 'includes/footer.php'; ?>
