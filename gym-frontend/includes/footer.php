</div>
  </main>

  </div><!-- /.row -->
</div>

<div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <form class="modal-content" action="#" method="post" enctype="multipart/form-data" data-contact-group>
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="addMemberLabel">Add a member</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body vstack gap-3">
        <?php $p = 'am'; $contact = false; require __DIR__ . '/member-fields.php'; ?>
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
    <form class="modal-content" action="#" method="post" enctype="multipart/form-data" data-contact-group>
      <input type="hidden" name="member_id" id="emId">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="editMemberLabel">Edit member</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body vstack gap-3">
        <?php $p = 'em'; $contact = true; require __DIR__ . '/member-fields.php'; ?>
        <div><label class="form-label" for="emPlan">Plan</label>
          <select class="form-select" id="emPlan" name="plan"><option>Monthly</option><option>Quarterly</option><option>Annually</option></select></div>
        <div><label class="form-label" for="emExp">Expiration</label><input class="form-control" id="emExp" name="expiration" type="date" required></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/scripts.php'; ?>
