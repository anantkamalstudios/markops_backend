@extends('layouts.app')

@section('content')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
  h2.section-title {
    font-weight: 700;
    color: #222;
    margin-bottom: 1rem;
    border-bottom: 3px solid #0d6efd;
    padding-bottom: 0.3rem;
  }
  .card-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgb(0 0 0 / 0.12);
    padding: 1.8rem 2.2rem;
    margin-bottom: 2.5rem;
  }
  /* Budget Tracker */
  .budget-row {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    gap: 1rem;
    flex-wrap: wrap;
  }
  .budget-label {
    flex: 1 1 120px;
    font-weight: 600;
    color: #444;
  }
  .budget-progress {
    flex: 3 1 400px;
  }
  .budget-amounts {
    flex: 1 1 120px;
    font-weight: 600;
    color: #555;
    text-align: right;
  }
</style>

<div class="container">
  <!-- Budget Utilization Tracker -->
  <section aria-label="Budget Utilization Tracker" class="card-container" id="budgetTrackerSection">
    <h2 class="section-title">
      <i class="fa fa-wallet me-2 text-info"></i>
      Budget Utilization Tracker
    </h2>
    <div id="budgetList">
      <!-- Dynamic budget rows will be injected here -->
    </div>
  </section>
</div>

<!-- Bootstrap 5 and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- FontAwesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
  // Sample Data
  const budgetLimits = [
    { campaign: 'Summer Sale 2025', used: 12500, limit: 15000 },
    { campaign: 'Winter Deals', used: 8000, limit: 10000 },
    { campaign: 'Back to School', used: 12000, limit: 12000 },
    { campaign: 'Holiday Blast', used: 7500, limit: 8000 }
  ];

  // Budget Tracker Renderer
  function renderBudgetTracker() {
    const budgetList = document.getElementById('budgetList');
    budgetList.innerHTML = '';

    budgetLimits.forEach(budget => {
      const percentUsed = Math.min((budget.used / budget.limit) * 100, 100);
      const progressClass =
        percentUsed > 90
          ? 'bg-danger'
          : percentUsed > 70
          ? 'bg-warning'
          : 'bg-success';

      const row = document.createElement('div');
      row.className = 'budget-row';

      row.innerHTML = `
        <div class="budget-label">${budget.campaign}</div>
        <div class="budget-progress">
          <div class="progress" style="height: 20px; border-radius: 12px;">
            <div
              class="progress-bar ${progressClass}"
              role="progressbar"
              style="width: ${percentUsed}%;"
              aria-valuenow="${percentUsed.toFixed(1)}"
              aria-valuemin="0"
              aria-valuemax="100"
              aria-label="Budget usage for ${budget.campaign}"
            >
              ${percentUsed.toFixed(1)}%
            </div>
          </div>
        </div>
        <div class="budget-amounts">
          $${budget.used.toLocaleString()} / $${budget.limit.toLocaleString()}
        </div>
      `;
      budgetList.appendChild(row);
    });
  }

  // Initial render
  renderBudgetTracker();
</script>
@endsection
