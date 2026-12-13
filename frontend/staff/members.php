<?php
$showArchived = isset($_GET['archived']);

$role = 'staff';
$active = 'members';
$title = $showArchived ? 'Archived members' : 'Members';
$base = '../';

require __DIR__ . '/../backend/config/db.php';
$pdo = getDbConnection();

$members = [];
$details = [];
$archivedList = [];

if ($showArchived) {
    $archivedList = $pdo->query('SELECT * FROM fn_get_archived_members()')->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT * FROM fn_get_member_list(:search)');
    $stmt->execute([':search' => null]);
    $members = $stmt->fetchAll();

    foreach ($pdo->query('SELECT * FROM fn_get_members(NULL)')->fetchAll() as $d) {
        $details[$d['member_id']] = $d;
    }
}

$messages = [
    'archived' => ['success', 'Member archived. You can restore them from the Archived list.'],
    'restored' => ['success', 'Member restored.'],
];
$note = $messages[$_GET['msg'] ?? ''] ?? null;

require __DIR__ . '/../includes/header.php';
?>
<?php if ($note): ?>
  <div class="alert alert-<?= $note[0] ?>"><?= htmlspecialchars($note[1]) ?></div>
<?php endif; ?>

<div class="d-flex flex-column flex-sm-row gap-2 mb-4">
  <form class="input-group" role="search" data-filter-table="#membersTable">
    <input type="search" class="form-control" placeholder="Search for a member" aria-label="Search members">
    <button class="btn btn-outline-secondary" type="submit">Search</button>
  </form>
  <?php if ($showArchived): ?>
    <a class="btn btn-outline-secondary text-nowrap" href="members.php">&larr; Active members</a>
  <?php else: ?>
    <a class="btn btn-outline-secondary text-nowrap" href="members.php?archived=1">Archived</a>
  <?php endif; ?>
</div>

<?php if ($showArchived): ?>
<div class="card shadow-sm p-0"><div class="card-body p-0"><div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="membersTable">
    <thead class="table-light">
      <tr><th scope="col">Name</th><th scope="col">Member ID</th><th scope="col">Archived on</th><th scope="col" class="text-end"></th></tr>
    </thead>
    <tbody>
      <?php foreach ($archivedList as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['full_name']) ?></td>
          <td><?= htmlspecialchars($a['member_code']) ?></td>
          <td><?= date('m-d-Y', strtotime($a['archived_at'])) ?></td>
          <td class="text-end">
            <form action="../actions/member-archive.php" method="post" class="d-inline">
              <input type="hidden" name="member_id" value="<?= (int) $a['member_id'] ?>">
              <input type="hidden" name="action" value="restore">
              <button class="btn btn-outline-secondary btn-sm" type="submit">Restore</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$archivedList): ?>
        <tr><td colspan="4" class="text-center text-body-secondary py-4">No archived members.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div></div></div>

<?php else: ?>
<div class="card shadow-sm p-0"><div class="card-body p-0"><div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="membersTable">
    <thead class="table-light">
      <tr><th scope="col">Name</th><th scope="col">Membership</th><th scope="col">Expiration</th><th scope="col" class="text-end"></th></tr>
    </thead>
    <tbody>
      <?php foreach ($members as $m): ?>
        <?php
          $exp = $m['expiration_date'] ? date('m-d-Y', strtotime($m['expiration_date'])) : '—';
          $d = $details[$m['member_id']] ?? [];
          $phone = ($d['contact_number'] ?? '') === '-' ? '' : ($d['contact_number'] ?? '');
          $email = ($d['email'] ?? '') === '-' ? '' : ($d['email'] ?? '');
        ?>
        <tr>
          <td><?= htmlspecialchars($m['full_name']) ?></td>
          <td><?= htmlspecialchars($m['plan_name'] ?? 'None') ?></td>
          <td><?= $exp ?></td>
          <td class="text-end text-nowrap">
              <button type="button" class="btn btn-outline-secondary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editMemberModal"
                  data-id="<?= (int) $m['member_id'] ?>"
                  data-first="<?= htmlspecialchars($d['first_name'] ?? '') ?>"
                  data-last="<?= htmlspecialchars($d['last_name'] ?? '') ?>"
                  data-phone="<?= htmlspecialchars($phone) ?>"
                  data-email="<?= htmlspecialchars($email) ?>"
                  data-address="<?= htmlspecialchars($d['address'] ?? '') ?>"
                  data-photo="<?= htmlspecialchars($d['photo_path'] ?? '') ?>">Edit</button>
            <a class="btn btn-primary btn-sm me-1" href="member-profile.php?id=<?= (int) $m['member_id'] ?>">Profile</a>
            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#archiveModal"
              data-id="<?= (int) $m['member_id'] ?>"
              data-name="<?= htmlspecialchars($m['full_name']) ?>">Archive</button>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$members): ?>
        <tr><td colspan="4" class="text-center text-body-secondary py-4">No members yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div></div></div>

<div class="modal fade" id="archiveModal" tabindex="-1" aria-labelledby="archiveLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="../actions/member-archive.php" method="post">
      <input type="hidden" name="member_id" id="archiveId">
      <input type="hidden" name="action" value="archive">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="archiveLabel">Archive member</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-2">Archive <strong id="archiveName"></strong>?</p>
        <p class="small text-body-secondary mb-0">They will be hidden from the Members list and can't check in at the kiosk. Their payments and visits stay on record, and you can restore them anytime from the Archived list.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, archive</button>
      </div>
    </form>
  </div>
</div>
<script>
  document.getElementById('archiveModal').addEventListener('show.bs.modal', (e) => {
    document.getElementById('archiveId').value = e.relatedTarget.dataset.id;
    document.getElementById('archiveName').textContent = e.relatedTarget.dataset.name;
  });
</script>
<?php endif; ?>

<script>
  if (location.search.includes('msg=')) {
    history.replaceState(null, '', 'members.php' + (location.search.includes('archived=1') ? '?archived=1' : ''));
  }
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>