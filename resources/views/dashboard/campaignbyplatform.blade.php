@extends('layouts.app')
@section('content')

<div class="container py-4">
    <h3 class="mb-4 fw-bold">📊 Campaign by Platform</h3>

    <!-- Platform Tabs -->
    <ul class="nav nav-tabs d-none d-md-flex" id="platformTabs">
        <li class="nav-item"><a class="nav-link active" href="#" data-platform="facebook">Facebook</a></li>
        <li class="nav-item"><a class="nav-link" href="#" data-platform="google">Google</a></li>
        <li class="nav-item"><a class="nav-link" href="#" data-platform="linkedin">LinkedIn</a></li>
    </ul>

    <!-- Platform Dropdown for Mobile -->
    <div class="d-md-none mb-3">
        <select class="form-select" id="platformSelect">
            <option value="facebook" selected>Facebook</option>
            <option value="google">Google</option>
            <option value="linkedin">LinkedIn</option>
        </select>
    </div>

    <!-- Campaign Cards -->
    <div class="row g-3 mt-3" id="campaignContainer">
        <!-- Dynamic content -->
    </div>
</div>

<script>
const campaigns = {
    facebook: [
        { title: "Summer Sale", status: "Active", date: "2025-08-01" },
        { title: "Back to School", status: "Paused", date: "2025-07-20" }
    ],
    google: [
        { title: "SEO Boost Campaign", status: "Active", date: "2025-08-05" }
    ],
    linkedin: [
        { title: "B2B Networking Ads", status: "Active", date: "2025-08-02" },
        { title: "Webinar Signups", status: "Paused", date: "2025-07-29" }
    ]
};

function renderCampaigns(platform) {
    let container = document.getElementById('campaignContainer');
    container.innerHTML = '';
    campaigns[platform].forEach(c => {
        container.innerHTML += `
            <div class="col-md-4">
                <div class="card shadow-sm campaign-card">
                    <div class="card-body">
                        <h5 class="card-title">${c.title}</h5>
                        <p class="mb-1"><span class="badge ${c.status === 'Active' ? 'bg-success' : 'bg-secondary'}">${c.status}</span></p>
                        <small class="text-muted">Launched: ${c.date}</small>
                    </div>
                </div>
            </div>
        `;
    });
}

// Tab click handler
document.querySelectorAll('#platformTabs a').forEach(tab => {
    tab.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('#platformTabs a').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        renderCampaigns(this.dataset.platform);
    });
});

// Dropdown change handler
document.getElementById('platformSelect').addEventListener('change', function() {
    renderCampaigns(this.value);
});

// Initial render
renderCampaigns('facebook');
</script>
@endsection
