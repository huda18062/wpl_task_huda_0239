<?php
session_start();
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Wedding Management System - Home';
include 'includes/header.php';
?>
<!-- ====== HERO ====== -->
  <section class="hero" id="hero">
    <div class="container hero-grid">
      <div>
        <div class="badge">
          <span class="badge-dot"></span>
           Wedding Management System
        </div>
        <h1 class="hero-title">Plan, Track & Manage Your Dream Wedding in One Place.</h1>
        <p class="hero-subtitle">
          This prototype demonstrates a modern wedding management system where students can manage bookings,
          estimate budgets, and organize vendors — all from a single responsive web interface.
        </p>
        <p class="hero-tagline">
          Use this as your base project and extend it with a real database, authentication, or an admin panel.
        </p>

        <div class="hero-actions">
          <button class="btn btn-primary" onclick="scrollToPlanner()">Start Planning</button>
          <a href="#bookings" class="btn btn-ghost">View Demo Bookings</a>
        </div>

        <div class="hero-meta">
          <div><strong>05+</strong> Core modules (planning, budget, bookings)</div>
          <div><strong>100% Responsive</strong> — Works on laptop & mobile</div>
        </div>
      </div>

      <div class="hero-right">
        <div class="hero-card">
          <h3>Next Wedding Overview</h3>
          <p>Quick summary of upcoming weddings currently managed in the system.</p>

          <div class="hero-badges" id="heroBadges">
            <!-- Filled by JS -->
          </div>

          <div class="hero-mini-stats">
            <div>
              <span>Upcoming weddings</span>
              <strong id="statUpcoming">0</strong>
            </div>
            <div>
              <span>Estimated revenue</span>
              <strong id="statRevenue">Rs 0</strong>
            </div>
            <div>
              <span>Guests managed</span>
              <strong id="statGuests">0</strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ====== SERVICES ====== -->
  <section id="services">
    <div class="container">
      <div class="section-heading">
        <span>Modules & Features</span>
        <h2>What This Wedding Management System Covers</h2>
        <p>
          You can present these cards as different modules in your university project: planning, venue management,
          vendor coordination, and real-time budget estimation.
        </p>
      </div>

      <div class="cards-grid">
        <div class="card">
          <div class="card-icon">📅</div>
          <h3>Event Planning</h3>
          <p>
            Capture key wedding details such as couple names, dates, guests and packages,
            then store them as structured bookings in the system.
          </p>
          <p class="card-footer-text">Form → Validation → Storage (in-memory / localStorage).</p>
        </div>

        <div class="card">
          <div class="card-icon">🏛️</div>
          <h3>Venue & Vendor Mapping</h3>
          <p>
            Extend the system with venue lists, decoration themes, catering, photography, and other vendors
            mapped to each booking.
          </p>
          <p class="card-footer-text">Good for demonstrating relationships between entities.</p>
        </div>

        <div class="card">
          <div class="card-icon">💰</div>
          <h3>Budget Estimation</h3>
          <p>
            Dynamic price calculation based on package type, guest count and selected add-on services
            like photography or live music.
          </p>
          <p class="card-footer-text">Demonstrates basic business logic in JavaScript.</p>
        </div>

        <div class="card">
          <div class="card-icon">📊</div>
          <h3>Dashboard Overview</h3>
          <p>
            Summary cards display total bookings, upcoming events and total revenue — looking like a small
            admin dashboard for your viva.
          </p>
          <p class="card-footer-text">You can connect this later to real charts.</p>
        </div>

        <div class="card">
          <div class="card-icon">👥</div>
          <h3>Client Management</h3>
          <p>
            Store contact information of couples, special notes and requirements to simulate a real CRM-style
            wedding planner system.
          </p>
          <p class="card-footer-text">Demonstrates CRUD-style functionality.</p>
        </div>

        <div class="card">
          <div class="card-icon">🛠️</div>
          <h3>Easy to Extend</h3>
          <p>
            The code is written in clean HTML, CSS and JavaScript so you can easily attach PHP, Node.js or any
            backend later for your final submission.
          </p>
          <p class="card-footer-text">Good base for further development.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ====== PLANNER / FORM ====== -->
  <section id="planner">
    <div class="container">
      <div class="section-heading">
        <span>Plan a Wedding</span>
        <h2>Create a New Wedding Booking</h2>
        <p>
          Fill in the details below to create a demo booking. The system will calculate an estimated budget
          and add the booking to the table automatically.
        </p>
      </div>

      <div class="planner-layout">
        <!-- LEFT: FORM -->
        <div>
          <div id="formAlertSuccess" class="alert alert-success">
            Booking created successfully and added to the list below.
          </div>
          <div id="formAlertError" class="alert alert-error">
            Please fill in all required fields correctly.
          </div>

          <form id="bookingForm">
            <div class="field-row">
              <div class="field-group">
                <label for="coupleName">Couple Name *</label>
                <input type="text" id="coupleName" placeholder="e.g. Ali & Ayesha" required>
              </div>

              <div class="field-group">
                <label for="email">Contact Email *</label>
                <input type="email" id="email" placeholder="e.g. couple@example.com" required>
              </div>
            </div>

            <div class="field-row">
              <div class="field-group">
                <label for="phone">Phone *</label>
                <input type="tel" id="phone" placeholder="+92-300-1234567" required>
              </div>

              <div class="field-group">
                <label for="weddingDate">Wedding Date *</label>
                <input type="date" id="weddingDate" required>
              </div>
            </div>

            <div class="field-row">
              <div class="field-group">
                <label for="guests">Guest Count *</label>
                <input type="number" id="guests" min="20" max="2000" step="10" placeholder="e.g. 150" required>
              </div>

              <div class="field-group">
                <label for="package">Package *</label>
                <select id="package" required>
                  <option value="">Select a package</option>
                  <option value="silver">Silver — Basic Ceremony</option>
                  <option value="gold">Gold — Ceremony + Reception</option>
                  <option value="platinum">Platinum — Full Wedding Weekend</option>
                </select>
              </div>
            </div>

            <div class="field-group">
              <label>Add-on Services</label>
              <div class="extras-grid">
                <label><input type="checkbox" value="photography" class="extra"> Photography & Videography</label>
                <label><input type="checkbox" value="decor" class="extra"> Premium Decor & Stage</label>
                <label><input type="checkbox" value="catering" class="extra"> Signature Catering Menu</label>
                <label><input type="checkbox" value="music" class="extra"> Live Music / DJ</label>
              </div>
              <p class="help-text mt-1">
                These add-ons will increase the estimated budget, which you can showcase in your demo.
              </p>
            </div>

            <div class="field-group">
              <label for="notes">Special Requirements (optional)</label>
              <textarea id="notes" placeholder="e.g. Outdoor garden theme, halal-only menu, separate seating, etc."></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Booking & Calculate Budget</button>
          </form>
        </div>

        <!-- RIGHT: SUMMARY -->
        <div class="summary-card">
          <h3>Booking Summary (for this entry)</h3>
          <div class="summary-stats">
            <div class="summary-stat">
              <span>Base package</span>
              <strong id="summaryPackage">—</strong>
            </div>
            <div class="summary-stat">
              <span>Add-ons</span>
              <strong id="summaryAddons">0</strong>
            </div>
            <div class="summary-stat">
              <span>Estimated budget</span>
              <strong id="summaryBudget">Rs 0</strong>
            </div>
          </div>
          <p class="mini-legend">
            <strong>Rules (sample logic for viva):</strong><br>
            • Silver: Rs 300,000 base<br>
            • Gold: Rs 500,000 base<br>
            • Platinum: Rs 800,000 base<br>
            • Per guest cost: Rs 2,000<br>
            • Add-ons: each Rs 80,000 (photography, decor, catering, music)
          </p>
          <p class="mini-legend mt-3">
            You can easily change these values in the JavaScript section to match your own case study or country.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ====== BOOKINGS TABLE / DASHBOARD ====== -->
  <section id="bookings">
    <div class="container">
      <div class="section-heading">
        <span>Dashboard</span>
        <h2>All Bookings in the System</h2>
        <p>
          Every time you submit the form above, a new booking is added here. Use this table to demonstrate
          how your system stores and displays wedding data.
        </p>
      </div>

      <div class="summary-card">
        <h3>Overall Metrics</h3>
        <div class="summary-stats">
          <div class="summary-stat">
            <span>Total bookings</span>
            <strong id="metricTotalBookings">0</strong>
          </div>
          <div class="summary-stat">
            <span>Upcoming events</span>
            <strong id="metricUpcomingBookings">0</strong>
          </div>
          <div class="summary-stat">
            <span>Total revenue (estimated)</span>
            <strong id="metricTotalRevenue">Rs 0</strong>
          </div>
        </div>

        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>Couple</th>
                <th>Date</th>
                <th>Guests</th>
                <th>Package</th>
                <th>Add-ons</th>
                <th>Budget (Rs)</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="bookingTableBody">
              <!-- Filled by JS -->
            </tbody>
          </table>
        </div>

        <p class="mini-legend mt-2">
          Tip for your presentation: explain this as a simplified admin view. In a full system, you could add
          editing, deletion, login, and database integration here.
        </p>
      </div>
    </div>
  </section>

  <!-- ====== CONTACT / FOOTER ====== -->
  <section id="contact">
    <div class="container">
      <div class="section-heading">
        <span>Contact</span>
        <h2>Demo Contact Section</h2>
        <p>
          Use this section to simulate communication between clients and the wedding planner. You can connect
          it to PHP / email later if required.
        </p>
      </div>

      <div class="contact-grid">
        <div class="contact-card">
          <h3>Send Us a Message</h3>
          <p class="mt-2" style="font-size:0.9rem;">
            For the university prototype, you can simply validate this form on the frontend. In a real system,
            this could save to a database or send an email notification.
          </p>

          <form class="mt-3" onsubmit="event.preventDefault(); alert('Demo only – connect to backend/email later.');">
            <div class="field-group">
              <label for="contactName">Full Name</label>
              <input type="text" id="contactName" placeholder="Your name">
            </div>
            <div class="field-group">
              <label for="contactEmail">Email</label>
              <input type="email" id="contactEmail" placeholder="Your email">
            </div>
            <div class="field-group">
              <label for="contactMessage">Message</label>
              <textarea id="contactMessage" placeholder="Tell us about your wedding plans..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit (Demo)</button>
          </form>
        </div>

        <div class="contact-info">
          <div class="contact-info-item">
           
          </div>

          <div class="contact-info-item mt-3">
            <div class="contact-info-label">Example Contact Details</div>
            <p>
              WeddingSystem – Demo Wedding Planner<br>
              Email: info@weddingsys.demo<br>
              Phone: +92-300-0000000<br>
            </p>
          </div>

          <div class="contact-info-item mt-3">
            <div class="contact-info-label">How to Extend</div>
            <p>
              • Add login for admin and clients<br>
              • Store bookings in a database<br>
              • Build pages for venues, vendors and payment tracking<br>
              • Integrate calendar view for all weddings.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  

  <!-- ====== JAVASCRIPT ====== -->
<script src='assets/js/home.js'></script>

<?php include 'includes/footer.php'; ?>
