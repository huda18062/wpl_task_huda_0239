<?php
if (!isset($page_title)) { $page_title = "Wedding Management System"; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .page-header{display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1rem;}
    .page-header h2{margin:0;}
    .admin-wrap{padding:2.5rem 0;}
    .input-inline{display:flex;gap:0.75rem;flex-wrap:wrap;align-items:center;}
    .danger{background:#ff5a7a;color:#fff;box-shadow:none;}
    .danger:hover{transform:translateY(-1px);}
    .muted{color:#a198a8;font-size:0.85rem;}
  
    .cards-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;margin-bottom:1rem;}
    .big{font-size:2rem;font-weight:700;margin-top:0.25rem;}
</style>
</head>
<body>
<header>
  <div class="container">
    <nav class="nav">
      <div class="nav-logo">
        <div class="nav-logo-icon">💍</div>
        <span>Wedding System</span>
      </div>

      <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="bookings.php">Bookings</a>
        <a href="venues.php">Venues</a>
        <a href="catering.php">Catering</a>
        <a href="events.php">Events</a>
        <a href="vendors.php">Vendors</a>
        <a href="guests.php">Guests</a>
        <a href="payments.php">Payments</a>
        <a href="reports.php">Reports</a>
      </div>

      <div class="nav-cta">
        <a class="btn btn-primary" href="booking_form.php">+ Add Booking</a>
      </div>

      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">☰</button>
    </nav>

    <div class="nav-mobile" id="navMobile">
      <a href="index.php">Home</a>
      <a href="dashboard.php">Dashboard</a>
      <a href="bookings.php">Bookings</a>
      <a href="venues.php">Venues</a>
      <a href="catering.php">Catering</a>
      <a href="events.php">Events</a>
      <a href="vendors.php">Vendors</a>
      <a href="guests.php">Guests</a>
      <a href="payments.php">Payments</a>
      <a href="reports.php">Reports</a>
    </div>
  </div>
</header>
