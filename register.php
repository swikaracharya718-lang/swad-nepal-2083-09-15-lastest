<?php
require_once 'includes/functions.php';
$pageTitle = 'Sign Up';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name     = trim($_POST['name'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm  = $_POST['confirm_password'] ?? '';

  if ($name === '' || $email === '' || $password === '') $errors[] = 'All fields are required.';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL))        $errors[] = 'Please enter a valid email address.';
  if (strlen($password) < 6)                             $errors[] = 'Password must be at least 6 characters.';
  if ($password !== $confirm)                            $errors[] = 'Passwords do not match.';

  if (empty($errors)) {
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) $errors[] = 'An account with this email already exists.';
  }

  if (empty($errors)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')")->execute([$name, $email, $hash]);
    flash_set('Account created! You can now log in.', 'success');
    redirect('login.php');
  }
}

require 'includes/header.php';
?>

<style>
  .register-shell {
    min-height: calc(100vh - 160px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 42px 16px;
    background: radial-gradient(circle at 12% 8%, rgba(239,154,45,.12), transparent 28%), #f5f1e9;
  }
  .register-panel {
    display: grid;
    grid-template-columns: 1.18fr .92fr;
    width: min(1160px, 100%);
    background: #fffdf7;
    border: 1px solid #e8e0d5;
    border-radius: 14px;
    box-shadow: 0 18px 50px rgba(43,35,24,.12), 6px 6px 0 rgba(29,86,65,.12);
    overflow: hidden;
  }
  .register-visual {
    position: relative;
    display: flex;
    min-width: 0;
    min-height: 660px;
    flex-direction: column;
    justify-content: space-between;
    padding: 38px 30px 28px;
    border-right: 1px solid rgba(255,255,255,.24);
    color: #fff;
    background: linear-gradient(135deg, rgba(17,17,17,.9), rgba(17,17,17,.74)), url('https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
  }
  .register-visual::before {
    position: absolute;
    inset: 16px auto auto 16px;
    width: 120px;
    height: 120px;
    border: 4px solid #111;
    background: #ffcc4d;
    box-shadow: 8px 8px 0 #ff5f39;
    content: "";
    transform: rotate(-12deg);
  }
  .register-brand {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    width: fit-content;
    padding: 10px 14px;
    border: 3px solid #ffcc4d;
    background: rgba(17,17,17,.7);
    color: #fff;
    font-size: 1.05rem;
    font-weight: 900;
    letter-spacing: .18em;
    text-transform: uppercase;
  }
  .register-brand .brand-nepali { color: #ffcc4d; }
  .register-brand .brand-divider { color: #fff; opacity: .75; }
  .register-brand .brand-english { color: #fff; }
  .register-feature { position: relative; z-index: 1; }
  .register-feature .eyebrow {
    display: inline-block;
    margin-bottom: 12px;
    color: #ffcc4d;
    font-size: .7rem;
    font-weight: 800;
    letter-spacing: .16em;
    text-transform: uppercase;
  }
  .register-feature h1 { max-width: 480px; margin: 4px 0 13px; color: #fff; font-family: var(--serif); font-size: clamp(2.2rem,4vw,3.8rem); line-height: 1.08; letter-spacing: -.045em; }
  .register-feature p { max-width: 520px; color: rgba(255,255,255,.82); line-height: 1.7; }
  .register-badges { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 21px; }
  .register-badges span { padding: 8px 11px; border: 2px solid #111; background: #ffcc4d; box-shadow: 4px 4px 0 #111; color: #111; font-size: .65rem; font-weight: 900; letter-spacing: .08em; text-transform: uppercase; }
  .register-food-grid { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 10px; margin-top: 22px; }
  .register-food-pill { padding: 9px 7px; border: 2px solid rgba(255,255,255,.8); background: rgba(255,255,255,.08); box-shadow: 4px 4px 0 rgba(255,255,255,.2); color: #fff; font-size: .65rem; font-weight: 800; letter-spacing: .04em; text-align: center; text-transform: uppercase; }
  .register-map-card { margin-top: 23px; padding: 9px; border: 2px solid #fff; background: rgba(255,255,255,.08); box-shadow: 6px 6px 0 rgba(255,255,255,.18); backdrop-filter: blur(2px); }
  .register-map-card .mini-header { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 7px; color: #ffcc4d; font-size: .68rem; font-weight: 900; letter-spacing: .1em; text-transform: uppercase; }
  .register-map-card iframe { display: block; width: 100%; height: 145px; border: 0; filter: grayscale(.2) contrast(1.1) brightness(1.1); }
  .register-form-wrap { display: flex; align-items: center; justify-content: center; padding: 40px clamp(26px,4vw,54px); background: #fffdf8; }
  .register-card { width: 100%; max-width: 440px; }
  .register-card .topline { margin-bottom: 18px; }
  .register-card .kicker { display: inline-block; margin-bottom: 18px; padding: 8px 12px; border: 3px solid #111; background: #ff5f39; box-shadow: 4px 4px 0 #111; color: #fff; font-size: .68rem; font-weight: 900; letter-spacing: .14em; text-transform: uppercase; }
  .register-card h2 { margin: 0; color: #111; font-size: clamp(2.1rem,3.5vw,3rem); font-weight: 800; line-height: .98; letter-spacing: -.05em; text-transform: uppercase; }
  .register-card .subtitle { margin: 10px 0 23px; color: #2e2a27; font-size: .95rem; font-weight: 600; }
  .register-card .alert { margin-bottom: 16px; border: 2px solid #111; border-radius: 0; background: #ffd7d1; box-shadow: 4px 4px 0 #111; color: #111; font-weight: 700; }
  .register-card .form-group { margin-bottom: 14px; }
  .register-card .form-label { display: block; margin-bottom: 7px; color: #111; font-size: .68rem; font-weight: 900; letter-spacing: .1em; text-transform: uppercase; }
  .register-card .form-control { min-height: 50px; padding: 11px 13px; border: 1px solid #d9d0c4; border-radius: 5px; background: #fff; box-shadow: 0 2px 5px rgba(43,35,24,.05); color: #111; }
  .register-card .form-control:focus { border-color: #e95939; box-shadow: 0 0 0 3px rgba(255,95,57,.17); }
  .register-card .btn-brand { width: 100%; min-height: 54px; margin-top: 5px; border: 1px solid #df4e31; border-radius: 5px; background: #ff5f39; box-shadow: 0 5px 12px rgba(185,56,39,.2); color: #fff; font-size: .9rem; font-weight: 900; letter-spacing: .04em; text-transform: uppercase; }
  .register-card .btn-brand:hover { background: #ff4d2e; }
  .register-card .meta-link { margin: 20px 0 0; color: #292522; font-size: .9rem; text-align: center; }
  .register-card .meta-link a { color: #111; font-weight: 700; text-decoration: underline; text-decoration-thickness: 2px; text-underline-offset: 3px; }
  .register-card .meta-link a:hover { color: #ff5f39; }
  @media (max-width: 920px) {
    .register-panel { grid-template-columns: 1fr; }
    .register-visual { min-height: 0; border-right: 0; border-bottom: 1px solid rgba(255,255,255,.24); }
  }
  @media (max-width: 575px) {
    .register-shell { padding: 18px 10px; }
    .register-visual { padding: 26px 18px 22px; }
    .register-feature h1 { font-size: 2.35rem; }
    .register-food-grid { gap: 7px; }
    .register-map-card iframe { height: 120px; }
    .register-form-wrap { padding: 22px 18px 24px; }
  }
</style>

<div class="register-shell">
  <div class="register-panel">
    <div class="register-visual">
      <div class="register-brand"><span class="brand-nepali">स्वाद</span><span class="brand-divider">/</span><span class="brand-english">NEPAL</span></div>

      <div class="register-feature">
        <span class="eyebrow">Good food. Good people.</span>
        <h1>Discover local flavors near you.</h1>
        <p>Join Swad Nepal to save your favorite dining spots, share reviews, and find the food experiences worth talking about.</p>

        <div class="register-badges">
          <span>Local favorites</span>
          <span>Food stories</span>
          <span>New discoveries</span>
        </div>

        <div class="register-food-grid">
          <div class="register-food-pill">Momo</div>
          <div class="register-food-pill">Thakali</div>
          <div class="register-food-pill">Sel Roti</div>
          <div class="register-food-pill">Daal Bhat</div>
          <div class="register-food-pill">Chatamari</div>
          <div class="register-food-pill">Aalu Tama</div>
        </div>

        <div class="register-map-card">
          <div class="mini-header"><span>Explore local spots</span><span>Nepal</span></div>
          <iframe
            src="https://www.google.com/maps?q=Nepal&z=6&output=embed"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Map of Nepal">
          </iframe>
        </div>
      </div>
    </div>

    <div class="register-form-wrap">
      <div class="register-card">
        <div class="topline">
          <span class="kicker">Join Swad Nepal</span>
          <h2>Create account</h2>
        </div>
        <div class="subtitle">Save places and share your reviews.</div>

        <?php foreach ($errors as $e): ?>
          <div class="alert alert-danger" role="alert"><?= clean($e) ?></div>
        <?php endforeach; ?>

        <form method="POST">
          <div class="form-group">
            <label class="form-label" for="register-name">Full name</label>
            <input id="register-name" type="text" name="name" class="form-control" autocomplete="name" value="<?= clean($_POST['name'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="register-email">Email address</label>
            <input id="register-email" type="email" name="email" class="form-control" autocomplete="email" value="<?= clean($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="register-password">Password</label>
            <input id="register-password" type="password" name="password" class="form-control" autocomplete="new-password" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="confirm-password">Confirm password</label>
            <input id="confirm-password" type="password" name="confirm_password" class="form-control" autocomplete="new-password" required>
          </div>
          <button type="submit" class="btn btn-brand">Create account</button>
        </form>

        <p class="meta-link">Already have an account? <a href="login.php">Log in</a></p>
      </div>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
