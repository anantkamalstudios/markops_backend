@extends('layouts.app')

@section('content')
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background: #f5f7fb; }
    .page-header { margin-bottom: 20px; }
    .filters .form-control, .filters .form-select { min-height: 42px; }
    .timeline {
      position: relative;
      padding-left: 36px;
      margin-top: 20px;
    }
    .timeline::before{
      content: '';
      position: absolute;
      left: 18px;
      top: 0;
      bottom: 0;
      width: 4px;
      background: linear-gradient(180deg,#e9eef8,#dbe8ff);
      border-radius: 2px;
    }
    .timeline-item{
      position: relative;
      margin-bottom: 28px;
      padding-left: 18px;
    }
    .timeline-item .marker {
      position: absolute;
      left: -6px;
      top: 6px;
      width: 14px;
      height: 14px;
      border-radius: 50%;
      background: white;
      border: 4px solid #0d6efd;
      box-shadow: 0 2px 6px rgba(13,110,253,.12);
    }
    .timeline-item .card {
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(12,38,63,.06);
    }
    .event-badge { font-size: .8rem; padding: .35rem .6rem; border-radius: 999px; }
    .badge-start { background:#198754; color: #fff; }     /* Started */
    .badge-edit  { background:#fd7e14; color: #fff; }     /* Edited */
    .badge-stop  { background:#dc3545; color: #fff; }     /* Stopped */
    .badge-pause { background:#0dcaf0; color: #04314b; }  /* Paused */
    .meta-small { color:#6c757d; font-size:.9rem; }
    .thumb { width:110px; height:70px; object-fit:cover; border-radius:8px; }
    .pill-format { font-size:.78rem; padding:.25rem .45rem; border-radius:999px; background:#f1f3f7; margin-right:.35rem; }

    /* responsive tweaks */
    @media (max-width: 767px) {
      .timeline { padding-left: 26px; }
      .timeline::before { left: 12px; }
      .timeline-item .marker { left: -9px; }
    }
  </style>


<div class="container py-4">

  <!-- Header -->
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-start page-header gap-3">
    <div>
      <h3 class="mb-1">Ad History — <small class="text-muted">Competitor: <span id="competitorName">Brand X</span></small></h3>
      <nav style="--bs-breadcrumb-divider: '›';" aria-label="breadcrumb">
        <ol class="breadcrumb p-0 m-0">
          <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="#">Competitors</a></li>
          <li class="breadcrumb-item active" aria-current="page">Ad History</li>
        </ol>
      </nav>
    </div>

    <!-- Controls -->
    <div class="d-flex gap-2 align-items-center">
      <div class="input-group input-group-sm me-1">
        <span class="input-group-text">Range</span>
        <input id="startDate" type="date" class="form-control" />
        <input id="endDate" type="date" class="form-control" />
      </div>

      <select id="platformFilter" class="form-select form-select-sm me-1" multiple style="min-width:190px;">
        <option value="Facebook" selected>Facebook</option>
        <option value="Instagram" selected>Instagram</option>
        <option value="LinkedIn" selected>LinkedIn</option>
        <option value="Google" selected>Google</option>
        <option value="YouTube" selected>YouTube</option>
        <option value="TikTok" selected>TikTok</option>
      </select>

      <select id="changeTypeFilter" class="form-select form-select-sm me-1" style="min-width:150px;">
        <option value="">All changes</option>
        <option value="started">Started</option>
        <option value="edited">Edited</option>
        <option value="stopped">Stopped</option>
        <option value="paused">Paused</option>
      </select>

      <select id="sortOrder" class="form-select form-select-sm me-1" style="min-width:140px;">
        <option value="desc">Newest first</option>
        <option value="asc">Oldest first</option>
      </select>

      <input id="searchText" type="search" class="form-control form-control-sm" placeholder="Search text / campaign" style="min-width:180px;" />
      <button id="resetBtn" class="btn btn-outline-secondary btn-sm ms-1">Reset</button>
    </div>
  </div>

  <!-- Filters summary row -->
  <div class="mb-3">
    <small class="text-muted" id="filterSummary">Showing all events</small>
  </div>

  <!-- Timeline -->
  <div id="timeline" class="timeline"></div>

  <!-- Empty state -->
  <div id="empty" class="text-center py-5 d-none">
    <img src="https://via.placeholder.com/260x140?text=No+Campaigns" alt="empty" class="mb-3" />
    <h5>No history found for selected filters</h5>
    <p class="text-muted">Try clearing filters or changing the date range.</p>
    <button class="btn btn-sm btn-primary" id="clearFiltersCta">Clear filters</button>
  </div>

</div>

<!-- Ad Details Modal -->
<div class="modal fade" id="adModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="modalTitle" class="modal-title">Campaign Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-lg-6">
            <div id="modalCreativeArea" class="mb-3"></div>
            <p id="modalCopy" class="small text-muted"></p>

            <div class="d-flex gap-2 flex-wrap">
              <span id="modalPlatformBadge" class="badge bg-primary"></span>
              <span id="modalDuration" class="badge bg-light text-dark"></span>
              <span id="modalFormats" class="badge bg-light text-dark"></span>
            </div>

            <hr />

            <h6>Metadata</h6>
            <ul class="list-unstyled small text-muted mb-0">
              <li><strong>Campaign:</strong> <span id="modalCampaignName"></span></li>
              <li><strong>Competitor:</strong> <span id="modalCompetitor"></span></li>
              <li><strong>Start:</strong> <span id="modalStart"></span></li>
              <li><strong>End:</strong> <span id="modalEnd"></span></li>
              <li><strong>Budget:</strong> <span id="modalBudget"></span></li>
            </ul>
          </div>

          <div class="col-lg-6">
            <h6>Change Log</h6>
            <div class="table-responsive">
              <table class="table table-sm align-middle">
                <thead class="table-light">
                  <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Details</th>
                    <th>Changed Fields</th>
                  </tr>
                </thead>
                <tbody id="modalChangeLog">
                </tbody>
              </table>
            </div>

            <hr />

            <h6>Version Compare</h6>
            <div id="compareArea" class="small text-muted">
              <p>Select two change-log rows to compare versions (not implemented in demo)</p>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <a id="openExternal" class="btn btn-outline-primary" href="#" target="_blank" rel="noopener">Open in platform</a>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
/*
  Demo client-side Ad History timeline
  - Replace demoData with API data or wire up fetch calls.
  - Events include: type = started|edited|stopped|paused
*/

const demoData = [
  {
    id: 'camp-1001',
    campaign: 'Winter Collection - Launch',
    competitor: 'Brand X',
    platform: 'Facebook',
    formats: ['Image','Video'],
    start: '2025-01-05',
    end: '2025-02-04',
    budget: '$150/day',
    creative: 'https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg',
    copy: 'Launch of winter collection, 30% off select styles.',
    events: [
      { id: 'e1', date: '2025-01-05T09:10:00Z', type: 'started', details: 'Campaign launched with initial creative & CTA "Shop Now".', changed_fields: ['creative','cta','budget'] },
      { id: 'e2', date: '2025-01-08T14:05:00Z', type: 'edited',  details: 'Updated primary text and headline.', changed_fields: ['text','headline'] },
      { id: 'e3', date: '2025-01-20T08:00:00Z', type: 'edited',  details: 'Replaced image creative with carousel set.', changed_fields: ['creative','format'] },
      { id: 'e4', date: '2025-02-04T23:59:00Z', type: 'stopped', details: 'Campaign stopped after scheduled end.', changed_fields: [] }
    ]
  },

  {
    id: 'camp-1002',
    campaign: 'Valentines Promo',
    competitor: 'Brand X',
    platform: 'Instagram',
    formats: ['Reel','Story'],
    start: '2025-02-10',
    end: '2025-02-16',
    budget: '$90/day',
    creative: 'https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg',
    copy: 'Special valentines offers — limited time only.',
    events: [
      { id: 'e5', date: '2025-02-10T07:00:00Z', type: 'started', details: 'Launched Reel and Story ads.', changed_fields: ['creative','format'] },
      { id: 'e6', date: '2025-02-12T10:12:00Z', type: 'edited',  details: 'CTA changed from Learn More to Shop.', changed_fields: ['cta'] },
      { id: 'e7', date: '2025-02-14T16:00:00Z', type: 'paused',  details: 'Paused campaign for brief moderation.', changed_fields: [] },
      { id: 'e8', date: '2025-02-16T23:59:00Z', type: 'stopped', details: 'Campaign ended.', changed_fields: [] }
    ]
  },

  {
    id: 'camp-1003',
    campaign: 'Q2 B2B Push',
    competitor: 'Brand X',
    platform: 'LinkedIn',
    formats: ['Text','Image'],
    start: '2025-03-01',
    end: '2025-03-31',
    budget: '$200/day',
    creative: 'https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg',
    copy: 'Sign up for a free enterprise demo.',
    events: [
      { id: 'e9', date: '2025-03-01T07:00:00Z', type: 'started', details: 'Campaign launched with lead-gen form.', changed_fields: ['targeting','creative'] },
      { id: 'e10', date: '2025-03-10T09:30:00Z', type: 'edited', details: 'Increased budget and added new ad copy.', changed_fields: ['budget','text'] }
    ]
  }
];

const timelineEl = document.getElementById('timeline');
const emptyEl = document.getElementById('empty');
const filterSummary = document.getElementById('filterSummary');

const startDateInput = document.getElementById('startDate');
const endDateInput = document.getElementById('endDate');
const platformFilter = document.getElementById('platformFilter');
const changeTypeFilter = document.getElementById('changeTypeFilter');
const sortOrder = document.getElementById('sortOrder');
const searchText = document.getElementById('searchText');

const resetBtn = document.getElementById('resetBtn');
const clearFiltersCta = document.getElementById('clearFiltersCta');

let allEvents = []; // flattened events with campaign meta

function flattenData(data) {
  const arr = [];
  data.forEach(c => {
    c.events.forEach(ev => {
      arr.push({
        ...ev,
        campaignId: c.id,
        campaignName: c.campaign,
        competitor: c.competitor,
        platform: c.platform,
        formats: c.formats,
        start: c.start,
        end: c.end,
        budget: c.budget,
        creative: c.creative,
        copy: c.copy
      });
    });
  });
  return arr;
}

function parseDateISO(d) {
  return new Date(d);
}

function formatDate(d) {
  if (!d) return '';
  const dt = new Date(d);
  return dt.toLocaleString();
}

function badgeForType(t) {
  if (t === 'started') return `<span class="event-badge badge-start">Started</span>`;
  if (t === 'edited')  return `<span class="event-badge badge-edit">Edited</span>`;
  if (t === 'stopped') return `<span class="event-badge badge-stop">Stopped</span>`;
  if (t === 'paused')  return `<span class="event-badge badge-pause">Paused</span>`;
  return `<span class="event-badge bg-secondary text-white">${t}</span>`;
}

function renderTimeline(events) {
  timelineEl.innerHTML = '';
  if (!events.length) {
    emptyEl.classList.remove('d-none');
    filterSummary.innerText = 'No events match the selected filters.';
    return;
  }
  emptyEl.classList.add('d-none');

  // group by date (local date string)
  const grouped = {};
  events.forEach(ev => {
    const day = parseDateISO(ev.date).toLocaleDateString();
    if (!grouped[day]) grouped[day] = [];
    grouped[day].push(ev);
  });

  // sort days according to sortOrder
  const days = Object.keys(grouped).sort((a,b) => {
    const s = sortOrder.value === 'asc' ? 1 : -1;
    return s * (new Date(a) - new Date(b));
  });

  days.forEach(day => {
    // day header
    const dayHeader = document.createElement('div');
    dayHeader.className = 'mb-2 text-muted';
    dayHeader.innerHTML = `<strong>${day}</strong>`;
    timelineEl.appendChild(dayHeader);

    // events for day (sorted by time)
    grouped[day].sort((a,b) => {
      const s = sortOrder.value === 'asc' ? 1 : -1;
      return s * (new Date(a.date) - new Date(b.date));
    }).forEach(ev => {
      const item = document.createElement('div');
      item.className = 'timeline-item d-flex align-items-start';

      const marker = document.createElement('div');
      marker.className = 'marker';
      item.appendChild(marker);

      const col = document.createElement('div');
      col.className = 'w-100';

      // card content
      const card = document.createElement('div');
      card.className = 'card p-3';

      // compatible thumbnail
      const thumb = ev.creative ? `<img src="${ev.creative}" alt="thumb" class="thumb me-3" />` : '';

      card.innerHTML = `
        <div class="d-flex align-items-start gap-2">
          ${thumb}
          <div class="flex-fill">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="h6 mb-1">${escapeHtml(ev.campaignName)}</div>
                <div class="meta-small">${escapeHtml(ev.platform)} • ${escapeHtml(ev.competitor)} • <small>${new Date(ev.date).toLocaleTimeString()}</small></div>
              </div>
              <div class="text-end">
                ${badgeForType(ev.type)}
                <div class="meta-small mt-1">${formatDate(ev.date)}</div>
              </div>
            </div>

            <div class="mt-2">
              <p class="mb-1">${escapeHtml(ev.details)}</p>
              <div class="small text-muted">
                <strong>Changed:</strong> ${ev.changed_fields.length ? escapeHtml(ev.changed_fields.join(', ')) : '—'}
              </div>

              <div class="mt-2 d-flex gap-2">
                <button class="btn btn-sm btn-outline-primary viewDetailsBtn" data-event-id="${ev.id}"><i class="bi bi-eye"></i> View</button>
                <button class="btn btn-sm btn-outline-secondary compareBtn" data-event-id="${ev.id}" disabled><i class="bi bi-people"></i> Compare</button>
              </div>
            </div>
          </div>
        </div>
      `;

      col.appendChild(card);
      item.appendChild(col);
      timelineEl.appendChild(item);

      // bind view button
      card.querySelector('.viewDetailsBtn').addEventListener('click', () => openModalForEvent(ev));
    });
  });

  filterSummary.innerText = `Showing ${events.length} event(s) • ${Object.keys(grouped).length} day(s)`;
}

// utils
function escapeHtml(s) {
  if (!s && s !== 0) return '';
  return String(s)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

// Filtering logic
function applyFilters() {
  const start = startDateInput.value ? new Date(startDateInput.value) : null;
  const end = endDateInput.value ? new Date(endDateInput.value) : null;
  if (end) {
    // include whole day
    end.setHours(23,59,59,999);
  }

  const platforms = Array.from(platformFilter.options).filter(o => o.selected).map(o => o.value);
  const changeType = changeTypeFilter.value;
  const text = searchText.value.trim().toLowerCase();

  let filtered = allEvents.slice();

  if (start) filtered = filtered.filter(ev => new Date(ev.date) >= start);
  if (end) filtered = filtered.filter(ev => new Date(ev.date) <= end);
  if (platforms.length) filtered = filtered.filter(ev => platforms.includes(ev.platform));
  if (changeType) filtered = filtered.filter(ev => ev.type === changeType);
  if (text) filtered = filtered.filter(ev =>
    ev.details.toLowerCase().includes(text) ||
    ev.campaignName.toLowerCase().includes(text) ||
    (ev.copy && ev.copy.toLowerCase().includes(text))
  );

  renderTimeline(filtered);
}

// open modal for event -> show campaign & change log
function openModalForEvent(ev) {
  const modal = new bootstrap.Modal(document.getElementById('adModal'));
  document.getElementById('modalTitle').innerText = `${ev.campaignName} — ${ev.platform}`;
  document.getElementById('modalCreativeArea').innerHTML = ev.creative ? `<img src="${ev.creative}" class="img-fluid rounded mb-2" alt="creative">` : '';
  document.getElementById('modalCopy').innerText = ev.copy || '';
  document.getElementById('modalPlatformBadge').innerText = ev.platform;
  document.getElementById('modalDuration').innerText = `${ev.start || '—'} → ${ev.end || '—'}`;
  document.getElementById('modalFormats').innerText = (ev.formats || []).join(', ');
  document.getElementById('modalCampaignName').innerText = ev.campaignName;
  document.getElementById('modalCompetitor').innerText = ev.competitor;
  document.getElementById('modalStart').innerText = ev.start || '';
  document.getElementById('modalEnd').innerText = ev.end || '';
  document.getElementById('modalBudget').innerText = ev.budget || '—';
  document.getElementById('openExternal').href = '#';

  // build change log for the campaign (from allEvents)
  const log = allEvents.filter(e => e.campaignId === ev.campaignId).sort((a,b)=> new Date(b.date)-new Date(a.date));
  const tbody = document.getElementById('modalChangeLog');
  tbody.innerHTML = '';
  log.forEach(l => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="small">${new Date(l.date).toLocaleString()}</td>
      <td class="small">${l.type}</td>
      <td class="small">${escapeHtml(l.details)}</td>
      <td class="small">${l.changed_fields.length ? escapeHtml(l.changed_fields.join(', ')) : '—'}</td>
    `;
    tbody.appendChild(tr);
  });

  modal.show();
}

// initialization
function init() {
  allEvents = flattenData(demoData);
  // default sort descending
  sortOrder.value = 'desc';
  applyFilters();
}

// events
[startDateInput, endDateInput].forEach(i => i.addEventListener('change', applyFilters));
platformFilter.addEventListener('change', applyFilters);
changeTypeFilter.addEventListener('change', applyFilters);
sortOrder.addEventListener('change', applyFilters);
searchText.addEventListener('input', () => setTimeout(applyFilters, 200));
resetBtn.addEventListener('click', () => {
  startDateInput.value = '';
  endDateInput.value = '';
  Array.from(platformFilter.options).forEach(o => o.selected = true);
  changeTypeFilter.value = '';
  sortOrder.value = 'desc';
  searchText.value = '';
  applyFilters();
});
clearFiltersCta.addEventListener('click', () => {
  resetBtn.click();
});

init();

</script>
@endsection
