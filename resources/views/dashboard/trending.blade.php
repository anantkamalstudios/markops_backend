@extends('layouts.app')
@section('content')
<style>
    .campaign-card img {
      height: 200px;
      object-fit: cover;
    }
    .metric-badge {
      font-size: 0.85rem;
      margin-right: 0.5rem;
    }
  </style>
<div class="container my-5">
  <!-- Filters -->
  <div class="card mb-4">
    <div class="card-body row g-3">
      <div class="col-md-3">
        <label>Date Range Start</label>
        <input type="date" class="form-control">
      </div>
      <div class="col-md-3">
        <label>Date Range End</label>
        <input type="date" class="form-control">
      </div>
      <div class="col-md-2">
        <label>Industry</label>
        <select class="form-select">
          <option>All</option>
          <option>Retail</option>
          <option>Tech</option>
          <option>Finance</option>
        </select>
      </div>
      <div class="col-md-2">
        <label>Region</label>
        <select class="form-select">
          <option>All</option>
          <option>North America</option>
          <option>Europe</option>
          <option>Asia</option>
        </select>
      </div>
      <div class="col-md-2">
        <label>Platform</label>
        <select class="form-select">
          <option>All</option>
          <option>Facebook</option>
          <option>Instagram</option>
          <option>LinkedIn</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Trending Campaigns -->
  <h4 class="mb-3">🔥 Trending Campaigns</h4>
  <div class="row g-4">
    
    <!-- Campaign Card -->
    <div class="col-md-4">
      <div class="card campaign-card shadow-sm">
        <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="card-img-top" alt="Ad Creative">
        <div class="card-body">
          <h5 class="card-title">Brand X - Summer Sale</h5>
          <p class="text-muted mb-2">Facebook • Retail • USA</p>
          <div>
            <span class="badge bg-primary metric-badge">Impressions: 120K</span>
            <span class="badge bg-success metric-badge">Clicks: 15K</span>
            <span class="badge bg-info metric-badge">Likes: 4.5K</span>
            <span class="badge bg-warning text-dark metric-badge">Shares: 800</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Campaign Card -->
    <div class="col-md-4">
      <div class="card campaign-card shadow-sm">
        <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="card-img-top" alt="Ad Creative">
        <div class="card-body">
          <h5 class="card-title">TechCo - Product Launch</h5>
          <p class="text-muted mb-2">Instagram • Technology • Europe</p>
          <div>
            <span class="badge bg-primary metric-badge">Impressions: 250K</span>
            <span class="badge bg-success metric-badge">Clicks: 20K</span>
            <span class="badge bg-info metric-badge">Likes: 18K</span>
            <span class="badge bg-warning text-dark metric-badge">Shares: 2K</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Campaign Card -->
    <div class="col-md-4">
      <div class="card campaign-card shadow-sm">
        <img src="https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" class="card-img-top" alt="Ad Creative">
        <div class="card-body">
          <h5 class="card-title">FinServe - Credit Offers</h5>
          <p class="text-muted mb-2">LinkedIn • Finance • Asia</p>
          <div>
            <span class="badge bg-primary metric-badge">Impressions: 90K</span>
            <span class="badge bg-success metric-badge">Clicks: 7K</span>
            <span class="badge bg-info metric-badge">Likes: 2K</span>
            <span class="badge bg-warning text-dark metric-badge">Shares: 350</span>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
