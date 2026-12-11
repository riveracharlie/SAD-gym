<?php
$role = 'admin';
$active = 'members';
$title = 'Member profile';
$base = '../';
require __DIR__ . '/../includes/header.php';
?>
<a class="btn btn-link px-0 mb-3" href="members.php">&larr; Back to members</a><div class="card shadow-sm mb-4"><div class="card-body">
  <div class="row g-4 align-items-center">
    <div class="col-12 col-md order-2 order-md-1">
      <dl class="row mb-0">
        <dt class="col-sm-3">Name</dt><dd class="col-sm-9">Maria Santos</dd>
        <dt class="col-sm-3">Phone</dt><dd class="col-sm-9">0917 000 0000</dd>
        <dt class="col-sm-3">Email</dt><dd class="col-sm-9">maria@example.com</dd>
        <dt class="col-sm-3">Address</dt><dd class="col-sm-9">123 Sample St., City</dd>
        <dt class="col-sm-3">Member since</dt><dd class="col-sm-9">01-15-2026</dd>
        <dt class="col-sm-3">Status</dt><dd class="col-sm-9"><span class="badge text-bg-success">Active</span></dd>
        <dt class="col-sm-3">Expire</dt><dd class="col-sm-9">12-13-2026</dd>
      </dl>
      <button type="button" class="btn btn-outline-secondary btn-sm mt-3" data-bs-toggle="modal" data-bs-target="#editMemberModal" data-name="Maria Santos" data-plan="Monthly" data-exp="2026-12-13" data-phone="0917 000 0000" data-email="maria@example.com" data-address="123 Sample St., City">Edit member</button>
    </div>
    <div class="col-12 col-md-auto order-1 order-md-2 text-center"><img src="../assets/img/avatar.svg" alt="Member photo" class="rounded-3 border" width="160" height="160"></div>
  </div>
</div></div><div class="card shadow-sm "><div class="card-body"><h2 class="h5 mb-3">Payment history</h2><div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="historyTable">
    <thead class="table-light"><tr><th scope="col">Date</th><th scope="col">Type</th><th scope="col">Method</th><th scope="col">Amount</th><th scope="col">Staff</th></tr></thead>
    <tbody><tr><td>12-11-2026</td><td>Monthly</td><td>Cash</td><td>&#8369;1,000</td><td>Rosa Villanueva</td></tr><tr><td>12-10-2026</td><td>Quarterly</td><td>Online</td><td>&#8369;2,700</td><td>Mark Tan</td></tr><tr><td>12-09-2026</td><td>Annually</td><td>Cash</td><td>&#8369;9,600</td><td>Jenny Cruz</td></tr><tr><td>12-08-2026</td><td>Monthly</td><td>Online</td><td>&#8369;1,000</td><td>Rosa Villanueva</td></tr></tbody>
  </table>
</div></div></div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
