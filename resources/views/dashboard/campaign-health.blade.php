@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .traffic-light {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
    }
    .traffic-light.green { background-color: #28a745; }
    .traffic-light.yellow { background-color: #ffc107; }
    .traffic-light.red { background-color: #dc3545; }
</style>

<div class="container py-4">
    <h2 class="mb-4">Campaign Health Status</h2>

    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" id="searchInput" class="form-control" placeholder="Search campaigns...">
        </div>
        <div class="col-md-3">
            <select id="statusFilter" class="form-select">
                <option value="all">All Statuses</option>
                <option value="healthy">Healthy</option>
                <option value="warning">Warning</option>
                <option value="critical">Critical</option>
            </select>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Campaign</th>
                <th>Advertiser</th>
                <th>Platform</th>
                <th>KPI</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="campaignTbody">
            <!-- JS will inject rows -->
        </tbody>
    </table>
</div>

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Campaign Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsContent">
                <!-- Filled by JS -->
            </div>
        </div>
    </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Campaign Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="reviewContent">
                <!-- Filled by JS -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const campaigns = [
        { id: 1, name: 'Spring Launch - Shoes', advertiser: 'Acme Inc', platform: 'Facebook', kpi: 'CTR 1.2%', status: 'critical', issue: 'CTR below target for 7 days. Cost rising 24% week-over-week.' },
        { id: 2, name: 'Back-to-School', advertiser: 'EduMart', platform: 'Google', kpi: 'CPA $18', status: 'warning', issue: 'CPA increased above threshold. Adjust bidding.' },
        { id: 3, name: 'Holiday Promo', advertiser: 'ShopEasy', platform: 'Instagram', kpi: 'CTR 4.1%', status: 'healthy', issue: 'Performing within expected range.' },
        { id: 4, name: 'Retention Ads', advertiser: 'Acme Inc', platform: 'Display', kpi: 'Engagement 0.6%', status: 'warning', issue: 'Low engagement on new creatives.' }
    ];

    const statusColors = { healthy: 'green', warning: 'yellow', critical: 'red' };

    function renderRows(data) {
        const tbody = document.getElementById('campaignTbody');
        tbody.innerHTML = data.map(c => `
            <tr>
                <td>${c.name}</td>
                <td>${c.advertiser}</td>
                <td>${c.platform}</td>
                <td>${c.kpi}</td>
                <td><span class="traffic-light ${statusColors[c.status]}" title="${c.issue}"></span> ${c.status}</td>
                <td>
                    <button class="btn btn-sm btn-info me-1" onclick="showDetails(${c.id})">Details</button>
                    <button class="btn btn-sm btn-warning" onclick="showReview(${c.id})">Review</button>
                </td>
            </tr>
        `).join('');
    }

    function showDetails(id) {
        const c = campaigns.find(x => x.id === id);
        document.getElementById('detailsContent').innerHTML = `
            <p><strong>Campaign:</strong> ${c.name}</p>
            <p><strong>Advertiser:</strong> ${c.advertiser}</p>
            <p><strong>Platform:</strong> ${c.platform}</p>
            <p><strong>KPI:</strong> ${c.kpi}</p>
            <p><strong>Status:</strong> ${c.status}</p>
            <p><strong>Issue:</strong> ${c.issue}</p>
        `;
        new bootstrap.Modal(document.getElementById('detailsModal')).show();
    }

    function showReview(id) {
        const c = campaigns.find(x => x.id === id);
        document.getElementById('reviewContent').innerHTML = `
            <p><strong>Review Notes:</strong></p>
            <textarea class="form-control" rows="4" placeholder="Write your review for ${c.name}..."></textarea>
        `;
        new bootstrap.Modal(document.getElementById('reviewModal')).show();
    }

    function renderFiltered() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const filter = document.getElementById('statusFilter').value;
        const filtered = campaigns.filter(c => 
            (c.name.toLowerCase().includes(search) || c.advertiser.toLowerCase().includes(search)) &&
            (filter === 'all' || c.status === filter)
        );
        renderRows(filtered);
    }

    document.getElementById('searchInput').addEventListener('input', renderFiltered);
    document.getElementById('statusFilter').addEventListener('change', renderFiltered);

    document.addEventListener('DOMContentLoaded', renderFiltered);
</script>
@endsection
