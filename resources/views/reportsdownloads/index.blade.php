@extends('layouts.app')
@section('content')

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<!-- Flatpickr CSS -->
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet" />

<style>
  .card {
    min-height: 360px;
    display: flex;
    flex-direction: column;
  }
  .btn-loading {
    position: relative;
    pointer-events: none;
    opacity: 0.75;
  }
  .btn-loading .spinner-border {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 1rem;
    height: 1rem;
    border-width: 0.15em;
  }
  .form-select[multiple] {
    height: 130px;
  }
  .selected-items {
    min-height: 30px;
  }
</style>

<div class="container py-5">
  <h1 class="mb-5 text-center fw-bold text-primary">📊 Custom Reports Dashboard</h1>
  
  <!-- Feedback messages -->
  <div id="feedbackArea"></div>
  
  <div class="row g-4">

    <!-- Custom Report Builder -->
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm p-4">
        <h4 class="mb-2">Custom Report Builder</h4>
        <p class="text-muted mb-3">Create tailored performance reports.</p>

        <!-- KPI Select -->
        <label for="kpiSelect" class="form-label">Select KPIs <span class="text-danger">*</span></label>
        <select id="kpiSelect" multiple class="form-select" required>
          <option value="CTR" selected>CTR</option>
          <option value="CPC">CPC</option>
          <option value="CPA">CPA</option>
          <option value="Conversions">Conversions</option>
          <option value="Spend">Spend</option>
          <option value="Impressions">Impressions</option>
        </select>
        <div class="selected-items mt-2" id="kpiBadges"></div>

        <!-- Date Range -->
        <label for="reportDateRange" class="form-label mt-3">Select Date Range <span class="text-danger">*</span></label>
        <input id="reportDateRange" class="form-control" placeholder="Select date range" required />

        <!-- Platform Select -->
        <label for="platformSelect" class="form-label mt-3">Platforms <span class="text-danger">*</span></label>
        <select id="platformSelect" multiple class="form-select" required>
          <option value="Social" selected>Social</option>
          <option value="Search" selected>Search</option>
          <option value="Display">Display</option>
          <option value="Video">Video</option>
          <option value="Shopping">Shopping</option>
        </select>
        <div class="selected-items mt-2" id="platformBadges"></div>

        <div class="mt-4 d-flex gap-2 flex-wrap justify-content-center">
          <button id="btnExportCsv" class="btn btn-outline-primary" onclick="exportReport('csv')">Export CSV</button>
          <button id="btnExportXls" class="btn btn-outline-success" onclick="exportReport('xls')">Export XLS</button>
          <button id="btnExportPdf" class="btn btn-outline-danger" onclick="exportReport('pdf')">Export PDF</button>
        </div>
      </div>
    </div>

    <!-- Weekly & Monthly Reports -->
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm p-4">
        <h4 class="mb-2">Weekly & Monthly Reports</h4>
        <p class="text-muted mb-3">Periodic performance summaries.</p>

        <label for="templateSelect" class="form-label">Select Template</label>
        <select id="templateSelect" class="form-select">
          <option value="weekly" selected>Weekly Summary</option>
          <option value="monthly">Monthly Summary</option>
          <option value="quarterly">Quarterly Summary</option>
        </select>

        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox" id="scheduleReports" />
          <label class="form-check-label" for="scheduleReports">Schedule report generation</label>
        </div>

        <label for="scheduleTime" class="form-label mt-2">Schedule Time</label>
        <input type="time" id="scheduleTime" class="form-control" disabled />

        <button id="btnGenerateSummary" class="btn btn-primary mt-auto" onclick="generateSummaryReport()">Generate Report</button>
      </div>
    </div>

    <!-- Competitor Summary -->
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm p-4">
        <h4 class="mb-2">Competitor Summary Export</h4>
        <p class="text-muted mb-3">Export competitor analytics.</p>

        <label for="competitorFilter" class="form-label">Filter Competitors</label>
        <input type="text" id="competitorFilter" class="form-control" placeholder="Type to filter..." />

        <div class="mt-4 d-flex gap-2 justify-content-center">
          <button id="btnExportCompetitorCsv" class="btn btn-outline-primary" onclick="exportCompetitorData('csv')">Export CSV</button>
          <button id="btnExportCompetitorPdf" class="btn btn-outline-danger" onclick="exportCompetitorData('pdf')">Export PDF</button>
        </div>
      </div>
    </div>

    <!-- Campaign Performance -->
    <div class="col-md-6 col-lg-6">
      <div class="card shadow-sm p-4">
        <h4 class="mb-2">Campaign Performance Snapshots</h4>
        <p class="text-muted mb-3">One-pager campaign summaries.</p>
        <button id="btnDownloadSnapshot" class="btn btn-success mt-auto" onclick="downloadSnapshot()">Download Snapshot (PNG/PDF)</button>
      </div>
    </div>

    <!-- Email Reports -->
    <div class="col-md-6 col-lg-6">
      <div class="card shadow-sm p-4">
        <h4 class="mb-2">Email Reports</h4>
        <p class="text-muted mb-3">Auto-send reports via email.</p>

        <label for="emailRecipients" class="form-label">Recipients <span class="text-danger">*</span></label>
        <input type="text" id="emailRecipients" class="form-control" placeholder="email1@example.com, email2@example.com" />

        <label for="emailFrequency" class="form-label mt-3">Frequency</label>
        <select id="emailFrequency" class="form-select">
          <option value="daily">Daily</option>
          <option value="weekly" selected>Weekly</option>
          <option value="monthly">Monthly</option>
        </select>

        <button id="btnScheduleEmail" class="btn btn-primary mt-auto" onclick="scheduleEmailReports()">Schedule Email Reports</button>
      </div>
    </div>

  </div>
</div>

<!-- Dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
  // Date picker
  flatpickr("#reportDateRange", {
    mode: "range",
    dateFormat: "Y-m-d",
    maxDate: "today",
  });

  // Show badges for selections
  function updateBadges(selectId, badgeContainerId) {
    const selected = [...document.getElementById(selectId).selectedOptions].map(o => o.value);
    const container = document.getElementById(badgeContainerId);
    container.innerHTML = selected.map(v => `<span class="badge bg-secondary me-1">${v}</span>`).join('');
  }
  document.getElementById('kpiSelect').addEventListener('change', () => updateBadges('kpiSelect', 'kpiBadges'));
  document.getElementById('platformSelect').addEventListener('change', () => updateBadges('platformSelect', 'platformBadges'));
  updateBadges('kpiSelect', 'kpiBadges');
  updateBadges('platformSelect', 'platformBadges');

  // Show Bootstrap alerts instead of alert()
  function showFeedback(message, type = 'success') {
    document.getElementById('feedbackArea').innerHTML = `
      <div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>`;
  }

  function setLoading(buttonId, isLoading) {
    const btn = document.getElementById(buttonId);
    if (isLoading) {
      btn.classList.add('btn-loading');
      btn.disabled = true;
      if (!btn.querySelector('.spinner-border')) {
        const spinner = document.createElement('span');
        spinner.className = 'spinner-border spinner-border-sm';
        spinner.setAttribute('role', 'status');
        spinner.setAttribute('aria-hidden', 'true');
        btn.appendChild(spinner);
      }
    } else {
      btn.classList.remove('btn-loading');
      btn.disabled = false;
      const spinner = btn.querySelector('.spinner-border');
      if (spinner) spinner.remove();
    }
  }

  // Export report
  async function exportReport(format) {
    const kpis = [...document.getElementById('kpiSelect').selectedOptions].map(o => o.value);
    const dateRange = document.getElementById('reportDateRange').value.trim();
    const platforms = [...document.getElementById('platformSelect').selectedOptions].map(o => o.value);

    if (!kpis.length) return showFeedback('Please select at least one KPI.', 'danger');
    if (!dateRange) return showFeedback('Please select a date range.', 'danger');
    if (!platforms.length) return showFeedback('Please select at least one platform.', 'danger');

    const btnId = `btnExport${format.charAt(0).toUpperCase() + format.slice(1)}`;
    setLoading(btnId, true);
    await new Promise(r => setTimeout(r, 1200));
    showFeedback(`✅ Report exported as ${format.toUpperCase()}<br>KPIs: ${kpis.join(', ')}<br>Platforms: ${platforms.join(', ')}<br>Date Range: ${dateRange}`);
    setLoading(btnId, false);
  }

  async function generateSummaryReport() {
    const template = document.getElementById('templateSelect').value;
    const schedule = document.getElementById('scheduleReports').checked;
    const time = document.getElementById('scheduleTime').value;
    if (schedule && !time) return showFeedback('Please select a schedule time.', 'danger');

    setLoading('btnGenerateSummary', true);
    await new Promise(r => setTimeout(r, 1200));
    showFeedback(`✅ ${template} report ${schedule ? `scheduled at ${time}` : 'generated'} successfully!`);
    setLoading('btnGenerateSummary', false);
  }

  document.getElementById('scheduleReports').addEventListener('change', (e) => {
    document.getElementById('scheduleTime').disabled = !e.target.checked;
  });

  async function exportCompetitorData(format) {
    const filter = document.getElementById('competitorFilter').value.trim();
    const btnId = `btnExportCompetitor${format.toUpperCase()}`;
    setLoading(btnId, true);
    await new Promise(r => setTimeout(r, 1000));
    showFeedback(`✅ Competitor data exported as ${format.toUpperCase()} ${filter ? `with filter "${filter}"` : ''}`);
    setLoading(btnId, false);
  }

  async function downloadSnapshot() {
    setLoading('btnDownloadSnapshot', true);
    await new Promise(r => setTimeout(r, 1500));
    showFeedback('✅ Campaign performance snapshot downloaded.');
    setLoading('btnDownloadSnapshot', false);
  }

  async function scheduleEmailReports() {
    const emailsRaw = document.getElementById('emailRecipients').value.trim();
    const frequency = document.getElementById('emailFrequency').value;
    if (!emailsRaw) return showFeedback('Please enter at least one email address.', 'danger');

    const emails = emailsRaw.split(',').map(e => e.trim());
    const invalid = emails.filter(e => !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e));
    if (invalid.length) return showFeedback(`Invalid email(s): ${invalid.join(', ')}`, 'danger');

    setLoading('btnScheduleEmail', true);
    await new Promise(r => setTimeout(r, 1700));
    showFeedback(`✅ Email reports scheduled to: ${emails.join(', ')}<br>Frequency: ${frequency}`);
    setLoading('btnScheduleEmail', false);
  }
</script>
@endsection
