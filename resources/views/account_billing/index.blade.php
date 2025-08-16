@extends('layouts.app')
@section('content')

  <h1 class="mb-4 text-center">My Profile & Subscription</h1>

  <div class="row g-5">

    <!-- Profile Section -->
    <section class="col-lg-5">
      <h2>My Profile</h2>
      <form id="profileForm" class="bg-white p-4 rounded shadow-sm" novalidate>
        <div class="mb-4 text-center">
          <label for="avatarInput" class="avatar-wrapper" tabindex="0" role="button" aria-label="Change avatar">
            <img src="https://i.pravatar.cc/150?u=user" alt="User Avatar" id="avatarPreview" />
            <div class="avatar-overlay"><i class="bi bi-camera"></i> Change</div>
            <input type="file" accept="image/*" id="avatarInput" class="d-none" />
          </label>
        </div>

        <div class="mb-3">
          <label for="profileName" class="form-label">Full Name *</label>
          <input type="text" id="profileName" class="form-control" required aria-required="true" aria-describedby="nameHelp" />
          <div class="invalid-feedback">Please enter your full name.</div>
          <div id="nameHelp" class="form-text">Your display name.</div>
        </div>

        <div class="mb-3">
          <label for="profileEmail" class="form-label">Email *</label>
          <input type="email" id="profileEmail" class="form-control" required aria-required="true" />
          <div class="invalid-feedback">Please enter a valid email address.</div>
        </div>

        <button type="submit" class="btn btn-primary w-100">Save Profile</button>
      </form>
    </section>

    <!-- Subscription Section -->
    <section class="col-lg-7">
      <h2>Subscription Plan</h2>
      <div class="bg-white p-4 rounded shadow-sm mb-5" id="subscriptionDetails" aria-live="polite" aria-atomic="true">
        <h3 id="currentPlan" class="fw-semibold mb-3">Free Plan</h3>
        <p class="mb-2">Current plan with basic features and limited usage.</p>
        <div class="d-flex gap-3 flex-wrap">
          <button class="btn btn-success" id="upgradeBtn" aria-label="Upgrade subscription plan">Upgrade Plan</button>
          <button class="btn btn-outline-secondary" id="downgradeBtn" aria-label="Downgrade subscription plan" disabled>Downgrade Plan</button>
        </div>
      </div>

      <h2>Invoices & Payment History</h2>
      <div class="table-responsive mb-5">
        <table class="table table-striped" id="invoicesTable" aria-label="Invoices and payment history">
          <thead class="table-primary">
            <tr>
              <th scope="col">Date</th>
              <th scope="col">Amount</th>
              <th scope="col">Invoice</th>
            </tr>
          </thead>
          <tbody>
            <!-- dynamically filled -->
          </tbody>
        </table>
      </div>

      <h2>Usage Limits</h2>
      <div class="mb-4" id="usageLimits">
        <!-- dynamically filled -->
      </div>

      <div class="mb-4">
        <button class="btn btn-danger w-100" id="cancelSubscriptionBtn" aria-label="Cancel or pause subscription">Cancel / Pause Subscription</button>
      </div>
    </section>
  </div>

  <!-- Cancel/Pause Confirmation Modal -->
  <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="cancelModalLabel">Confirm Cancellation</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to pause or cancel your subscription? You can reactivate anytime.</p>
          <div class="form-check mb-3">
            <input class="form-check-input" type="radio" name="cancelOption" id="pauseOption" value="pause" checked />
            <label class="form-check-label" for="pauseOption">Pause Subscription</label>
          </div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="radio" name="cancelOption" id="cancelOption" value="cancel" />
            <label class="form-check-label" for="cancelOption">Cancel Subscription</label>
          </div>
        </div>
        <div class="modal-footer">
          <button id="confirmCancelBtn" type="button" class="btn btn-danger">Confirm</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Profile Form Validation & Avatar Preview
    const profileForm = document.getElementById('profileForm');
    const avatarInput = document.getElementById('avatarInput');
    const avatarPreview = document.getElementById('avatarPreview');

    avatarInput.addEventListener('change', e => {
      const file = e.target.files[0];
      if (!file) return;
      if (!file.type.startsWith('image/')) {
        alert('Please select an image file.');
        avatarInput.value = '';
        return;
      }
      const reader = new FileReader();
      reader.onload = () => {
        avatarPreview.src = reader.result;
      };
      reader.readAsDataURL(file);
    });

    profileForm.addEventListener('submit', e => {
      e.preventDefault();
      if (!profileForm.checkValidity()) {
        profileForm.classList.add('was-validated');
        return;
      }
      // Normally here you'd send data to backend, show success message
      alert('Profile saved successfully!');
      profileForm.classList.remove('was-validated');
    });

    // Subscription Data
    let subscription = {
      plan: 'Free Plan',
      description: 'Current plan with basic features and limited usage.',
      canUpgrade: true,
      canDowngrade: false
    };

    // Invoices Data
    const invoices = [
      { date: '2025-07-25', amount: 49.99, pdfUrl: '#' },
      { date: '2025-06-25', amount: 49.99, pdfUrl: '#' },
      { date: '2025-05-25', amount: 49.99, pdfUrl: '#' },
    ];

    // Usage Limits Data
    const usageLimits = [
      { label: 'Monthly API Calls', used: 7500, limit: 10000, resetDate: '2025-09-01' },
      { label: 'Email Sends', used: 1200, limit: 2000, resetDate: '2025-09-01' },
      { label: 'Storage Used (GB)', used: 15, limit: 50, resetDate: 'N/A' },
    ];

    // Render Subscription Details
    const currentPlanEl = document.getElementById('currentPlan');
    const upgradeBtn = document.getElementById('upgradeBtn');
    const downgradeBtn = document.getElementById('downgradeBtn');

    function renderSubscription() {
      currentPlanEl.textContent = subscription.plan;
      currentPlanEl.nextElementSibling.textContent = subscription.description;
      upgradeBtn.disabled = !subscription.canUpgrade;
      downgradeBtn.disabled = !subscription.canDowngrade;
    }

    // Upgrade/Downgrade Button Handlers
        upgradeBtn.addEventListener('click', () => {
        window.location.href = 'UpgradeSubscriptionPlan.html';
        });

    downgradeBtn.addEventListener('click', () => {
      alert('Redirecting to downgrade page...');
    });

    // Render Invoices Table
    const invoicesTbody = document.querySelector('#invoicesTable tbody');
    function renderInvoices() {
      invoicesTbody.innerHTML = invoices.length === 0
        ? '<tr><td colspan="3" class="text-center text-muted">No invoices found.</td></tr>'
        : invoices.map(inv => `
          <tr>
            <td>${inv.date}</td>
            <td>$${inv.amount.toFixed(2)}</td>
            <td><a href="${inv.pdfUrl}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary" aria-label="Download invoice dated ${inv.date}">Download PDF</a></td>
          </tr>
        `).join('');
    }

    // Render Usage Limits
    const usageLimitsContainer = document.getElementById('usageLimits');
    function renderUsageLimits() {
      usageLimitsContainer.innerHTML = usageLimits.map(limit => {
        const usedPercent = Math.min(100, (limit.used / limit.limit) * 100);
        return `
          <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
              <div class="progress-label">${limit.label}</div>
              <small>${limit.used} / ${limit.limit}${limit.label.includes('Storage') ? ' GB' : ''}</small>
            </div>
            <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="${limit.limit}" aria-valuenow="${limit.used}" aria-label="${limit.label} usage">
              <div class="progress-bar ${usedPercent > 80 ? 'bg-danger' : 'bg-success'}" style="width: ${usedPercent}%;"></div>
            </div>
            <small class="text-muted">Reset date: ${limit.resetDate}</small>
          </div>
        `;
      }).join('');
    }

    // Cancel/Pause Subscription Modal Logic
    const cancelSubscriptionBtn = document.getElementById('cancelSubscriptionBtn');
    const cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));
    const confirmCancelBtn = document.getElementById('confirmCancelBtn');

    cancelSubscriptionBtn.addEventListener('click', () => {
      cancelModal.show();
    });

    confirmCancelBtn.addEventListener('click', () => {
      const selectedOption = document.querySelector('input[name="cancelOption"]:checked').value;
      cancelModal.hide();
      alert(`Subscription ${selectedOption === 'pause' ? 'paused' : 'canceled'}.`);

    });

    // Initial render calls
    renderSubscription();
    renderInvoices();
    renderUsageLimits();
  </script>

@endsection