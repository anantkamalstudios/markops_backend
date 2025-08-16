@extends('layouts.app')
@section('content')
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />

  <style>
    h1 {
      font-weight: 700;
      color: #0d6efd;
      text-shadow: 0 1px 3px rgba(13, 110, 253, 0.3);
    }
    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 12px 24px rgba(0,0,0,0.08);
      transition: box-shadow 0.3s ease, transform 0.3s ease;
      background: #ffffffcc;
      backdrop-filter: saturate(180%) blur(8px);
      min-height: 400px;
      display: flex;
      flex-direction: column;
      margin-bottom: 2rem;
    }
    .card:hover {
      box-shadow: 0 20px 40px rgba(0,0,0,0.12);
      transform: translateY(-6px);
    }
    .card h4 {
      background: linear-gradient(90deg, #0d6efd, #6610f2);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 700;
      margin-bottom: 1rem;
    }
    .btn-primary, .btn-danger, .btn-info, .btn-secondary {
      font-weight: 600;
      border-radius: 50px;
      padding: 0.55rem 1.5rem;
      box-shadow: 0 4px 12px rgb(13 110 253 / 0.3);
      transition: background-color 0.25s ease, box-shadow 0.25s ease;
    }
    .btn-primary:hover {
      background-color: #0049bb;
      box-shadow: 0 6px 16px rgb(0 73 187 / 0.5);
    }
    .btn-danger:hover {
      background-color: #b02a37;
      box-shadow: 0 6px 16px rgb(176 42 55 / 0.5);
    }
    .btn-info:hover {
      background-color: #117a8b;
      box-shadow: 0 6px 16px rgb(17 122 139 / 0.5);
    }
    .btn-secondary:hover {
      background-color: #565e64;
      box-shadow: 0 6px 16px rgb(86 94 100 / 0.5);
    }
    .btn-sm {
      border-radius: 20px;
    }
    .integration-list li {
      cursor: pointer;
      border-radius: 0.5rem;
      transition: background-color 0.25s ease, transform 0.2s ease;
      font-weight: 600;
      color: #212529;
      box-shadow: inset 0 0 0 2px transparent;
      padding: 0.7rem 1rem;
      user-select: none;
    }
    .integration-list li:hover, .integration-list li:focus-visible {
      background-color: #e7f1ff;
      box-shadow: inset 0 0 0 2px #0d6efd;
      transform: translateX(6px);
      outline: none;
    }
    .form-label {
      font-weight: 600;
      color: #212529cc;
    }
    input.form-control:focus {
      border-color: #6610f2;
      box-shadow: 0 0 5px 0 rgba(102,16,242,0.5);
    }
    #uploadStatus, #webhookStatus {
      min-height: 2rem;
      font-weight: 600;
      font-size: 0.9rem;
    }
    #btnUpload {
      border-radius: 40px;
      box-shadow: 0 4px 12px rgb(25 135 84 / 0.4);
      transition: box-shadow 0.3s ease;
    }
    #btnUpload:hover:not(:disabled) {
      box-shadow: 0 8px 24px rgb(25 135 84 / 0.7);
    }
    .modal-content {
      border-radius: 1rem;
      box-shadow: 0 16px 40px rgba(0,0,0,0.15);
    }
    .modal-header {
      background: linear-gradient(90deg, #0d6efd, #6610f2);
      color: white;
      border-bottom: none;
      border-top-left-radius: 1rem;
      border-top-right-radius: 1rem;
    }
    .modal-footer {
      border-top: none;
    }
  </style>

<div class="container py-5">
  <h1 class="mb-5 text-center">Ad Platform Connections & Integrations</h1>

  <!-- Ad Platform Connections -->
  <div class="card p-4">
    <h4>Connect Ad Platforms</h4>
    <p class="text-secondary">Link your ad accounts via OAuth or API</p>
    <div class="d-grid gap-3 mt-3">
      <button class="btn btn-primary" onclick="connectPlatform('Facebook')">
        <i class="bi bi-facebook me-2"></i> Connect Facebook
      </button>
      <button class="btn btn-danger" onclick="connectPlatform('Google Ads')">
        <i class="bi bi-google me-2"></i> Connect Google Ads
      </button>
      <button class="btn btn-info text-white" onclick="connectPlatform('LinkedIn')">
        <i class="bi bi-linkedin me-2"></i> Connect LinkedIn
      </button>
      <button class="btn btn-secondary" onclick="connectPlatform('Twitter')">
        <i class="bi bi-twitter me-2"></i> Connect Twitter
      </button>
    </div>
  </div>

  <!-- Data Import -->
  <div class="card p-4">
    <h4>Import Campaign Data</h4>
    <p class="text-secondary">Upload campaign data manually</p>
    <input type="file" id="fileInput" accept=".csv,.xlsx" class="form-control shadow-sm" aria-label="Upload campaign data file" />
    <small class="text-muted mt-2">Supported formats: CSV, XLSX</small>
    <button id="btnUpload" class="btn btn-success mt-4 shadow-sm" disabled onclick="uploadData()">
      <i class="bi bi-upload me-2"></i> Upload & Map
    </button>
    <div id="uploadStatus" class="mt-3"></div>
  </div>

  <!-- Webhooks & API Configurations -->
  <div class="card p-4">
    <h4>Webhooks & API Config</h4>
    <p class="text-secondary">Set live data triggers</p>
    <form id="webhookForm" novalidate class="flex-grow-1 d-flex flex-column">
      <div class="mb-3">
        <label for="webhookUrl" class="form-label">Webhook URL</label>
        <input type="url" class="form-control shadow-sm" id="webhookUrl" placeholder="https://yourapp.com/webhook" required />
        <div class="invalid-feedback">Please enter a valid URL.</div>
      </div>
      <fieldset class="mb-3">
        <legend class="form-label">Trigger Events</legend>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="campaign_created" id="eventCreated" checked />
          <label class="form-check-label" for="eventCreated">Campaign Created</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="campaign_updated" id="eventUpdated" />
          <label class="form-check-label" for="eventUpdated">Campaign Updated</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="ad_performance" id="eventPerformance" />
          <label class="form-check-label" for="eventPerformance">Ad Performance Update</label>
        </div>
      </fieldset>
      <button type="submit" class="btn btn-primary mt-auto shadow-sm">Save Configuration</button>
      <div id="webhookStatus" class="mt-3"></div>
    </form>
  </div>

  <!-- CRM / Slack / Email Integrations -->
  <div class="card p-4">
    <h4>App Integrations</h4>
    <p class="text-secondary">Connect external tools</p>
    <ul class="list-group integration-list" id="integrationList" role="list" aria-label="Available integrations">
      <li class="list-group-item d-flex justify-content-between align-items-center" tabindex="0" role="button" onclick="openIntegrationSetup('CRM')" onkeypress="event.key==='Enter' && openIntegrationSetup('CRM')">
        CRM Tools
        <button class="btn btn-sm btn-outline-primary rounded-pill">Setup</button>
      </li>
      <li class="list-group-item d-flex justify-content-between align-items-center" tabindex="0" role="button" onclick="openIntegrationSetup('Slack')" onkeypress="event.key==='Enter' && openIntegrationSetup('Slack')">
        Slack Integration
        <button class="btn btn-sm btn-outline-primary rounded-pill">Setup</button>
      </li>
      <li class="list-group-item d-flex justify-content-between align-items-center" tabindex="0" role="button" onclick="openIntegrationSetup('Email')" onkeypress="event.key==='Enter' && openIntegrationSetup('Email')">
        Email Marketing Tools
        <button class="btn btn-sm btn-outline-primary rounded-pill">Setup</button>
      </li>
      <li class="list-group-item d-flex justify-content-between align-items-center" tabindex="0" role="button" onclick="openIntegrationSetup('Zapier')" onkeypress="event.key==='Enter' && openIntegrationSetup('Zapier')">
        Zapier
        <button class="btn btn-sm btn-outline-primary rounded-pill">Setup</button>
      </li>
    </ul>
  </div>
</div>

<!-- Integration Setup Modal -->
<div class="modal fade" id="integrationModal" tabindex="-1" aria-labelledby="integrationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="integrationSetupForm" class="modal-content needs-validation" novalidate>
      <div class="modal-header">
        <h5 class="modal-title" id="integrationModalLabel">Setup Integration</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="integrationFieldsContainer"></div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary rounded-pill px-4">Save Settings</button>
        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Same JavaScript logic from your original code (unchanged)
  function connectPlatform(platform) {
    alert(`Redirecting to ${platform} OAuth connection...`);
  }

  const fileInput = document.getElementById('fileInput');
  const btnUpload = document.getElementById('btnUpload');
  const uploadStatus = document.getElementById('uploadStatus');

  fileInput.addEventListener('change', () => {
    uploadStatus.textContent = '';
    if (fileInput.files.length > 0) {
      const file = fileInput.files[0];
      const validTypes = ['text/csv', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'];
      if (!validTypes.includes(file.type) && !file.name.match(/\.(csv|xlsx|xls)$/i)) {
        uploadStatus.innerHTML = '<div class="text-danger">Invalid file type! Please upload CSV or XLSX files.</div>';
        btnUpload.disabled = true;
      } else {
        uploadStatus.innerHTML = `<div class="text-success">File "${file.name}" is valid and ready to upload.</div>`;
        btnUpload.disabled = false;
      }
    } else {
      btnUpload.disabled = true;
    }
  });

  async function uploadData() {
    if (!fileInput.files.length) return;
    btnUpload.disabled = true;
    uploadStatus.innerHTML = `<div class="text-info">Uploading and processing file...</div>`;
    await new Promise(r => setTimeout(r, 2000));
    uploadStatus.innerHTML = `<div class="text-success">File uploaded and mapped successfully!</div>`;
    fileInput.value = '';
    btnUpload.disabled = true;
  }

  const webhookForm = document.getElementById('webhookForm');
  const webhookStatus = document.getElementById('webhookStatus');

  webhookForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    webhookStatus.textContent = '';

    if (!webhookForm.checkValidity()) {
      e.stopPropagation();
      webhookForm.classList.add('was-validated');
      return;
    }

    webhookStatus.innerHTML = `<div class="text-info">Saving configuration...</div>`;
    await new Promise(r => setTimeout(r, 1500));
    webhookStatus.innerHTML = `<div class="text-success">Webhook configuration saved!</div>`;
    webhookForm.classList.remove('was-validated');
    webhookForm.reset();
  });

  const integrationModal = new bootstrap.Modal(document.getElementById('integrationModal'));
  const integrationModalLabel = document.getElementById('integrationModalLabel');
  const integrationFieldsContainer = document.getElementById('integrationFieldsContainer');
  const integrationSetupForm = document.getElementById('integrationSetupForm');

  const integrationFields = {
    CRM: [
      { label: 'CRM API Key', type: 'text', id: 'crmApiKey', placeholder: 'Enter your CRM API key', required: true },
      { label: 'CRM Endpoint URL', type: 'url', id: 'crmEndpoint', placeholder: 'https://crm.example.com/api', required: true },
    ],
    Slack: [
      { label: 'Slack Webhook URL', type: 'url', id: 'slackWebhook', placeholder: 'https://hooks.slack.com/services/XXX/YYY/ZZZ', required: true },
      { label: 'Channel Name', type: 'text', id: 'slackChannel', placeholder: '#marketing', required: false },
    ],
    Email: [
      { label: 'SMTP Server', type: 'text', id: 'smtpServer', placeholder: 'smtp.example.com', required: true },
      { label: 'SMTP Port', type: 'number', id: 'smtpPort', placeholder: '587', required: true, min: 1 },
      { label: 'Email Username', type: 'email', id: 'emailUsername', placeholder: 'user@example.com', required: true },
      { label: 'Email Password', type: 'password', id: 'emailPassword', placeholder: '******', required: true },
    ],
    Zapier: [
      { label: 'Zapier Webhook URL', type: 'url', id: 'zapierWebhook', placeholder: 'https://hooks.zapier.com/hooks/catch/xxx/yyy', required: true },
    ]
  };

  function openIntegrationSetup(name) {
    integrationModalLabel.textContent = `${name} Integration Setup`;
    integrationFieldsContainer.innerHTML = '';

    if (!integrationFields[name]) {
      integrationFieldsContainer.innerHTML = '<p class="text-muted">No setup fields available.</p>';
    } else {
      integrationFields[name].forEach(field => {
        const div = document.createElement('div');
        div.className = 'mb-3';

        const label = document.createElement('label');
        label.htmlFor = field.id;
        label.className = 'form-label';
        label.textContent = field.label + (field.required ? ' *' : '');

        const input = document.createElement('input');
        input.type = field.type;
        input.id = field.id;
        input.className = 'form-control shadow-sm';
        input.placeholder = field.placeholder || '';
        if(field.required) input.required = true;
        if(field.min) input.min = field.min;

        div.appendChild(label);
        div.appendChild(input);
        integrationFieldsContainer.appendChild(div);
      });
    }

    integrationSetupForm.reset();
    integrationSetupForm.classList.remove('was-validated');
    integrationModal.show();
  }

  integrationSetupForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!integrationSetupForm.checkValidity()) {
      e.stopPropagation();
      integrationSetupForm.classList.add('was-validated');
      return;
    }
    const saveBtn = integrationSetupForm.querySelector('button[type="submit"]');
    saveBtn.disabled = true;
    saveBtn.textContent = 'Saving...';
    await new Promise(r => setTimeout(r, 1500));
    alert('Integration settings saved successfully!');
    saveBtn.disabled = false;
    saveBtn.textContent = 'Save Settings';
    integrationModal.hide();
  });
</script>
@endsection
