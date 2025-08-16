@extends('layouts.app')
@section('content')
<div class="container my-5">

    <!-- Page Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary mb-0">📊 Dashboard Overview</h2>
        <span class="text-muted small">Last updated: {{ date('Y-m-d H:i') }}</span>
    </div>

    <!-- KPI Snapshot Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Campaigns -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Campaigns Tracked</h6>
                    <h3 class="fw-bold text-primary">1,245</h3>
                </div>
            </div>
        </div>

        <!-- Total Ads -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Ads Monitored</h6>
                    <h3 class="fw-bold text-success">5,320</h3>
                </div>
            </div>
        </div>

        <!-- Active Channels -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Active Channels</h6>
                    <span class="badge bg-primary me-1">Facebook</span>
                    <span class="badge bg-info text-dark me-1">LinkedIn</span>
                    <span class="badge bg-danger">TikTok</span>
                </div>
            </div>
        </div>

        <!-- Top Competitors -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Top Competitors</h6>
                    <span class="badge bg-warning text-dark me-1">Nike</span>
                    <span class="badge bg-warning text-dark me-1">Adidas</span>
                    <span class="badge bg-warning text-dark">Puma</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Platform Summary Table -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white fw-semibold">
            Platform Summary
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Platform</th>
                            <th scope="col">Metric Type</th>
                            <th scope="col" class="text-center">Count</th>
                            <th scope="col">Last Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><i class="bi bi-facebook text-primary me-1"></i> Facebook</td>
                            <td>Ads</td>
                            <td class="text-center fw-bold">230</td>
                            <td>2025-08-10</td>
                        </tr>
                        <tr>
                            <td><i class="bi bi-linkedin text-info me-1"></i> LinkedIn</td>
                            <td>Campaigns</td>
                            <td class="text-center fw-bold">120</td>
                            <td>2025-08-10</td>
                        </tr>
                        <tr>
                            <td><i class="bi bi-tiktok text-dark me-1"></i> TikTok</td>
                            <td>Ads</td>
                            <td class="text-center fw-bold">80</td>
                            <td>2025-08-10</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
@endsection
