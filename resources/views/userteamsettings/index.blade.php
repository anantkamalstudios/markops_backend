@extends('layouts.app')
@section('content')
 <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    h2 {
      color: #0d6efd;
      font-weight: 700;
      margin-bottom: 1rem;
      user-select: none;
    }
    .table thead th {
      vertical-align: middle;
    }
    .role-select {
      min-width: 130px;
    }
    .permissions-table td, .permissions-table th {
      text-align: center;
      vertical-align: middle;
      cursor: pointer;
    }
    .permissions-table td input[type="checkbox"] {
      transform: scale(1.2);
    }
    .form-switch .form-check-input {
      cursor: pointer;
    }
    .notification-channel {
      margin-left: 1rem;
      min-width: 130px;
    }
    .audit-log-search {
      max-width: 300px;
    }
    .pointer { cursor: pointer; }
  </style>
  <h1 class="mb-4 text-center">Manage Users & Roles</h1>

  <!-- Users & Roles Management -->
  <section class="mb-5">
    <h2>Team Management</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#userModal">
      <i class="bi bi-person-plus"></i> Add User
    </button>
    <div class="table-responsive">
      <table class="table table-striped align-middle" id="usersTable" aria-label="User management table">
        <thead class="table-primary">
          <tr>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Role</th>
            <th scope="col" style="width:120px;">Actions</th>
          </tr>
        </thead>
        <tbody id="usersTbody">
          <!-- Users rendered here dynamically -->
        </tbody>
      </table>
    </div>
  </section>

  <!-- Access Levels Permissions Matrix -->
  <section class="mb-5">
    <h2>Permissions Access Levels</h2>
    <div class="table-responsive">
      <table class="table table-bordered permissions-table" aria-label="Permissions matrix">
        <thead class="table-secondary">
          <tr>
            <th>Menu / Feature</th>
            <th>Admin</th>
            <th>Editor</th>
            <th>Viewer</th>
          </tr>
        </thead>
        <tbody id="permissionsTbody">
          <!-- Permissions rows rendered dynamically -->
        </tbody>
      </table>
    </div>
  </section>

  <!-- Notification Preferences -->
  <section class="mb-5">
    <h2>Notification Preferences</h2>
    <form id="notificationsForm" aria-label="Notification preferences form">
      <div class="row align-items-center mb-3">
        <div class="col-md-3 fw-semibold">Email Alerts</div>
        <div class="col-md-3 form-check form-switch">
          <input class="form-check-input" type="checkbox" id="emailAlertsToggle" />
          <label class="form-check-label" for="emailAlertsToggle">Enable</label>
        </div>
        <div class="col-md-6">
          <select class="form-select notification-channel" id="emailChannelSelect" disabled>
            <option value="daily">Daily Summary</option>
            <option value="weekly">Weekly Summary</option>
            <option value="monthly">Monthly Summary</option>
            <option value="quaterly">Quaterly Summary</option>
          </select>
        </div>
      </div>

      <div class="row align-items-center mb-3">
        <div class="col-md-3 fw-semibold">Slack Alerts</div>
        <div class="col-md-3 form-check form-switch">
          <input class="form-check-input" type="checkbox" id="slackAlertsToggle" />
          <label class="form-check-label" for="slackAlertsToggle">Enable</label>
        </div>
        <div class="col-md-6">
          <select class="form-select notification-channel" id="slackChannelSelect" disabled>
            <option value="#general">#general</option>
            <option value="#marketing">#marketing</option>
            <option value="#alerts">#alerts</option>
          </select>
        </div>
      </div>

      <div class="row align-items-center mb-3">
        <div class="col-md-3 fw-semibold">In-App Notifications</div>
        <div class="col-md-3 form-check form-switch">
          <input class="form-check-input" type="checkbox" id="inAppAlertsToggle" />
          <label class="form-check-label" for="inAppAlertsToggle">Enable</label>
        </div>
        <div class="col-md-6">
          <small class="text-muted">No channel selection required for in-app alerts</small>
        </div>
      </div>
    </form>
  </section>

  <!-- Audit Logs -->
  <section>
    <h2>Audit Logs</h2>
    <div class="mb-3 d-flex justify-content-between flex-wrap gap-3">
      <input type="search" class="form-control audit-log-search" placeholder="Search logs..." id="auditLogSearch" aria-label="Search audit logs" />
      <button class="btn btn-outline-secondary" id="clearLogsBtn" title="Clear logs">Clear Logs</button>
    </div>
    <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
      <table class="table table-striped" id="auditLogsTable" aria-label="Audit logs table">
        <thead class="table-light sticky-top">
          <tr>
            <th>Timestamp</th>
            <th>User</th>
            <th>Action</th>
            <th>Target</th>
          </tr>
        </thead>
        <tbody id="auditLogsTbody">
          <!-- Audit logs dynamically rendered -->
        </tbody>
      </table>
    </div>
  </section>

  <!-- User Modal for Add/Edit -->
  <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content needs-validation" id="userForm" novalidate>
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="userModalLabel">Add User</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="userName" class="form-label">Full Name *</label>
            <input type="text" class="form-control" id="userName" required />
            <div class="invalid-feedback">Please enter a full name.</div>
          </div>
          <div class="mb-3">
            <label for="userEmail" class="form-label">Email *</label>
            <input type="email" class="form-control" id="userEmail" required />
            <div class="invalid-feedback">Please enter a valid email.</div>
          </div>
          <div class="mb-3">
            <label for="userRole" class="form-label">Role *</label>
            <select class="form-select" id="userRole" required>
              <option value="" disabled selected>Select role</option>
              <option value="Admin">Admin</option>
              <option value="Analyst">Analyst</option>
              <option value="Research">Research</option>
              <option value="Editor">Editor</option>
              <option value="Viewer">Viewer</option>
            </select>
            <div class="invalid-feedback">Please select a role.</div>
          </div>
          <input type="hidden" id="editingUserId" />
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success rounded-pill px-4">Save</button>
          <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Sample data
    let users = [
      { id: 1, name: 'Alice Johnson', email: 'alice@example.com', role: 'Admin' },
      { id: 2, name: 'Bob Smith', email: 'bob@example.com', role: 'Editor' },
      { id: 3, name: 'Charlie Brown', email: 'charlie@example.com', role: 'Viewer' },
    ];

    const permissions = {
      Admin: ['Dashboard', 'User Management', 'Reports', 'Settings'],
      Editor: ['Dashboard', 'Reports'],
      Viewer: ['Dashboard'],
    };

    const features = ['Dashboard', 'User Management', 'Reports', 'Settings'];

    let auditLogs = [
      { time: '2025-08-11 10:15:00', user: 'Alice Johnson', action: 'Added User', target: 'Bob Smith' },
      { time: '2025-08-11 11:00:00', user: 'Bob Smith', action: 'Updated Role', target: 'Charlie Brown' },
      { time: '2025-08-11 12:30:00', user: 'Charlie Brown', action: 'Viewed Report', target: 'Sales Q2' },
    ];

    // Render Users Table
    function renderUsers() {
      const tbody = document.getElementById('usersTbody');
      tbody.innerHTML = '';
      users.forEach(user => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${user.name}</td>
          <td>${user.email}</td>
          <td>
            <select class="form-select role-select" data-user-id="${user.id}" aria-label="Select role for ${user.name}">
              <option value="Admin" ${user.role === 'Admin' ? 'selected' : ''}>Admin</option>
              <option value="Analyst" ${user.role === 'Analyst' ? 'selected' : ''}>Analyst</option>
              <option value="Research" ${user.role === 'Research' ? 'selected' : ''}>Research</option>
              <option value="Editor" ${user.role === 'Editor' ? 'selected' : ''}>Editor</option>
              <option value="Viewer" ${user.role === 'Viewer' ? 'selected' : ''}>Viewer</option>
            </select>
          </td>
          <td>
            <button class="btn btn-sm btn-outline-primary me-2" aria-label="Edit ${user.name}" data-user-id="${user.id}"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-outline-danger" aria-label="Delete ${user.name}" data-user-id="${user.id}"><i class="bi bi-trash"></i></button>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    // Render Permissions Matrix
    function renderPermissions() {
      const tbody = document.getElementById('permissionsTbody');
      tbody.innerHTML = '';
      features.forEach(feature => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td class="fw-semibold text-start">${feature}</td>
          ${['Admin', 'Editor', 'Viewer'].map(role => {
            const checked = permissions[role].includes(feature) ? 'checked' : '';
            return `<td><input type="checkbox" data-role="${role}" data-feature="${feature}" ${checked} aria-label="${role} access to ${feature}" /></td>`;
          }).join('')}
        `;
        tbody.appendChild(tr);
      });
    }

    // Render Audit Logs
    function renderAuditLogs(filter = '') {
      const tbody = document.getElementById('auditLogsTbody');
      tbody.innerHTML = '';
      const filteredLogs = auditLogs.filter(log =>
        log.user.toLowerCase().includes(filter.toLowerCase()) ||
        log.action.toLowerCase().includes(filter.toLowerCase()) ||
        log.target.toLowerCase().includes(filter.toLowerCase())
      );
      if (filteredLogs.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No matching logs found.</td></tr>';
        return;
      }
      filteredLogs.forEach(log => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${log.time}</td>
          <td>${log.user}</td>
          <td>${log.action}</td>
          <td>${log.target}</td>
        `;
        tbody.appendChild(tr);
      });
    }

    // Role change handler
    function onRoleChange(userId, newRole) {
      const user = users.find(u => u.id === userId);
      if (!user) return;
      const oldRole = user.role;
      user.role = newRole;
      auditLogs.unshift({
        time: new Date().toISOString().replace('T', ' ').substring(0,19),
        user: 'System',
        action: `Changed role from ${oldRole} to ${newRole}`,
        target: user.name
      });
      renderAuditLogs();
    }

    // User form handlers
    const userModal = new bootstrap.Modal(document.getElementById('userModal'));
    const userForm = document.getElementById('userForm');
    const userModalLabel = document.getElementById('userModalLabel');

    function openUserModal(editUser = null) {
      userForm.reset();
      userForm.classList.remove('was-validated');
      if (editUser) {
        userModalLabel.textContent = `Edit User: ${editUser.name}`;
        userForm.userName.value = editUser.name;
        userForm.userEmail.value = editUser.email;
        userForm.userRole.value = editUser.role;
        userForm.editingUserId.value = editUser.id;
      } else {
        userModalLabel.textContent = 'Add User';
        userForm.editingUserId.value = '';
      }
      userModal.show();
    }

    userForm.addEventListener('submit', e => {
      e.preventDefault();
      if (!userForm.checkValidity()) {
        userForm.classList.add('was-validated');
        return;
      }
      const id = userForm.editingUserId.value;
      const name = userForm.userName.value.trim();
      const email = userForm.userEmail.value.trim();
      const role = userForm.userRole.value;

      if (id) {
        // Edit existing user
        const user = users.find(u => u.id == id);
        user.name = name;
        user.email = email;
        user.role = role;
        auditLogs.unshift({
          time: new Date().toISOString().replace('T', ' ').substring(0,19),
          user: 'System',
          action: 'Updated user',
          target: name
        });
      } else {
        // Add new user
        const newUser = {
          id: users.length ? Math.max(...users.map(u => u.id)) + 1 : 1,
          name,
          email,
          role
        };
        users.push(newUser);
        auditLogs.unshift({
          time: new Date().toISOString().replace('T', ' ').substring(0,19),
          user: 'System',
          action: 'Added user',
          target: name
        });
      }
      renderUsers();
      renderAuditLogs();
      userModal.hide();
    });

    // Handle Edit and Delete buttons in user table
    document.getElementById('usersTbody').addEventListener('click', e => {
      if (e.target.closest('button')) {
        const btn = e.target.closest('button');
        const userId = parseInt(btn.getAttribute('data-user-id'));
        if (btn.classList.contains('btn-outline-primary')) {
          // Edit user
          const user = users.find(u => u.id === userId);
          openUserModal(user);
        }
        if (btn.classList.contains('btn-outline-danger')) {
          // Delete user
          if (confirm('Are you sure you want to delete this user?')) {
            const user = users.find(u => u.id === userId);
            users = users.filter(u => u.id !== userId);
            auditLogs.unshift({
              time: new Date().toISOString().replace('T', ' ').substring(0,19),
              user: 'System',
              action: 'Deleted user',
              target: user.name
            });
            renderUsers();
            renderAuditLogs();
          }
        }
      }
    });

    // Role dropdown change
    document.getElementById('usersTbody').addEventListener('change', e => {
      if (e.target.matches('select.role-select')) {
        const userId = parseInt(e.target.getAttribute('data-user-id'));
        onRoleChange(userId, e.target.value);
      }
    });

    // Permissions checkbox toggling
    document.getElementById('permissionsTbody').addEventListener('change', e => {
      if (e.target.matches('input[type="checkbox"]')) {
        const role = e.target.getAttribute('data-role');
        const feature = e.target.getAttribute('data-feature');
        if (e.target.checked) {
          if (!permissions[role].includes(feature)) {
            permissions[role].push(feature);
          }
        } else {
          permissions[role] = permissions[role].filter(f => f !== feature);
        }
      }
    });

    // Notification toggles enable/disable selects
    function setupNotificationToggles() {
      const emailToggle = document.getElementById('emailAlertsToggle');
      const emailSelect = document.getElementById('emailChannelSelect');
      emailToggle.addEventListener('change', () => {
        emailSelect.disabled = !emailToggle.checked;
      });

      const slackToggle = document.getElementById('slackAlertsToggle');
      const slackSelect = document.getElementById('slackChannelSelect');
      slackToggle.addEventListener('change', () => {
        slackSelect.disabled = !slackToggle.checked;
      });
    }

    // Audit log search
    document.getElementById('auditLogSearch').addEventListener('input', e => {
      renderAuditLogs(e.target.value);
    });

    // Clear logs button
    document.getElementById('clearLogsBtn').addEventListener('click', () => {
      if (confirm('Are you sure you want to clear all audit logs?')) {
        auditLogs = [];
        renderAuditLogs();
      }
    });

    // Initial render
    renderUsers();
    renderPermissions();
    renderAuditLogs();
    setupNotificationToggles();
  </script>
@endsection