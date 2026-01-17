<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Reports';
include 'includes/header.php';

$conn = db();

$counts = [
  'bookings' => 0,
  'venues' => 0,
  'vendors' => 0,
  'events' => 0,
  'guests' => 0,
  'payments' => 0
];

foreach ($counts as $k => $_) {
  $r = $conn->query("SELECT COUNT(*) AS c FROM $k");
  if ($r) { $counts[$k] = (int)$r->fetch_assoc()['c']; }
}

$sumPaid = 0;
$r2 = $conn->query("SELECT COALESCE(SUM(amount),0) AS s FROM payments WHERE status IN ('Paid','Partial')");
if ($r2) { $sumPaid = (int)$r2->fetch_assoc()['s']; }

$upcoming = $conn->query("SELECT id, couple_name, wedding_date, guests, package_type FROM bookings WHERE wedding_date >= CURDATE() ORDER BY wedding_date ASC LIMIT 8");
?>

<section class="admin-wrap">
  <div class="container">
    <div class="page-header">
      <div>
        <h2>Reports</h2>
        <div class="muted">Quick summary of your wedding management data.</div>
      </div>
    </div>

    <div class="cards-grid">
      <div class="summary-card"><h3>Total Bookings</h3><div class="big"><?php echo $counts['bookings']; ?></div></div>
      <div class="summary-card"><h3>Total Guests</h3><div class="big"><?php echo $counts['guests']; ?></div></div>
      <div class="summary-card"><h3>Total Payments</h3><div class="big">Rs <?php echo $sumPaid; ?></div></div>
      <div class="summary-card"><h3>Vendors</h3><div class="big"><?php echo $counts['vendors']; ?></div></div>
    </div>

    <div class="mt-3"></div>

    <div class="summary-card">
      <h3>Upcoming Weddings</h3>
      <div class="muted">Next 8 bookings by date.</div>
      <div class="table-wrap mt-2">
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Couple</th>
              <th>Date</th>
              <th>Guests</th>
              <th>Package</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($upcoming && $upcoming->num_rows > 0): ?>
              <?php while($b = $upcoming->fetch_assoc()): ?>
                <tr>
                  <td><?php echo (int)$b['id']; ?></td>
                  <td><?php echo h($b['couple_name']); ?></td>
                  <td><?php echo h($b['wedding_date']); ?></td>
                  <td><?php echo (int)$b['guests']; ?></td>
                  <td><?php echo h($b['package_type']); ?></td>
                  <td><a class="btn btn-small" href="booking_form.php?id=<?php echo (int)$b['id']; ?>">Open</a></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="6" class="muted">No upcoming bookings.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
