<?php
include 'admin/includes/db.php';

// Categories
$catQuery = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = [];
while ($row = $catQuery->fetch_assoc()) {
  $categories[] = $row;
}

// Files
$fileQuery = $conn->query("SELECT * FROM files ORDER BY id DESC");
$files = [];
while ($row = $fileQuery->fetch_assoc()) {
  $files[] = $row;
}
$fileCount = count($files);
$catCount = count($categories);

// serach items

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build WHERE condition safely
$where = "";
if ($search != "") {
  $search = $conn->real_escape_string($search); // prevent SQL injection
  $where = "WHERE title LIKE '%$search%' OR category LIKE '%$search%'";
}

// APPLY IT HERE 👇
$fileQuery = $conn->query("SELECT * FROM files $where ORDER BY id DESC");

$files = [];
while ($row = $fileQuery->fetch_assoc()) {
  $files[] = $row;
}

?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Medical Gallery Portal</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />

  <!-- Google Fonts: DM Sans + Syne -->
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Syne:wght@600;700;800&display=swap"
    rel="stylesheet" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="./assets/css/styles.css" />
</head>

<body>

  <!-- ============================================================
       NAVBAR
  ============================================================ -->
  <nav class="navbar navbar-expand-lg sticky-top" id="mainNavbar">
    <div class="container-fluid px-4">

      <!-- Brand -->
      <a class="navbar-brand d-flex align-items-center gap-2" href="#">
        <div class="brand-icon">
          <i class="bi bi-heart-pulse-fill"></i>
        </div>
        <div class="brand-text">
          <span class="brand-title">Medical Gallery</span>
          <span class="brand-sub">Portal</span>
        </div>
      </a>

      <!-- Right side: search + dark mode + hamburger -->
      <div class="d-flex align-items-center gap-2 ms-auto">

        <!-- Search Bar -->

        <form method="GET" class="search-wrapper">
          <div class="manage-toolbar">
            <div class="navbar-search-wrap search-wrap">
              <i class="bi bi-search search-icon"></i>
              <input type="text" name="search" class="search-input" placeholder="Search category..."
                value="<?= htmlspecialchars($search) ?>">
            </div>
          </div>
        </form>


        <!-- Dark Mode Toggle -->
        <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
          <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
        </button>

      </div>
    </div>
  </nav>

  <!-- ============================================================
       HERO STRIP
  ============================================================ -->
  <div class="hero-strip">
    <div class="container-fluid px-4">
      <div class="hero-inner">
        <div>
          <p class="hero-label">Patient Records System</p>
          <h1 class="hero-heading">Medical Image <span class="accent">Gallery</span></h1>
          <p class="hero-sub">Browse, filter, and preview diagnostic images and clinical documents.</p>
        </div>
        <div class="hero-stats d-none d-md-flex">
          <div class="stat-pill" id="totalCount">
            <span class="stat-num"><?php echo $fileCount; ?></span>
            <span class="stat-lbl">Total Files</span>
          </div>
          <div class="stat-pill">
            <span class="stat-num"><?php echo $catCount; ?></span>
            <span class="stat-lbl">Categories</span>
          </div>
        </div>
      </div>
    </div>
  </div>




  </div>
  <!-- ============================================================
       GALLERY SECTION
  ============================================================ -->
  <main class="gallery-main">
    <div class="container-fluid p-3">
      <div class="row">
        <div class="col-md-12">
          <!-- ============================================================
       CATEGORY FILTER BAR
  ============================================================ -->
          <div class="filter-pills" id="filterButtons">

            <button class="filter-btn active" data-category="All">
              <i class="bi bi-grid-3x3-gap-fill me-1"></i>All
            </button>

            <?php foreach ($categories as $cat) { ?>
              <button class="filter-btn" data-category="<?= $cat['name'] ?>">
                <?= $cat['name'] ?>
              </button>
            <?php } ?>

          </div>
        </div>
      </div>

      <div class="row g-4 mt-2" id="galleryGrid">

        <?php if (count($files) > 0) { ?>

          <?php foreach ($files as $file) { ?>
            <div class="col-md-4 col-lg-3 gallery-item" data-category="<?= $file['category'] ?>">

              <div class="gallery-card">

                <div class="gallery-thumb" onclick="openPreview(
            '<?= $file['type'] ?>',
            '<?= $file['file_url'] ?>',
            '<?= htmlspecialchars($file['title']) ?>',
            '<?= $file['category'] ?>'
          )">

                  <?php if ($file['type'] == 'image') { ?>
                    <img src="admin/uploads/<?= $file['file_url'] ?>" class="img-fluid">
                  <?php } else { ?>
                    <div class="pdf-box">
                      <i class="bi bi-file-pdf-fill"></i>
                    </div>
                  <?php } ?>

                </div>

                <div class="gallery-content">
                  <div class="gallery-title">
                    <?= htmlspecialchars($file['title']) ?>
                  </div>
                  <div class="gallery-category">
                    <?= $file['category'] ?>
                  </div>
                </div>

              </div>

            </div>
          <?php } ?>

        <?php } else { ?>

          <!-- 🔴 NOT FOUND MESSAGE -->
          <div class="col-12 text-center">
            <h4>No items found 😕</h4>
            <p>Try searching with a different keyword.</p>
          </div>

        <?php } ?>

      </div>

      <!-- Empty State -->
      <div class="empty-state d-none m-auto flex" id="emptyState">
        <div class="empty-icon">
          <i class="bi bi-folder2-open"></i>
        </div>
        <h3 class="empty-title">No files found</h3>
        <p class="empty-sub">Try a different search term or category filter.</p>
        <button class="btn btn-outline-primary btn-sm mt-2" id="resetBtn">
          <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filters
        </button>
      </div>

    </div>
  </main>

  <!-- ============================================================
       PREVIEW MODAL
  ============================================================ -->
  <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content preview-modal-content">

        <!-- Modal Header -->
        <div class="modal-header preview-modal-header">
          <div class="modal-title-group">
            <span class="modal-category-badge" id="modalCategoryBadge">X-Ray</span>
            <h5 class="modal-title" id="previewModalLabel">File Preview</h5>
          </div>
          <button type="button" class="modal-close-btn" data-bs-dismiss="modal" aria-label="Close">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body preview-modal-body" id="previewModalBody">
          <!-- Content injected by JS -->
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer preview-modal-footer">
          <div class="modal-meta" id="modalMeta"></div>
          <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x me-1"></i>Close
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- ============================================================
       FOOTER
  ============================================================ -->
  <footer class="site-footer">
    <div class="container-fluid px-4">
      <div class="footer-inner">
        <span class="footer-brand"><i class="bi bi-heart-pulse-fill me-1"></i>Medical Gallery Portal</span>
        <span class="footer-note">Secure · Compliant · Accessible</span>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    function openPreview(type, file, title, category) {
      let content = "";

      if (type === "image") {
        content = `<img src="admin/uploads/${file}" class="img-fluid">`;
      } else {
        content = `<iframe src="admin/uploads/${file}" width="100%" height="500px"></iframe>`;
      }

      document.getElementById("previewModalBody").innerHTML = content;
      document.getElementById("previewModalLabel").innerText = title;
      document.getElementById("modalCategoryBadge").innerText = category;

      let modal = new bootstrap.Modal(document.getElementById('previewModal'));
      modal.show();
    }
  </script>

  <script>
    const buttons = document.querySelectorAll(".filter-btn");
    const items = document.querySelectorAll(".gallery-item");

    buttons.forEach(btn => {
      btn.addEventListener("click", () => {

        document.querySelector(".filter-btn.active").classList.remove("active");
        btn.classList.add("active");

        const category = btn.getAttribute("data-category");

        let visibleCount = 0;

        items.forEach(item => {
          if (category === "All" || item.dataset.category === category) {
            item.style.display = "block";
            visibleCount++;
          } else {
            item.style.display = "none";
          }
        });

        document.getElementById("resultsBadge").innerText = visibleCount + " results";
      });
    });

    // initial count
    document.getElementById("resultsBadge").innerText = items.length + " results";
  </script>

  <!-- Custom JS -->
  <script src="app.js"></script>
</body>

</html>