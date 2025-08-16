@extends('layouts.app')

@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<!-- FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    h2, h4 {
        font-weight: 700;
        color: #343a40;
    }

    /* Engagement Chart */
    .btn-toggle-group > .btn {
        margin-right: 0.5rem;
        min-width: 90px;
    }
    .btn-toggle-group > .btn.active {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
        box-shadow: 0 0 6px rgb(13 110 253 / 0.6);
    }
</style>

<div class="container">
    <h2 class="mb-5 text-center">Ad Engagement Trends</h2>

    <!-- Ad Engagement Trends -->
    <section class="mb-5">
        <div class="btn-group btn-toggle-group mb-3" role="group" aria-label="Engagement Metrics Toggle">
            <button type="button" class="btn btn-outline-primary active" data-metric="likes" aria-pressed="true">Likes</button>
            <button type="button" class="btn btn-outline-primary" data-metric="shares" aria-pressed="false">Shares</button>
            <button type="button" class="btn btn-outline-primary" data-metric="comments" aria-pressed="false">Comments</button>
        </div>
        <canvas id="engagementChart" height="120" aria-label="Engagement metrics line chart" role="img"></canvas>
    </section>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- FontAwesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
    // Sample engagement data
    const engagementData = {
        likes: [120, 130, 110, 150, 140, 160, 170, 180],
        shares: [30, 40, 35, 50, 45, 60, 65, 70],
        comments: [10, 12, 15, 20, 18, 25, 30, 35],
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug']
    };

    const ctxEngagement = document.getElementById('engagementChart').getContext('2d');
    let engagementChart;

    function createEngagementChart(metric = 'likes') {
        if (engagementChart) engagementChart.destroy();

        engagementChart = new Chart(ctxEngagement, {
            type: 'line',
            data: {
                labels: engagementData.labels,
                datasets: [{
                    label: metric.charAt(0).toUpperCase() + metric.slice(1),
                    data: engagementData[metric],
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,0.2)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#0d6efd',
                    pointHoverBackgroundColor: '#0a58ca',
                    borderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 10 }
                    }
                },
                plugins: {
                    legend: { display: true }
                }
            }
        });
    }

    // Toggle buttons
    document.querySelectorAll('.btn-toggle-group .btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.btn-toggle-group .btn').forEach(b => {
                b.classList.remove('active');
                b.setAttribute('aria-pressed', 'false');
            });
            btn.classList.add('active');
            btn.setAttribute('aria-pressed', 'true');
            createEngagementChart(btn.dataset.metric);
        });
    });

    // Initial chart render
    createEngagementChart();
</script>
@endsection
