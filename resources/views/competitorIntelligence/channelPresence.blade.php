@extends('layouts.app')

@section('content')
  <style>
    .ad-card {
      border: 1px solid #ddd;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: all 0.3s ease-in-out;
    }
    .ad-card:hover {
      transform: scale(1.02);
    }
    .ad-image {
      height: 200px;
      object-fit: cover;
      width: 100%;
    }
    .metric-badge {
      font-size: 0.85rem;
      margin-right: 5px;
    }
    .filter-section {
      background: #f8f9fa;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
    }
  </style>
<div class="container my-4">
  <h2 class="mb-4 text-center fw-bold">Ad Library - Competitor Insights</h2>

  <!-- Filter Section -->
  <div class="filter-section">
    <form class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label fw-semibold">Search Competitor / Brand</label>
        <input type="text" class="form-control" placeholder="e.g. Nike, Coca-Cola">
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold">Ad Type</label>
        <select class="form-select">
          <option selected>All</option>
          <option>Video</option>
          <option>Image</option>
          <option>Text</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold">Platform</label>
        <select class="form-select">
          <option selected>All</option>
          <option>Facebook</option>
          <option>LinkedIn</option>
          <option>Google</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-semibold">Campaign Duration</label>
        <select class="form-select">
          <option selected>All</option>
          <option>Last 7 Days</option>
          <option>Last 30 Days</option>
          <option>Last 90 Days</option>
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-primary w-100">Search</button>
      </div>
    </form>
  </div>

  <!-- Ads Grid -->
  <div class="row g-4">
    <div class="col-md-4">
      <div class="ad-card">
        <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="ad-image" alt="Ad Creative">
        <div class="p-3">
          <h6 class="fw-bold">Nike Summer Collection</h6>
          <p class="small text-muted">Platform: Facebook | Duration: 15 days</p>
          <div class="mb-2">
            <span class="badge bg-primary metric-badge">👁 120K Impressions</span>
            <span class="badge bg-success metric-badge">👍 8K Likes</span>
            <span class="badge bg-info text-dark metric-badge">🔄 1.5K Shares</span>
          </div>
          <p class="small">"Experience comfort and style with our new summer range!"</p>
          <a href="AdsDetails.html" class="btn btn-sm btn-outline-primary">View Details</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="ad-card">
        <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="ad-image" alt="Ad Creative">
        <div class="p-3">
          <h6 class="fw-bold">Coca-Cola Festive Ad</h6>
          <p class="small text-muted">Platform: LinkedIn | Duration: 30 days</p>
          <div class="mb-2">
            <span class="badge bg-primary metric-badge">👁 90K Impressions</span>
            <span class="badge bg-success metric-badge">👍 6K Likes</span>
            <span class="badge bg-info text-dark metric-badge">🔄 900 Shares</span>
          </div>
          <p class="small">"Celebrate this season with a Coke in hand!"</p>
          <a href="AdsDetails.html" class="btn btn-sm btn-outline-primary">View Details</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="ad-card">
        <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="ad-image" alt="Ad Creative">
        <div class="p-3">
          <h6 class="fw-bold">Apple iPhone Launch</h6>
          <p class="small text-muted">Platform: Google | Duration: 7 days</p>
          <div class="mb-2">
            <span class="badge bg-primary metric-badge">👁 200K Impressions</span>
            <span class="badge bg-success metric-badge">👍 15K Likes</span>
            <span class="badge bg-info text-dark metric-badge">🔄 2K Shares</span>
          </div>
          <p class="small">"Innovation at its peak — The new iPhone is here."</p>
          <a href="AdsDetails.html" class="btn btn-sm btn-outline-primary">View Details</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
