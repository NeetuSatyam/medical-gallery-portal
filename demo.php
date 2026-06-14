<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel — Medical Gallery Portal</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <!-- Google Fonts: Plus Jakarta Sans (body) + Clash Display feel via Syne (headings) -->
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Syne:wght@600;700;800&display=swap"
    rel="stylesheet" />

<link rel="stylesheet" href="./assets/css/admin-style.css" />
</head>

<body>

  <!-- ================================================================
     TOAST CONTAINER
================================================================= -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- ================================================================
     SIDEBAR OVERLAY (mobile)
================================================================= -->
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

  <!-- ================================================================
     ADMIN SHELL
================================================================= -->
  <div class="admin-shell">

    <!-- ============================================================
       SIDEBAR
  ============================================================ -->
    <aside class="sidebar" id="sidebar">

      <!-- Brand -->
      <a class="sidebar-brand" href="#">
        <div class="sidebar-brand-icon"><i class="bi bi-heart-pulse-fill"></i></div>
        <div class="sidebar-brand-text">
          <strong>Med Gallery</strong>
          <span>Admin Panel</span>
        </div>
      </a>

      <!-- Navigation -->
      <nav class="sidebar-nav">
        <div class="nav-section-label">Main Menu</div>

        <button class="nav-item-btn active" onclick="showSection('dashboard', this)">
          <i class="bi bi-grid-fill"></i>
          Dashboard
          <span class="nav-badge" id="dashboardBadge">0</span>
        </button>

        <button class="nav-item-btn" onclick="showSection('upload', this)">
          <i class="bi bi-cloud-upload-fill"></i>
          Upload File
        </button>

        <button class="nav-item-btn" onclick="showSection('manage', this)">
          <i class="bi bi-folder2-open"></i>
          Manage Files
          <span class="nav-badge" id="manageBadge">0</span>
        </button>

        <div class="nav-section-label">Categories</div>

        <button class="nav-item-btn" onclick="showSectionFiltered('X-Ray')">
          <i class="bi bi-radioactive"></i>
          X-Ray
        </button>
        <button class="nav-item-btn" onclick="showSectionFiltered('MRI')">
          <i class="bi bi-bounding-box"></i>
          MRI
        </button>
        <button class="nav-item-btn" onclick="showSectionFiltered('CT Scan')">
          <i class="bi bi-layers"></i>
          CT Scan
        </button>
        <button class="nav-item-btn" onclick="showSectionFiltered('Blood Report')">
          <i class="bi bi-droplet-half"></i>
          Blood Report
        </button>
        <button class="nav-item-btn" onclick="showSectionFiltered('Prescription')">
          <i class="bi bi-file-medical"></i>
          Prescription
        </button>
      </nav>

      <!-- Footer user info -->
      <div class="sidebar-footer">
        <div class="sidebar-user">
          <div class="user-avatar">A</div>
          <div class="user-info">
            <div class="user-name">Admin User</div>
            <div class="user-role">System Administrator</div>
          </div>
        </div>
      </div>
    </aside>

    <!-- ============================================================
       MAIN AREA
  ============================================================ -->
    <div class="main-area" id="mainArea">

      <!-- TOP NAVBAR -->
      <header class="top-navbar">
        <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
          <i class="bi bi-list"></i>
        </button>

        <div class="navbar-title">Admin <span>Panel</span></div>

        <!-- Global search in navbar (searches manage files) -->
        <div class="navbar-search-wrap">
          <i class="bi bi-search"></i>
          <input type="text" class="navbar-search" id="globalSearch" placeholder="Search files…"
            oninput="handleGlobalSearch(this.value)" autocomplete="off" />
        </div>

        <!-- Notification button -->
        <div class="notif-btn" title="Notifications">
          <i class="bi bi-bell"></i>
          <span class="notif-dot"></span>
        </div>

        <!-- Quick upload shortcut -->
        <button class="btn-sm-custom d-none d-md-inline-flex align-items-center gap-1"
          onclick="showSection('upload', null)">
          <i class="bi bi-plus-lg"></i> Upload
        </button>
      </header>

      <!-- PAGE CONTENT -->
      <main class="page-content">

        <!-- ============================================================
           SECTION: DASHBOARD
      ============================================================ -->
        <section class="admin-section active" id="section-dashboard">

          <div class="page-header">
            <div class="page-header-text">
              <h2>Dashboard</h2>
              <p>Overview of the Medical Gallery Portal</p>
            </div>
          </div>

          <!-- Stat cards row -->
          <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
              <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-files"></i></div>
                <div class="stat-info">
                  <div class="stat-value" id="statTotal">0</div>
                  <div class="stat-label">Total Files</div>
                </div>
              </div>
            </div>
            <div class="col-6 col-xl-3">
              <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-image"></i></div>
                <div class="stat-info">
                  <div class="stat-value" id="statImages">0</div>
                  <div class="stat-label">Images</div>
                </div>
              </div>
            </div>
            <div class="col-6 col-xl-3">
              <div class="stat-card">
                <div class="stat-icon red"><i class="bi bi-file-pdf"></i></div>
                <div class="stat-info">
                  <div class="stat-value" id="statPdfs">0</div>
                  <div class="stat-label">PDFs</div>
                </div>
              </div>
            </div>
            <div class="col-6 col-xl-3">
              <div class="stat-card">
                <div class="stat-icon amber"><i class="bi bi-tag"></i></div>
                <div class="stat-info">
                  <div class="stat-value" id="statCategories">5</div>
                  <div class="stat-label">Categories</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Recent uploads + category breakdown -->
          <div class="row g-3">
            <div class="col-lg-7">
              <div class="recent-card">
                <div class="recent-card-header">
                  <h5><i class="bi bi-clock-history me-2 text-primary-custom"></i>Recent Uploads</h5>
                  <button class="btn-sm-custom" onclick="showSection('manage', null)">View All</button>
                </div>
                <div id="recentList">
                  <!-- Injected by JS -->
                  <div style="padding:40px;text-align:center;color:var(--text-light);">
                    <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                    No uploads yet
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-5">
              <div class="recent-card h-100">
                <div class="recent-card-header">
                  <h5><i class="bi bi-pie-chart-fill me-2 text-primary-custom"></i>By Category</h5>
                </div>
                <div id="categoryBreakdown" style="padding:16px 20px;">
                  <!-- Injected by JS -->
                </div>
              </div>
            </div>
          </div>

        </section>

        <!-- ============================================================
           SECTION: UPLOAD FILE
      ============================================================ -->
        <section class="admin-section" id="section-upload">

          <div class="page-header">
            <div class="page-header-text">
              <h2>Upload File</h2>
              <p>Add a new medical record to the gallery</p>
            </div>
          </div>

          <div class="row justify-content-center">
            <div class="col-12 col-lg-8 col-xl-7">
              <div class="upload-card">
                <div class="upload-card-header">
                  <h5><i class="bi bi-cloud-upload-fill"></i> New File Upload</h5>
                </div>
                <div class="upload-card-body">

                  <form id="uploadForm" novalidate>

                    <!-- Drop zone / file input -->
                    <div class="mb-4">
                      <label class="form-label">File <span class="req">*</span></label>
                      <div class="drop-zone" id="dropZone">
                        <input type="file" id="fileInput" accept="image/*,.pdf" onchange="handleFileSelect(this)" />
                        <div class="drop-zone-icon"><i class="bi bi-cloud-upload"></i></div>
                        <div class="drop-zone-text">Drag & drop or click to browse</div>
                        <div class="drop-zone-sub">Accepts: JPG, PNG, GIF, WebP, PDF</div>
                        <div class="drop-zone-file-name" id="selectedFileName"></div>
                      </div>
                      <div class="invalid-feedback d-block" id="fileError" style="display:none!important;"></div>
                    </div>

                    <!-- Title -->
                    <div class="mb-3">
                      <label class="form-label" for="fileTitle">Title <span class="req">*</span></label>
                      <input type="text" class="form-control" id="fileTitle"
                        placeholder="e.g. Chest X-Ray — Patient #1042" />
                      <div class="invalid-feedback" id="titleError"></div>
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                      <label class="form-label" for="fileCategory">Category <span class="req">*</span></label>
                      <select class="form-select" id="fileCategory">
                        <option value="">— Select category —</option>
                        <option value="X-Ray">X-Ray</option>
                        <option value="MRI">MRI</option>
                        <option value="CT Scan">CT Scan</option>
                        <option value="Blood Report">Blood Report</option>
                        <option value="Prescription">Prescription</option>
                      </select>
                      <div class="invalid-feedback" id="categoryError"></div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                      <label class="form-label" for="fileDesc">Description <span
                          style="color:var(--text-light);font-weight:400;">(optional)</span></label>
                      <textarea class="form-control" id="fileDesc" rows="3"
                        placeholder="Add any clinical notes or context…" style="resize:vertical;"></textarea>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-3 flex-wrap">
                      <button type="submit" class="btn-upload">
                        <i class="bi bi-cloud-upload-fill"></i> Upload File
                      </button>
                      <button type="button" class="btn-reset" onclick="resetUploadForm()">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                      </button>
                    </div>

                  </form>
                </div>
              </div>
            </div>
          </div>

        </section>

        <!-- ============================================================
           SECTION: MANAGE FILES
      ============================================================ -->
        <section class="admin-section" id="section-manage">

          <div class="page-header">
            <div class="page-header-text">
              <h2>Manage Files</h2>
              <p>View, edit, or delete uploaded records</p>
            </div>
            <button class="btn-upload" onclick="showSection('upload', null)" style="padding:9px 20px;font-size:13px;">
              <i class="bi bi-plus-lg"></i> Add New
            </button>
          </div>

          <!-- Toolbar -->
          <div class="manage-toolbar">
            <div class="navbar-search-wrap" style="max-width:280px;flex:1;">
              <i class="bi bi-search"></i>
              <input type="text" class="navbar-search" id="tableSearch" placeholder="Search by title…"
                oninput="renderTable()" />
            </div>
            <select class="filter-select" id="categoryFilter" onchange="renderTable()">
              <option value="All">All Categories</option>
              <option value="X-Ray">X-Ray</option>
              <option value="MRI">MRI</option>
              <option value="CT Scan">CT Scan</option>
              <option value="Blood Report">Blood Report</option>
              <option value="Prescription">Prescription</option>
            </select>
            <select class="filter-select" id="typeFilter" onchange="renderTable()">
              <option value="All">All Types</option>
              <option value="image">Image</option>
              <option value="pdf">PDF</option>
            </select>
          </div>

          <div class="table-card">
            <div class="table-responsive-custom">
              <table>
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th style="text-align:center;">Actions</th>
                  </tr>
                </thead>
                <tbody id="fileTableBody">
                  <!-- Injected by JS -->
                </tbody>
              </table>
            </div>
            <div class="table-footer">
              <span class="table-count" id="tableCount">Showing 0 files</span>
            </div>
          </div>

        </section>

      </main>
    </div><!-- /.main-area -->
  </div><!-- /.admin-shell -->

  <!-- ================================================================
     PREVIEW MODAL
================================================================= -->
  <div class="modal fade custom-modal" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title" id="previewModalLabel">File Preview</h5>
            <div style="font-size:12px;color:var(--text-muted);margin-top:2px;" id="previewMeta"></div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="previewModalBody">
          <!-- Injected by JS -->
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ================================================================
     EDIT MODAL
================================================================= -->
  <div class="modal fade custom-modal" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit File Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editFileId" />

          <div class="mb-3">
            <label class="form-label" for="editTitle">Title <span class="req">*</span></label>
            <input type="text" class="form-control" id="editTitle" />
          </div>

          <div class="mb-3">
            <label class="form-label" for="editCategory">Category <span class="req">*</span></label>
            <select class="form-select" id="editCategory">
              <option value="X-Ray">X-Ray</option>
              <option value="MRI">MRI</option>
              <option value="CT Scan">CT Scan</option>
              <option value="Blood Report">Blood Report</option>
              <option value="Prescription">Prescription</option>
            </select>
          </div>

          <div class="mb-2">
            <label class="form-label" for="editDesc">Description</label>
            <textarea class="form-control" id="editDesc" rows="3" style="resize:vertical;"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn-upload" style="padding:8px 20px;font-size:13px;" onclick="saveEdit()">
            <i class="bi bi-check-lg"></i> Save Changes
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ================================================================
     DELETE CONFIRM MODAL
================================================================= -->
  <div class="modal fade custom-modal" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" style="color:var(--danger);">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Delete File
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" style="font-size:13.5px;color:var(--text-muted);">
          Are you sure you want to delete <strong id="deleteFileName"></strong>? This action cannot be undone.
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete()"
            style="border-radius:50px;font-weight:600;">
            <i class="bi bi-trash3 me-1"></i>Delete
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    /* ===================================================================
       MEDICAL GALLERY PORTAL — ADMIN PANEL
       app.js (embedded)
    =================================================================== */

    'use strict';

    /* -------------------------------------------------------------------
       1. MOCK DATABASE
       Files are stored in this array at runtime.
       Pre-seeded with demo data.
    ------------------------------------------------------------------- */
    let fileDB = [
      {
        id: 1,
        title: 'Chest X-Ray — Patient #4471',
        category: 'X-Ray',
        type: 'image',
        fileUrl: 'https://picsum.photos/seed/xray1/800/500',
        description: 'Standard PA chest X-ray showing clear lung fields.',
        date: '2025-03-12',
      },
      {
        id: 2,
        title: 'Brain MRI — Axial View',
        category: 'MRI',
        type: 'image',
        fileUrl: 'https://picsum.photos/seed/mri2/800/500',
        description: 'T2-weighted axial slice showing normal brain anatomy.',
        date: '2025-04-01',
      },
      {
        id: 3,
        title: 'Complete Blood Count (CBC)',
        category: 'Blood Report',
        type: 'pdf',
        fileUrl: '#',
        description: 'Full CBC panel with differential.',
        date: '2025-04-10',
      },
      {
        id: 4,
        title: 'Abdominal CT Scan Report',
        category: 'CT Scan',
        type: 'pdf',
        fileUrl: '#',
        description: 'Contrast-enhanced CT of the abdomen and pelvis.',
        date: '2025-04-15',
      },
      {
        id: 5,
        title: 'Antibiotic Prescription — Dr. Mehta',
        category: 'Prescription',
        type: 'pdf',
        fileUrl: '#',
        description: 'Amoxicillin 500mg 3x daily for 7 days.',
        date: '2025-04-18',
      },
    ];

    let nextId = 6; // Auto-increment ID counter

    /* Tracks the file pending deletion */
    let pendingDeleteId = null;

    /* Bootstrap modal instances */
    const previewModalBS = new bootstrap.Modal(document.getElementById('previewModal'));
    const editModalBS = new bootstrap.Modal(document.getElementById('editModal'));
    const deleteModalBS = new bootstrap.Modal(document.getElementById('deleteModal'));

    /* -------------------------------------------------------------------
       2. SECTION NAVIGATION
    ------------------------------------------------------------------- */
    /**
     * Switch visible section and update sidebar active state.
     * @param {string} sectionId  - 'dashboard' | 'upload' | 'manage'
     * @param {HTMLElement|null} btnEl - the nav button clicked (may be null)
     */
    function showSection(sectionId, btnEl) {
      // Hide all sections
      document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));
      // Show target
      document.getElementById('section-' + sectionId).classList.add('active');

      // Update sidebar nav active states
      document.querySelectorAll('.nav-item-btn').forEach(b => b.classList.remove('active'));
      if (btnEl) {
        btnEl.classList.add('active');
      } else {
        // Find by data or first match
        const map = { dashboard: 0, upload: 1, manage: 2 };
        const btns = document.querySelectorAll('.nav-item-btn');
        if (btns[map[sectionId]]) btns[map[sectionId]].classList.add('active');
      }

      // Refresh relevant sections
      if (sectionId === 'dashboard') updateDashboard();
      if (sectionId === 'manage') renderTable();

      // Close sidebar on mobile after navigation
      if (window.innerWidth < 992) closeSidebar();
    }

    /**
     * Shortcut: go to manage section filtered by category.
     */
    function showSectionFiltered(category) {
      showSection('manage', null);
      document.getElementById('categoryFilter').value = category;
      renderTable();
    }

    /* -------------------------------------------------------------------
       3. SIDEBAR TOGGLE
    ------------------------------------------------------------------- */
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('sidebarOverlay');
      const isDesktop = window.innerWidth >= 992;

      if (isDesktop) {
        const mainArea = document.getElementById('mainArea');
        sidebar.classList.toggle('collapsed');
        mainArea.classList.toggle('expanded');
      } else {
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('active');
      }
    }

    function closeSidebar() {
      document.getElementById('sidebar').classList.remove('mobile-open');
      document.getElementById('sidebarOverlay').classList.remove('active');
    }

    /* -------------------------------------------------------------------
       4. TOAST NOTIFICATIONS
    ------------------------------------------------------------------- */
    /**
     * Show a toast notification.
     * @param {string} message
     * @param {'success'|'error'|'info'|'warning'} type
     */
    function showToast(message, type = 'success') {
      const icons = {
        success: 'bi-check-circle-fill',
        error: 'bi-x-circle-fill',
        info: 'bi-info-circle-fill',
        warning: 'bi-exclamation-triangle-fill',
      };

      const toast = document.createElement('div');
      toast.className = `mgp-toast ${type}`;
      toast.innerHTML = `
    <i class="bi ${icons[type]} toast-icon"></i>
    <span>${message}</span>
  `;

      document.getElementById('toastContainer').appendChild(toast);

      // Auto-remove after 3.5s
      setTimeout(() => {
        toast.classList.add('hiding');
        toast.addEventListener('animationend', () => toast.remove());
      }, 3500);
    }

    /* -------------------------------------------------------------------
       5. UPLOAD FORM HANDLING
    ------------------------------------------------------------------- */
    // Selected file reference
    let selectedFile = null;

    /** Handle file selection via input or drag */
    function handleFileSelect(input) {
      if (input.files && input.files[0]) {
        selectedFile = input.files[0];
        const nameEl = document.getElementById('selectedFileName');
        nameEl.textContent = '📎 ' + selectedFile.name;
        nameEl.style.display = 'block';

        // Auto-detect type hint in title
        if (!document.getElementById('fileTitle').value) {
          const nameNoExt = selectedFile.name.replace(/\.[^/.]+$/, '');
          document.getElementById('fileTitle').value = nameNoExt;
        }
      }
    }

    // Drag-and-drop
    const dropZone = document.getElementById('dropZone');
    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
    dropZone.addEventListener('drop', e => {
      e.preventDefault();
      dropZone.classList.remove('dragover');
      const dt = e.dataTransfer;
      if (dt.files.length) {
        document.getElementById('fileInput').files = dt.files;
        handleFileSelect(document.getElementById('fileInput'));
      }
    });

    /** Validate and submit upload form */
    document.getElementById('uploadForm').addEventListener('submit', function (e) {
      e.preventDefault();
      if (!validateUploadForm()) return;

      const title = document.getElementById('fileTitle').value.trim();
      const category = document.getElementById('fileCategory').value;
      const desc = document.getElementById('fileDesc').value.trim();

      // Detect type from selected file MIME or extension
      let fileType = 'image';
      let fileUrl = 'https://picsum.photos/seed/' + Math.random().toString(36).slice(2, 8) + '/800/500';
      if (selectedFile) {
        fileType = selectedFile.type === 'application/pdf' ||
          selectedFile.name.toLowerCase().endsWith('.pdf')
          ? 'pdf' : 'image';
        // For demo: create an object URL if image, else use '#'
        if (fileType === 'image') {
          fileUrl = URL.createObjectURL(selectedFile);
        } else {
          fileUrl = '#';
        }
      }

      // Add to mock database
      const newFile = {
        id: nextId++,
        title,
        category,
        type: fileType,
        fileUrl,
        description: desc,
        date: new Date().toISOString().split('T')[0],
      };

      fileDB.unshift(newFile); // newest first

      // Feedback + reset
      showToast(`"${title}" uploaded successfully!`, 'success');
      resetUploadForm();
      updateBadges();
      updateDashboard();
    });

    /** Validate required fields, show inline errors. Returns true if valid. */
    function validateUploadForm() {
      let valid = true;

      // File
      const fileError = document.getElementById('fileError');
      if (!selectedFile) {
        fileError.textContent = 'Please select a file to upload.';
        fileError.style.display = 'block';
        valid = false;
      } else {
        fileError.style.display = 'none';
      }

      // Title
      const titleInput = document.getElementById('fileTitle');
      const titleError = document.getElementById('titleError');
      if (!titleInput.value.trim()) {
        titleInput.classList.add('is-invalid');
        titleError.textContent = 'File title is required.';
        valid = false;
      } else {
        titleInput.classList.remove('is-invalid');
      }

      // Category
      const catInput = document.getElementById('fileCategory');
      const catError = document.getElementById('categoryError');
      if (!catInput.value) {
        catInput.classList.add('is-invalid');
        catError.textContent = 'Please select a category.';
        valid = false;
      } else {
        catInput.classList.remove('is-invalid');
      }

      return valid;
    }

    /** Reset upload form state */
    function resetUploadForm() {
      document.getElementById('uploadForm').reset();
      selectedFile = null;
      document.getElementById('selectedFileName').style.display = 'none';
      document.getElementById('selectedFileName').textContent = '';
      document.getElementById('fileError').style.display = 'none';
      document.getElementById('fileTitle').classList.remove('is-invalid');
      document.getElementById('fileCategory').classList.remove('is-invalid');
    }

    /* -------------------------------------------------------------------
       6. MANAGE FILES TABLE
    ------------------------------------------------------------------- */
    /** Re-render the files table applying current search + filters */
    function renderTable() {
      const search = (document.getElementById('tableSearch')?.value || '').toLowerCase();
      const catFilter = document.getElementById('categoryFilter')?.value || 'All';
      const typeFilter = document.getElementById('typeFilter')?.value || 'All';

      const filtered = fileDB.filter(f => {
        const matchSearch = f.title.toLowerCase().includes(search) ||
          f.category.toLowerCase().includes(search);
        const matchCat = catFilter === 'All' || f.category === catFilter;
        const matchType = typeFilter === 'All' || f.type === typeFilter;
        return matchSearch && matchCat && matchType;
      });

      const tbody = document.getElementById('fileTableBody');
      tbody.innerHTML = '';

      if (filtered.length === 0) {
        tbody.innerHTML = `
      <tr class="empty-table-row">
        <td colspan="6">
          <div class="empty-table-icon"><i class="bi bi-folder2-open"></i></div>
          <div class="empty-table-title">No files found</div>
          <div class="empty-table-sub">Try adjusting your search or filter criteria.</div>
        </td>
      </tr>
    `;
      } else {
        filtered.forEach((file, idx) => {
          const row = document.createElement('tr');
          row.style.animationDelay = (idx * 30) + 'ms';
          row.innerHTML = `
        <td><span class="id-chip">#${file.id}</span></td>
        <td>
          <div style="font-weight:600;color:var(--text);font-size:13.5px;">${escapeHtml(file.title)}</div>
          ${file.description
              ? `<div style="font-size:11.5px;color:var(--text-muted);margin-top:2px;
                          white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:220px;">
                ${escapeHtml(file.description)}</div>`
              : ''}
        </td>
        <td><span class="cat-badge ${catClass(file.category)}">${file.category}</span></td>
        <td>
          <span class="type-badge ${file.type === 'image' ? 'type-image' : 'type-pdf'}">
            <i class="bi ${file.type === 'image' ? 'bi-image' : 'bi-file-pdf'}"></i>
            ${file.type.toUpperCase()}
          </span>
        </td>
        <td style="color:var(--text-muted);font-size:12.5px;">${file.date}</td>
        <td style="text-align:center;">
          <div style="display:flex;gap:6px;justify-content:center;">
            <button class="action-btn view-btn" onclick="openPreview(${file.id})" title="Preview">
              <i class="bi bi-eye"></i>
            </button>
            <button class="action-btn edit-btn" onclick="openEdit(${file.id})" title="Edit">
              <i class="bi bi-pencil"></i>
            </button>
            <button class="action-btn delete-btn" onclick="openDeleteConfirm(${file.id})" title="Delete">
              <i class="bi bi-trash3"></i>
            </button>
          </div>
        </td>
      `;
          tbody.appendChild(row);
        });
      }

      document.getElementById('tableCount').textContent =
        `Showing ${filtered.length} of ${fileDB.length} file${fileDB.length !== 1 ? 's' : ''}`;
    }

    /* -------------------------------------------------------------------
       7. PREVIEW MODAL
    ------------------------------------------------------------------- */
    function openPreview(id) {
      const file = fileDB.find(f => f.id === id);
      if (!file) return;

      document.getElementById('previewModalLabel').textContent = file.title;
      document.getElementById('previewMeta').innerHTML =
        `<span class="cat-badge ${catClass(file.category)} me-2">${file.category}</span>
     <span style="color:var(--text-light);">${file.date} &bull; ${file.type.toUpperCase()}</span>`;

      const body = document.getElementById('previewModalBody');

      if (file.type === 'image') {
        body.innerHTML = `
      <div class="preview-img-wrap">
        <img src="${file.fileUrl}" alt="${escapeHtml(file.title)}" />
      </div>
      ${file.description
            ? `<p style="margin-top:14px;font-size:13px;color:var(--text-muted);">${escapeHtml(file.description)}</p>`
            : ''}
    `;
      } else {
        body.innerHTML = `
      <div class="pdf-preview-box">
        <i class="bi bi-file-pdf-fill"></i>
        <h5>${escapeHtml(file.title)}</h5>
        <p>PDF files can be opened or downloaded from your file system.<br>
           In a production system, this would embed a PDF viewer.</p>
      </div>
      ${file.description
            ? `<p style="margin-top:14px;font-size:13px;color:var(--text-muted);">${escapeHtml(file.description)}</p>`
            : ''}
    `;
      }

      previewModalBS.show();
    }

    /* -------------------------------------------------------------------
       8. EDIT MODAL
    ------------------------------------------------------------------- */
    function openEdit(id) {
      const file = fileDB.find(f => f.id === id);
      if (!file) return;

      document.getElementById('editFileId').value = file.id;
      document.getElementById('editTitle').value = file.title;
      document.getElementById('editCategory').value = file.category;
      document.getElementById('editDesc').value = file.description || '';

      editModalBS.show();
    }

    function saveEdit() {
      const id = parseInt(document.getElementById('editFileId').value);
      const title = document.getElementById('editTitle').value.trim();
      const cat = document.getElementById('editCategory').value;
      const desc = document.getElementById('editDesc').value.trim();

      if (!title) {
        showToast('Title cannot be empty.', 'error');
        return;
      }

      const idx = fileDB.findIndex(f => f.id === id);
      if (idx !== -1) {
        fileDB[idx].title = title;
        fileDB[idx].category = cat;
        fileDB[idx].description = desc;
      }

      editModalBS.hide();
      renderTable();
      updateDashboard();
      showToast('File updated successfully!', 'info');
    }

    /* -------------------------------------------------------------------
       9. DELETE
    ------------------------------------------------------------------- */
    function openDeleteConfirm(id) {
      const file = fileDB.find(f => f.id === id);
      if (!file) return;
      pendingDeleteId = id;
      document.getElementById('deleteFileName').textContent = `"${file.title}"`;
      deleteModalBS.show();
    }

    function confirmDelete() {
      if (pendingDeleteId === null) return;
      const file = fileDB.find(f => f.id === pendingDeleteId);
      fileDB = fileDB.filter(f => f.id !== pendingDeleteId);
      pendingDeleteId = null;
      deleteModalBS.hide();
      renderTable();
      updateDashboard();
      updateBadges();
      showToast(`"${file.title}" deleted.`, 'warning');
    }

    /* -------------------------------------------------------------------
       10. DASHBOARD
    ------------------------------------------------------------------- */
    /** Refresh all dashboard stats and recent uploads list */
    function updateDashboard() {
      const total = fileDB.length;
      const images = fileDB.filter(f => f.type === 'image').length;
      const pdfs = fileDB.filter(f => f.type === 'pdf').length;

      document.getElementById('statTotal').textContent = total;
      document.getElementById('statImages').textContent = images;
      document.getElementById('statPdfs').textContent = pdfs;

      // Recent uploads (latest 5)
      const recent = fileDB.slice(0, 5);
      const recentList = document.getElementById('recentList');

      if (recent.length === 0) {
        recentList.innerHTML = `
      <div style="padding:40px;text-align:center;color:var(--text-light);">
        <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:8px;"></i>
        No uploads yet
      </div>`;
      } else {
        recentList.innerHTML = recent.map(f => `
      <div class="recent-item">
        <div class="recent-thumb">
          ${f.type === 'image'
            ? `<img src="${f.fileUrl}" alt="" />`
            : `<i class="bi bi-file-pdf-fill" style="color:#e0497a;font-size:20px;"></i>`}
        </div>
        <div class="recent-info">
          <div class="recent-title">${escapeHtml(f.title)}</div>
          <div class="recent-meta">
            <span class="cat-badge ${catClass(f.category)}" style="font-size:10px;padding:2px 7px;">${f.category}</span>
            &nbsp;${f.date}
          </div>
        </div>
        <button class="action-btn view-btn" onclick="openPreview(${f.id})" title="Preview" style="flex-shrink:0;">
          <i class="bi bi-eye"></i>
        </button>
      </div>
    `).join('');
      }

      // Category breakdown
      const cats = ['X-Ray', 'MRI', 'CT Scan', 'Blood Report', 'Prescription'];
      const breakdown = document.getElementById('categoryBreakdown');
      breakdown.innerHTML = cats.map(cat => {
        const count = fileDB.filter(f => f.category === cat).length;
        const pct = total > 0 ? Math.round((count / total) * 100) : 0;
        return `
      <div style="margin-bottom:14px;">
        <div style="display:flex;justify-content:space-between;margin-bottom:5px;">
          <span style="font-size:12.5px;font-weight:600;color:var(--text);">${cat}</span>
          <span style="font-size:12px;color:var(--text-muted);">${count} file${count !== 1 ? 's' : ''}</span>
        </div>
        <div style="height:6px;background:var(--surface-2);border-radius:50px;overflow:hidden;border:1px solid var(--border);">
          <div style="height:100%;width:${pct}%;background:var(--primary);border-radius:50px;
                      transition:width .6s cubic-bezier(0.4,0,0.2,1);"></div>
        </div>
      </div>
    `;
      }).join('');
    }

    /** Update sidebar badges */
    function updateBadges() {
      const total = fileDB.length;
      document.getElementById('dashboardBadge').textContent = total;
      document.getElementById('manageBadge').textContent = total;
    }

    /* -------------------------------------------------------------------
       11. GLOBAL SEARCH (navbar)
       Routes to manage section and applies search.
    ------------------------------------------------------------------- */
    function handleGlobalSearch(value) {
      if (value.trim()) {
        showSection('manage', null);
        const tableSearch = document.getElementById('tableSearch');
        if (tableSearch) { tableSearch.value = value; }
        renderTable();
      }
    }

    /* -------------------------------------------------------------------
       12. CATEGORY STYLE HELPER
    ------------------------------------------------------------------- */
    function catClass(category) {
      const map = {
        'X-Ray': 'cat-xray',
        'MRI': 'cat-mri',
        'CT Scan': 'cat-ctscan',
        'Blood Report': 'cat-blood',
        'Prescription': 'cat-prescription',
      };
      return map[category] || '';
    }

    /* -------------------------------------------------------------------
       13. SECURITY: HTML ESCAPE
    ------------------------------------------------------------------- */
    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    /* -------------------------------------------------------------------
       14. INIT
    ------------------------------------------------------------------- */
    function init() {
      updateDashboard();
      updateBadges();
      renderTable();

      // Handle window resize for sidebar
      window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) {
          document.getElementById('sidebar').classList.remove('mobile-open');
          document.getElementById('sidebarOverlay').classList.remove('active');
        }
      });
    }

    document.addEventListener('DOMContentLoaded', init);
  </script>
</body>

</html>