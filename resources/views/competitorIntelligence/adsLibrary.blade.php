@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    /* Dashboard Stats */
    .stat-card {
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        padding: 20px;
        text-align: center;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }
    .stat-icon {
        font-size: 2rem;
        margin-bottom: 8px;
    }

    /* Ad Cards */
    .ad-card {
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 15px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ad-thumbnail {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    .platform-icon {
        width: 22px;
        margin-right: 4px;
    }

    /* Search & Filters */
    .filter-card {
        border-radius: 10px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
    }
</style>

<div class="container my-4">

    <!-- Snapshot Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card bg-primary text-white">
                <div class="stat-icon"><i class="fas fa-bullhorn"></i></div>
                <h6>Total Campaigns</h6>
                <h3 id="total-campaigns">125</h3>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card bg-success text-white">
                <div class="stat-icon"><i class="fas fa-trophy"></i></div>
                <h6>Top Competitors</h6>
                <p class="mb-0" id="top-competitors">Brand A, Brand B</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card bg-warning text-dark">
                <div class="stat-icon"><i class="fas fa-ad"></i></div>
                <h6>Total Ads</h6>
                <h3 id="total-ads">1,240</h3>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card bg-info text-white">
                <div class="stat-icon"><i class="fas fa-network-wired"></i></div>
                <h6>Active Channels</h6>
                <p class="mb-0" id="active-channels">Facebook, Instagram, LinkedIn</p>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="card filter-card mb-4">
        <div class="card-body">
            <div class="row g-2 align-items-center">
                <div class="col-md-2 col-6">
                    <select class="form-select">
                        <option>India</option>
                        <option>USA</option>
                    </select>
                </div>
                <div class="col-md-2 col-6">
                    <select class="form-select">
                        <option>All ads</option>
                        <option>Active ads</option>
                    </select>
                </div>
                <div class="col-md-6 col-12">
                    <input type="text" class="form-control" placeholder="Search by keyword or advertiser">
                </div>
                <div class="col-md-2 col-12 text-md-end">
                    <button class="btn btn-outline-secondary w-100"><i class="fas fa-bookmark me-1"></i>Saved Searches</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Count -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div><strong>~29,000 results</strong> matching your search.</div>
        <div class="mt-2 mt-md-0">
            <button class="btn btn-outline-secondary btn-sm me-1"><i class="fas fa-filter me-1"></i>Filters</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-save me-1"></i>Save Search</button>
        </div>
    </div>

    <!-- Ad Cards -->
    <div class="row g-3">
        <div class="col-md-4 col-sm-6">
            <div class="ad-card">
                <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="ad-thumbnail" alt="Ad Creative">
                <span class="badge bg-success mb-2">Active</span>
                <p><strong>Library ID:</strong> 724939657196099</p>
                <p>Started: 10 Aug 2025 · Active for 2 hrs</p>
                <p>
                    <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="platform-icon" alt="Facebook"> 
                    <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="platform-icon" alt="Instagram">
                </p>
                <p><strong>2 ads</strong> use this creative and text</p>
                <button class="btn btn-light w-100">See summary details</button>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="ad-card">
                <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="ad-thumbnail" alt="Ad Creative">
                <span class="badge bg-success mb-2">Active</span>
                <p><strong>Library ID:</strong> 728777613478893</p>
                <p>Started: 10 Aug 2025 · Active for 2 hrs</p>
                <p>
                    <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="platform-icon" alt="Facebook"> 
                    <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="platform-icon" alt="YouTube">
                </p>
                <p><strong>3 ads</strong> use this creative and text</p>
                <button class="btn btn-light w-100">See summary details</button>
            </div>
        </div>
    </div>

</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Refresh data every 24 hrs
    setInterval(() => {
        console.log("Data refreshed");
    }, 86400000);
</script>
@endsection
