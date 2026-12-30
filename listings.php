<?php
require_once 'includes/functions.php';
$pageTitle = 'Find Local Food';

// Read filters from GET
$q        = trim($_GET['q'] ?? '');
$price    = $_GET['price'] ?? '';
$category = $_GET['category'] ?? '';
$province = $_GET['province'] ?? '';
$city     = $_GET['city'] ?? '';

// Build query dynamically but safely (prepared statement)
$sql = "
    SELECT r.*, c.name AS category_name,
           (SELECT ROUND(AVG(rating),1) FROM reviews WHERE restaurant_id = r.id) AS avg_rating,
           (SELECT COUNT(*) FROM reviews WHERE restaurant_id = r.id) AS review_count
    FROM restaurants r
    LEFT JOIN categories c ON r.category_id = c.id
    WHERE 1=1
";
$params = [];

if ($q !== '') {
  $sql .= " AND (r.name LIKE :name_q OR r.description LIKE :description_q OR r.address LIKE :address_q OR c.name LIKE :category_q)";
  $searchTerm = "%$q%";
  $params[':name_q'] = $searchTerm;
  $params[':description_q'] = $searchTerm;
  $params[':address_q'] = $searchTerm;
  $params[':category_q'] = $searchTerm;
}
if ($price !== '' && in_array($price, ['cheap', 'mid', 'premium'])) {
  $sql .= " AND r.price_range = :price";
  $params[':price'] = $price;
}
if ($category !== '' && ctype_digit($category)) {
  $sql .= " AND r.category_id = :category";
  $params[':category'] = $category;
}
if ($province !== '') {
  $sql .= " AND r.province = :province";
  $params[':province'] = $province;
}
if ($city !== '') {
  $sql .= " AND r.city = :city";
  $params[':city'] = $city;
}

$sql .= " ORDER BY r.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$restaurants = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$locations = $pdo->query("SELECT DISTINCT province, city FROM restaurants WHERE province IS NOT NULL AND city IS NOT NULL ORDER BY province, city")->fetchAll();
$provinces = array_values(array_unique(array_column($locations, 'province')));
$cityCount = count(array_unique(array_column($locations, 'city')));
$activeFilterCount = count(array_filter([$q, $price, $category, $province, $city], static function ($value) {
  return $value !== '';
}));

require 'includes/header.php';
?>

<section class="explore-hero">
  <div class="container">
    <div class="explore-hero-layout">
      <div class="explore-hero-copy">
        <p class="explore-eyebrow"><span></span> Your local food guide</p>
        <h1>Find your next<br><em>local favourite.</em></h1>
        <p class="explore-intro">Discover neighbourhood favourites, search by craving, and find your next delicious stop.</p>
        <div class="explore-hero-stats">
          <div><strong><?= count($restaurants) ?></strong><span>matching spots</span></div>
          <div><strong><?= count($categories) ?></strong><span>food categories</span></div>
          <div><strong><?= $cityCount ?></strong><span>cities to explore</span></div>
        </div>
      </div>
      <div class="explore-hero-visual">
        <img src="<?= clean(restaurant_fallback_image('Momo')) ?>" alt="Freshly prepared momo" fetchpriority="high">
        <div class="explore-photo-caption">
          <span>Good food, nearby</span>
          <strong>Made for curious appetites</strong>
        </div>
        <div class="explore-photo-note"><span class="explore-note-icon">&#10022;</span><span><strong>Explore local</strong><small>From street snacks to slow lunches</small></span></div>
      </div>
    </div>
  </div>
</section>

<main class="container explore-content">

  <section class="explore-filter-panel" aria-labelledby="exploreFilterTitle">
    <div class="explore-panel-heading">
      <div>
        <p class="section-kicker mb-1">Make it yours</p>
        <h2 id="exploreFilterTitle">Find your kind of delicious</h2>
      </div>
      <?php if ($activeFilterCount > 0): ?>
        <a class="explore-clear-link" href="listings.php">Clear filters <span aria-hidden="true">&times;</span></a>
      <?php endif; ?>
    </div>

    <form method="GET" class="row g-3" id="listingFilters">
      <div class="col-md-6 col-xl-4 search-wrapper">
        <label class="explore-filter-label" for="searchInput">What are you craving?</label>
        <input type="text" id="searchInput" name="q" value="<?= clean($q) ?>" class="form-control" placeholder="Try momo, thakali, or an area..." autocomplete="off">
        <ul class="search-suggestions" id="searchSuggestions"></ul>
      </div>
      <div class="col-md-6 col-xl-2">
        <label class="explore-filter-label" for="provinceFilter">Province</label>
        <select name="province" id="provinceFilter" class="form-select">
          <option value="">All Provinces</option>
          <?php foreach ($provinces as $provinceName): ?>
            <option value="<?= clean($provinceName) ?>" <?= $province === $provinceName ? 'selected' : '' ?>><?= clean($provinceName) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 col-xl-2">
        <label class="explore-filter-label" for="cityFilter">City</label>
        <select name="city" id="cityFilter" class="form-select">
          <option value="">All Places</option>
          <?php foreach ($locations as $location): ?>
            <option value="<?= clean($location['city']) ?>" data-province="<?= clean($location['province']) ?>" <?= $city === $location['city'] ? 'selected' : '' ?>><?= clean($location['city']) ?>, <?= clean($location['province']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 col-xl-2">
        <label class="explore-filter-label" for="categoryFilter">Food type</label>
        <select name="category" id="categoryFilter" class="form-select">
          <option value="">All Categories</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $category == $c['id'] ? 'selected' : '' ?>><?= clean($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 col-xl-1">
        <label class="explore-filter-label" for="priceFilter">Budget</label>
        <select name="price" id="priceFilter" class="form-select">
          <option value="">Any</option>
          <option value="cheap" <?= $price === 'cheap' ? 'selected' : '' ?>>Cheap</option>
          <option value="mid" <?= $price === 'mid' ? 'selected' : '' ?>>Mid</option>
          <option value="premium" <?= $price === 'premium' ? 'selected' : '' ?>>Premium</option>
        </select>
      </div>
      <div class="col-md-6 col-xl-1 d-flex align-items-end">
        <button type="submit" class="btn btn-brand explore-filter-submit w-100"><span class="explore-search-symbol" aria-hidden="true"></span>Search</button>
      </div>
    </form>

    <?php if (!empty($categories)): ?>
      <nav class="explore-category-links" aria-label="Browse food categories">
        <span>Popular:</span>
        <?php foreach (array_slice($categories, 0, 6) as $c): ?>
          <a class="<?= (string)$category === (string)$c['id'] ? 'active' : '' ?>" href="listings.php?category=<?= (int)$c['id'] ?>"><?= clean($c['name']) ?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
  </section>

  <section class="explore-results" id="liveListingArea" aria-labelledby="exploreResultsTitle">
    <div class="explore-results-heading">
      <div>
        <p class="section-kicker mb-1">Your next great bite</p>
        <h2 id="exploreResultsTitle">Places to explore</h2>
      </div>
      <p class="explore-results-count"><strong><?= count($restaurants) ?></strong> place<?= count($restaurants) === 1 ? '' : 's' ?> found</p>
    </div>
    <div class="row g-4">
      <?php if (empty($restaurants)): ?>
        <div class="col-12"><div class="empty-state">No matching places found. Try clearing some filters.</div></div>
      <?php endif; ?>
      <?php foreach ($restaurants as $r): ?>
        <div class="col-md-6 col-xl-4">
          <div class="card card-restaurant explore-result-card">
            <img src="<?= $r['cover_image'] ? base_url('uploads/' . clean($r['cover_image'])) : restaurant_fallback_image($r['category_name'] ?? '') ?>" class="card-img-top" alt="Representative <?= clean($r['category_name'] ?? 'local') ?> dish photo for <?= clean($r['name']) ?>" loading="lazy">
            <div class="card-body">
              <div class="explore-card-heading">
                <h3 class="card-title mb-1"><?= clean($r['name']) ?></h3>
                <span class="badge badge-price-<?= $r['price_range'] ?> text-white"><?= $r['price_range'] === 'unknown' ? 'Price not listed' : ucfirst($r['price_range']) ?></span>
              </div>
              <div class="explore-card-tags">
                <span class="badge badge-category"><?= clean($r['category_name'] ?? 'Uncategorized') ?></span>
                <?php if (!empty($r['is_demo'])): ?><span class="badge bg-warning text-dark">Demo · not verified</span><?php endif; ?>
              </div>
              <p class="explore-card-address"><span aria-hidden="true">&#9679;</span> <?= clean($r['address']) ?></p>
              <p class="card-text small mb-2"><?= clean(mb_strimwidth($r['description'] ?? '', 0, 80, '...')) ?></p>
              <?php if ($r['avg_rating']): ?>
                <div class="stars mb-2"><?= star_rating_html($r['avg_rating']) ?> <span class="text-muted small">(<?= $r['review_count'] ?>)</span></div>
              <?php else: ?>
                <div class="text-muted small mb-2">No reviews yet</div>
              <?php endif; ?>
              <a href="restaurant.php?id=<?= $r['id'] ?>" class="btn btn-outline-brand explore-card-link">View details <span aria-hidden="true">&rarr;</span></a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php require 'includes/footer.php'; ?>