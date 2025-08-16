@extends('layouts.app')

@section('content')
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    .card { border-radius: 12px; box-shadow: 0 6px 18px rgba(10,20,50,.06); }
    .chart-wrap { min-height: 320px; display:flex; align-items:center; justify-content:center; }
    .small-muted { font-size: .9rem; color: #6b7280; }
    .metric-label { min-width: 180px; }
    .export-btn { white-space: nowrap; }
  </style>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-start mb-3">
    <div>
      <h3 class="mb-0">Performance Benchmarks</h3>
      <small class="small-muted">Compare average engagement & ad metrics by industry, platform & format.</small>
    </div>
    <div class="d-flex gap-2">
      <button id="exportCsv" class="btn btn-outline-secondary btn-sm export-btn">Export Table CSV</button>
    </div>
  </div>

  <!-- Controls -->
  <div class="card p-3 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label">Industry</label>
        <select id="industry" class="form-select">
          <option value="retail">Retail</option>
          <option value="technology">Technology</option>
          <option value="finance">Finance</option>
          <option value="healthcare">Healthcare</option>
          <option value="travel">Travel</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Platform</label>
        <select id="platform" class="form-select">
          <option>Facebook</option>
          <option>Instagram</option>
          <option>LinkedIn</option>
          <option>Google</option>
          <option>TikTok</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Ad Format</label>
        <select id="format" class="form-select">
          <option>Image</option>
          <option>Video</option>
          <option>Carousel</option>
          <option>Stories</option>
        </select>
      </div>
      <div class="col-md-3 text-end">
        <button id="loadBtn" class="btn btn-primary">Load Averages</button>
        <button id="resetBtn" class="btn btn-outline-secondary">Reset</button>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <div class="row g-4">

    <!-- Left: Averages table & input form -->
    <div class="col-lg-5">
      <div class="card p-3 mb-3">
        <h5 class="mb-2">Industry Averages</h5>
        <p class="small-muted mb-3">Shown for: <span id="summaryLabel">Retail • Facebook • Image</span></p>

        <div class="table-responsive mb-3">
          <table class="table table-borderless">
            <thead class="small text-muted">
              <tr>
                <th class="metric-label">Metric</th>
                <th>Industry Avg</th>
              </tr>
            </thead>
            <tbody id="averagesTable">
              <!-- populated by JS -->
            </tbody>
          </table>
        </div>

        <div class="mb-2">
          <label class="form-label">Enter competitor / your metrics</label>
          <small class="d-block text-muted mb-2">Provide values to compare against industry averages.</small>

          <div class="row g-2" id="userInputs">
            <!-- dynamic inputs -->
          </div>

          <div class="d-flex gap-2 mt-3">
            <button id="compareBtn" class="btn btn-success">Compare</button>
            <button id="clearMetrics" class="btn btn-outline-secondary">Clear</button>
            <div class="form-check form-switch ms-3">
              <input class="form-check-input" type="checkbox" id="normalizeSwitch">
              <label class="form-check-label small" for="normalizeSwitch">Normalize (%)</label>
            </div>
          </div>
        </div>
      </div>

      <div class="card p-3">
        <h6 class="mb-2">Quick Notes</h6>
        <ul class="small text-muted mb-0">
          <li>Benchmarks are illustrative — replace with real aggregated data from your sources.</li>
          <li>Normalize toggle displays metrics as % of the max value to compare different scales.</li>
          <li>Use the export button to download the averages table as CSV.</li>
        </ul>
      </div>
    </div>

    <!-- Right: Charts -->
    <div class="col-lg-7">
      <div class="card p-3 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h5 class="mb-0">Bar Chart — Industry Avg vs Competitor</h5>
          <small class="small-muted">Metrics: Impressions (k), CTR (%), Engagement (%), Conversion (%), CPC (USD)</small>
        </div>
        <div class="chart-wrap">
          <canvas id="barChart" style="max-height:340px; width:100%;"></canvas>
        </div>
      </div>

      <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h5 class="mb-0">Radar (Spider) — Relative Profile</h5>
          <small class="small-muted">Visualize strengths across metrics</small>
        </div>
        <div class="chart-wrap">
          <canvas id="radarChart" style="max-height:340px; width:100%;"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script>
/* Demo metrics:
  metrics = [ "impressions", "ctr", "engagement", "conversion", "cpc" ]
  impressions in K (thousands), ctr/engagement/conversion in %, cpc in USD
*/

// Demo function — replace this with API call to fetch real averages
function getIndustryAverages(industry, platform, format) {
  // base templates by industry (illustrative)
  const bases = {
    retail:    { impressions: 180,  ctr: 1.6, engagement: 3.2, conversion: 1.1, cpc: 0.45 },
    technology:{ impressions: 140,  ctr: 1.1, engagement: 2.0, conversion: 0.8, cpc: 1.2 },
    finance:   { impressions: 130,  ctr: 0.9, engagement: 1.6, conversion: 0.6, cpc: 1.8 },
    healthcare:{ impressions: 160,  ctr: 1.2, engagement: 2.3, conversion: 0.9, cpc: 1.0 },
    travel:    { impressions: 200,  ctr: 1.8, engagement: 3.5, conversion: 1.4, cpc: 0.6 }
  };

  // platform / format multipliers
  const platformMultiplier = {
    Facebook: 1.0, Instagram: 1.05, LinkedIn: 0.85, Google: 0.9, TikTok: 1.15
  };
  const formatMultiplier = {
    Image: 1.0, Video: 1.25, Carousel: 1.1, Stories: 1.15
  };

  const base = bases[industry] || bases.retail;
  const pMult = platformMultiplier[platform] || 1.0;
  const fMult = formatMultiplier[format] || 1.0;

  // produce averaged values (rounded)
  return {
    impressions: Math.round(base.impressions * pMult * fMult), // in K
    ctr: +(base.ctr * pMult * fMult).toFixed(2),
    engagement: +(base.engagement * pMult * fMult).toFixed(2),
    conversion: +(base.conversion * pMult * fMult).toFixed(2),
    cpc: +(base.cpc * (1/(pMult*fMult))).toFixed(2) // assume CPC inversely related for demo
  };
}

// Initial DOM references
const industryEl = document.getElementById('industry');
const platformEl = document.getElementById('platform');
const formatEl = document.getElementById('format');
const loadBtn = document.getElementById('loadBtn');
const resetBtn = document.getElementById('resetBtn');
const averagesTable = document.getElementById('averagesTable');
const summaryLabel = document.getElementById('summaryLabel');
const userInputs = document.getElementById('userInputs');
const compareBtn = document.getElementById('compareBtn');
const clearMetrics = document.getElementById('clearMetrics');
const normalizeSwitch = document.getElementById('normalizeSwitch');
const exportCsv = document.getElementById('exportCsv');

const metrics = ['impressions','ctr','engagement','conversion','cpc'];
const metricLabels = {
  impressions: 'Impressions (K)',
  ctr: 'CTR (%)',
  engagement: 'Engagement (%)',
  conversion: 'Conversion (%)',
  cpc: 'CPC (USD)'
};

// Chart instances
let barChart = null;
let radarChart = null;

function buildAveragesTable(avg) {
  averagesTable.innerHTML = '';
  metrics.forEach(key => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="metric-label">${metricLabels[key]}</td>
      <td><strong id="avg-${key}">${avg[key]}</strong></td>
    `;
    averagesTable.appendChild(tr);
  });
}

function buildUserInputs(defaults) {
  userInputs.innerHTML = '';
  metrics.forEach(key => {
    const col = document.createElement('div');
    col.className = 'col-12 mb-2';
    col.innerHTML = `
      <label class="form-label small mb-1">${metricLabels[key]}</label>
      <input type="number" step="any" class="form-control form-control-sm" id="user-${key}" placeholder="${defaults[key]}">
    `;
    userInputs.appendChild(col);
  });
}

// normalize arrays to 0..1 scale using max value across both arrays
function normalizeArrays(arr1, arr2) {
  const maxVal = Math.max(...arr1, ...arr2, 1e-6);
  return [arr1.map(v => v / maxVal), arr2.map(v => v / maxVal)];
}

function updateCharts(averages, competitor, normalized=false) {
  const labels = metrics.map(m => metricLabels[m]);
  const avgValues = metrics.map(m => +averages[m]);
  const compValues = metrics.map(m => +competitor[m]);

  let avgPlot = avgValues.slice();
  let compPlot = compValues.slice();

  if (normalized) {
    const normalizedPair = normalizeArrays(avgPlot, compPlot);
    avgPlot = normalizedPair[0].map(v => +(v*100).toFixed(1)); // scale to percent for readability
    compPlot = normalizedPair[1].map(v => +(v*100).toFixed(1));
  }

  // Bar Chart
  if (!barChart) {
    const ctx = document.getElementById('barChart').getContext('2d');
    barChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels,
        datasets: [
          { label: 'Industry Avg', data: avgPlot, backgroundColor: 'rgba(13,110,253,0.85)' },
          { label: 'Competitor', data: compPlot, backgroundColor: 'rgba(25,135,84,0.85)' }
        ]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true } },
        plugins: { legend: { position: 'top' } }
      }
    });
  } else {
    barChart.data.labels = labels;
    barChart.data.datasets[0].data = avgPlot;
    barChart.data.datasets[1].data = compPlot;
    barChart.update();
  }

  // Radar Chart
  if (!radarChart) {
    const ctx2 = document.getElementById('radarChart').getContext('2d');
    radarChart = new Chart(ctx2, {
      type: 'radar',
      data: {
        labels,
        datasets: [
          { label: 'Industry Avg', data: avgPlot, backgroundColor: 'rgba(13,110,253,0.12)', borderColor: 'rgba(13,110,253,0.9)', pointBackgroundColor: 'rgba(13,110,253,0.9)' },
          { label: 'Competitor', data: compPlot, backgroundColor: 'rgba(25,135,84,0.12)', borderColor: 'rgba(25,135,84,0.9)', pointBackgroundColor: 'rgba(25,135,84,0.9)' }
        ]
      },
      options: {
        responsive: true,
        scales: {
          r: { beginAtZero: true, suggestedMax: Math.max(...avgPlot.concat(compPlot)) * 1.2 }
        },
        plugins: { legend: { position: 'top' } }
      }
    });
  } else {
    radarChart.data.labels = labels;
    radarChart.data.datasets[0].data = avgPlot;
    radarChart.data.datasets[1].data = compPlot;
    radarChart.options.scales.r.suggestedMax = Math.max(...avgPlot.concat(compPlot)) * 1.2;
    radarChart.update();
  }
}

// on Load / Compare
function loadAverages() {
  const industry = industryEl.value;
  const platform = platformEl.value;
  const format = formatEl.value;
  const avg = getIndustryAverages(industry, platform, format);
  summaryLabel.innerText = `${industry.charAt(0).toUpperCase()+industry.slice(1)} • ${platform} • ${format}`;
  buildAveragesTable(avg);
  buildUserInputs(avg);
  // default competitor = same as averages until user inputs values
  const competitor = Object.assign({}, avg);
  updateCharts(avg, competitor, normalizeSwitch.checked);
}

loadBtn.addEventListener('click', () => {
  loadAverages();
});

// Compare using user inputs
compareBtn.addEventListener('click', () => {
  const avg = getIndustryAverages(industryEl.value, platformEl.value, formatEl.value);
  const competitor = {};
  let allEmpty = true;
  metrics.forEach(m => {
    const val = parseFloat(document.getElementById(`user-${m}`).value);
    if (!isNaN(val)) {
      competitor[m] = val;
      allEmpty = false;
    } else {
      competitor[m] = avg[m]; // fallback to avg if user didn't provide
    }
  });
  if (allEmpty) {
    // show toast-like message
    alert('Enter at least one competitor metric to compare (others will use averages).');
  }
  updateCharts(avg, competitor, normalizeSwitch.checked);
});

// reset
resetBtn.addEventListener('click', () => {
  industryEl.value = 'retail';
  platformEl.value = 'Facebook';
  formatEl.value = 'Image';
  normalizeSwitch.checked = false;
  loadAverages();
});

// clear metrics
clearMetrics.addEventListener('click', () => {
  metrics.forEach(m => { document.getElementById(`user-${m}`).value = ''; });
  loadAverages();
});

// normalize toggle
normalizeSwitch.addEventListener('change', () => {
  // recompute using current inputs
  compareBtn.click();
});

// CSV export (simple)
exportCsv.addEventListener('click', () => {
  const avg = getIndustryAverages(industryEl.value, platformEl.value, formatEl.value);
  const rows = [['Metric','Industry Average']];
  metrics.forEach(m => rows.push([metricLabels[m], avg[m]]));
  const csv = rows.map(r => r.map(cell => `"${String(cell).replaceAll('"','""')}"`).join(',')).join('\n');
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `benchmarks_${industryEl.value}_${platformEl.value}_${formatEl.value}.csv`;
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
});

// initial load
loadAverages();
</script>
@endsection
