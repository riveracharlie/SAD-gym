<?php
$role = 'admin';
$active = 'staffs';
$title = 'Staffs';
$base = '../';
require __DIR__ . '/../includes/header.php';
?>
<section class="card shadow-sm mb-4"><div class="card-body">
  <div class="d-flex flex-column flex-sm-row gap-3 justify-content-between mb-3">
    <h2 class="h5 mb-0">Staffs</h2>
    <div class="d-flex gap-2 flex-grow-1 justify-content-sm-end">
      <form class="input-group" style="max-width:28rem" role="search" data-filter-table="#staffTable">
  <input type="search" class="form-control" placeholder="Search staff" aria-label="Search staff">
  <button class="btn btn-outline-secondary" type="submit">Search</button>
</form>
      <button class="btn btn-primary text-nowrap" type="button" data-bs-toggle="modal" data-bs-target="#addStaffModal">Add staff</button>
    </div>
  </div><div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="staffTable">
    <thead class="table-light"><tr><th scope="col">Name</th><th scope="col">Username</th><th scope="col" class="text-end"></th></tr></thead>
    <tbody><tr><td>Rosa Villanueva</td><td>rosa</td><td class="text-end"><button class="btn btn-outline-secondary btn-sm" type="button">Reset password</button></td></tr><tr><td>Mark Tan</td><td>mark</td><td class="text-end"><button class="btn btn-outline-secondary btn-sm" type="button">Reset password</button></td></tr><tr><td>Jenny Cruz</td><td>jenny</td><td class="text-end"><button class="btn btn-outline-secondary btn-sm" type="button">Reset password</button></td></tr></tbody>
  </table>
</div></div></section><section class="card shadow-sm mb-4"><div class="card-body"><h2 class="h5 mb-3">Current (12-11-2026)</h2><div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="currentTable">
    <thead class="table-light"><tr><th scope="col">Name</th><th scope="col">Login</th></tr></thead>
    <tbody><tr><td>Rosa Villanueva</td><td>6:02 AM</td></tr></tbody>
  </table>
</div></div></section><section class="card shadow-sm"><div class="card-body">
  <div class="d-flex flex-column flex-sm-row gap-3 justify-content-between mb-3"><h2 class="h5 mb-0">History</h2>
  <form class="input-group" style="max-width:28rem" role="search" data-filter-table="#historyTable">
  <input type="search" class="form-control" placeholder="Search history" aria-label="Search history">
  <button class="btn btn-outline-secondary" type="submit">Search</button>
</form></div><div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="historyTable">
    <thead class="table-light"><tr><th scope="col">Name</th><th scope="col">Date</th></tr></thead>
    <tbody><tr><td>Rosa Villanueva</td><td>12-11-2026</td></tr><tr><td>Mark Tan</td><td>12-10-2026</td></tr><tr><td>Jenny Cruz</td><td>12-09-2026</td></tr><tr><td>Rosa Villanueva</td><td>12-08-2026</td></tr><tr><td>Mark Tan</td><td>12-11-2026</td></tr><tr><td>Jenny Cruz</td><td>12-10-2026</td></tr></tbody>
  </table>
</div></div></section>

<div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" action="#">
      <div class="modal-header"><h2 class="modal-title fs-5" id="addStaffLabel">Add staff</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
      <div class="modal-body vstack gap-3">
        <div><label class="form-label" for="asName">Full name</label><input class="form-control" id="asName" required></div>
        <div><label class="form-label" for="asUser">Username</label><input class="form-control" id="asUser" autocomplete="off" required></div>
        <div><label class="form-label" for="asPass">Temporary password</label><input class="form-control" id="asPass" type="password" autocomplete="new-password" required></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save staff</button></div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
