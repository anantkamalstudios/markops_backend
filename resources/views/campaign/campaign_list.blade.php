@extends('layouts.app')
@section('content')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    h2.section-title {
      font-weight: 700;
      color: #222;
      margin-bottom: 1rem;
      border-bottom: 3px solid #0d6efd;
      padding-bottom: 0.3rem;
    }
    .card-container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgb(0 0 0 / 0.12);
      padding: 1.8rem 2.2rem;
      margin-bottom: 2.5rem;
    }
    .btn-primary-rounded {
      border-radius: 50px;
      font-weight: 600;
      box-shadow: 0 6px 12px rgb(13 110 253 / 0.3);
      transition: box-shadow 0.3s ease;
    }
    .btn-primary-rounded:hover {
      box-shadow: 0 8px 20px rgb(13 110 253 / 0.6);
    }

    /* Campaign List Table */
    table {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 3px 8px rgb(0 0 0 / 0.07);
      table-layout: fixed;
      word-wrap: break-word;
    }
    thead {
      background: #0d6efd;
      color: white;
    }
    thead th {
      border: none !important;
      font-weight: 600;
      vertical-align: middle;
      text-align: center;
      padding: 0.9rem;
    }
    tbody td {
      padding: 0.75rem 1rem;
      vertical-align: middle;
      text-align: center;
      font-size: 0.95rem;
      color: #333;
    }
    tbody tr:hover {
      background-color: #e7f1ff;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    /* Status badges */
    .badge-status {
      padding: 0.4em 0.8em;
      font-weight: 600;
      border-radius: 15px;
      font-size: 0.85rem;
      color: #fff;
      display: inline-block;
      min-width: 70px;
    }
    .badge-Active {
      background-color: #198754; /* green */
    }
    .badge-Paused {
      background-color: #ffc107; /* yellow */
      color: #212529;
    }
    .badge-Completed {
      background-color: #6c757d; /* gray */
    }
    /* Platform badges */
    .badge-platform {
      padding: 0.4em 0.9em;
      font-weight: 600;
      border-radius: 15px;
      font-size: 0.85rem;
      color: white;
      display: inline-block;
      min-width: 90px;
      background-color: #0d6efd;
    }
    .badge-Facebook {
      background-color: #3b5998;
    }
    .badge-Google {
      background-color: #db4437;
    }
    .badge-Instagram {
      background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285aeb 90%);
    }
    .badge-LinkedIn {
      background-color: #0077b5;
    }

    /* Filter inputs */
    .filter-row {
      margin-bottom: 1.5rem;
      gap: 1rem;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
    }
    .filter-group {
      flex: 1 1 250px;
      max-width: 300px;
    }
    .filter-label {
      font-weight: 600;
      color: #555;
      margin-bottom: 0.3rem;
      display: block;
    }
    .search-wrapper {
      position: relative;
    }
    .search-wrapper input {
      padding-left: 2.5rem !important;
      height: 42px;
      border-radius: 8px;
      border: 1.5px solid #ddd;
      transition: border-color 0.3s ease;
    }
    .search-wrapper input:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 6px rgb(13 110 253 / 0.3);
      outline: none;
    }
    .search-wrapper .fa-magnifying-glass {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #888;
      pointer-events: none;
      font-size: 1.1rem;
    }
    select.form-select {
      height: 42px;
      border-radius: 8px;
      border: 1.5px solid #ddd;
      transition: border-color 0.3s ease;
    }
    select.form-select:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 6px rgb(13 110 253 / 0.3);
      outline: none;
    }

    /* Pagination */
    .pagination {
      justify-content: center;
      margin-top: 1.75rem;
    }
    .page-link {
      border-radius: 50% !important;
      width: 38px;
      height: 38px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      font-size: 1.05rem;
      transition: background-color 0.25s ease;
      color: #0d6efd;
    }
    .page-item.active .page-link {
      background-color: #0d6efd;
      color: white !important;
      box-shadow: 0 0 8px rgb(13 110 253 / 0.6);
    }
    .page-item.disabled .page-link {
      color: #adb5bd !important;
      cursor: not-allowed;
      pointer-events: none;
    }
    .page-link:hover:not(.active) {
      background-color: #d0e2ff;
    }

    /* No data message */
    .no-data-msg {
      padding: 2rem 0;
      text-align: center;
      font-size: 1.1rem;
      color: #6c757d;
      font-weight: 600;
    }


    /* Responsive tweaks */
    @media (max-width: 575px) {
      .filter-row {
        flex-direction: column;
        gap: 1rem;
      }
      .filter-group {
        max-width: 100% !important;
      }
      tbody td {
        font-size: 0.9rem;
      }
    }
  </style>
<div class="container">

  <!-- Campaign List Section -->
  <section aria-label="Campaign List" class="card-container" id="campaignListSection">
    <h2 class="section-title"><i class="fa fa-list me-2 text-primary"></i>Campaign List</h2>

    <button id="addCampaignBtn" class="btn btn-primary btn-primary-rounded mb-3" aria-haspopup="dialog" aria-controls="addCampaignModal">
      <i class="fa fa-plus me-2"></i> Add New Campaign
    </button>

    <div class="filter-row" role="search" aria-label="Filter campaigns">
      <div class="filter-group">
        <label for="searchInput" class="filter-label"><i class="fa fa-search me-1 text-muted"></i> Search</label>
        <div class="search-wrapper">
          <input
            type="search"
            id="searchInput"
            class="form-control"
            placeholder="Search campaigns by name..."
            aria-describedby="searchHelp"
            aria-label="Search campaigns"
            autocomplete="off"
          />
          <i class="fa fa-magnifying-glass"></i>
        </div>
      </div>

      <div class="filter-group">
        <label for="statusFilter" class="filter-label"><i class="fa fa-info-circle me-1 text-muted"></i> Status</label>
        <select id="statusFilter" class="form-select" aria-label="Filter campaigns by status">
          <option value="">All Statuses</option>
          <option value="Active">Active</option>
          <option value="Paused">Paused</option>
          <option value="Completed">Completed</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="platformFilter" class="filter-label"><i class="fa fa-desktop me-1 text-muted"></i> Platform</label>
        <select id="platformFilter" class="form-select" aria-label="Filter campaigns by platform">
          <option value="">All Platforms</option>
          <option value="Facebook">Facebook</option>
          <option value="Google">Google</option>
          <option value="Instagram">Instagram</option>
          <option value="LinkedIn">LinkedIn</option>
        </select>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle text-center" aria-describedby="campaignTableDesc">
        <thead>
          <tr>
            <th style="width: 30%;">Campaign Name</th>
            <th style="width: 15%;">Status</th>
            <th style="width: 15%;">Platform</th>
            <th style="width: 15%;">Start Date</th>
            <th style="width: 15%;">End Date</th>
            <th style="width: 15%;">Budget</th>
          </tr>
        </thead>
        <tbody id="campaignTableBody">
          <!-- Dynamic rows -->
        </tbody>
      </table>
      <div id="campaignTableDesc" class="visually-hidden">List of campaigns with filters for status and platform</div>
    </div>

    <nav aria-label="Campaign list pagination">
      <ul class="pagination" id="paginationControls"></ul>
    </nav>
  </section>
</div>

<!-- Add Campaign Modal -->
<div class="modal fade" id="addCampaignModal" tabindex="-1" aria-labelledby="addCampaignModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" id="addCampaignForm" novalidate>
      <div class="modal-header">
        <h5 class="modal-title" id="addCampaignModalLabel">Add New Campaign</h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Close"
        ></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="campaignName" class="form-label">Campaign Name *</label>
          <input
            type="text"
            class="form-control"
            id="campaignName"
            required
            minlength="3"
          />
          <div class="invalid-feedback">Please enter a valid campaign name (min 3 characters).</div>
        </div>
        <div class="mb-3">
          <label for="campaignStatus" class="form-label">Status *</label>
          <select
            class="form-select"
            id="campaignStatus"
            required
          >
            <option value="">Choose status</option>
            <option value="Active">Active</option>
            <option value="Paused">Paused</option>
            <option value="Completed">Completed</option>
          </select>
          <div class="invalid-feedback">Please select a campaign status.</div>
        </div>
        <div class="mb-3">
          <label for="campaignPlatform" class="form-label">Platform *</label>
          <select
            class="form-select"
            id="campaignPlatform"
            required
          >
            <option value="">Choose platform</option>
            <option value="Facebook">Facebook</option>
            <option value="Google">Google</option>
            <option value="Instagram">Instagram</option>
            <option value="LinkedIn">LinkedIn</option>
          </select>
          <div class="invalid-feedback">Please select a platform.</div>
        </div>
        <div class="mb-3">
          <label for="campaignStart" class="form-label">Start Date *</label>
          <input
            type="date"
            class="form-control"
            id="campaignStart"
            required
          />
          <div class="invalid-feedback">Please select a valid start date.</div>
        </div>
        <div class="mb-3">
          <label for="campaignEnd" class="form-label">End Date *</label>
          <input
            type="date"
            class="form-control"
            id="campaignEnd"
            required
          />
          <div class="invalid-feedback">Please select a valid end date.</div>
        </div>
        <div class="mb-3">
          <label for="campaignBudget" class="form-label">Budget (USD) *</label>
          <input
            type="number"
            class="form-control"
            id="campaignBudget"
            min="0"
            step="100"
            required
            placeholder="Enter budget in USD"
          />
          <div class="invalid-feedback">Please enter a valid budget (minimum 0).</div>
        </div>
      </div>
      <div class="modal-footer">
        <button
          type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal"
        >
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-primary-rounded">
          Add Campaign
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap 5 and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- FontAwesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
  // ========== Sample Data ===========
  const campaigns = [
    { id: 1, name: 'Summer Sale 2025', status: 'Active', platform: 'Facebook', start: '2025-06-01', end: '2025-06-30', budget: 15000 },
    { id: 2, name: 'Winter Deals', status: 'Paused', platform: 'Google', start: '2025-12-01', end: '2025-12-31', budget: 10000 },
    { id: 3, name: 'Back to School', status: 'Completed', platform: 'Instagram', start: '2025-08-01', end: '2025-08-31', budget: 12000 },
    { id: 4, name: 'Holiday Blast', status: 'Active', platform: 'LinkedIn', start: '2025-11-20', end: '2025-12-20', budget: 8000 },
    { id: 5, name: 'Spring Launch', status: 'Completed', platform: 'Facebook', start: '2025-03-01', end: '2025-03-31', budget: 20000 }
  ];


  // ========== Campaign List Logic ==========
  const pageSize = 5;
  let currentPage = 1;

  const searchInput = document.getElementById('searchInput');
  const statusFilter = document.getElementById('statusFilter');
  const platformFilter = document.getElementById('platformFilter');
  const tableBody = document.getElementById('campaignTableBody');
  const paginationControls = document.getElementById('paginationControls');

  // Modal elements
  const addCampaignBtn = document.getElementById('addCampaignBtn');
  const addCampaignModal = new bootstrap.Modal(document.getElementById('addCampaignModal'));
  const addCampaignForm = document.getElementById('addCampaignForm');

  // Form fields
  const campaignNameInput = document.getElementById('campaignName');
  const campaignStatusSelect = document.getElementById('campaignStatus');
  const campaignPlatformSelect = document.getElementById('campaignPlatform');
  const campaignStartInput = document.getElementById('campaignStart');
  const campaignEndInput = document.getElementById('campaignEnd');
  const campaignBudgetInput = document.getElementById('campaignBudget');

  function filterCampaigns() {
    const searchTerm = searchInput.value.trim().toLowerCase();
    const statusVal = statusFilter.value;
    const platformVal = platformFilter.value;

    return campaigns.filter(campaign => {
      const matchesSearch = campaign.name.toLowerCase().includes(searchTerm);
      const matchesStatus = statusVal ? campaign.status === statusVal : true;
      const matchesPlatform = platformVal ? campaign.platform === platformVal : true;
      return matchesSearch && matchesStatus && matchesPlatform;
    });
  }

  function renderTable(page = 1) {
    const filtered = filterCampaigns();
    const totalPages = Math.ceil(filtered.length / pageSize);
    currentPage = Math.min(Math.max(page, 1), totalPages || 1);

    tableBody.innerHTML = '';

    if (filtered.length === 0) {
      tableBody.innerHTML = '<tr><td colspan="6" class="no-data-msg">No campaigns found.</td></tr>';
      renderPagination(0);
      return;
    }

    const start = (currentPage - 1) * pageSize;
    const end = start + pageSize;
    const pageItems = filtered.slice(start, end);

    for (const c of pageItems) {
      const tr = document.createElement('tr');
      tr.tabIndex = 0;
      tr.setAttribute('role', 'button');
      tr.setAttribute('aria-label', `View details for campaign ${c.name}`);
      tr.addEventListener('click', () => alert(`Opening campaign: ${c.name}`));
      tr.innerHTML = `
        <td class="text-start">${c.name}</td>
        <td><span class="badge-status badge-${c.status}">${c.status}</span></td>
        <td><span class="badge-platform badge-${c.platform.replace(/\s+/g, '')}">${c.platform}</span></td>
        <td>${c.start}</td>
        <td>${c.end}</td>
        <td>$${c.budget.toLocaleString()}</td>
      `;
      tableBody.appendChild(tr);
    }

    renderPagination(totalPages);
  }

  function renderPagination(totalPages) {
    paginationControls.innerHTML = '';

    if (totalPages <= 1) return;

    // Previous button
    const prevLi = document.createElement('li');
    prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
    prevLi.innerHTML = `<button class="page-link" aria-label="Previous page" ${currentPage === 1 ? 'tabindex="-1" aria-disabled="true"' : ''}>&laquo;</button>`;
    prevLi.addEventListener('click', () => {
      if (currentPage > 1) renderTable(currentPage - 1);
    });
    paginationControls.appendChild(prevLi);

    // Page numbers (max 5)
    const maxPagesToShow = 5;
    let startPage = Math.max(currentPage - Math.floor(maxPagesToShow / 2), 1);
    let endPage = startPage + maxPagesToShow - 1;
    if (endPage > totalPages) {
      endPage = totalPages;
      startPage = Math.max(endPage - maxPagesToShow + 1, 1);
    }

    for (let i = startPage; i <= endPage; i++) {
      const li = document.createElement('li');
      li.className = `page-item ${i === currentPage ? 'active' : ''}`;
      li.innerHTML = `<button class="page-link">${i}</button>`;
      li.addEventListener('click', () => renderTable(i));
      paginationControls.appendChild(li);
    }

    // Next button
    const nextLi = document.createElement('li');
    nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
    nextLi.innerHTML = `<button class="page-link" aria-label="Next page" ${currentPage === totalPages ? 'tabindex="-1" aria-disabled="true"' : ''}>&raquo;</button>`;
    nextLi.addEventListener('click', () => {
      if (currentPage < totalPages) renderTable(currentPage + 1);
    });
    paginationControls.appendChild(nextLi);
  }

  // Modal form submit handler
  addCampaignForm.addEventListener('submit', (e) => {
    e.preventDefault();
    e.stopPropagation();

    if (!addCampaignForm.checkValidity()) {
      addCampaignForm.classList.add('was-validated');
      return;
    }

    // Validate date logic
    const startDate = new Date(campaignStartInput.value);
    const endDate = new Date(campaignEndInput.value);
    if (endDate < startDate) {
      campaignEndInput.setCustomValidity('End date must be the same or after start date.');
      addCampaignForm.classList.add('was-validated');
      campaignEndInput.reportValidity();
      return;
    } else {
      campaignEndInput.setCustomValidity('');
    }

    // Add new campaign
    const newCampaign = {
      id: campaigns.length ? Math.max(...campaigns.map(c => c.id)) + 1 : 1,
      name: campaignNameInput.value.trim(),
      status: campaignStatusSelect.value,
      platform: campaignPlatformSelect.value,
      start: campaignStartInput.value,
      end: campaignEndInput.value,
      budget: Number(campaignBudgetInput.value)
    };
    campaigns.push(newCampaign);

    addCampaignModal.hide();
    addCampaignForm.reset();
    addCampaignForm.classList.remove('was-validated');
    renderTable(currentPage);
  });

  addCampaignBtn.addEventListener('click', () => {
    addCampaignForm.reset();
    addCampaignForm.classList.remove('was-validated');
    addCampaignModal.show();
  });

  searchInput.addEventListener('input', () => renderTable(1));
  statusFilter.addEventListener('change', () => renderTable(1));
  platformFilter.addEventListener('change', () => renderTable(1));

  
  // Initial renders
  renderTable();
  renderCreativeGallery();
  renderBudgetTracker();
</script>
@endsection
