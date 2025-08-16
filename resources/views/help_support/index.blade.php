@extends('layouts.app')
@section('content')

  <div class="container">
    <h1 class="mb-4 text-center">Help Center & Support</h1>

    <!-- Search FAQ -->
    <div class="faq-search input-group mb-4">
      <input type="text" id="faqSearchInput" class="form-control" placeholder="Search FAQs..." aria-label="Search FAQs" />
      <button class="btn btn-primary" id="faqSearchBtn">Search</button>
    </div>

    <!-- Sections Grid -->
    <div class="row g-4">

      <!-- FAQs & Documentation -->
      <div class="col-md-6 col-lg-4">
        <div class="card p-3 h-100" id="faqSection">
          <h3>FAQs & Documentation</h3>
          <div id="faqList" class="accordion mt-3" role="region" aria-live="polite"></div>
          <a href="docs.html" class="btn btn-link mt-3">Browse Full Docs Archive</a>
        </div>
      </div>

      <!-- Video Tutorials -->
      <div class="col-md-6 col-lg-4">
        <div class="card p-3 h-100">
          <h3>Video Tutorials</h3>
          <div id="videoGallery" class="row g-3 mt-3">
            <!-- Videos injected by JS -->
          </div>
          <a href="tutorials.html" class="btn btn-link mt-3">More Tutorials</a>
        </div>
      </div>

      <!-- Chat Support -->
      <div class="col-md-6 col-lg-4">
        <div class="card p-3 h-100 d-flex flex-column justify-content-between">
          <h3>Chat Support</h3>
          <div class="chat-widget-placeholder mt-3 mb-3" aria-label="Chat support widget placeholder">
            Chat widget integration here
          </div>
          <a href="support.html" class="btn btn-primary">Open Support Form</a>
        </div>
      </div>

      <!-- Report a Bug -->
      <div class="col-md-6 col-lg-6">
        <div class="card p-3 h-100">
          <h3>Report a Bug</h3>
          <form id="bugForm" class="mt-3" novalidate>
            <div class="mb-3">
              <label for="bugTitle" class="form-label">Title <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="bugTitle" required />
              <div class="invalid-feedback">Please provide a title.</div>
            </div>
            <div class="mb-3">
              <label for="bugDescription" class="form-label">Description <span class="text-danger">*</span></label>
              <textarea class="form-control" id="bugDescription" rows="4" required></textarea>
              <div class="invalid-feedback">Please provide a description.</div>
            </div>
            <div class="mb-3">
              <label for="bugAttachment" class="form-label">Attachment (optional)</label>
              <input type="file" class="form-control" id="bugAttachment" accept=".png,.jpg,.jpeg,.pdf,.txt" />
            </div>
            <button type="submit" class="btn btn-danger">Submit Bug Report</button>
            <div id="bugFormMsg" class="mt-2"></div>
          </form>
        </div>
      </div>

      <!-- Feature Requests -->
      <div class="col-md-6 col-lg-6">
        <div class="card p-3 h-100">
          <h3>Feature Requests</h3>
          <form id="featureForm" class="mt-3" novalidate>
            <div class="mb-3">
              <label for="featureTitle" class="form-label">Feature Title <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="featureTitle" required />
              <div class="invalid-feedback">Please provide a feature title.</div>
            </div>
            <div class="mb-3">
              <label for="featureDescription" class="form-label">Description <span class="text-danger">*</span></label>
              <textarea class="form-control" id="featureDescription" rows="4" required></textarea>
              <div class="invalid-feedback">Please provide a description.</div>
            </div>
            <button type="submit" class="btn btn-success">Submit Feature Request</button>
            <div id="featureFormMsg" class="mt-2"></div>
          </form>

          <hr />

          <h5>Vote on Features</h5>
          <ul class="list-group" id="featureVoteList" aria-live="polite"></ul>
        </div>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Sample FAQ data
    const faqs = [
      {
        question: "How do I reset my password?",
        answer: "Click the 'Forgot Password' link on the login page and follow the instructions."
      },
      {
        question: "Where can I find API documentation?",
        answer: "API docs are available in our full documentation archive, linked above."
      },
      {
        question: "How to contact support?",
        answer: "Use the chat support section or the support form to reach our team."
      }
    ];

    // Render FAQ items in accordion
    const faqList = document.getElementById('faqList');
    faqs.forEach((faq, i) => {
      const item = document.createElement('div');
      item.className = 'accordion-item';
      item.innerHTML = `
        <h2 class="accordion-header" id="heading${i}">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${i}" aria-expanded="false" aria-controls="collapse${i}">
            ${faq.question}
          </button>
        </h2>
        <div id="collapse${i}" class="accordion-collapse collapse" aria-labelledby="heading${i}" data-bs-parent="#faqList">
          <div class="accordion-body">${faq.answer}</div>
        </div>`;
      faqList.appendChild(item);
    });

    // FAQ Search
    document.getElementById('faqSearchBtn').addEventListener('click', () => {
      const term = document.getElementById('faqSearchInput').value.toLowerCase();
      const items = faqList.querySelectorAll('.accordion-item');
      let found = false;
      items.forEach(item => {
        const question = item.querySelector('.accordion-button').textContent.toLowerCase();
        if (question.includes(term)) {
          item.style.display = '';
          found = true;
        } else {
          item.style.display = 'none';
        }
      });
      if (!found) alert('No FAQs found matching your search.');
    });

    // Sample Video Tutorials
    const videos = [
      { title: "Getting Started", url: "https://www.youtube.com/embed/ysz5S6PUM-U" },
      { title: "Campaign Setup", url: "https://www.youtube.com/embed/ScMzIvxBSi4" },
      { title: "Using Analytics", url: "https://www.youtube.com/embed/5MgBikgcWnY" }
    ];

    const videoGallery = document.getElementById('videoGallery');
    videos.forEach(video => {
      const col = document.createElement('div');
      col.className = 'col-12 col-md-6';
      col.innerHTML = `
        <div class="ratio ratio-16x9">
          <iframe src="${video.url}" title="${video.title}" allowfullscreen></iframe>
        </div>
        <p class="mt-2 text-center">${video.title}</p>`;
      videoGallery.appendChild(col);
    });

    // Bug Report Form Submission
    const bugForm = document.getElementById('bugForm');
    const bugFormMsg = document.getElementById('bugFormMsg');
    bugForm.addEventListener('submit', e => {
      e.preventDefault();
      if (!bugForm.checkValidity()) {
        bugForm.classList.add('was-validated');
        return;
      }
      bugFormMsg.textContent = 'Submitting bug report...';
      setTimeout(() => {
        bugFormMsg.textContent = 'Bug report submitted successfully!';
        bugForm.reset();
        bugForm.classList.remove('was-validated');
      }, 1000);
    });

    // Feature Request Form Submission
    const featureForm = document.getElementById('featureForm');
    const featureFormMsg = document.getElementById('featureFormMsg');
    const featureVoteList = document.getElementById('featureVoteList');

    // Sample features with votes
    const features = [
      { id: 1, title: "Dark Mode", votes: 12 },
      { id: 2, title: "More Export Formats", votes: 8 },
      { id: 3, title: "Custom Dashboards", votes: 5 }
    ];

    function renderFeatureVotes() {
      featureVoteList.innerHTML = '';
      features.forEach(f => {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center';
        li.textContent = f.title;
        const voteBtn = document.createElement('button');
        voteBtn.className = 'btn btn-sm btn-outline-primary vote-btn';
        voteBtn.textContent = `👍 ${f.votes}`;
        voteBtn.setAttribute('aria-label', `Vote for ${f.title}`);
        voteBtn.addEventListener('click', () => {
          f.votes++;
          renderFeatureVotes();
        });
        li.appendChild(voteBtn);
        featureVoteList.appendChild(li);
      });
    }

    renderFeatureVotes();

    featureForm.addEventListener('submit', e => {
      e.preventDefault();
      if (!featureForm.checkValidity()) {
        featureForm.classList.add('was-validated');
        return;
      }
      const newFeature = {
        id: features.length + 1,
        title: document.getElementById('featureTitle').value.trim(),
        votes: 0
      };
      features.push(newFeature);
      renderFeatureVotes();
      featureFormMsg.textContent = 'Feature request submitted!';
      featureForm.reset();
      featureForm.classList.remove('was-validated');
    });
  </script>
@endsection