@extends('layouts.app')

@section('content')
  <style>
    body { background: #f6f8fa; }
    .ad-card { border-radius: 12px; overflow: hidden; transition: transform .15s, box-shadow .15s; }
    .ad-card:hover { transform: translateY(-6px); box-shadow: 0 8px 30px rgba(20,20,40,.08); }
    .creative-img { width:100%; height: 180px; object-fit: cover; background:#eee; display:block; }
    .creative-video { width:100%; height: 180px; object-fit: cover; background:#000; display:block; }
    .badge-platform { font-size: .75rem; padding: .4rem .55rem; border-radius: 999px; }
    .meta-small { font-size: .85rem; color:#6b7280; }
    .toolbar .form-select, .toolbar .form-control { min-width: 170px; }
  </style>
<div class="container py-4">

  <!-- Header -->
  <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-3">
    <div>
      <h3 class="mb-0">Live Ads — Currently Running</h3>
      <small class="text-muted">Display live ads being served across platforms for selected competitors.</small>
    </div>

    <!-- Controls -->
    <div class="toolbar d-flex gap-2 align-items-center">
      <select id="competitorSelect" class="form-select form-select-sm" aria-label="Competitor">
        <option value="">All competitors</option>
        <option>Brand X</option>
        <option>Brand Y</option>
        <option>Brand Z</option>
      </select>

      <select id="platformSelect" class="form-select form-select-sm" aria-label="Platform">
        <option value="">All platforms</option>
        <option>Facebook</option>
        <option>Instagram</option>
        <option>LinkedIn</option>
        <option>Google</option>
        <option>TikTok</option>
        <option>YouTube</option>
      </select>

      <div class="input-group input-group-sm" style="min-width:140px;">
        <label class="input-group-text small">Auto</label>
        <input id="autoRefreshToggle" type="checkbox" class="form-check-input mt-0" checked>
        <input id="intervalInput" type="number" class="form-control form-control-sm" value="60" min="10" aria-label="Interval (s)">
        <span class="input-group-text small">s</span>
      </div>

      <button id="refreshBtn" class="btn btn-sm btn-primary"><i class="fa fa-sync-alt me-1"></i> Refresh</button>
    </div>
  </div>

  <!-- Status -->
  <div class="d-flex justify-content-between align-items-center mb-2">
    <div>
      <span id="statusMsg" class="text-muted">Ready</span>
    </div>
    <div class="text-end">
      <small class="text-muted">Last refresh: <span id="lastRefresh">—</span></small>
    </div>
  </div>

  <!-- Results -->
  <div id="adsGrid" class="row g-3">
    <!-- cards inserted by JS -->
  </div>

  <!-- Empty state -->
  <div id="emptyState" class="text-center py-5 d-none">
    <img src="https://via.placeholder.com/220x140?text=No+Ads" class="mb-3" alt="No results">
    <h5 class="mb-1">No live ads found</h5>
    <p class="text-muted">Try changing filters or check back later.</p>
  </div>

</div>

<!-- Details Modal -->
<div class="modal fade" id="adDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="modalTitle" class="modal-title">Ad Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="modalCreative" class="mb-3"></div>
        <p id="modalCopy" class="mb-2"></p>
        <p class="meta-small mb-1"><strong>Competitor:</strong> <span id="modalCompetitor"></span></p>
        <p class="meta-small mb-1"><strong>Platform:</strong> <span id="modalPlatform"></span></p>
        <p class="meta-small mb-3"><strong>Start date:</strong> <span id="modalStart"></span></p>
        <div id="modalExtra"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a id="openInPlatform" class="btn btn-primary" href="#" target="_blank">Open in Platform</a>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS + dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
/*
  Live Ads UI script
  - Replace fetch url (/api/live-ads...) with your real API.
  - API expected to return an array of ad objects like:
    {
      id, competitor, platform, type: 'image'|'video', creative_url, copy, start_date, url (optional)
    }
*/

const adsGrid = document.getElementById('adsGrid');
const emptyState = document.getElementById('emptyState');
const statusMsg = document.getElementById('statusMsg');
const lastRefreshEl = document.getElementById('lastRefresh');

const competitorSelect = document.getElementById('competitorSelect');
const platformSelect = document.getElementById('platformSelect');
const autoRefreshToggle = document.getElementById('autoRefreshToggle');
const intervalInput = document.getElementById('intervalInput');
const refreshBtn = document.getElementById('refreshBtn');

let pollTimer = null;

// Fallback sample data (used when API fails or for demo)
const sampleData = [
  {
    id: "724939657196099",
    competitor: "Brand X",
    platform: "Facebook",
    type: "image",
    creative_url: "https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg",
    copy: "Limited time — 40% off all items. Shop now!",
    start_date: "2025-08-11T02:00:00Z",
    url: "https://example.com/ad/724939657196099"
  },
  {
    id: "728777613478893",
    competitor: "Brand Y",
    platform: "Instagram",
    type: "video",
    creative_url: "https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4",
    copy: "Discover our new collection. Watch the video.",
    start_date: "2025-08-10T12:30:00Z",
    url: "https://example.com/ad/728777613478893"
  },
  {
    id: "735987234123412",
    competitor: "Brand Z",
    platform: "LinkedIn",
    type: "image",
    creative_url: "https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg",
    copy: "B2B solution - sign up for a demo.",
    start_date: "2025-08-09T07:00:00Z",
    url: "https://example.com/ad/735987234123412"
  }
];

function isoToLocal(iso) {
  try {
    const d = new Date(iso);
    if (isNaN(d)) return iso;
    return d.toLocaleString();
  } catch { return iso; }
}

function renderAds(ads) {
  adsGrid.innerHTML = '';
  if (!ads || ads.length === 0) {
    emptyState.classList.remove('d-none');
    return;
  }
  emptyState.classList.add('d-none');

  ads.forEach(ad => {
    const col = document.createElement('div');
    col.className = 'col-12 col-sm-6 col-lg-4';

    // card
    const card = document.createElement('div');
    card.className = 'card ad-card h-100';

    // creative container
    let creativeHtml = '';
    if (ad.type === 'video') {
      creativeHtml = `<video class="creative-video" controls preload="metadata">
                        <source src="${ad.creative_url}" type="video/mp4">
                        Your browser does not support the video tag.
                      </video>`;
    } else {
      creativeHtml = `<img class="creative-img" src="${ad.creative_url}" alt="${escapeHtml(ad.competitor)} ad creative">`;
    }

    // platform badge color
    const pf = ad.platform?.toLowerCase?.() || '';
    let platClass = 'bg-secondary text-white';
    if (pf.includes('facebook')) platClass = 'bg-primary text-white';
    else if (pf.includes('instagram')) platClass = 'bg-gradient text-white'; // css fallback
    else if (pf.includes('linkedin')) platClass = 'bg-info text-white';
    else if (pf.includes('google')) platClass = 'bg-danger text-white';
    else if (pf.includes('tiktok')) platClass = 'bg-dark text-white';
    else if (pf.includes('youtube')) platClass = 'bg-danger text-white';

    card.innerHTML = `
      <div class="position-relative">${creativeHtml}</div>
      <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <h6 class="card-title mb-0">${escapeHtml(ad.competitor)}</h6>
          <span class="badge badge-platform ${platClass}">${escapeHtml(ad.platform)}</span>
        </div>
        <p class="mb-2 text-truncate" title="${escapeHtml(ad.copy)}">${escapeHtml(ad.copy)}</p>
        <p class="meta-small mb-2"><strong>Started:</strong> ${isoToLocal(ad.start_date)}</p>
        <div class="mt-auto d-flex gap-2">
          <button class="btn btn-sm btn-outline-primary view-detail-btn" data-ad-id="${escapeHtml(ad.id)}">Details</button>
          <a class="btn btn-sm btn-outline-secondary" href="${ad.url || '#'}" target="_blank" rel="noopener">Open</a>
        </div>
      </div>`;

    col.appendChild(card);
    adsGrid.appendChild(col);

    // attach click listener for details
    col.querySelector('.view-detail-btn').addEventListener('click', () => openDetails(ad));
  });
}

// Escape helper to avoid injection when using innerHTML with some data
function escapeHtml(s) {
  if (!s && s !== 0) return '';
  return String(s)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

function openDetails(ad) {
  const modal = new bootstrap.Modal(document.getElementById('adDetailModal'));
  document.getElementById('modalTitle').innerText = `${ad.competitor} — ${ad.platform}`;
  const modalCreative = document.getElementById('modalCreative');
  modalCreative.innerHTML = '';
  if (ad.type === 'video') {
    const v = document.createElement('video');
    v.className = 'w-100';
    v.controls = true;
    v.src = ad.creative_url;
    modalCreative.appendChild(v);
  } else {
    const img = document.createElement('img');
    img.className = 'img-fluid rounded';
    img.src = ad.creative_url;
    modalCreative.appendChild(img);
  }
  document.getElementById('modalCopy').innerText = ad.copy || '';
  document.getElementById('modalCompetitor').innerText = ad.competitor || '';
  document.getElementById('modalPlatform').innerText = ad.platform || '';
  document.getElementById('modalStart').innerText = isoToLocal(ad.start_date || '');
  document.getElementById('modalExtra').innerHTML = `
    <p class="meta-small"><strong>Ad ID:</strong> ${escapeHtml(ad.id || '')}</p>
    <p class="meta-small"><strong>Status:</strong> ${escapeHtml(ad.status || 'active')}</p>
  `;
  const openLink = document.getElementById('openInPlatform');
  openLink.href = ad.url || '#';
  modal.show();
}

async function fetchLiveAds() {
  const competitor = competitorSelect.value;
  const platform = platformSelect.value;
  const query = new URLSearchParams();
  if (competitor) query.set('competitor', competitor);
  if (platform) query.set('platform', platform);

  statusMsg.innerText = 'Fetching live ads...';
  try {
    // Replace /api/live-ads with your real endpoint
    const resp = await fetch('/api/live-ads?' + query.toString(), { cache: 'no-store' });
    if (!resp.ok) throw new Error('Network response not ok');

    const data = await resp.json();
    // validate it's an array
    if (!Array.isArray(data)) throw new Error('Invalid response format');

    renderAds(data);
    statusMsg.innerText = `Showing ${data.length} ads`;
    lastRefreshEl.innerText = new Date().toLocaleString();
  } catch (err) {
    console.warn('Fetch live ads failed:', err);
    // fallback to sample data (so UI remains usable)
    renderAds(sampleData.filter(a => {
      if (competitor && a.competitor !== competitor) return false;
      if (platform && a.platform !== platform) return false;
      return true;
    }));
    statusMsg.innerText = 'Showing cached demo ads (API unavailable)';
    lastRefreshEl.innerText = new Date().toLocaleString();
  }
}

function startPolling() {
  stopPolling();
  const secs = Math.max(5, parseInt(intervalInput.value || '60', 10));
  pollTimer = setInterval(() => {
    fetchLiveAds();
  }, secs * 1000);
}

function stopPolling() {
  if (pollTimer) {
    clearInterval(pollTimer);
    pollTimer = null;
  }
}

// UI events
refreshBtn.addEventListener('click', () => fetchLiveAds());

autoRefreshToggle.addEventListener('change', () => {
  if (autoRefreshToggle.checked) startPolling();
  else stopPolling();
});

intervalInput.addEventListener('change', () => {
  if (autoRefreshToggle.checked) startPolling();
});

// initial load
fetchLiveAds();
if (autoRefreshToggle.checked) startPolling();

</script>
@endsection
