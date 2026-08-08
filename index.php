<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

$totalRoutes = $pdo->query("SELECT COUNT(*) FROM routes")->fetchColumn();
$totalPasses = $pdo->query("SELECT COUNT(*) FROM pass_applications WHERE status='Approved'")->fetchColumn();
?>

<section class="hero">
  <div>
    <span class="hero-badge">Digital Transit Services</span>
    <h1>Bus schedules and season passes, all in one place.</h1>
    <p>Search live route timetables, apply for a season pass online, and get a
       verifiable QR travel pass &mdash; no more paper logbooks or counter queues.</p>
    <div class="hero-actions">
      <?php if (!isLoggedIn()): ?>
        <a href="register.php" class="btn btn-primary">Get Started</a>
        <a href="login.php" class="btn btn-ghost">I have an account</a>
      <?php else: ?>
        <a href="<?= $_SESSION['role']==='admin' ? 'admin/dashboard.php' : 'citizen/dashboard.php' ?>" class="btn btn-primary">Go to Dashboard</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="hero-visual">
    <div class="stat"><span>Active Bus Routes</span><b><?= (int)$totalRoutes ?></b></div>
    <div class="stat"><span>Passes Issued</span><b><?= (int)$totalPasses ?></b></div>
    <div class="stat"><span>Verification</span><b>QR Code</b></div>
    <div class="stat"><span>Availability</span><b>24 / 7 Online</b></div>
  </div>
</section>

<div class="section-head">
  <span class="kicker">What you can do</span>
  <h2>One portal for commuters and administrators</h2>
</div>

<div class="grid grid-3">
  <div class="card feature-card">
    <div class="icon">🔎</div>
    <h3>Search Bus Routes</h3>
    <p>Look up timetables and fares dynamically by entering your source and destination.</p>
  </div>
  <div class="card feature-card">
    <div class="icon">📝</div>
    <h3>Apply for a Season Pass</h3>
    <p>Submit your application and identity documents online and track its status in real time.</p>
  </div>
  <div class="card feature-card">
    <div class="icon">📱</div>
    <h3>Download Your QR Pass</h3>
    <p>Once approved, download a printable digital pass embedded with a verification QR code.</p>
  </div>
  <div class="card feature-card">
    <div class="icon">🛠️</div>
    <h3>Admin Route Management</h3>
    <p>Transit administrators can add, edit, or remove schedules and adjust ticket pricing.</p>
  </div>
  <div class="card feature-card">
    <div class="icon">✅</div>
    <h3>Application Review</h3>
    <p>Admins verify uploaded ID documents and approve or reject pass applications.</p>
  </div>
  <div class="card feature-card">
    <div class="icon">🔐</div>
    <h3>Secure Role-Based Access</h3>
    <p>Separate citizen and administrator portals, protected by authenticated sessions.</p>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
