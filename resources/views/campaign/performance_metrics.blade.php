@extends('layouts.app')
@section('content')
 <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>

    .card-container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgb(0 0 0 / 0.12);
      padding: 1.8rem 2.2rem;
      margin-bottom: 2.5rem;
    }
    
  </style>

<div class="container">
  <!-- Performance Metrics View -->
  <section aria-label="Performance Metrics" class="card-container" id="performanceMetricsSection">
    <h2 class="section-title"><i class="fa fa-chart-line me-2 text-success"></i>Performance Metrics</h2>
    <div class="row gy-4">
      <div class="col-md-4 text-center">
        <div class="p-3 bg-light rounded shadow-sm">
          <h3 class="display-5 mb-1 text-success" id="metricCTR">3.2%</h3>
          <p class="mb-0 fw-semibold">Click-Through Rate</p>
        </div>
      </div>
      <div class="col-md-4 text-center">
        <div class="p-3 bg-light rounded shadow-sm">
          <h3 class="display-5 mb-1 text-primary" id="metricSpend">$12,400</h3>
          <p class="mb-0 fw-semibold">Total Spend</p>
        </div>
      </div>
      <div class="col-md-4 text-center">
        <div class="p-3 bg-light rounded shadow-sm">
          <h3 class="display-5 mb-1 text-warning" id="metricConversions">420</h3>
          <p class="mb-0 fw-semibold">Conversions</p>
        </div>
      </div>
    </div>

    <canvas id="metricsChart" style="margin-top: 2rem;" aria-label="Campaign performance metrics chart" role="img"></canvas>
  </section>
</div>


<!-- Bootstrap 5 and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- FontAwesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>



  // ========== Performance Metrics ==========
  const metricCTR = document.getElementById('metricCTR');
  const metricSpend = document.getElementById('metricSpend');
  const metricConversions = document.getElementById('metricConversions');
  const metricsCtx = document.getElementById('metricsChart').getContext('2d');

  const metricsChart = new Chart(metricsCtx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
      datasets: [
        {
          label: 'CTR (%)',
          data: [2.8, 3.0, 3.5, 3.1, 3.7, 3.9, 4.0, 3.2],
          borderColor: '#198754',
          backgroundColor: 'rgba(25, 135, 84, 0.15)',
          tension: 0.3,
          fill: true,
          yAxisID: 'y',
          pointRadius: 4
        },
        {
          label: 'Spend (USD)',
          data: [10000, 12000, 11500, 14000, 15000, 13500, 16000, 12400],
          borderColor: '#0d6efd',
          backgroundColor: 'rgba(13, 110, 253, 0.15)',
          tension: 0.3,
          fill: true,
          yAxisID: 'y1',
          pointRadius: 4
        },
        {
          label: 'Conversions',
          data: [350, 390, 420, 410, 440, 430, 460, 420],
          borderColor: '#ffc107',
          backgroundColor: 'rgba(255, 193, 7, 0.15)',
          tension: 0.3,
          fill: true,
          yAxisID: 'y',
          pointRadius: 4
        }
      ]
    },
    options: {
      responsive: true,
      interaction: {
        mode: 'nearest',
        intersect: false
      },
      scales: {
        y: {
          type: 'linear',
          position: 'left',
          beginAtZero: true,
          ticks: {
            color: '#198754'
          }
        },
        y1: {
          type: 'linear',
          position: 'right',
          beginAtZero: true,
          grid: { drawOnChartArea: false },
          ticks: {
            color: '#0d6efd'
          }
        }
      },
      plugins: {
        legend: { position: 'top' },
        tooltip: { mode: 'index', intersect: false }
      }
    }
  });


  // Initial renders
  renderTable();
</script>
@endsection
