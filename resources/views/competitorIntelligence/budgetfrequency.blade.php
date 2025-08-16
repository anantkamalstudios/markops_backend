@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<!-- FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<style>
    h2, h4 {
        font-weight: 700;
        color: #343a40;
    }
    /* Budget Section */
    #budgetEstimates {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgb(0 0 0 / 0.08);
        padding: 1rem 1.25rem;
    }
    .budget-card {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        transition: transform 0.15s ease;
    }
    .budget-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .budget-title {
        font-weight: 600;
        color: #212529;
    }
    .budget-tooltip {
        cursor: help;
        margin-left: 6px;
        color: #6c757d;
    }
    .progress {
        height: 8px;
        margin-top: 6px;
    }
</style>

<div class="container">
    <h2 class="mb-5 text-center">Budget & Frequency Estimations</h2>

    <!-- Budget & Frequency Estimations -->
    <section class="mb-5">
        <div id="budgetEstimates" aria-live="polite" aria-atomic="true"></div>
    </section>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- FontAwesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
    // Sample data
    const budgetEstimatesData = [
        { competitor: "Competitor A", estimatedSpend: 45000, estimatedFrequency: 25, methodology: "Estimated from average CPC and impressions data." },
        { competitor: "Competitor B", estimatedSpend: 62000, estimatedFrequency: 35, methodology: "Based on third-party ad analytics and historical trends." },
        { competitor: "Competitor C", estimatedSpend: 30000, estimatedFrequency: 20, methodology: "Derived from engagement and estimated CPM values." },
        { competitor: "Competitor D", estimatedSpend: 41000, estimatedFrequency: 28, methodology: "Calculated from competitor campaign budgets and activity." },
        { competitor: "Competitor E", estimatedSpend: 27000, estimatedFrequency: 18, methodology: "Based on ad impressions and click-through data." }
    ];

    const budgetEstimates = document.getElementById('budgetEstimates');

    function renderBudgetEstimates() {
        budgetEstimates.innerHTML = '';

        // Find max values for scaling progress bars
        const maxSpend = Math.max(...budgetEstimatesData.map(b => b.estimatedSpend));
        const maxFrequency = Math.max(...budgetEstimatesData.map(b => b.estimatedFrequency));

        budgetEstimatesData.forEach(b => {
            const card = document.createElement('div');
            card.className = 'budget-card';

            card.innerHTML = `
                <div class="d-flex justify-content-between align-items-center">
                    <div class="budget-title">${b.competitor}</div>
                    <i class="fa fa-info-circle budget-tooltip" tabindex="0" role="button" 
                       data-bs-toggle="tooltip" title="${b.methodology}"></i>
                </div>
                <div class="mt-2">
                    <small class="text-muted">Estimated Spend</small>
                    <div class="fw-semibold text-success">$${b.estimatedSpend.toLocaleString()}</div>
                    <div class="progress">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: ${(b.estimatedSpend / maxSpend) * 100}%"></div>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Estimated Frequency</small>
                    <div class="fw-semibold text-primary">${b.estimatedFrequency}</div>
                    <div class="progress">
                        <div class="progress-bar bg-primary" role="progressbar" 
                             style="width: ${(b.estimatedFrequency / maxFrequency) * 100}%"></div>
                    </div>
                </div>
            `;

            budgetEstimates.appendChild(card);
        });

        // Enable tooltips
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            new bootstrap.Tooltip(el);
        });
    }

    // Initial render
    renderBudgetEstimates();
</script>
@endsection
