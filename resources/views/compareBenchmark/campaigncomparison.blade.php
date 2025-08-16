@extends('layouts.app')

@section('content')

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous"
  />

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
    }

    main {
      padding: 2rem 1rem 4rem;
      max-width: 1200px;
      margin: auto;
    }

    header {
      margin-bottom: 3rem;
      text-align: center;
    }

    header h1 {
      font-weight: 700;
      color: #0d6efd;
      letter-spacing: 0.03em;
    }

    header p {
      font-size: 1.15rem;
      color: #555;
      max-width: 600px;
      margin: 0.75rem auto 1.75rem;
    }

    header .btn-primary {
      font-weight: 600;
      padding: 0.6rem 1.5rem;
      font-size: 1.05rem;
      transition: background-color 0.25s ease;
    }

    header .btn-primary:hover {
      background-color: #0b5ed7;
    }

    .card {
      border-radius: 0.7rem;
      box-shadow: 0 5px 15px rgb(13 110 253 / 0.15);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 25px rgb(13 110 253 / 0.25);
    }

    .card-body {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      padding: 1.75rem 2rem;
    }

    .card-title {
      font-weight: 700;
      border-bottom: 2px solid #0d6efd;
      padding-bottom: 0.5rem;
      margin-bottom: 1.5rem;
      font-size: 1.5rem;
      color: #0d6efd;
    }

    p.text-muted {
      font-size: 0.95rem;
      color: #666;
      margin-bottom: 1.25rem;
      line-height: 1.4;
    }

    select.form-select {
      max-width: 240px;
      margin-bottom: 1.5rem;
      font-weight: 600;
      color: #0d6efd;
      cursor: pointer;
      border: 2px solid #0d6efd;
      transition: border-color 0.2s ease;
    }

    select.form-select:focus {
      border-color: #0a58ca;
      box-shadow: 0 0 5px rgba(13, 110, 253, 0.4);
    }

    .spinner-border {
      margin-bottom: 1.25rem;
      align-self: center;
      display: none;
      width: 3rem;
      height: 3rem;
    }

    canvas {
      flex-grow: 1;
      max-height: 320px;
      user-select: none;
    }

    /* Tooltip tweaks */
    .tooltip-inner {
      max-width: 220px;
      font-size: 0.9rem;
      padding: 0.5rem 0.75rem;
      background-color: #0d6efd;
      color: #fff;
    }

    /* Creative strategy boxes */
    #creative .bg-white {
      box-shadow: 0 3px 8px rgb(0 0 0 / 0.07);
      transition: box-shadow 0.3s ease;
    }

    #creative .bg-white:hover {
      box-shadow: 0 6px 20px rgb(13 110 253 / 0.25);
    }

    #creative ul {
      padding-left: 1rem;
    }

    /* Industry Averages text center */
    #industry p {
      font-size: 1rem;
    }

    #industry .text-success {
      font-weight: 600;
      font-size: 1.05rem;
    }

    /* Responsive tweaks */
    @media (max-width: 991.98px) {
      header h1 {
        font-size: 2rem;
      }

      .card-title {
        font-size: 1.25rem;
      }

      select.form-select {
        max-width: 100%;
      }
    }

    @media (max-width: 575.98px) {
      main {
        padding: 1rem 0.5rem 3rem;
      }
    }
  </style>

  <main>
    <header>
      <h1>Campaign Comparison Dashboard</h1>
      <p>Analyze your campaign against competitors using insights inspired by BigSpy and AdsSpy.</p>
      <button
        class="btn btn-primary"
        type="button"
        aria-label="Download campaign report"
        onclick="alert('Downloading report...')"
      >
        Download Report
      </button>
    </header>

    <div class="row g-4">
      <!-- Side-by-Side Campaign Comparison -->
      <section class="col-lg-6" id="comparison">
        <div class="card">
          <div class="card-body d-flex flex-column">
            <h2 class="card-title">Side-by-Side Campaign Comparison</h2>
            <p class="text-muted">
              Compare KPIs like CPC, CTR, and CPA. Data inspired by BigSpy's ad intelligence.
              <span
                role="img"
                aria-label="Information"
                data-bs-toggle="tooltip"
                data-bs-placement="top"
                title="CPC: Cost Per Click, CTR: Click-Through Rate, CPA: Cost Per Acquisition"
                style="cursor:pointer;"
                >ℹ️</span
              >
            </p>
            <select
              id="metricSelect"
              class="form-select"
              aria-label="Select metric for campaign comparison"
              title="Select metric to compare"
            >
              <option value="CPC">CPC</option>
              <option value="CTR" selected>CTR</option>
              <option value="CPA">CPA</option>
            </select>
            <div class="spinner-border text-primary spinner" role="status" aria-live="polite" aria-busy="true">
              <span class="visually-hidden">Loading...</span>
            </div>
            <canvas id="comparisonChart" aria-describedby="metricSelect"></canvas>
          </div>
        </div>
      </section>

      <!-- Platform Share of Voice -->
      <section class="col-lg-6" id="sov">
        <div class="card">
          <div class="card-body d-flex flex-column">
            <h2 class="card-title">Platform Share of Voice (SOV)</h2>
            <p class="text-muted">
              Your ad presence vs competitors across platforms, powered by AdsSpy's multi-platform tracking.
              <span
                role="img"
                aria-label="Information"
                data-bs-toggle="tooltip"
                data-bs-placement="top"
                title="SOV: Percentage of ad visibility on each platform"
                style="cursor:pointer;"
                >ℹ️</span
              >
            </p>
            <select
              id="platformSelect"
              class="form-select"
              aria-label="Select platform for share of voice"
              title="Select platform filter"
            >
              <option value="All">All Platforms</option>
              <option value="Social">Social</option>
              <option value="Search">Search</option>
              <option value="Display">Display</option>
            </select>
            <div class="spinner-border text-primary spinner" role="status" aria-live="polite" aria-busy="true">
              <span class="visually-hidden">Loading...</span>
            </div>
            <canvas id="sovChart" aria-describedby="platformSelect"></canvas>
          </div>
        </div>
      </section>

      <!-- Creative Strategy Benchmark -->
      <section class="col-lg-6" id="creative">
        <div class="card">
          <div class="card-body">
            <h2 class="card-title">Creative Strategy Benchmark</h2>
            <p class="text-muted">
              Compare creative approaches, inspired by BigSpy's creative library.
              <span
                role="img"
                aria-label="Information"
                data-bs-toggle="tooltip"
                data-bs-placement="top"
                title="Analyze CTA, format, and tone differences"
                style="cursor:pointer;"
                >ℹ️</span
              >
            </p>
            <div class="row g-3">
              <div class="col-md-6">
                <div class="bg-white p-3 border rounded">
                  <h3 class="h5 fw-semibold">Your Campaign</h3>
                  <ul class="list-unstyled mb-0">
                    <li><strong>CTA:</strong> Shop Now</li>
                    <li><strong>Format:</strong> Video</li>
                    <li><strong>Tone:</strong> Bold</li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="bg-white p-3 border rounded">
                  <h3 class="h5 fw-semibold">Competitor</h3>
                  <ul class="list-unstyled mb-0">
                    <li><strong>CTA:</strong> Learn More</li>
                    <li><strong>Format:</strong> Image</li>
                    <li><strong>Tone:</strong> Friendly</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Industry Averages -->
      <section class="col-lg-6" id="industry">
        <div class="card">
          <div class="card-body text-center">
            <h2 class="card-title">Industry Averages</h2>
            <p class="text-muted">
              Compare your KPIs against industry benchmarks from AdsSpy.
              <span
                role="img"
                aria-label="Information"
                data-bs-toggle="tooltip"
                data-bs-placement="top"
                title="Green: Better than industry average, Red: Below average"
                style="cursor:pointer;"
                >ℹ️</span
              >
            </p>
            <div class="row g-3">
              <div class="col-4">
                <div class="p-3 bg-white border rounded">
                  <p class="fw-semibold mb-1">CPC</p>
                  <p class="mb-0 text-success">$2.10 vs Industry $2.50</p>
                </div>
              </div>
              <div class="col-4">
                <div class="p-3 bg-white border rounded">
                  <p class="fw-semibold mb-1">CTR</p>
                  <p class="mb-0 text-success">3.2% vs Industry 2.5%</p>
                </div>
              </div>
              <div class="col-4">
                <div class="p-3 bg-white border rounded">
                  <p class="fw-semibold mb-1">CPA</p>
                  <p class="mb-0 text-success">$22 vs Industry $30</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Brand Positioning Report -->
      <section class="col-12" id="positioning">
        <div class="card">
          <div class="card-body d-flex flex-column">
            <h2 class="card-title">Brand Positioning Report</h2>
            <p class="text-muted">
              Your position on key KPIs vs competitors, using insights from BigSpy's competitor tracking.
              <span
                role="img"
                aria-label="Information"
                data-bs-toggle="tooltip"
                data-bs-placement="top"
                title="Radar chart showing relative performance in awareness, engagement, and conversion"
                style="cursor:pointer;"
                >ℹ️</span
              >
            </p>
            <div class="spinner-border text-primary spinner" role="status" aria-live="polite" aria-busy="true">
              <span class="visually-hidden">Loading...</span>
            </div>
            <canvas id="positioningChart" aria-describedby="positioning"></canvas>
          </div>
        </div>
      </section>
    </div>
  </main>

  <script>
    // Data (inspired by BigSpy and AdsSpy)
    const campaignData = {
      yourCampaign: {
        CPC: 2.10,
        CTR: 3.2,
        CPA: 22,
        SOV: { Social: 40, Search: 30, Display: 20 },
        creative: { CTA: 'Shop Now', format: 'Video', tone: 'Bold' },
        positioning: { awareness: 85, engagement: 70, conversion: 75 }
      },
      competitor: {
        CPC: 2.80,
        CTR: 2.8,
        CPA: 28,
        SOV: { Social: 35, Search: 35, Display: 25 },
        creative: { CTA: 'Learn More', format: 'Image', tone: 'Friendly' },
        positioning: { awareness: 80, engagement: 65, conversion: 60 }
      },
      industry: {
        CPC: 2.50,
        CTR: 2.5,
        CPA: 30
      }
    };

    let comparisonChart, sovChart, positioningChart;

    // Show spinner during chart rendering
    function showSpinner(containerId) {
      const spinner = document.querySelector(`#${containerId} .spinner`);
      const canvas = document.querySelector(`#${containerId} canvas`);
      if (spinner) spinner.style.display = 'block';
      if (canvas) canvas.style.opacity = '0.5';
    }

    function hideSpinner(containerId) {
      const spinner = document.querySelector(`#${containerId} .spinner`);
      const canvas = document.querySelector(`#${containerId} canvas`);
      if (spinner) spinner.style.display = 'none';
      if (canvas) canvas.style.opacity = '1';
    }

    // Initialize Comparison Chart
    function initComparisonChart(metric) {
      showSpinner('comparison');
      setTimeout(() => {
        const ctx = document.getElementById('comparisonChart').getContext('2d');
        if (comparisonChart) comparisonChart.destroy();
        comparisonChart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: ['Your Campaign', 'Competitor'],
            datasets: [{
              label: metric,
              data: [campaignData.yourCampaign[metric], campaignData.competitor[metric]],
              backgroundColor: ['#0d6efd', '#dc3545'],
              borderWidth: 1,
              borderRadius: 6,
              barPercentage: 0.6
            }]
          },
          options: {
            responsive: true,
            scales: {
              y: {
                beginAtZero: true,
                ticks: {
                  precision: metric === 'CTR' ? 1 : 0,
                  callback: function(value) {
                    if (metric === 'CTR') return value + '%';
                    if (metric === 'CPC' || metric === 'CPA') return '$' + value;
                    return value;
                  }
                }
              }
            },
            plugins: {
              legend: { display: false },
              tooltip: {
                callbacks: {
                  label: ctx => {
                    if (metric === 'CTR') return ctx.parsed.y + '%';
                    if (metric === 'CPC' || metric === 'CPA') return '$' + ctx.parsed.y;
                    return ctx.parsed.y;
                  }
                }
              }
            }
          }
        });
        hideSpinner('comparison');
      }, 600);
    }

    // Initialize SOV Chart
    function initSOVChart(platform) {
      showSpinner('sov');
      setTimeout(() => {
        const ctx = document.getElementById('sovChart').getContext('2d');
        if (sovChart) sovChart.destroy();

        let filteredSOV;
        if (platform === 'All') {
          filteredSOV = {
            'Your Social': campaignData.yourCampaign.SOV.Social,
            'Your Search': campaignData.yourCampaign.SOV.Search,
            'Your Display': campaignData.yourCampaign.SOV.Display,
            'Competitor Social': campaignData.competitor.SOV.Social,
            'Competitor Search': campaignData.competitor.SOV.Search,
            'Competitor Display': campaignData.competitor.SOV.Display
          };
        } else {
          filteredSOV = {
            [`Your ${platform}`]: campaignData.yourCampaign.SOV[platform],
            [`Competitor ${platform}`]: campaignData.competitor.SOV[platform]
          };
        }

        sovChart = new Chart(ctx, {
          type: 'pie',
          data: {
            labels: Object.keys(filteredSOV),
            datasets: [{
              data: Object.values(filteredSOV),
              backgroundColor: [
                '#0d6efd',
                '#6ea8fe',
                '#a5d8ff',
                '#dc3545',
                '#f87171',
                '#fecaca'
              ]
            }]
          },
          options: {
            responsive: true,
            plugins: {
              legend: {
                position: 'bottom',
                labels: { padding: 12, boxWidth: 16 }
              }
            }
          }
        });

        hideSpinner('sov');
      }, 600);
    }

    // Initialize Positioning Chart
    function initPositioningChart() {
      showSpinner('positioning');
      setTimeout(() => {
        const ctx = document.getElementById('positioningChart').getContext('2d');
        if (positioningChart) positioningChart.destroy();

        positioningChart = new Chart(ctx, {
          type: 'radar',
          data: {
            labels: ['Awareness', 'Engagement', 'Conversion'],
            datasets: [
              {
                label: 'Your Campaign',
                data: Object.values(campaignData.yourCampaign.positioning),
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.3)',
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                borderWidth: 3
              },
              {
                label: 'Competitor',
                data: Object.values(campaignData.competitor.positioning),
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.3)',
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                borderWidth: 3
              }
            ]
          },
          options: {
            responsive: true,
            scales: {
              r: {
                angleLines: { color: '#ccc' },
                grid: { color: '#eee' },
                min: 0,
                max: 100,
                ticks: { stepSize: 20 }
              }
            },
            plugins: {
              legend: { position: 'top' }
            }
          }
        });

        hideSpinner('positioning');
      }, 600);
    }

    // Tooltips initialization (Bootstrap 5)
    document.addEventListener('DOMContentLoaded', () => {
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.forEach(el => new bootstrap.Tooltip(el));

      // Initial chart rendering
      initComparisonChart('CTR');
      initSOVChart('All');
      initPositioningChart();

      // Event listeners
      document.getElementById('metricSelect').addEventListener('change', e => {
        initComparisonChart(e.target.value);
      });

      document.getElementById('platformSelect').addEventListener('change', e => {
        initSOVChart(e.target.value);
      });
    });
  </script>

  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" ></script>
@endsection
