<footer class="site-footer mt-5">
  <div class="container footer-main">
    <div class="footer-about">
      <a class="footer-brand" href="<?= base_url('index.php') ?>"><span>◆</span> SWAD NEPAL</a>
      <p>Discover real local food, not just fancy restaurants. From steaming momos to slow Thakali meals — a curated guide for people who eat like locals.</p>
    </div>
    <div class="footer-links">
      <h2>Explore</h2>
      <a href="<?= base_url('index.php') ?>">Home</a>
      <a href="<?= base_url('listings.php') ?>">All spots</a>
      <a href="<?= base_url('listings.php?price=cheap') ?>">Cheap eats</a>
      <a href="<?= base_url('listings.php?price=premium') ?>">Premium</a>
    </div>
    <div class="footer-links">
      <h2>Account</h2>
      <a href="<?= base_url('login.php') ?>">Sign in</a>
      <a href="<?= base_url('register.php') ?>">Register</a>
      <a href="<?= base_url('suggest_place.php') ?>">Suggest a place</a>
      <a href="<?= base_url('contact.php') ?>">Contact</a>
    </div>
    <div class="footer-popular">
      <h2>Popular searches</h2>
      <div>
        <a href="<?= base_url('listings.php?q=momo') ?>">Momo</a>
        <a href="<?= base_url('listings.php?q=thakali') ?>">Thakali</a>
        <a href="<?= base_url('listings.php?q=newari') ?>">Newari khaja</a>
        <a href="<?= base_url('listings.php?q=sel%20roti') ?>">Sel roti</a>
        <a href="<?= base_url('listings.php?q=chatamari') ?>">Chatamari</a>
        <a href="<?= base_url('listings.php?q=dal%20bhat') ?>">Dal bhat</a>
        <a href="<?= base_url('listings.php?q=sweets') ?>">Sweets</a>
      </div>
    </div>
  </div>
  <div class="container footer-bottom">
    <span>&copy; <?= date('Y') ?> SWAD NEPAL &middot; College Project &middot; Tribhuvan University BCA</span>
    <span>Made with love for local food</span>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
