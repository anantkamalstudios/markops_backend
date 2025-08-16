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

    /* Timeline Container */
    #launchTimeline {
        position: relative;
        background: #fff;
        border-radius: 10px;
        padding: 1rem 1rem 1.5rem 1rem;
        box-shadow: 0 4px 15px rgb(0 0 0 / 0.12);
        font-family: Arial, sans-serif;
        user-select: none;
        overflow-x: auto;
        white-space: nowrap;
    }

    /* Timeline Bars */
    .timeline-bar {
        position: absolute;
        height: 36px;
        border-radius: 8px;
        color: white;
        padding-left: 12px;
        display: flex;
        align-items: center;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        transition: filter 0.2s;
    }

    .timeline-bar:hover,
    .timeline-bar:focus {
        filter: brightness(1.15);
        outline: none;
    }

    /* Timeline Date Axis */
    .timeline-axis {
        display: flex;
        justify-content: space-between;
        font-size: 0.8rem;
        color: #666;
        margin-top: 50px;
        user-select: none;
    }
</style>

<div class="container">
    <h2 class="mb-5 text-center">Competitor Overview Dashboard</h2>

    <!-- Launch Timeline -->
    <section class="mb-5">
        <h4 class="mb-4">Launch Timeline</h4>
        <div id="launchTimeline" tabindex="0" aria-label="Competitor launch timeline"></div>
    </section>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- FontAwesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
    // Sample Timeline Data
    const launchTimelineData = [
        { id: 1, competitorId: 1, adName: "Ad Campaign A1", start: "2025-05-01", end: "2025-05-30", color: "#0d6efd" },
        { id: 2, competitorId: 2, adName: "Ad Campaign B1", start: "2025-06-01", end: "2025-06-20", color: "#198754" },
        { id: 3, competitorId: 3, adName: "Ad Campaign C1", start: "2025-07-01", end: "2025-07-25", color: "#ffc107" },
        { id: 4, competitorId: 4, adName: "Ad Campaign D1", start: "2025-05-15", end: "2025-06-10", color: "#dc3545" },
        { id: 5, competitorId: 5, adName: "Ad Campaign E1", start: "2025-06-15", end: "2025-07-05", color: "#6f42c1" }
    ];

    const launchTimeline = document.getElementById('launchTimeline');

    function renderLaunchTimeline() {
        launchTimeline.innerHTML = '';

        // Determine timeline range
        const dates = launchTimelineData.flatMap(ad => [new Date(ad.start), new Date(ad.end)]);
        const minDate = new Date(Math.min(...dates));
        const maxDate = new Date(Math.max(...dates));
        const totalDays = (maxDate - minDate) / (1000 * 60 * 60 * 24);

        // Bar layout
        const barHeight = 36;
        const barGap = 12;
        launchTimeline.style.height = `${launchTimelineData.length * (barHeight + barGap) + 30}px`;

        launchTimelineData.forEach((ad, idx) => {
            const bar = document.createElement('div');
            bar.className = 'timeline-bar';

            const adStart = new Date(ad.start);
            const adEnd = new Date(ad.end);
            const startPercent = ((adStart - minDate) / (1000 * 60 * 60 * 24)) / totalDays * 100;
            const durationPercent = ((adEnd - adStart) / (1000 * 60 * 60 * 24)) / totalDays * 100;

            bar.style.left = `${startPercent}%`;
            bar.style.width = `${durationPercent}%`;
            bar.style.backgroundColor = ad.color;
            bar.style.top = `${idx * (barHeight + barGap)}px`;

            bar.setAttribute('tabindex', '0');
            bar.setAttribute('role', 'button');
            bar.setAttribute('aria-label', `Launch timeline for ${ad.adName}, from ${ad.start} to ${ad.end}`);
            bar.title = `${ad.adName}\n${ad.start} to ${ad.end}`;

            bar.textContent = ad.adName;

            bar.addEventListener('click', () => {
                alert(`Details for ${ad.adName} (${ad.start} to ${ad.end})`);
            });

            bar.addEventListener('keypress', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    alert(`Details for ${ad.adName} (${ad.start} to ${ad.end})`);
                }
            });

            launchTimeline.appendChild(bar);
        });

        // Timeline axis
        const axis = document.createElement('div');
        axis.className = 'timeline-axis';

        const formatDate = (d) => d.toLocaleDateString(undefined, {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });

        axis.innerHTML = `
            <span>${formatDate(minDate)}</span>
            <span>${formatDate(maxDate)}</span>
        `;

        launchTimeline.appendChild(axis);
    }

    // Initial render
    renderLaunchTimeline();
</script>
@endsection
