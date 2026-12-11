<?php
$role = 'admin';
$active = 'dashboard';
$title = 'Dashboard';
$base = '../';
require __DIR__ . '/../includes/header.php';
?>
<div class="row g-3"><div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body d-flex flex-column">
  <p class="text-uppercase text-body-secondary fw-medium mb-2">Total members</p>
  <p class="stat-value text-end mb-0">732</p>
</div></div></div><div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body d-flex flex-column">
  <p class="text-uppercase text-body-secondary fw-medium mb-2">Today&rsquo;s visits</p>
  <p class="stat-value text-end mb-0">46</p><p class="text-body-secondary small mb-0 text-end">as of 8:34am</p>
</div></div></div><div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body d-flex flex-column">
  <p class="text-uppercase text-body-secondary fw-medium mb-2">Active members</p>
  <p class="stat-value text-end mb-0">703</p>
</div></div></div><div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body d-flex flex-column">
  <p class="text-uppercase text-body-secondary fw-medium mb-2">Expired members</p>
  <p class="stat-value text-end mb-0">30</p>
</div></div></div></div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

