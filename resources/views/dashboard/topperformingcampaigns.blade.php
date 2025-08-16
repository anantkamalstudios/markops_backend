@extends('layouts.app')
@section('content')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<div class="container py-4">
    <h3 class="mb-4 fw-bold">🏆 Top Performing Campaigns</h3>
    <p class="text-muted">Sortable table with filters — Reach, CTR, Conversions, ROI</p>

    <div class="card shadow-sm">
        <div class="card-body">
            <table id="campaignTable" class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Campaign Name</th>
                        <th>Platform</th>
                        <th>Reach</th>
                        <th>CTR (%)</th>
                        <th>Conversions</th>
                        <th>ROI (%)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Summer Mega Sale</td>
                        <td>Facebook</td>
                        <td>120,000</td>
                        <td>5.2</td>
                        <td>3,200</td>
                        <td>210</td>
                        <td><span class="badge bg-success">Top Performer</span></td>
                    </tr>
                    <tr>
                        <td>SEO Growth Hack</td>
                        <td>Google</td>
                        <td>90,000</td>
                        <td>4.8</td>
                        <td>2,500</td>
                        <td>180</td>
                        <td><span class="badge bg-success">Top Performer</span></td>
                    </tr>
                    <tr>
                        <td>B2B LinkedIn Outreach</td>
                        <td>LinkedIn</td>
                        <td>50,000</td>
                        <td>3.5</td>
                        <td>1,200</td>
                        <td>140</td>
                        <td><span class="badge bg-secondary">Good</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#campaignTable').DataTable({
        order: [[5, 'desc']], // Sort by ROI by default
        pageLength: 5
    });
});
</script>
@endsection
