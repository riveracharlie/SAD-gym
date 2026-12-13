</div>
  </main>

  </div><!-- /.row -->
</div>

<div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <form class="modal-content" action="<?= $base ?>actions/member-add.php" method="post" enctype="multipart/form-data" data-contact-group>
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="addMemberLabel">Add a member</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body vstack gap-3">
        <?php $p = 'am'; $contact = true; require __DIR__ . '/member-fields.php'; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save member</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <form class="modal-content" action="<?= $base ?>actions/member-edit.php" method="post" enctype="multipart/form-data" data-contact-group>
      <input type="hidden" name="member_id" id="emId">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="editMemberLabel">Edit member</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body vstack gap-3">
        <?php $p = 'em'; $contact = true; require __DIR__ . '/member-fields.php'; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</div>

<?php
// Shows once, right after a member is registered
$flash = $_SESSION['flash_member'] ?? null;
unset($_SESSION['flash_member']);
if ($flash): ?>
<div class="modal fade" id="memberAddedModal" tabindex="-1" aria-labelledby="memberAddedLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:26rem">
    <div class="modal-content text-center">
      <div class="modal-body p-4">
        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success fs-2" style="width:4rem;height:4rem">&#10003;</div>
        <h2 class="h4 fw-bold mb-1" id="memberAddedLabel">Member registered</h2>
        <p class="fs-5 fw-semibold mb-0"><?= htmlspecialchars($flash['name']) ?></p>
        <p class="text-body-secondary mb-3">Member ID: <span class="font-monospace"><?= htmlspecialchars($flash['code']) ?></span></p>
        <?php if (($role ?? '') === 'staff'): ?>
          <p class="small text-body-secondary mb-0">Next step: record their first payment so they can check in at the kiosk.</p>
        <?php endif; ?>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        <?php if (($role ?? '') === 'staff'): ?>
          <a class="btn btn-primary" href="member-profile.php?id=<?= (int) $flash['id'] ?>">Record payment</a>
        <?php else: ?>
          <a class="btn btn-primary" href="member-profile.php?id=<?= (int) $flash['id'] ?>">View profile</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/scripts.php'; ?>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('editMemberModal');
    if (modal) {
      modal.addEventListener('show.bs.modal', (e) => {
        const b = e.relatedTarget;
        if (!b) return;
        const set = (id, val) => {
          const el = document.getElementById(id);
          if (el) el.value = val || '';
        };
        set('emId', b.dataset.id);
        set('emName', b.dataset.name);
        set('emPhone', b.dataset.phone);
        set('emEmail', b.dataset.email);
        set('emAddress', b.dataset.address);
      });
    }

    const added = document.getElementById('memberAddedModal');
    if (added) new bootstrap.Modal(added).show();
  });
</script>