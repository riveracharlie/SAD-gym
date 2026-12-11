<?php
$role = 'admin'; $active = 'plans'; $title = 'Edit plans'; $base = '../';
require __DIR__ . '/../includes/header.php';

// TODO: load from the database
$plans = [
    ['key' => 'monthly',   'name' => 'Monthly',   'duration' => '1 month',   'price' => 1000],
    ['key' => 'quarterly', 'name' => 'Quarterly', 'duration' => '3 months',  'price' => 2700],
    ['key' => 'annually',  'name' => 'Annually',  'duration' => '12 months', 'price' => 9600],
];
?>
<div class="card shadow-sm">
  <div class="card-body">
    <form action="#" method="post">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr><th scope="col">Plan</th><th scope="col">Duration</th><th scope="col" style="width:16rem">Price</th></tr>
          </thead>
          <tbody>
            <?php foreach ($plans as $plan): ?>
              <tr>
                <td class="fw-medium"><?= htmlspecialchars($plan['name']) ?></td>
                <td><?= htmlspecialchars($plan['duration']) ?></td>
                <td>
                  <label class="visually-hidden" for="price-<?= $plan['key'] ?>"><?= htmlspecialchars($plan['name']) ?> price</label>
                  <div class="input-group">
                    <span class="input-group-text">&#8369;</span>
                    <input class="form-control" id="price-<?= $plan['key'] ?>" name="prices[<?= $plan['key'] ?>]"
                           type="number" min="0" step="0.01" value="<?= $plan['price'] ?>" required>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="text-end mt-4">
        <button type="submit" class="btn btn-primary px-4">Save prices</button>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
