@extends('layouts.app')
@section('content')
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<!-- FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<style>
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
</style>

<div class="container my-5">
  <h2 class="mb-5 text-center">Competitor Ad Creatives</h2>

  <!-- Filters -->
  <div class="row g-3 mb-3">
    <div class="col-sm-6 col-md-3">
      <select id="creativeFormatFilter" class="form-select" aria-label="Filter by format">
        <option value="">All Formats</option>
        <option>Image</option>
        <option>Video</option>
        <option>Carousel</option>
      </select>
    </div>
    <div class="col-sm-6 col-md-3">
      <select id="creativeCTAFilter" class="form-select" aria-label="Filter by CTA">
        <option value="">All CTAs</option>
        <option>Shop Now</option>
        <option>Learn More</option>
        <option>Sign Up</option>
      </select>
    </div>
    <div class="col-sm-6 col-md-3">
      <input type="date" id="creativeDateFilter" class="form-control" aria-label="Filter by date" />
    </div>
    <div class="col-sm-6 col-md-3 d-flex justify-content-end">
      <button id="resetFiltersBtn" class="btn btn-outline-secondary">Reset Filters</button>
    </div>
  </div>

  <!-- Gallery -->
  <div id="creativeGallery" class="row g-4"></div>
</div>

<!-- Creative Preview Modal -->
<div class="modal fade" id="creativePreviewModal" tabindex="-1" aria-labelledby="creativePreviewLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header">
        <h5 class="modal-title" id="creativePreviewLabel">Ad Creative Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close preview"></button>
      </div>
      <div class="modal-body text-center">
        <img id="creativePreviewImg" src="" alt="Ad Creative Preview" class="img-fluid rounded" />
        <p id="creativePreviewInfo" class="mt-3 fs-5 fw-semibold"></p>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const competitors = [
    { id: 1, name: "Competitor A" },
    { id: 2, name: "Competitor B" },
    { id: 3, name: "Competitor C" },
    { id: 4, name: "Competitor D" },
    { id: 5, name: "Competitor E" }
  ];

  const competitorCreatives = [
    { id: 1, competitorId: 1, format: "Image", cta: "Shop Now", date: "2025-05-20", url: "https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" },
    { id: 2, competitorId: 2, format: "Video", cta: "Learn More", date: "2025-06-10", url: "https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" },
    { id: 3, competitorId: 3, format: "Carousel", cta: "Sign Up", date: "2025-07-15", url: "https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" },
    { id: 4, competitorId: 1, format: "Image", cta: "Shop Now", date: "2025-06-05", url: "https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" },
    { id: 5, competitorId: 4, format: "Video", cta: "Learn More", date: "2025-05-25", url: "https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" },
    { id: 6, competitorId: 5, format: "Image", cta: "Sign Up", date: "2025-07-01", url: "https://images.pexels.com/photos/267399/pexels-photo-267399.jpeg" }
  ];

  const creativeGallery = document.getElementById('creativeGallery');
  const formatFilter = document.getElementById('creativeFormatFilter');
  const ctaFilter = document.getElementById('creativeCTAFilter');
  const dateFilter = document.getElementById('creativeDateFilter');
  const resetFiltersBtn = document.getElementById('resetFiltersBtn');
  const creativePreviewModal = new bootstrap.Modal(document.getElementById('creativePreviewModal'));
  const creativePreviewImg = document.getElementById('creativePreviewImg');
  const creativePreviewInfo = document.getElementById('creativePreviewInfo');

  function filterCreatives() {
    let filtered = [...competitorCreatives];
    const formatVal = formatFilter.value;
    const ctaVal = ctaFilter.value;
    const dateVal = dateFilter.value;

    if (formatVal) filtered = filtered.filter(c => c.format === formatVal);
    if (ctaVal) filtered = filtered.filter(c => c.cta === ctaVal);
    if (dateVal) filtered = filtered.filter(c => c.date === dateVal);

    renderCreativeGallery(filtered);
  }

  function renderCreativeGallery(data = competitorCreatives) {
    creativeGallery.innerHTML = '';
    if (data.length === 0) {
      creativeGallery.innerHTML = '<p class="text-center text-muted">No ads match the selected filters.</p>';
      return;
    }
    data.forEach(c => {
      const cardCol = document.createElement('div');
      cardCol.className = 'col-sm-6 col-md-4 col-lg-3';

      const card = document.createElement('div');
      card.className = 'creative-card shadow-sm';
      card.setAttribute('tabindex', '0');
      card.setAttribute('role', 'button');
      card.setAttribute('aria-label', `Ad creative from competitor ${competitors.find(x => x.id === c.competitorId).name}, format ${c.format}, CTA ${c.cta}, date ${c.date}`);

      card.addEventListener('click', () => {
        creativePreviewImg.src = c.url;
        creativePreviewImg.alt = `Ad creative (${c.format}) from ${competitors.find(x => x.id === c.competitorId).name}`;
        creativePreviewInfo.textContent = `Competitor: ${competitors.find(x => x.id === c.competitorId).name} | Format: ${c.format} | CTA: ${c.cta} | Date: ${c.date}`;
        creativePreviewModal.show();
      });

      card.innerHTML = `
        <img src="${c.url}" alt="Ad Creative" class="creative-img" />
        <div class="creative-info">${c.format} | ${c.cta}</div>
      `;

      cardCol.appendChild(card);
      creativeGallery.appendChild(cardCol);
    });
  }

  // Event listeners
  formatFilter.addEventListener('change', filterCreatives);
  ctaFilter.addEventListener('change', filterCreatives);
  dateFilter.addEventListener('change', filterCreatives);
  resetFiltersBtn.addEventListener('click', () => {
    formatFilter.value = '';
    ctaFilter.value = '';
    dateFilter.value = '';
    renderCreativeGallery();
  });

  // Initial render
  renderCreativeGallery();
</script>
@endsection
