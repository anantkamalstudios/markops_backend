@extends('layouts.app')
@section('content')
<style>
    body { background:#f5f7fb; }
    .watchlist-card { cursor:default; }
    .alert-card { transition: transform .12s, box-shadow .12s; }
    .alert-card:hover { transform: translateY(-6px); box-shadow: 0 10px 30px rgba(10,20,40,.06); }
    .badge-platform { font-size:.72rem; margin-right:.35rem; }
    .unread-dot { width:10px; height:10px; background:#dc3545; display:inline-block; border-radius:50%; margin-left:6px; vertical-align: middle; }
    .drawer { position: fixed; right: 20px; top: 70px; width: 420px; max-width: 95vw; z-index: 1080; }
    .small-muted { font-size:.9rem; color:#6b7280; }
    .pointer { cursor:pointer; }
  </style>
<div class="container py-4">

  <!-- Header -->
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h3 class="mb-0">Competitor Alerts</h3>
      <small class="small-muted">Add competitors to a watchlist, get notified on new / paused ads — via dashboard or email.</small>
    </div>

    <div class="d-flex gap-2 align-items-center">
      <div class="me-2 text-end">
        <div class="small-muted">Auto-scan interval</div>
        <select id="scanInterval" class="form-select form-select-sm">
          <option value="15">15s (demo)</option>
          <option value="30">30s</option>
          <option value="60" selected>60s</option>
        </select>
      </div>

      <button id="openWatchlistBtn" class="btn btn-outline-primary">Watchlist</button>
      <button id="openAlertsBtn" class="btn btn-primary position-relative">
        <i class="bi bi-bell"></i>&nbsp;Alerts <span id="unreadBadge" class="badge bg-danger ms-2">0</span>
      </button>
    </div>
  </div>

  <!-- Main layout -->
  <div class="row g-4">
    <!-- Left: Watchlist quick panel + Add -->
    <div class="col-lg-4">
      <div class="card p-3 watchlist-card">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div>
            <h5 class="mb-0">Your Watchlist</h5>
            <small class="small-muted">Track competitors and configure alerts</small>
          </div>
          <div>
            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addCompetitorModal">
              <i class="bi bi-plus-lg"></i> Add
            </button>
          </div>
        </div>

        <div id="watchlistContainer" class="list-group list-group-flush"></div>

        <div class="mt-3 d-flex gap-2">
          <button id="openPrefsBtn" class="btn btn-outline-secondary btn-sm">Notification Preferences</button>
          <button id="exportWatchlist" class="btn btn-outline-primary btn-sm">Export CSV</button>
        </div>
      </div>

      <div class="card p-3 mt-3">
        <h6 class="mb-1">Quick Controls</h6>
        <p class="small-muted mb-2">Simulation & alert controls for demo mode.</p>
        <div class="d-flex gap-2">
          <button id="triggerScanBtn" class="btn btn-primary btn-sm">Run Scan Now</button>
          <button id="clearAlertsBtn" class="btn btn-outline-danger btn-sm">Clear Alerts</button>
        </div>
      </div>
    </div>

    <!-- Right: Alert analytics & list -->
    <div class="col-lg-8">
      <div class="card p-3 mb-3">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-0">Alert Feed</h5>
            <small class="small-muted">Live activity from tracked competitors</small>
          </div>
          <div class="d-flex gap-2">
            <select id="filterPlatform" class="form-select form-select-sm">
              <option value="">All platforms</option>
              <option>Facebook</option><option>Instagram</option><option>LinkedIn</option><option>Google Ads</option><option>TikTok</option>
            </select>
            <select id="filterType" class="form-select form-select-sm">
              <option value="">All change types</option>
              <option value="new">New Ad</option>
              <option value="paused">Paused</option>
              <option value="edited">Edited</option>
            </select>
            <input id="filterSearch" type="search" class="form-control form-control-sm" placeholder="Search summary / competitor" style="min-width:220px;">
            <button id="filterReset" class="btn btn-outline-secondary btn-sm">Reset</button>
          </div>
        </div>
      </div>

      <div id="feedContainer" class="row g-3"></div>
    </div>
  </div>
</div>

<!-- Alerts Drawer (right) -->
<div id="alertsDrawer" class="drawer d-none">
  <div class="card p-2">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div><strong>Alerts</strong> <small class="small-muted" id="drawerSummary">0 alerts</small></div>
      <div class="d-flex gap-1">
        <button id="exportAlerts" class="btn btn-outline-secondary btn-sm">Export</button>
        <button id="closeDrawerBtn" class="btn btn-sm btn-outline-danger">Close</button>
      </div>
    </div>
    <div id="drawerList" style="max-height:60vh; overflow:auto;" class="list-group list-group-flush"></div>
    <div class="p-2">
      <button id="markAllRead" class="btn btn-sm btn-primary w-100">Mark all as read</button>
    </div>
  </div>
</div>

<!-- Add Competitor Modal -->
<div class="modal fade" id="addCompetitorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <form id="addCompetitorForm">
        <div class="modal-header">
          <h5 class="modal-title">Add Competitor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">Brand / Competitor</label>
            <input id="compName" class="form-control" required />
          </div>
          <div class="mb-2">
            <label class="form-label">Platforms (comma separated)</label>
            <input id="compPlatforms" class="form-control" placeholder="Facebook, Instagram" />
          </div>
          <div class="mb-2">
            <label class="form-label">Notes (optional)</label>
            <textarea id="compNotes" class="form-control" rows="2"></textarea>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" id="notifyEmail" type="checkbox" checked>
            <label class="form-check-label" for="notifyEmail">Email alerts (demo)</label>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>
          <button class="btn btn-primary" type="submit">Add</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Preferences Modal -->
<div class="modal fade" id="prefsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="prefsForm">
        <div class="modal-header">
          <h5 class="modal-title">Notification Preferences</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Global Delivery</label>
            <select id="globalDelivery" class="form-select">
              <option value="dashboard">Dashboard only</option>
              <option value="email">Email only (demo)</option>
              <option value="both" selected>Dashboard + Email (demo)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Digest</label>
            <select id="digestFreq" class="form-select">
              <option value="instant">Instant</option>
              <option value="daily" selected>Daily digest</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Alert types</label>
            <div class="form-check">
              <input class="form-check-input" id="tNew" type="checkbox" checked>
              <label class="form-check-label" for="tNew">New Ads launched</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" id="tPaused" type="checkbox" checked>
              <label class="form-check-label" for="tPaused">Ads paused/stopped</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" id="tEdited" type="checkbox" checked>
              <label class="form-check-label" for="tEdited">Creative / copy edits</label>
            </div>
          </div>
          <div class="small-muted">Note: Email sending is simulated — hook your backend to integrate real email delivery.</div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Close</button>
          <button class="btn btn-primary" type="submit">Save Preferences</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Alert Detail Modal -->
<div class="modal fade" id="alertModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="alertModalTitle" class="modal-title">Alert</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="alertModalBody"></div>
      </div>
      <div class="modal-footer">
        <button id="markReadBtn" class="btn btn-primary">Mark as read</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
/* -----------------------
  Client-side Competitor Alerts (demo)
  - Data persisted in localStorage under keys:
     watchlist: array of competitors
     alerts: array of alert objects
     prefs: object
  - A simulated scanner generates alerts for watchlisted competitors
  - Replace simulation with backend webhooks or API polling in production
-------------------------*/

const LS_KEYS = { WATCH: 'ca_watchlist_v1', ALERTS: 'ca_alerts_v1', PREFS: 'ca_prefs_v1' };

// Utils
const uid = (prefix='id') => prefix + '-' + Math.random().toString(36).slice(2,9);
const nowISO = () => (new Date()).toISOString();
const readLS = (k, def) => { try { return JSON.parse(localStorage.getItem(k)) || def; } catch(e){ return def; } };
const writeLS = (k,v) => localStorage.setItem(k, JSON.stringify(v));

// Initial seed if none
if (!localStorage.getItem(LS_KEYS.WATCH)) {
  const seed = [
    { id: uid('c'), name: 'Brand X', platforms: ['Facebook','Instagram'], notes:'Top competitor', email:true },
    { id: uid('c'), name: 'Brand Y', platforms: ['Google Ads'], notes:'Watch promos', email:false }
  ];
  writeLS(LS_KEYS.WATCH, seed);
}
if (!localStorage.getItem(LS_KEYS.ALERTS)) writeLS(LS_KEYS.ALERTS, []);
if (!localStorage.getItem(LS_KEYS.PREFS)) writeLS(LS_KEYS.PREFS, { delivery:'both', digest:'daily', types:{ new:true, paused:true, edited:true } });

// DOM refs
const watchlistContainer = document.getElementById('watchlistContainer');
const feedContainer = document.getElementById('feedContainer');
const drawerList = document.getElementById('drawerList');
const unreadBadge = document.getElementById('unreadBadge');
const drawerSummary = document.getElementById('drawerSummary');

const openWatchlistBtn = document.getElementById('openWatchlistBtn');
const openAlertsBtn = document.getElementById('openAlertsBtn');
const alertsDrawer = document.getElementById('alertsDrawer');
const closeDrawerBtn = document.getElementById('closeDrawerBtn');

const addCompetitorForm = document.getElementById('addCompetitorForm');
const compName = document.getElementById('compName');
const compPlatforms = document.getElementById('compPlatforms');
const compNotes = document.getElementById('compNotes');
const notifyEmail = document.getElementById('notifyEmail');

const prefsModal = new bootstrap.Modal(document.getElementById('prefsModal'));
const prefsForm = document.getElementById('prefsForm');

const filterPlatform = document.getElementById('filterPlatform');
const filterType = document.getElementById('filterType');
const filterSearch = document.getElementById('filterSearch');
const filterReset = document.getElementById('filterReset');

const exportAlertsBtn = document.getElementById('exportAlerts');
const exportWatchlistBtn = document.getElementById('exportWatchlist');

const triggerScanBtn = document.getElementById('triggerScanBtn');
const clearAlertsBtn = document.getElementById('clearAlertsBtn');

const scanIntervalSelect = document.getElementById('scanInterval');

const alertModal = new bootstrap.Modal(document.getElementById('alertModal'));
const alertModalTitle = document.getElementById('alertModalTitle');
const alertModalBody = document.getElementById('alertModalBody');
const markReadBtn = document.getElementById('markReadBtn');

let scanTimer = null;
let currentAlertViewing = null;

// Load / render
function loadWatchlist() {
  const items = readLS(LS_KEYS.WATCH, []);
  watchlistContainer.innerHTML = '';
  if (!items.length) {
    watchlistContainer.innerHTML = `<div class="text-muted small">No competitors yet. Click Add to start tracking.</div>`;
    return;
  }
  items.forEach(c => {
    const el = document.createElement('div');
    el.className = 'list-group-item d-flex justify-content-between align-items-start';
    el.innerHTML = `
      <div>
        <div class="fw-semibold">${escape(c.name)}</div>
        <div class="small-muted">${(c.platforms||c.platforms===undefined) ? (c.platforms || []).join(', ') : ''}</div>
        <div class="small text-muted">${escape(c.notes||'')}</div>
      </div>
      <div class="text-end">
        <div class="mb-1">
          <div class="form-check form-switch d-inline-block">
            <input class="form-check-input watch-email-toggle" type="checkbox" data-id="${c.id}" ${c.email ? 'checked':''} />
            <label class="form-check-label small">Email</label>
          </div>
        </div>
        <div class="d-flex gap-1">
          <button class="btn btn-sm btn-outline-primary edit-watch" data-id="${c.id}" title="Edit"><i class="bi bi-pencil"></i></button>
          <button class="btn btn-sm btn-outline-danger remove-watch" data-id="${c.id}" title="Remove"><i class="bi bi-trash"></i></button>
        </div>
      </div>
    `;
    watchlistContainer.appendChild(el);
  });

  // bind events
  document.querySelectorAll('.remove-watch').forEach(b => b.onclick = (e) => {
    const id = e.currentTarget.dataset.id;
    removeCompetitor(id);
  });
  document.querySelectorAll('.edit-watch').forEach(b => b.onclick = (e) => {
    const id = e.currentTarget.dataset.id;
    openEditCompetitor(id);
  });
  document.querySelectorAll('.watch-email-toggle').forEach(inp => inp.onchange = (e) => {
    const id = e.currentTarget.dataset.id;
    toggleEmailForCompetitor(id, e.currentTarget.checked);
  });
}

function loadFeed() {
  const alerts = readLS(LS_KEYS.ALERTS, []);
  const prefs = readLS(LS_KEYS.PREFS, {});
  const platformFilterVal = filterPlatform.value;
  const typeFilterVal = filterType.value;
  const searchVal = filterSearch.value.trim().toLowerCase();

  // render feed (cards)
  feedContainer.innerHTML = '';
  const filtered = alerts.filter(a => {
    if (platformFilterVal && a.platform !== platformFilterVal) return false;
    if (typeFilterVal && a.changeType !== typeFilterVal) return false;
    if (searchVal && !(a.summary.toLowerCase().includes(searchVal) || a.competitor.toLowerCase().includes(searchVal))) return false;
    return true;
  }).sort((a,b) => new Date(b.time) - new Date(a.time));

  if (!filtered.length) {
    feedContainer.innerHTML = `<div class="col-12"><div class="card p-4 text-center small-muted">No alerts match the filters.</div></div>`;
  } else {
    filtered.forEach(a => {
      const col = document.createElement('div');
      col.className = 'col-12';
      col.innerHTML = `
        <div class="card p-3 alert-card">
          <div class="d-flex justify-content-between">
            <div>
              <div class="fw-semibold">${escape(a.competitor)} <small class="small-muted">• ${escape(a.platform)}</small></div>
              <div class="small text-muted">${escape(a.summary)}</div>
            </div>
            <div class="text-end">
              <div>
                <span class="badge ${badgeColor(a.changeType)} badge-platform">${labelFor(a.changeType)}</span>
                ${a.unread ? '<span class="unread-dot" title="Unread"></span>':''}
              </div>
              <div class="small-muted mt-2">${new Date(a.time).toLocaleString()}</div>
            </div>
          </div>
          <div class="mt-2 d-flex gap-2 justify-content-end">
            <button class="btn btn-sm btn-outline-primary view-alert" data-id="${a.id}">Details</button>
            <button class="btn btn-sm btn-outline-success mark-read" data-id="${a.id}">${a.unread ? 'Mark read' : 'Marked'}</button>
          </div>
        </div>
      `;
      feedContainer.appendChild(col);
    });

    // bind handlers
    document.querySelectorAll('.view-alert').forEach(b => b.onclick = (e) => {
      const id = e.currentTarget.dataset.id;
      openAlertModal(id);
    });
    document.querySelectorAll('.mark-read').forEach(b => b.onclick = (e) => {
      const id = e.currentTarget.dataset.id;
      markAlertRead(id);
    });
  }

  // update drawer and unread count
  renderDrawer();
}

function renderDrawer() {
  const alerts = readLS(LS_KEYS.ALERTS, []);
  const unread = alerts.filter(a => a.unread).length;
  unreadBadge.innerText = unread;
  drawerSummary.innerText = `${alerts.length} alert(s) • ${unread} unread`;
  drawerList.innerHTML = '';

  alerts.sort((a,b) => new Date(b.time) - new Date(a.time)).slice(0,50).forEach(a => {
    const it = document.createElement('a');
    it.href = '#';
    it.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-start';
    it.innerHTML = `<div><div class="fw-semibold">${escape(a.competitor)}</div><div class="small-muted">${escape(a.summary)}</div></div><div class="text-end"><div><span class="badge ${badgeColor(a.changeType)}">${labelFor(a.changeType)}</span></div><small class="small-muted">${new Date(a.time).toLocaleString()}</small></div>`;
    it.onclick = (e) => { e.preventDefault(); openAlertModal(a.id); };
    drawerList.appendChild(it);
  });
}

// helper label & color
function labelFor(t) {
  return t === 'new' ? 'New Ad' : t === 'paused' ? 'Paused' : t === 'edited' ? 'Edited' : t;
}
function badgeColor(t) {
  return t === 'new' ? 'bg-success text-white' : t === 'paused' ? 'bg-danger text-white' : t === 'edited' ? 'bg-warning text-dark' : 'bg-secondary';
}

// add alert (used by scanner)
function pushAlert({ competitor, platform, changeType, summary, campaignType, evidence }) {
  const alerts = readLS(LS_KEYS.ALERTS, []);
  const prefs = readLS(LS_KEYS.PREFS, {});
  const watch = readLS(LS_KEYS.WATCH, []);
  const comp = watch.find(w => w.name === competitor) || {};

  const alert = {
    id: uid('a'),
    competitor,
    platform,
    changeType,
    summary,
    campaignType,
    evidence: evidence || [],
    time: nowISO(),
    unread: true
  };
  alerts.push(alert);
  writeLS(LS_KEYS.ALERTS, alerts);
  // deliver: in demo we mark for dashboard always
  renderDrawer();
  loadFeedAndUI();

  // email simulation: if global prefs enable email OR competitor.email true
  const globalDelivery = prefs.delivery || 'both';
  const emailEnabled = (globalDelivery === 'email' || globalDelivery === 'both' || comp.email);
  if (emailEnabled && comp.email) {
    // simulate email by logging to console and showing small toast-like message
    console.info('Simulated Email ->', alert);
    // show temporary in-page notification (toast)
    showToast(`Email alert (simulated) sent for ${competitor}: ${labelFor(changeType)}`);
  }
}

// show feed toast small
function showToast(msg, timeout=2400) {
  const t = document.createElement('div');
  t.className = 'toast align-items-center text-bg-primary border-0 position-fixed p-2';
  t.style.top = '20px'; t.style.right = '20px'; t.style.zIndex = 1200;
  t.innerHTML = `<div class="d-flex align-items-center"><div class="me-2">${msg}</div><button class="btn-close btn-close-white ms-auto"></button></div>`;
  document.body.appendChild(t);
  t.querySelector('button').onclick = () => t.remove();
  setTimeout(()=> t.remove(), timeout);
}

// simulation: scanner that randomly creates alerts
function runScannerOnce() {
  const watch = readLS(LS_KEYS.WATCH, []);
  if (!watch.length) return;
  // pick random watched competitor
  const c = watch[Math.floor(Math.random()*watch.length)];
  const possibleTypes = ['new','paused','edited'];
  const changeType = possibleTypes[Math.floor(Math.random()*possibleTypes.length)];
  const platforms = c.platforms && c.platforms.length ? c.platforms : ['Facebook'];
  const platform = platforms[Math.floor(Math.random()*platforms.length)];
  // campaignType hint
  const campTypes = ['Video','Image','Carousel','Search Ads','Display'];
  const campaignType = campTypes[Math.floor(Math.random()*campTypes.length)];
  const summary = changeType === 'new'
    ? `${c.name} launched a new ${campaignType} campaign on ${platform} targeting metro users.`
    : changeType === 'paused'
    ? `${c.name} paused an existing ${campaignType} campaign on ${platform}.`
    : `${c.name} edited creative and copy for ${campaignType} campaign on ${platform}.`;
  pushAlert({ competitor: c.name, platform, changeType, summary, campaignType, evidence:['ad-scan','creative-diff'] });
}

// persistent polling
function startScanner() {
  stopScanner();
  const secs = Math.max(5, parseInt(scanIntervalSelect.value || '60',10));
  scanTimer = setInterval(() => {
    runScannerOnce();
  }, secs*1000);
}
function stopScanner() { if (scanTimer) clearInterval(scanTimer); scanTimer = null; }

// UI: add competitor
addCompetitorForm.addEventListener('submit', (e) => {
  e.preventDefault();
  const name = compName.value.trim();
  if (!name) return;
  const platforms = compPlatforms.value.split(',').map(s=>s.trim()).filter(Boolean);
  const notes = compNotes.value.trim();
  const email = notifyEmail.checked;
  const watch = readLS(LS_KEYS.WATCH, []);
  watch.push({ id: uid('c'), name, platforms, notes, email });
  writeLS(LS_KEYS.WATCH, watch);
  loadWatchlist();
  bootstrap.Modal.getInstance(document.getElementById('addCompetitorModal')).hide();
  compName.value=''; compPlatforms.value=''; compNotes.value=''; notifyEmail.checked=true;
  showToast('Competitor added to watchlist');
});

// Edit / Remove handlers
function removeCompetitor(id) {
  let watch = readLS(LS_KEYS.WATCH, []);
  watch = watch.filter(w => w.id !== id);
  writeLS(LS_KEYS.WATCH, watch);
  loadWatchlist();
  showToast('Removed from watchlist');
}
function openEditCompetitor(id) {
  const watch = readLS(LS_KEYS.WATCH, []);
  const c = watch.find(w=>w.id===id);
  if (!c) return;
  // reuse modal for edit
  compName.value = c.name; compPlatforms.value = (c.platforms||[]).join(', '); compNotes.value = c.notes || ''; notifyEmail.checked = !!c.email;
  // upon submit we'll detect editing (simple approach: remove old & add new)
  addCompetitorForm.removeEventListener('submit', addCompetitorForm._boundAdd || (()=>{}));
  function submitEdit(e) {
    e.preventDefault();
    const name = compName.value.trim();
    const platforms = compPlatforms.value.split(',').map(s=>s.trim()).filter(Boolean);
    const notes = compNotes.value.trim();
    const email = notifyEmail.checked;
    let watch = readLS(LS_KEYS.WATCH, []);
    watch = watch.map(w => w.id === id ? { id, name, platforms, notes, email } : w);
    writeLS(LS_KEYS.WATCH, watch);
    loadWatchlist();
    bootstrap.Modal.getInstance(document.getElementById('addCompetitorModal')).hide();
    // cleanup handler restore
    addCompetitorForm.removeEventListener('submit', submitEdit);
    addCompetitorForm.addEventListener('submit', addCompetitorForm._boundAdd);
    addCompetitorForm._boundAdd = addCompetitorForm._boundAdd || (()=>{});
    showToast('Competitor updated');
  }
  // swap submit handler
  addCompetitorForm._boundAdd = addCompetitorForm._boundAdd || ((ev)=>{});
  addCompetitorForm.addEventListener('submit', submitEdit);
  // open modal
  bootstrap.Modal.getInstance(document.getElementById('addCompetitorModal')) || new bootstrap.Modal(document.getElementById('addCompetitorModal'));
  const m = new bootstrap.Modal(document.getElementById('addCompetitorModal')); m.show();
}

// email toggle per competitor
function toggleEmailForCompetitor(id, enabled) {
  const watch = readLS(LS_KEYS.WATCH, []);
  const nw = watch.map(w => w.id === id ? { ...w, email: enabled } : w );
  writeLS(LS_KEYS.WATCH, nw);
}

// mark alert read/unread
function markAlertRead(id) {
  const alerts = readLS(LS_KEYS.ALERTS, []);
  const idx = alerts.findIndex(a => a.id === id);
  if (idx === -1) return;
  alerts[idx].unread = false;
  writeLS(LS_KEYS.ALERTS, alerts);
  loadFeedAndUI();
}
function markAllAlertsRead() {
  const alerts = readLS(LS_KEYS.ALERTS, []);
  alerts.forEach(a => a.unread = false);
  writeLS(LS_KEYS.ALERTS, alerts);
  loadFeedAndUI();
}

// open modal details
function openAlertModal(id) {
  const alerts = readLS(LS_KEYS.ALERTS, []);
  const a = alerts.find(x => x.id === id);
  if (!a) return;
  currentAlertViewing = id;
  alertModalTitle.innerText = `${a.competitor} — ${labelFor(a.changeType)}`;
  alertModalBody.innerHTML = `
    <p><strong>Platform:</strong> ${escape(a.platform)}</p>
    <p><strong>Campaign Type:</strong> ${escape(a.campaignType||'—')}</p>
    <p><strong>Summary:</strong> ${escape(a.summary)}</p>
    <p><strong>Evidence:</strong> ${(a.evidence||[]).join(', ')}</p>
    <p class="small-muted">Detected: ${new Date(a.time).toLocaleString()}</p>
  `;
  alertModal.show();
}

// feed helpers
function loadFeedAndUI() {
  loadFeed(); loadWatchlist(); renderDrawer();
}

// clear alerts
function clearAlerts() { writeLS(LS_KEYS.ALERTS, []); loadFeedAndUI(); showToast('All alerts cleared'); }

// export helpers
function exportCSV(rows, filename='export.csv') {
  const csv = rows.map(r => r.map(c => `"${String(c||'').replaceAll('"','""')}"`).join(',')).join('\n');
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a'); a.href = url; a.download = filename; document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(url);
}

// export alerts
exportAlertsBtn.addEventListener('click', () => {
  const alerts = readLS(LS_KEYS.ALERTS, []);
  const rows = [['Competitor','Platform','Type','Summary','Time','Unread']];
  alerts.forEach(a => rows.push([a.competitor,a.platform,a.changeType,a.summary,a.time,a.unread]));
  exportCSV(rows,'competitor_alerts.csv');
});

// export watchlist
exportWatchlistBtn.addEventListener('click', () => {
  const watch = readLS(LS_KEYS.WATCH, []);
  const rows = [['Name','Platforms','Notes','EmailAlerts']];
  watch.forEach(w => rows.push([w.name,(w.platforms||[]).join('; '),w.notes, w.email]));
  exportCSV(rows,'watchlist.csv');
});

// UI event bindings
openAlertsBtn.onclick = () => { alertsDrawer.classList.toggle('d-none'); };
closeDrawerBtn.onclick = () => { alertsDrawer.classList.add('d-none'); };
openWatchlistBtn.onclick = () => { document.getElementById('addCompetitorModal').scrollIntoView(); bootstrap.Modal.getOrCreateInstance(document.getElementById('addCompetitorModal')).show(); };
document.getElementById('markAllRead').onclick = () => { markAllAlertsRead(); showToast('All alerts marked read'); };
triggerScanBtn.onclick = () => { runScannerOnce(); showToast('Scan executed'); };
clearAlertsBtn.onclick = () => { if (confirm('Clear all alerts?')) clearAlerts(); };
filterReset.onclick = () => { filterPlatform.value=''; filterType.value=''; filterSearch.value=''; loadFeed(); };
filterPlatform.onchange = loadFeed;
filterType.onchange = loadFeed;
filterSearch.oninput = () => setTimeout(loadFeed, 200);

// prefs modal
document.getElementById('openPrefsBtn').onclick = () => prefsModal.show();
prefsForm.addEventListener('submit', (e) => {
  e.preventDefault();
  const p = {
    delivery: document.getElementById('globalDelivery').value,
    digest: document.getElementById('digestFreq').value,
    types: { new: document.getElementById('tNew').checked, paused: document.getElementById('tPaused').checked, edited: document.getElementById('tEdited').checked }
  };
  writeLS(LS_KEYS.PREFS, p);
  prefsModal.hide();
  showToast('Preferences saved');
});

// mark read btn in alert modal
markReadBtn.onclick = () => { if (currentAlertViewing) { markAlertRead(currentAlertViewing); alertModal.hide(); } };

// start / stop scanner based on interval
scanIntervalSelect.onchange = () => { startScanner(); showToast('Scan interval updated'); };

// clear alerts confirm
document.getElementById('clearAlertsBtn').onclick = () => { if (confirm('Clear all alerts?')) clearAlerts(); };

// helper to escape HTML
function escape(s) { if (!s && s !== 0) return ''; return String(s).replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;'); }

// mark a specific alert read
function markAlertRead(id) {
  const alerts = readLS(LS_KEYS.ALERTS, []);
  const idx = alerts.findIndex(a=>a.id===id);
  if (idx !== -1) { alerts[idx].unread = false; writeLS(LS_KEYS.ALERTS, alerts); loadFeedAndUI(); }
}

// init load
loadWatchlist(); loadFeed(); startScanner();

// expose some functions for debug
window._ca = { pushAlert, runScannerOnce, loadFeedAndUI, readLS, writeLS, stopScanner, startScanner };

</script>
@endsection
