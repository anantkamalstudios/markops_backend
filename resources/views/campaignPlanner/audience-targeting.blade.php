@extends('layouts.app')

@section('content')
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    .card-ghost { background: white; border-radius: 12px; box-shadow: 0 8px 28px rgba(14,34,68,0.06); }
    .tag-cloud { display:flex; flex-wrap:wrap; gap:8px; padding:10px; }
    .tag { background:#eef2ff; color:#0d6efd; padding:6px 10px; border-radius:999px; font-weight:600; font-size:.9rem; }
    .persona { background: linear-gradient(90deg,#ffffff,#f8fbff); border-radius:10px; padding:16px; }
    .confidence-bar { height:8px; background:#e9eef8; border-radius:6px; overflow:hidden; }
    .confidence-fill { height:100%; background:#0d6efd; border-radius:6px; }
    .small-muted { font-size:.9rem; color:#6b7280; }
    .table-wrap { background:white; border-radius:12px; padding:12px; box-shadow:0 6px 18px rgba(12,32,63,0.06); }
  </style>
<div class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-start mb-3">
    <div>
      <h3 class="mb-0">Audience Targeting — Reverse Engineered</h3>
      <small class="small-muted">Infer targeting strategies from ad copy, landing pages, and engagement signals</small>
    </div>
    <div class="d-flex gap-2">
      <select id="competitor" class="form-select form-select-sm">
        <option>Brand X</option>
        <option>Brand Y</option>
        <option>Brand Z</option>
      </select>
      <select id="platform" class="form-select form-select-sm">
        <option>All platforms</option>
        <option>Facebook</option>
        <option>Instagram</option>
        <option>LinkedIn</option>
      </select>
      <input id="dateFrom" type="date" class="form-control form-control-sm" />
      <input id="dateTo" type="date" class="form-control form-control-sm" />
      <button id="loadBtn" class="btn btn-primary btn-sm">Analyze</button>
    </div>
  </div>

  <!-- Top summary cards -->
  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="card-ghost p-3 h-100">
        <h6 class="mb-1">Primary Age Group</h6>
        <h4 id="primaryAge">25-34</h4>
        <p class="small-muted mb-0">Dominant segment by impressions & CTR</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-ghost p-3 h-100">
        <h6 class="mb-1">Gender Skew</h6>
        <h4 id="genderSkew">Female 64%</h4>
        <p class="small-muted mb-0">Based on engagement & reaction patterns</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-ghost p-3 h-100">
        <h6 class="mb-1">Top Locations</h6>
        <h5 id="topLocations">Mumbai, Delhi, Bengaluru</h5>
        <p class="small-muted mb-0">High impression density and clicks</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-ghost p-3 h-100">
        <h6 class="mb-1">Top Interests</h6>
        <h5 id="topInterests">Fashion, Fitness</h5>
        <p class="small-muted mb-0">Derived from copy & landing pages</p>
      </div>
    </div>
  </div>

  <!-- Main grid: charts + persona + tags -->
  <div class="row g-4">
    <!-- Left column: charts -->
    <div class="col-lg-8">
      <div class="card-ghost p-3 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0">Demographics</h6>
          <small class="small-muted">Age & Gender distribution</small>
        </div>
        <div class="row g-3">
          <div class="col-md-8">
            <canvas id="ageChart" height="160"></canvas>
          </div>
          <div class="col-md-4">
            <canvas id="genderChart" height="160"></canvas>
          </div>
        </div>
      </div>

      <div class="card-ghost p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0">Engagement Breakdown</h6>
          <small class="small-muted">Likes, clicks, shares vs impressions</small>
        </div>
        <div class="row g-3 align-items-center">
          <div class="col-md-6">
            <canvas id="engagementPie" height="180"></canvas>
          </div>
          <div class="col-md-6">
            <div class="small-muted mb-2">Top-Performing Ad Copy Keywords (inferred)</div>
            <div id="keywords" class="tag-cloud"></div>

            <div class="mt-3 small-muted">Landing Page Signals</div>
            <ul class="small-muted">
              <li id="lpSignal1">Short conversion funnel (1–2 steps)</li>
              <li id="lpSignal2">Mobile-first layout</li>
              <li id="lpSignal3">Multilingual support (EN, HI)</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Right column: persona, interests, table -->
    <div class="col-lg-4">
      <div class="persona p-3 mb-3">
        <h6 class="mb-1">Derived Audience Persona</h6>
        <p class="mb-2" id="personaDesc">Young urban females aged 25-34 interested in fashion and fitness, located in metro cities, likely to respond to discount messaging and influencer creative.</p>

        <div class="small-muted mb-2">Confidence</div>
        <div class="confidence-bar mb-2"><div id="confidenceFill" class="confidence-fill" style="width:66%"></div></div>
        <div class="d-flex justify-content-between small-muted">
          <div>Data quality</div><div id="dataQuality">Medium</div>
        </div>
      </div>

      <div class="card-ghost p-3 mb-3">
        <h6 class="mb-2">Interests Tag Cloud</h6>
        <div id="interestsCloud" class="tag-cloud mb-2"></div>
        <small class="small-muted">Click a tag to filter ad examples (demo only)</small>
      </div>

      <div class="table-wrap">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0">Inferred Targeting Rules</h6>
          <small class="small-muted">Confidence & evidence</small>
        </div>
        <div class="table-responsive">
          <table class="table table-sm">
            <thead class="table-light">
              <tr>
                <th>Rule</th>
                <th>Confidence</th>
                <th>Evidence</th>
              </tr>
            </thead>
            <tbody id="rulesTable">
              <!-- filled by JS -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Ad examples and evidence -->
  <div class="card-ghost p-3 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h6 class="mb-0">Representative Ads & Evidence</h6>
      <small class="small-muted">Ad creatives, copy snippets & landing page highlights</small>
    </div>

    <div id="adExamples" class="row g-3">
      <!-- inserted by JS -->
    </div>
  </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* Demo code — replace with API calls to your backend
   API suggestion: GET /api/audience-targeting?competitor=BrandX&platform=Facebook&from=2025-01-01&to=2025-03-01
   response: { demographics:{age:{'18-24':..}, gender: {...}}, locations:{...}, interests: [...], examples: [...] }
*/

// Demo data (inferred)
const demoResponse = {
  demographics: {
    age: { '18-24': 18, '25-34': 46, '35-44': 22, '45-54': 9, '55+': 5 },
    gender: { male: 36, female: 64 }
  },
  locations: [
    { name: 'Mumbai', impressions: 3100 },
    { name: 'Delhi', impressions: 2750 },
    { name: 'Bengaluru', impressions: 1980 },
    { name: 'Hyderabad', impressions: 1120 },
    { name: 'Chennai', impressions: 900 }
  ],
  interests: [
    { tag: 'Fashion', score: 0.96 },
    { tag: 'Fitness', score: 0.78 },
    { tag: 'Beauty', score: 0.62 },
    { tag: 'Online Shopping', score: 0.59 },
    { tag: 'Sustainable Living', score: 0.42 },
    { tag: 'Yoga', score: 0.37 }
  ],
  engagement: { likes: 4200, clicks: 3200, shares: 880, impressions: 18000 },
  landingSignals: { funnelSteps: 2, mobileFirst: true, languages: ['EN','HI'] },
  examples: [
    { id:'a1', platform:'Facebook', creative:'https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg', copy:'Up to 50% off — shop the summer collection!', landing:'/lp1', evidence:['ad-copy','landing-meta'] },
    { id:'a2', platform:'Instagram', creative:'https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg', copy:'Fitness essentials — gear up for running season.', landing:'/lp2', evidence:['ad-copy','engagement'] }
  ]
};

const ageCtx = document.getElementById('ageChart').getContext('2d');
const genderCtx = document.getElementById('genderChart').getContext('2d');
const engagementCtx = document.getElementById('engagementPie').getContext('2d');

let ageChart, genderChart, engagementChart;

function renderAll(data) {
  // Summary text
  document.getElementById('primaryAge').innerText = topAgeGroup(data.demographics.age);
  document.getElementById('genderSkew').innerText = `Female ${data.demographics.gender.female}%`;
  document.getElementById('topLocations').innerText = data.locations.slice(0,3).map(l=>l.name).join(', ');
  document.getElementById('topInterests').innerText = data.interests.slice(0,2).map(i=>i.tag).join(', ');

  // Demographics age bar
  const ageLabels = Object.keys(data.demographics.age);
  const ageValues = Object.values(data.demographics.age);
  if (!ageChart) {
    ageChart = new Chart(ageCtx, {
      type: 'bar',
      data: { labels: ageLabels, datasets: [{ label:'% Impressions', data: ageValues, backgroundColor:'#4f46e5' }] },
      options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
    });
  } else {
    ageChart.data.labels = ageLabels;
    ageChart.data.datasets[0].data = ageValues;
    ageChart.update();
  }

  // Gender doughnut
  const gLabels = ['Male','Female'];
  const gValues = [data.demographics.gender.male, data.demographics.gender.female];
  if (!genderChart) {
    genderChart = new Chart(genderCtx, {
      type: 'doughnut',
      data: { labels: gLabels, datasets: [{ data: gValues, backgroundColor:['#0ea5a4','#f97316'] }] },
      options: { responsive:true, plugins:{legend:{position:'bottom'}} }
    });
  } else {
    genderChart.data.datasets[0].data = gValues;
    genderChart.update();
  }

  // Engagement pie (likes, clicks, shares)
  const engLabels = ['Likes','Clicks','Shares','Impressions'];
  const engValues = [data.engagement.likes, data.engagement.clicks, data.engagement.shares, data.engagement.impressions];
  if (!engagementChart) {
    engagementChart = new Chart(engagementCtx, {
      type: 'pie',
      data: { labels: engLabels, datasets: [{ data: engValues, backgroundColor:['#0d6efd','#198754','#ffc107','#6c757d'] }] },
      options: { responsive:true, plugins:{legend:{position:'bottom'}} }
    });
  } else {
    engagementChart.data.datasets[0].data = engValues;
    engagementChart.update();
  }

  // Keywords tag cloud (simple: extract important words from examples/copy)
  const keywords = inferKeywords(data.examples);
  const kwEl = document.getElementById('keywords');
  kwEl.innerHTML = '';
  keywords.forEach(k => {
    const s = document.createElement('span');
    s.className = 'tag';
    s.innerText = k;
    kwEl.appendChild(s);
  });

  // Landing signals
  document.getElementById('lpSignal1').innerText = `Funnel steps: ${data.landingSignals.funnelSteps}`;
  document.getElementById('lpSignal2').innerText = `Mobile-first: ${data.landingSignals.mobileFirst ? 'Yes' : 'No'}`;
  document.getElementById('lpSignal3').innerText = `Languages: ${data.landingSignals.languages.join(', ')}`;

  // persona
  const persona = buildPersona(data);
  document.getElementById('personaDesc').innerText = persona.text;
  document.getElementById('confidenceFill').style.width = (persona.confidence*100)+'%';
  document.getElementById('dataQuality').innerText = persona.quality;

  // interests cloud
  const ic = document.getElementById('interestsCloud');
  ic.innerHTML = '';
  data.interests.forEach(i => {
    const el = document.createElement('span');
    el.className = 'tag';
    el.style.fontSize = (0.9 + i.score*0.8)+'rem';
    el.innerText = i.tag;
    ic.appendChild(el);
    el.addEventListener('click', () => alert('Filter ad examples by interest: ' + i.tag));
  });

  // rules table
  const rulesT = document.getElementById('rulesTable');
  rulesT.innerHTML = '';
  const rules = inferRules(data);
  rules.forEach(r => {
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${r.rule}</td><td style="width:140px;"><div class="confidence-bar"><div class="confidence-fill" style="width:${r.confidence*100}%"></div></div></td><td>${r.evidence.join(', ')}</td>`;
    rulesT.appendChild(tr);
  });

  // ad examples
  const ex = document.getElementById('adExamples');
  ex.innerHTML = '';
  data.examples.forEach(e => {
    const col = document.createElement('div');
    col.className = 'col-md-4';
    col.innerHTML = `
      <div class="card p-2 h-100">
        <img src="${e.creative}" class="img-fluid rounded mb-2" alt="creative" style="height:150px;object-fit:cover;">
        <div><strong>${e.platform}</strong></div>
        <p class="small text-muted mb-1">${e.copy}</p>
        <div class="d-flex justify-content-between">
          <small class="small-muted">Evidence: ${e.evidence.join(', ')}</small>
          <a href="${e.landing}" class="btn btn-sm btn-outline-primary" target="_blank">Open LP</a>
        </div>
      </div>`;
    ex.appendChild(col);
  });
}

// helper: find top age group label
function topAgeGroup(ageObj) {
  let top = '', val = -1;
  Object.keys(ageObj).forEach(k => { if (ageObj[k] > val) { val = ageObj[k]; top = k; } });
  return top;
}

// infer keywords from ad copy (very simple demo)
function inferKeywords(examples) {
  const stop = new Set(['the','and','for','with','our','a','to','of','in','on','is','this']);
  const freq = {};
  examples.forEach(e => {
    const words = e.copy.toLowerCase().replace(/[^\w\s]/g,'').split(/\s+/);
    words.forEach(w => { if (w && !stop.has(w) && w.length>3) freq[w] = (freq[w]||0) + 1; });
  });
  return Object.entries(freq).sort((a,b)=>b[1]-a[1]).slice(0,8).map(x=>capitalize(x[0]));
}

function capitalize(s){ return s.charAt(0).toUpperCase()+s.slice(1); }

// build persona: simple heuristics combining interests, demographics & landing
function buildPersona(data) {
  const age = topAgeGroup(data.demographics.age);
  const gender = data.demographics.gender.female > 50 ? 'Female-skewed' : 'Male-skewed';
  const topInterest = data.interests[0].tag;
  const locations = data.locations.slice(0,3).map(l=>l.name).join(', ');
  const confidence = Math.min(0.95, 0.5 + (data.interests[0].score*0.4));
  const quality = confidence > 0.75 ? 'High' : (confidence > 0.5 ? 'Medium' : 'Low');
  return {
    text: `${age} ${gender.toLowerCase()} audience interested in ${topInterest} and related categories, concentrated in ${locations}. Likely responsive to discount and influencer-led creatives.`,
    confidence, quality
  };
}

// infer rules based on demo heuristics
function inferRules(data) {
  const rules = [];
  if (data.interests[0] && data.interests[0].score > 0.8) {
    rules.push({ rule: `Target interest: ${data.interests[0].tag}`, confidence: 0.92, evidence: ['ad-copy','engagement'] });
  }
  if (data.demographics.age['25-34'] && data.demographics.age['25-34'] > 40) {
    rules.push({ rule: `Age: 25-34`, confidence: 0.85, evidence: ['demographics','impressions'] });
  }
  if (data.demographics.gender.female > 60) {
    rules.push({ rule: `Gender: Female`, confidence: 0.8, evidence: ['engagement','reactions'] });
  }
  const topLoc = data.locations[0] && data.locations[0].name;
  if (topLoc) rules.push({ rule: `Location focus: ${topLoc}`, confidence: 0.78, evidence: ['impressions','clicks'] });
  return rules;
}

// load button handler: in real app call backend then renderAll(response)
document.getElementById('loadBtn').addEventListener('click', () => {
  // show loading hint
  document.getElementById('personaDesc').innerText = 'Analyzing — fetching signals and extracting patterns...';
  setTimeout(() => {
    // here you'd call fetch('/api/audience-targeting?...').then(res=>res.json()).then(renderAll)
    renderAll(demoResponse);
  }, 700);
});

// initial render
renderAll(demoResponse);
</script>
@endsection
