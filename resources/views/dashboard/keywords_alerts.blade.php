@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h3 class="mb-4 fw-bold">🔍 Keyword Alerts & Watchlist</h3>

    <!-- Add Keyword Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form id="keywordForm" class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="keyword" placeholder="Enter keyword (e.g., SaaS, discount)" required>
                </div>
                <div class="col-md-4">
                    <select class="form-select" name="platform" required>
                        <option value="">Select Platform</option>
                        <option value="facebook">Facebook</option>
                        <option value="instagram">Instagram</option>
                        <option value="google">Google</option>
                        <option value="bing">Bing</option>
                        <option value="linkedin">LinkedIn</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">➕ Add Keyword</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Search Filter -->
    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="Search alerts...">
    </div>

    <!-- Alerts Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span>📢 Recent Keyword Matches</span>
            <span class="badge bg-light text-dark" id="totalAlerts">0 Alerts</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped m-0" id="alertsTable">
                <thead class="table-light">
                    <tr>
                        <th>Keyword</th>
                        <th>Platform</th>
                        <th>Ad Preview</th>
                        <th>Detected On</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Dynamic rows -->
                </tbody>
            </table>
            <div id="noResults" class="text-center p-4 text-muted" style="display:none;">
                No keyword matches found.
            </div>
        </div>
    </div>
</div>

<script>
let alerts = [
    { keyword: 'discount', platform: 'Facebook', preview: 'Get <mark>discount</mark> now!', date: '2025-08-11' },
    { keyword: 'SaaS', platform: 'Google', preview: 'The best <mark>SaaS</mark> tools', date: '2025-08-10' }
];

function getPlatformBadge(platform) {
    const colors = { facebook: 'primary', instagram: 'danger', google: 'success', bing: 'info', linkedin: 'secondary' };
    return `<span class="badge bg-${colors[platform.toLowerCase()] || 'dark'} platform-badge">${platform}</span>`;
}

function renderAlerts() {
    let tbody = document.querySelector('#alertsTable tbody');
    tbody.innerHTML = '';
    let searchValue = document.getElementById('searchInput').value.toLowerCase();
    let filtered = alerts.filter(a =>
        a.keyword.toLowerCase().includes(searchValue) ||
        a.platform.toLowerCase().includes(searchValue) ||
        a.preview.toLowerCase().includes(searchValue)
    );

    document.getElementById('totalAlerts').innerText = `${filtered.length} Alerts`;
    document.getElementById('noResults').style.display = filtered.length ? 'none' : 'block';

    filtered.forEach(a => {
        tbody.innerHTML += `
            <tr class="fade-in">
                <td class="fw-bold">${a.keyword}</td>
                <td>${getPlatformBadge(a.platform)}</td>
                <td>${a.preview}</td>
                <td>${a.date}</td>
            </tr>
        `;
    });
}

document.querySelector('#keywordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    let keyword = this.keyword.value;
    let platform = this.platform.value;
    alerts.unshift({
        keyword,
        platform,
        preview: `Searching for <mark>${keyword}</mark>...`,
        date: new Date().toISOString().split('T')[0]
    });
    this.reset();
    renderAlerts();
});

document.getElementById('searchInput').addEventListener('input', renderAlerts);

renderAlerts();
</script>
@endsection
