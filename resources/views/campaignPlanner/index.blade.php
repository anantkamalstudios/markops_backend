@extends('layouts.app')

@section('content')
    <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  
  <!-- FontAwesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

  <!-- FullCalendar CSS -->
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />

  <style>
    body {
      background: #f9fafb;
    }
    .feature-card {
      min-height: 280px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .budget-input {
      max-width: 80px;
    }
    #budgetChart {
      max-width: 300px;
      margin: 0 auto;
    }
    #calendar {
      max-width: 100%;
      background: white;
      border-radius: 6px;
      padding: 1rem;
      box-shadow: 0 0 10px rgb(0 0 0 / 0.1);
    }
  </style>

<div class="container py-5">
  <h1 class="mb-4 text-center text-primary fw-bold">Campaign Tools Dashboard</h1>
  <div class="row g-4">
    <!-- Audience Targeting Suggestions -->
    <div class="col-md-6 col-lg-4">
      <div class="card feature-card shadow-sm p-4">
        <h4 class="mb-2">Audience Targeting Suggestions <span class="badge bg-info">Targeting Suggestions</span></h4>
        <p>Automated suggestions for ad targeting</p>
        <small class="text-muted">List of persona clusters or segments based on data</small>
        <button class="btn btn-sm btn-outline-primary mt-3" onclick="alert('Show detailed targeting suggestions')">
          View Suggestions <i class="fa fa-arrow-right ms-1"></i>
        </button>
      </div>
    </div>

    <!-- Channel & Budget Allocation Tool -->
    <div class="col-md-6 col-lg-4">
      <div class="card feature-card shadow-sm p-4 text-center">
        <h4 class="mb-3">Channel & Budget Allocation Tool <span class="badge bg-success">Budget Allocation</span></h4>
        <p>Recommended spend per platform</p>

        <div class="d-flex justify-content-around mb-3 align-items-center">
          <div>
            <label for="socialBudget" class="form-label">Social</label>
            <input type="number" id="socialBudget" class="form-control budget-input" min="0" step="100" value="4000" />
          </div>
          <div>
            <label for="searchBudget" class="form-label">Search</label>
            <input type="number" id="searchBudget" class="form-control budget-input" min="0" step="100" value="3500" />
          </div>
          <div>
            <label for="displayBudget" class="form-label">Display</label>
            <input type="number" id="displayBudget" class="form-control budget-input" min="0" step="100" value="2500" />
          </div>
        </div>

        <canvas id="budgetChart" aria-label="Budget allocation pie chart" role="img"></canvas>
      </div>
    </div>

    <!-- Competitor Gap Finder -->
    <div class="col-md-6 col-lg-4">
      <div class="card feature-card shadow-sm p-4">
        <h4 class="mb-2">Competitor Gap Finder <span class="badge bg-warning text-dark">Opportunity Gaps</span></h4>
        <p>Identify competitor blind spots</p>
        <small class="text-muted">List of keywords or placements not used by competitors</small>
        <ul class="list-group mt-3" style="max-height: 140px; overflow-y: auto;">
          <li class="list-group-item">Keyword: Eco-friendly shoes</li>
          <li class="list-group-item">Placement: Niche tech blogs</li>
          <li class="list-group-item">Keyword: Budget laptops 2025</li>
          <li class="list-group-item">Placement: Podcasts on startups</li>
          <li class="list-group-item">Keyword: Local organic foods</li>
        </ul>
      </div>
    </div>

    <!-- Recommended Ad Formats -->
    <div class="col-md-6 col-lg-6">
      <div class="card feature-card shadow-sm p-4">
        <h4 class="mb-2">Recommended Ad Formats <span class="badge bg-primary">Format Suggestions</span></h4>
        <p>Suggest ad types/forms based on trends</p>
        <small class="text-muted">Thumbnail examples or links you can click for more details</small>

        <div class="d-flex flex-wrap gap-3 mt-3">
          <div class="border rounded p-2 text-center" style="width: 100px; cursor:pointer;" title="Video Format Example" onclick="alert('Show Video format details')">
            <i class="fa fa-video fa-3x text-danger"></i>
            <p class="mt-2 mb-0">Video</p>
          </div>
          <div class="border rounded p-2 text-center" style="width: 100px; cursor:pointer;" title="Image Format Example" onclick="alert('Show Image format details')">
            <i class="fa fa-image fa-3x text-success"></i>
            <p class="mt-2 mb-0">Image</p>
          </div>
          <div class="border rounded p-2 text-center" style="width: 100px; cursor:pointer;" title="Carousel Format Example" onclick="alert('Show Carousel format details')">
            <i class="fa fa-clone fa-3x text-primary"></i>
            <p class="mt-2 mb-0">Carousel</p>
          </div>
          <div class="border rounded p-2 text-center" style="width: 100px; cursor:pointer;" title="Stories Format Example" onclick="alert('Show Stories format details')">
            <i class="fa fa-book fa-3x text-warning"></i>
            <p class="mt-2 mb-0">Stories</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Campaign Launch Calendar -->
    <div class="col-md-6 col-lg-6">
      <div class="card shadow-sm p-4 h-100">
        <h4 class="mb-3">Campaign Launch Calendar <span class="badge bg-info">Launch Calendar</span></h4>
        <div id="calendar" aria-label="Campaign launch calendar"></div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- FullCalendar -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
  // ----------- Budget Allocation Pie Chart -----------
  const ctx = document.getElementById('budgetChart').getContext('2d');
  let budgetChart;

  function updateBudgetChart() {
    const social = Number(document.getElementById('socialBudget').value);
    const search = Number(document.getElementById('searchBudget').value);
    const display = Number(document.getElementById('displayBudget').value);
    const data = [social, search, display];

    if (budgetChart) {
      budgetChart.data.datasets[0].data = data;
      budgetChart.update();
    } else {
      budgetChart = new Chart(ctx, {
        type: 'pie',
        data: {
          labels: ['Social', 'Search', 'Display'],
          datasets: [{
            data,
            backgroundColor: ['#0d6efd', '#198754', '#ffc107'],
            hoverOffset: 30,
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { position: 'bottom' },
            tooltip: { enabled: true }
          }
        }
      });
    }
  }

  ['socialBudget', 'searchBudget', 'displayBudget'].forEach(id => {
    document.getElementById(id).addEventListener('input', () => {
      updateBudgetChart();
    });
  });

  updateBudgetChart();

  // ----------- FullCalendar Launch Calendar -----------
  document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      editable: true,
      selectable: true,
      height: 450,
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
      },
      events: [
        { id: '1', title: 'Summer Sale 2025 Launch', start: '2025-06-10' },
        { id: '2', title: 'Winter Deals Start', start: '2025-11-01' },
        { id: '3', title: 'New Product Launch', start: '2025-07-15' }
      ],
      select: function(info) {
        const title = prompt('Enter campaign launch title:');
        if (title) {
          calendar.addEvent({
            title,
            start: info.startStr,
            end: info.endStr,
            allDay: info.allDay
          });
        }
        calendar.unselect();
      },
      eventClick: function(info) {
        alert('Campaign Launch: ' + info.event.title + '\nDate: ' + info.event.start.toDateString());
      }
    });
    calendar.render();
  });
</script>

@endsection
