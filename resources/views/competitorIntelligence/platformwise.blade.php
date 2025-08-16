@extends('layouts.app')
@section('content')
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
    /* Competitor List */
    .competitor-item {
      cursor: pointer;
      transition: background-color 0.2s;
    }
    .competitor-item:hover, .competitor-item:focus {
      background-color: #e3f2fd;
      outline: none;
    }
    .competitor-badge {
      font-size: 0.75rem;
    }
    /* Heatmap */
    #heatmap {
      display: grid;
      grid-template-columns: 180px repeat(4, 1fr);
      gap: 10px 12px;
      background: white;
      padding: 1rem 1rem 1rem 1rem;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
      align-items: center;
    }
    #heatmap .platform-label {
      font-weight: 600;
      color: #495057;
      text-align: center;
      user-select: none;
      padding-bottom: 6px;
      border-bottom: 2px solid #dee2e6;
    }
    .heatmap-competitor-name {
      font-weight: 600;
      color: #212529;
      padding-left: 0.5rem;
      user-select: none;
    }
    .heatmap-cell {
      width: 42px;
      height: 42px;
      border-radius: 8px;
      cursor: default;
      transition: transform 0.2s, box-shadow 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      font-size: 0.9rem;
      color: white;
      user-select: none;
    }
    .heatmap-cell:hover {
      transform: scale(1.15);
      box-shadow: 0 0 12px rgba(0, 123, 255, 0.7);
      z-index: 2;
    }
    /* Creative Gallery */
    .creative-card {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 5px 18px rgb(0 0 0 / 0.12);
      cursor: pointer;
      transition: transform 0.25s, box-shadow 0.25s;
      background-color: white;
      user-select: none;
    }
    .creative-card:hover, .creative-card:focus {
      transform: translateY(-6px);
      box-shadow: 0 10px 24px rgb(0 0 0 / 0.18);
      outline: none;
    }
    .creative-img {
      width: 100%;
      height: 150px;
      object-fit: cover;
    }
    .creative-info {
      padding: 0.6rem 1rem;
      font-weight: 600;
      font-size: 0.92rem;
      color: #343a40;
      text-align: center;
      background: #fff;
      border-top: 1px solid #e9ecef;
      user-select: none;
    }
    /* Timeline */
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

/* Timeline bar */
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

/* Timeline date axis */
.timeline-axis {
  display: flex;
  justify-content: space-between;
  font-size: 0.8rem;
  color: #666;
  margin-top: 50px;
  user-select: none;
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
    /* Budget Estimates */
    #budgetEstimates {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgb(0 0 0 / 0.1);
      padding: 1rem 1rem 1rem 1rem;
    }
    .budget-item {
      border-bottom: 1px solid #dee2e6;
      padding: 0.75rem 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .budget-item:last-child {
      border-bottom: none;
    }
    .budget-details {
      max-width: 65%;
      color: #212529;
      font-weight: 600;
      user-select: none;
    }
    .budget-values {
      color: #495057;
      font-weight: 500;
      white-space: nowrap;
      user-select: none;
    }
    .budget-tooltip {
      cursor: help;
      margin-left: 8px;
      color: #6c757d;
      user-select: none;
    }
  </style>
</head>
<body>

<div class="container">

  <h2 class="mb-5 text-center">Platform-Wise Competitor </h2>

  <!-- Platform-Wise Competitor Activity Heatmap -->
  <section class="mb-5">
    <div id="heatmap" aria-label="Competitor activity heatmap" role="table"></div>
  </section>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- FontAwesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
  // Sample data (same as before)
  const competitors = [
    { id: 1, name: "Competitor A", details: "Top tech company specializing in SaaS." },
    { id: 2, name: "Competitor B", details: "E-commerce giant with global presence." },
    { id: 3, name: "Competitor C", details: "Innovator in mobile app marketing." },
    { id: 4, name: "Competitor D", details: "Known for aggressive social campaigns." },
    { id: 5, name: "Competitor E", details: "Startup focusing on influencer ads." }
  ];

  const platforms = ["Facebook", "Google", "Instagram", "LinkedIn"];

  const competitorActivity = [
    { competitorId: 1, platform: "Facebook", count: 45 },
    { competitorId: 1, platform: "Google", count: 25 },
    { competitorId: 1, platform: "Instagram", count: 35 },
    { competitorId: 1, platform: "LinkedIn", count: 10 },
    { competitorId: 2, platform: "Facebook", count: 60 },
    { competitorId: 2, platform: "Google", count: 50 },
    { competitorId: 2, platform: "Instagram", count: 20 },
    { competitorId: 2, platform: "LinkedIn", count: 5 },
    { competitorId: 3, platform: "Facebook", count: 15 },
    { competitorId: 3, platform: "Google", count: 10 },
    { competitorId: 3, platform: "Instagram", count: 55 },
    { competitorId: 3, platform: "LinkedIn", count: 8 },
    { competitorId: 4, platform: "Facebook", count: 40 },
    { competitorId: 4, platform: "Google", count: 30 },
    { competitorId: 4, platform: "Instagram", count: 25 },
    { competitorId: 4, platform: "LinkedIn", count: 20 },
    { competitorId: 5, platform: "Facebook", count: 12 },
    { competitorId: 5, platform: "Google", count: 18 },
    { competitorId: 5, platform: "Instagram", count: 22 },
    { competitorId: 5, platform: "LinkedIn", count: 17 }
  ];

  // --- Heatmap ---
  const heatmap = document.getElementById('heatmap');
  function renderHeatmap() {
    heatmap.innerHTML = '';
    // Header row
    const emptyCell = document.createElement('div');
    emptyCell.textContent = '';
    heatmap.appendChild(emptyCell);
    platforms.forEach(p => {
      const platformLabel = document.createElement('div');
      platformLabel.textContent = p;
      platformLabel.className = 'platform-label';
      heatmap.appendChild(platformLabel);
    });
    // Rows
    competitors.forEach(c => {
      const nameCell = document.createElement('div');
      nameCell.textContent = c.name;
      nameCell.className = 'heatmap-competitor-name';
      heatmap.appendChild(nameCell);

      platforms.forEach(p => {
        const activity = competitorActivity.find(a => a.competitorId === c.id && a.platform === p);
        const count = activity ? activity.count : 0;

        // Color intensity 0-60+
        const intensity = Math.min(count / 60, 1);
        const hue = 210; // Blue
        const saturation = 70;
        const lightness = 90 - (intensity * 50); // lighter to darker blue

        const cell = document.createElement('div');
        cell.className = 'heatmap-cell';
        cell.style.backgroundColor = `hsl(${hue}, ${saturation}%, ${lightness}%)`;
        cell.title = `${count} ads on ${p}`;
        cell.setAttribute('aria-label', `${count} ads on ${p} for ${c.name}`);
        cell.textContent = count > 0 ? count : '';
        heatmap.appendChild(cell);
      });
    });
  }


  // Initial render calls
  renderHeatmap();
</script>


@endsection
