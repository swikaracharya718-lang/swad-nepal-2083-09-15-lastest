<?php
require_once __DIR__ . '/../includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}
if (($_SESSION['role'] ?? '') !== 'admin') {
    redirect('index.php');
}

$pageTitle = 'Admin Dashboard';
$restaurantCount = (int)$pdo->query('SELECT COUNT(*) FROM restaurants')->fetchColumn();
$reviewCount = (int)$pdo->query('SELECT COUNT(*) FROM reviews')->fetchColumn();
$userCount = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$restaurants = $pdo->query("
    SELECT r.id, r.name, r.address, r.price_range, c.name AS category_name
    FROM restaurants r
    LEFT JOIN categories c ON r.category_id = c.id
    ORDER BY r.created_at DESC
    LIMIT 10
")->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<main class="container py-5">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <p class="section-kicker mb-1">Administration</p>
      <h1 class="section-heading mb-0">Dashboard</h1>
    </div>
    <a class="btn btn-outline-brand" href="<?= base_url('index.php') ?>">View public site</a>
  </div>

  <div class="row g-3 mb-5">
    <div class="col-md-4"><div class="card p-4"><div class="text-muted">Food spots</div><strong class="fs-2"><?= $restaurantCount ?></strong></div></div>
    <div class="col-md-4"><div class="card p-4"><div class="text-muted">Reviews</div><strong class="fs-2"><?= $reviewCount ?></strong></div></div>
    <div class="col-md-4"><div class="card p-4"><div class="text-muted">Visitor accounts</div><strong class="fs-2"><?= $userCount ?></strong></div></div>
  </div>

  <h2 class="h4 mb-3">Recently added food spots</h2>
  <div class="table-responsive card">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Name</th><th>Category</th><th>Address</th><th>Price</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($restaurants as $restaurant): ?>
        <tr>
          <td><?= clean($restaurant['name']) ?></td>
          <td><?= clean($restaurant['category_name'] ?? 'Uncategorized') ?></td>
          <td><?= clean($restaurant['address']) ?></td>
          <td><?= clean(ucfirst($restaurant['price_range'])) ?></td>
          <td><a href="<?= base_url('restaurant.php?id=' . (int)$restaurant['id']) ?>">View</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
