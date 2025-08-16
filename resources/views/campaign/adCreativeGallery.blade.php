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
  /* Creative gallery */
  .creative-gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(140px,1fr));
    gap: 1rem;
  }
  .creative-card {
    background: #fefefe;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgb(0 0 0 / 0.07);
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.2s ease;
  }
  .creative-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgb(0 0 0 / 0.15);
  }
  .creative-img {
    width: 100%;
    aspect-ratio: 16 / 9;
    object-fit: cover;
    border-bottom: 1px solid #ddd;
  }
  .creative-info {
    padding: 0.5rem 0.75rem;
    font-size: 0.9rem;
    font-weight: 600;
    text-align: center;
    color: #333;
  }
</style>
</head>
<body>

<div class="container">

  <!-- Ad Creative Gallery -->
  <section aria-label="Ad Creative Gallery" class="card-container" id="creativeGallerySection">
    <h2 class="section-title"><i class="fa fa-image me-2 text-danger"></i>Ad Creative Gallery</h2>

    <div class="filter-row" role="search" aria-label="Filter creatives">
      <div class="filter-group">
        <label for="creativeFormatFilter" class="filter-label">Format</label>
        <select id="creativeFormatFilter" class="form-select" aria-label="Filter creatives by format">
          <option value="">All Formats</option>
          <option value="Image">Image</option>
          <option value="Video">Video</option>
          <option value="Carousel">Carousel</option>
        </select>
      </div>
      <div class="filter-group">
        <label for="creativeStatusFilter" class="filter-label">Status</label>
        <select id="creativeStatusFilter" class="form-select" aria-label="Filter creatives by status">
          <option value="">All Statuses</option>
          <option value="Active">Active</option>
          <option value="Paused">Paused</option>
          <option value="Completed">Completed</option>
        </select>
      </div>
    </div>

    <div class="creative-gallery" id="creativeGallery">
      <!-- Dynamic creative cards -->
    </div>
  </section>
</div>

<!-- Bootstrap 5 and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- FontAwesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
  // ========== Sample Creative Data ===========
  const creatives = [
    { id: 1, campaignId: 1, format: 'Image', status: 'Active', url: 'https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg' },
    { id: 2, campaignId: 2, format: 'Video', status: 'Paused', url: 'https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg' },
    { id: 3, campaignId: 1, format: 'Carousel', status: 'Active', url: 'https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg' },
    { id: 4, campaignId: 4, format: 'Image', status: 'Completed', url: 'https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg' },
    { id: 5, campaignId: 3, format: 'Image', status: 'Active', url: 'https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg' }
  ];

  // ========== Creative Gallery ==========
  const creativeGallery = document.getElementById('creativeGallery');
  const creativeFormatFilter = document.getElementById('creativeFormatFilter');
  const creativeStatusFilter = document.getElementById('creativeStatusFilter');

  function renderCreativeGallery() {
    const formatFilter = creativeFormatFilter.value;
    const statusFilterVal = creativeStatusFilter.value;

    creativeGallery.innerHTML = '';

    let filteredCreatives = creatives;
    if (formatFilter) {
      filteredCreatives = filteredCreatives.filter(c => c.format === formatFilter);
    }
    if (statusFilterVal) {
      filteredCreatives = filteredCreatives.filter(c => c.status === statusFilterVal);
    }

    if (!filteredCreatives.length) {
      creativeGallery.innerHTML = '<p class="text-center text-muted fs-5 mt-4">No creatives found.</p>';
      return;
    }

    filteredCreatives.forEach(c => {
      const card = document.createElement('div');
      card.className = 'creative-card';
      card.tabIndex = 0;
      card.setAttribute('aria-label', `Creative ${c.id} - Format: ${c.format}, Status: ${c.status}`);
      card.innerHTML = `
        <img src="${c.url}" alt="Creative ${c.id}" class="creative-img" loading="lazy" />
        <div class="creative-info">${c.format} | <span class="badge-status badge-${c.status}">${c.status}</span></div>
      `;
      creativeGallery.appendChild(card);
    });
  }
  creativeFormatFilter.addEventListener('change', renderCreativeGallery);
  creativeStatusFilter.addEventListener('change', renderCreativeGallery);

  // Initial render
  renderCreativeGallery();
</script>
@endsection
