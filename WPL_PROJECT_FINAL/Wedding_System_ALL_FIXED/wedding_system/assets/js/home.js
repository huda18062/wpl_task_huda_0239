// ====== BOOKING LOGIC ======
    const bookingForm = document.getElementById('bookingForm');
    const alertSuccess = document.getElementById('formAlertSuccess');
    const alertError = document.getElementById('formAlertError');

    const summaryPackage = document.getElementById('summaryPackage');
    const summaryAddons = document.getElementById('summaryAddons');
    const summaryBudget = document.getElementById('summaryBudget');

    const metricTotalBookings = document.getElementById('metricTotalBookings');
    const metricUpcomingBookings = document.getElementById('metricUpcomingBookings');
    const metricTotalRevenue = document.getElementById('metricTotalRevenue');

    const statUpcoming = document.getElementById('statUpcoming');
    const statRevenue = document.getElementById('statRevenue');
    const statGuests = document.getElementById('statGuests');

    const heroBadgesContainer = document.getElementById('heroBadges');
    const bookingTableBody = document.getElementById('bookingTableBody');

    // Price configuration (you can change for your case)
    const PACKAGE_PRICES = {
      silver: 300000,
      gold: 500000,
      platinum: 800000
    };
    const PER_GUEST_COST = 2000;
    const ADDON_PRICE = 80000;

    let bookings = [];

    // For demo: add a sample booking on page load
    function addInitialBookings() {
      const today = new Date();
      const sample1 = {
        coupleName: 'Hassan & Maria',
        email: 'demo1@example.com',
        phone: '+92-300-1234567',
        date: new Date(today.getFullYear(), today.getMonth(), today.getDate() + 20),
        guests: 200,
        packageType: 'gold',
        addons: ['photography', 'decor', 'catering'],
        budget: calculateBudget('gold', 200, ['photography', 'decor', 'catering'])
      };

      const sample2 = {
        coupleName: 'Usman & Sara',
        email: 'demo2@example.com',
        phone: '+92-333-9876543',
        date: new Date(today.getFullYear(), today.getMonth() + 1, today.getDate() + 5),
        guests: 120,
        packageType: 'silver',
        addons: ['decor'],
        budget: calculateBudget('silver', 120, ['decor'])
      };

      bookings.push(sample1, sample2);
      updateUI();
    }

    // Budget calculation
    function calculateBudget(packageType, guests, addonsArray) {
      const base = PACKAGE_PRICES[packageType] || 0;
      const guestCost = guests * PER_GUEST_COST;
      const addonsCost = (addonsArray ? addonsArray.length : 0) * ADDON_PRICE;
      return base + guestCost + addonsCost;
    }

    // Format currency (Rs) with commas
    function formatCurrency(value) {
      return 'Rs ' + value.toLocaleString('en-PK');
    }

    // Handle form submit
    bookingForm.addEventListener('submit', function (e) {
      e.preventDefault();

      // Simple validation
      const coupleName = document.getElementById('coupleName').value.trim();
      const email = document.getElementById('email').value.trim();
      const phone = document.getElementById('phone').value.trim();
      const dateStr = document.getElementById('weddingDate').value;
      const guests = parseInt(document.getElementById('guests').value, 10);
      const packageType = document.getElementById('package').value;
      const notes = document.getElementById('notes').value.trim();

      const extrasCheckboxes = document.querySelectorAll('.extra');
      const selectedAddons = [];
      extrasCheckboxes.forEach(cb => {
        if (cb.checked) selectedAddons.push(cb.value);
      });

      if (!coupleName || !email || !phone || !dateStr || !guests || !packageType) {
        showAlert(alertError);
        return;
      }

      const date = new Date(dateStr);
      if (isNaN(date.getTime())) {
        showAlert(alertError);
        return;
      }

      const budget = calculateBudget(packageType, guests, selectedAddons);

      // Update summary card for this booking
      summaryPackage.textContent = packageType.charAt(0).toUpperCase() + packageType.slice(1);
      summaryAddons.textContent = selectedAddons.length + ' selected';
      summaryBudget.textContent = formatCurrency(budget);

      // Save booking in our in-memory array
      bookings.push({
        coupleName,
        email,
        phone,
        date,
        guests,
        packageType,
        addons: selectedAddons,
        budget,
        notes
      });

      updateUI();
      showAlert(alertSuccess);
      bookingForm.reset();
    });

    function showAlert(element) {
      // Hide both first
      alertSuccess.style.display = 'none';
      alertError.style.display = 'none';

      element.style.display = 'block';
      setTimeout(() => {
        element.style.display = 'none';
      }, 3000);
    }

    // Update entire UI: table, stats, hero card
    function updateUI() {
      renderBookingsTable();
      updateMetrics();
      updateHeroCard();
    }

    function renderBookingsTable() {
      bookingTableBody.innerHTML = '';

      if (bookings.length === 0) {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 7;
        td.textContent = 'No bookings yet. Use the form above to create one.';
        tr.appendChild(td);
        bookingTableBody.appendChild(tr);
        return;
      }

      const today = new Date();

      bookings.forEach(booking => {
        const tr = document.createElement('tr');

        const tdCouple = document.createElement('td');
        tdCouple.textContent = booking.coupleName;

        const tdDate = document.createElement('td');
        tdDate.textContent = booking.date.toLocaleDateString('en-GB');

        const tdGuests = document.createElement('td');
        tdGuests.textContent = booking.guests;

        const tdPackage = document.createElement('td');
        tdPackage.textContent = booking.packageType.charAt(0).toUpperCase() + booking.packageType.slice(1);

        const tdAddons = document.createElement('td');
        tdAddons.textContent = booking.addons.length ? booking.addons.join(', ') : '—';

        const tdBudget = document.createElement('td');
        tdBudget.textContent = booking.budget.toLocaleString('en-PK');

        const tdStatus = document.createElement('td');
        const span = document.createElement('span');

        const daysDiff = Math.round((booking.date - today) / (1000 * 60 * 60 * 24));
        if (daysDiff >= 0 && daysDiff <= 14) {
          span.textContent = 'Soon (' + daysDiff + ' days left)';
          span.className = 'tag-pill tag-pill-soon';
        } else if (daysDiff > 14) {
          span.textContent = 'Upcoming';
          span.className = 'tag-pill';
        } else {
          span.textContent = 'Completed';
          span.className = 'tag-pill';
          span.style.opacity = 0.7;
        }
        tdStatus.appendChild(span);

        tr.appendChild(tdCouple);
        tr.appendChild(tdDate);
        tr.appendChild(tdGuests);
        tr.appendChild(tdPackage);
        tr.appendChild(tdAddons);
        tr.appendChild(tdBudget);
        tr.appendChild(tdStatus);

        bookingTableBody.appendChild(tr);
      });
    }

    function updateMetrics() {
      const today = new Date();
      let totalBookings = bookings.length;
      let upcoming = 0;
      let totalRevenue = 0;
      let totalGuests = 0;

      bookings.forEach(b => {
        totalRevenue += b.budget;
        totalGuests += b.guests;

        if (b.date >= today) {
          upcoming++;
        }
      });

      metricTotalBookings.textContent = totalBookings;
      metricUpcomingBookings.textContent = upcoming;
      metricTotalRevenue.textContent = formatCurrency(totalRevenue);

      statUpcoming.textContent = upcoming;
      statRevenue.textContent = formatCurrency(totalRevenue);
      statGuests.textContent = totalGuests;
    }

    function updateHeroCard() {
      heroBadgesContainer.innerHTML = '';

      if (bookings.length === 0) {
        const span = document.createElement('span');
        span.className = 'hero-badge';
        span.textContent = 'No bookings yet — create your first one below.';
        heroBadgesContainer.appendChild(span);
        return;
      }

      // Sort bookings by date to find the next wedding
      const today = new Date();
      const upcomingBookings = bookings
        .filter(b => b.date >= today)
        .sort((a, b) => a.date - b.date);

      const next = upcomingBookings[0] || bookings[0];

      const badge1 = document.createElement('span');
      badge1.className = 'hero-badge';
      badge1.textContent = 'Next: ' + next.coupleName + ' (' + next.date.toLocaleDateString('en-GB') + ')';

      const badge2 = document.createElement('span');
      badge2.className = 'hero-badge';
      badge2.textContent = next.guests + ' guests • ' +
        next.packageType.charAt(0).toUpperCase() + next.packageType.slice(1) + ' package';

      heroBadgesContainer.appendChild(badge1);
      heroBadgesContainer.appendChild(badge2);
    }

    // Initialize with sample data for demo
    addInitialBookings();
