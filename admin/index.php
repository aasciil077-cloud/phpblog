<?php
// admin/index.php
require_once __DIR__ . '/../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
      <h1 class="h2"><i class="bi bi-speedometer2"></i> Dashboard Overview</h1>
    </div>
    <p>Welcome to the admin dashboard.</p>
  </div>
</main>
<?php include 'includes/footer.php'; ?>