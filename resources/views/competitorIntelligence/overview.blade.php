@extends('layouts.app')
@section('content')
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

  </style>


<div class="container">

  <h2 class="mb-5 text-center">Competitor Overview Dashboard</h2>

  <!-- Competitor List -->
  <section class="mb-5">
    <h4 class="mb-4">Competitors</h4>
    <div id="competitorList" class="list-group shadow-sm" role="list"></div>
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



  // --- Competitor List ---
  const competitorList = document.getElementById('competitorList');
  function renderCompetitorList() {
    competitorList.innerHTML = '';
    competitors.forEach(c => {
      const item = document.createElement('button');
      item.className = 'list-group-item list-group-item-action competitor-item d-flex justify-content-between align-items-center';
      item.type = 'button';
      item.setAttribute('aria-expanded', 'false');
      item.setAttribute('aria-controls', `compDetails${c.id}`);
      item.id = `compBtn${c.id}`;
      item.innerHTML = `
        <span>${c.name}</span>
        <span class="badge bg-primary competitor-badge">Details <i class="fa fa-chevron-down ms-1"></i></span>
      `;

      const details = document.createElement('div');
      details.className = 'p-3 bg-light border rounded mt-1 mb-3 visually-hidden';
      details.id = `compDetails${c.id}`;
      details.textContent = c.details;

      item.addEventListener('click', () => {
        const isExpanded = item.getAttribute('aria-expanded') === 'true';
        item.setAttribute('aria-expanded', String(!isExpanded));
        if (!isExpanded) {
          details.classList.remove('visually-hidden');
          item.querySelector('.badge').innerHTML = 'Details <i class="fa fa-chevron-up ms-1"></i>';
        } else {
          details.classList.add('visually-hidden');
          item.querySelector('.badge').innerHTML = 'Details <i class="fa fa-chevron-down ms-1"></i>';
        }
      });

      competitorList.appendChild(item);
      competitorList.appendChild(details);
    });
  }

  // Initial render calls
  renderCompetitorList();
</script>

@endsection
