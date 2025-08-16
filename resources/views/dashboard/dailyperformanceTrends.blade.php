@extends('layouts.app')
@section('content')
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   <style>
    .card-header {
      background: linear-gradient(90deg, #0d6efd, #6610f2);
      color: white;
    }
    .chart-container {
      position: relative;
      height: 400px;
    }
  </style>
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Daily Performance Trends</h5>
                <small>Track reach, CTR, conversions over time</small>
            </div>
            <div>
                <button class="btn btn-light btn-sm me-2" onclick="quickFilter(7)">Last 7 Days</button>
                <button class="btn btn-light btn-sm me-2" onclick="quickFilter(30)">Last 30 Days</button>
                <button class="btn btn-light btn-sm" onclick="showCustom()">Custom</button>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3" id="customDateRange" style="display:none;">
                <div class="col-md-4">
                    <label class="form-label">Start Date</label>
                    <input type="date" id="startDate" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date" id="endDate" class="form-control">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-primary w-100" id="filterBtn">Apply</button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="dailyTrendsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('dailyTrendsChart').getContext('2d');

// Create gradient colors
let reachGradient = ctx.createLinearGradient(0, 0, 0, 400);
reachGradient.addColorStop(0, 'rgba(13, 110, 253, 0.5)');
reachGradient.addColorStop(1, 'rgba(13, 110, 253, 0)');

let ctrGradient = ctx.createLinearGradient(0, 0, 0, 400);
ctrGradient.addColorStop(0, 'rgba(25, 135, 84, 0.5)');
ctrGradient.addColorStop(1, 'rgba(25, 135, 84, 0)');

// Sample data
let chartData = {
    labels: ["2025-08-01", "2025-08-02", "2025-08-03", "2025-08-04", "2025-08-05", "2025-08-06", "2025-08-07"],
    datasets: [
        {
            label: 'Reach',
            data: [1200, 1900, 1700, 2200, 2400, 2000, 2500],
            borderColor: '#0d6efd',
            backgroundColor: reachGradient,
            tension: 0.3,
            fill: true,
            yAxisID: 'y'
        },
        {
            label: 'CTR (%)',
            data: [2.5, 2.8, 3.0, 2.7, 3.2, 3.4, 3.1],
            borderColor: '#198754',
            backgroundColor: ctrGradient,
            tension: 0.3,
            fill: true,
            yAxisID: 'y1'
        }
    ]
};

let dailyChart = new Chart(ctx, {
    type: 'line',
    data: chartData,
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false
        },
        plugins: {
            legend: { position: 'top' },
            tooltip: { mode: 'index' }
        },
        scales: {
            y: { type: 'linear', position: 'left', title: { display: true, text: 'Reach' } },
            y1: { type: 'linear', position: 'right', title: { display: true, text: 'CTR (%)' }, grid: { drawOnChartArea: false } }
        }
    }
});

function quickFilter(days) {
    let endDate = new Date(chartData.labels[chartData.labels.length - 1]);
    let startDate = new Date(endDate);
    startDate.setDate(endDate.getDate() - days + 1);

    filterData(startDate, endDate);
}

function showCustom() {
    document.getElementById('customDateRange').style.display = 'flex';
}

document.getElementById('filterBtn').addEventListener('click', function() {
    let start = new Date(document.getElementById('startDate').value);
    let end = new Date(document.getElementById('endDate').value);
    if (start && end) filterData(start, end);
});

function filterData(startDate, endDate) {
    let filteredLabels = [];
    let filteredReach = [];
    let filteredCTR = [];

    chartData.labels.forEach((label, index) => {
        let date = new Date(label);
        if (date >= startDate && date <= endDate) {
            filteredLabels.push(label);
            filteredReach.push(chartData.datasets[0].data[index]);
            filteredCTR.push(chartData.datasets[1].data[index]);
        }
    });

    dailyChart.data.labels = filteredLabels;
    dailyChart.data.datasets[0].data = filteredReach;
    dailyChart.data.datasets[1].data = filteredCTR;
    dailyChart.update();
}
</script>
@endsection
