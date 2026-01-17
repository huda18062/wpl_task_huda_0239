<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Dashboard';
include 'includes/header.php';
?>

<section class="admin-wrap">
  <div class="container">
    <div class="section-heading">
      <span>Admin</span>
      <h2>Dashboard</h2>
      <p>Simple overview (counts from database).</p>
    </div>

<?php
$conn = db();
$totalBookings = $conn->query("SELECT COUNT(*) AS c FROM bookings")->fetch_assoc()['c'] ?? 0;
$today = date('Y-m-d');
$upcomingBookings = $conn->query("SELECT COUNT(*) AS c FROM bookings WHERE wedding_date >= '$today'")->fetch_assoc()['c'] ?? 0;
$totalRevenue = $conn->query("SELECT COALESCE(SUM(budget),0) AS s FROM bookings")->fetch_assoc()['s'] ?? 0;
$conn->close();
?>

    <div class="summary-card">
      <h3>Overall Metrics</h3>
      <div class="summary-stats">
        <div class="summary-stat"><span>Total bookings</span><strong><?php echo (int)$totalBookings; ?></strong></div>
        <div class="summary-stat"><span>Upcoming events</span><strong><?php echo (int)$upcomingBookings; ?></strong></div>
        <div class="summary-stat"><span>Total revenue (estimated)</span><strong><?php echo 'Rs ' . number_format((int)$totalRevenue); ?></strong></div>
      </div>
      <p class="mini-legend mt-2">This is a simple admin dashboard. You can add charts later.</p>
    </div>
  </div>
</section>


<?php include 'includes/footer.php'; ?>
