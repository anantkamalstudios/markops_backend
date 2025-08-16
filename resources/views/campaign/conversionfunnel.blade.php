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
  
    /* Funnel Diagram container */
    #funnelContainer {
      max-width: 480px;
      margin: auto;
    }


    /* Tooltip custom for funnel */
    .funnel-tooltip {
      background-color: rgba(13,110,253,0.9);
      color: white;
      font-size: 0.85rem;
      padding: 0.35rem 0.5rem;
      border-radius: 4px;
      pointer-events: none;
      position: absolute;
      transform: translate(-50%, -120%);
      white-space: nowrap;
      opacity: 0;
      transition: opacity 0.15s ease-in-out;
      z-index: 100;
    }

    /* Responsive tweaks */
    @media (max-width: 575px) {
      #funnelContainer {
        max-width: 100%;
      }
    }
  </style>
</head>
<body>

<div class="container">


  <!-- Conversion Funnel Overview -->
  <section aria-label="Conversion Funnel Overview" class="card-container" id="conversionFunnelSection">
    <h2 class="section-title"><i class="fa fa-filter me-2 text-warning"></i>Conversion Funnel Overview</h2>

    <div id="funnelContainer" style="position: relative;">
      <canvas id="funnelChart" aria-label="Conversion funnel chart" role="img"></canvas>
      <div class="funnel-tooltip" id="funnelTooltip"></div>
    </div>
  </section>


</div>


<!-- Bootstrap 5 and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- FontAwesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
  const funnelStages = [
    { stage: 'Impressions', value: 50000 },
    { stage: 'Clicks', value: 10000 },
    { stage: 'Add to Cart', value: 3500 },
    { stage: 'Purchases', value: 1250 }
  ];




  // ========== Conversion Funnel Overview ==========
  const funnelCtx = document.getElementById('funnelChart').getContext('2d');
  const funnelTooltip = document.getElementById('funnelTooltip');

  // We'll create a horizontal funnel-like bar chart with decreasing widths to represent drop-off

  // Calculate funnel segment widths relative to largest value
  const maxFunnelValue = Math.max(...funnelStages.map(s => s.value));
  const funnelHeights = 50;
  const funnelSpacing = 15;

  function drawFunnel() {
    const canvas = funnelCtx.canvas;
    const ctx = funnelCtx;
    const width = canvas.width = canvas.parentElement.clientWidth * 0.9;
    const height = canvas.height = funnelStages.length * (funnelHeights + funnelSpacing);

    ctx.clearRect(0, 0, width, height);

    funnelStages.forEach((stage, i) => {
      const relativeWidth = (stage.value / maxFunnelValue) * width * 0.9;
      const x = (width - relativeWidth) / 2;
      const y = i * (funnelHeights + funnelSpacing);
      const color = `hsl(${120 - i * 25}, 70%, 60%)`;

      // Draw trapezoid funnel segment (simple rectangle for simplicity)
      ctx.fillStyle = color;
      ctx.strokeStyle = '#fff';
      ctx.lineWidth = 2;

      ctx.beginPath();
      ctx.moveTo(x, y);
      ctx.lineTo(x + relativeWidth, y);
      ctx.lineTo(x + relativeWidth, y + funnelHeights);
      ctx.lineTo(x, y + funnelHeights);
      ctx.closePath();
      ctx.fill();
      ctx.stroke();

      // Text labels
      ctx.fillStyle = '#222';
      ctx.font = 'bold 16px Arial';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText(`${stage.stage}: ${stage.value.toLocaleString()}`, width / 2, y + funnelHeights / 2);
    });
  }
  drawFunnel();

  funnelCtx.canvas.addEventListener('mousemove', (e) => {
    const rect = funnelCtx.canvas.getBoundingClientRect();
    const mouseY = e.clientY - rect.top;

    const index = Math.floor(mouseY / (funnelHeights + funnelSpacing));
    if (index >= 0 && index < funnelStages.length) {
      const stage = funnelStages[index];
      const dropOffPercent = index === 0 ? 100 : ((stage.value / funnelStages[index - 1].value) * 100).toFixed(1);
      funnelTooltip.textContent = `${stage.stage}: ${stage.value.toLocaleString()} (${dropOffPercent}% retention)`;
      funnelTooltip.style.left = e.clientX - rect.left + 'px';
      funnelTooltip.style.top = e.clientY - rect.top + 'px';
      funnelTooltip.style.opacity = 1;
    } else {
      funnelTooltip.style.opacity = 0;
    }
  });

  funnelCtx.canvas.addEventListener('mouseleave', () => {
    funnelTooltip.style.opacity = 0;
  });

</script>
@endsection
