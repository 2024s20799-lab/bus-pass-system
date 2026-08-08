<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
if (isLoggedIn()) { header('Location: ' . BASE_URL . '/index.php'); exit; }

$errors = [];
$old = ['full_name'=>'', 'nic'=>'', 'email'=>'', 'phone'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $nic       = trim($_POST['nic'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';
    $old = compact('full_name', 'nic', 'email', 'phone');

    if ($full_name === '' || $nic === '' || $email === '' || $phone === '' || $password === '') {
        $errors[] = 'All fields are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR nic = ?");
        $stmt->execute([$email, $nic]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with this email or NIC already exists.';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare(
            "INSERT INTO users (full_name, nic, email, phone, password, role)
             VALUES (?, ?, ?, ?, ?, 'citizen')"
        );
        $stmt->execute([$full_name, $nic, $email, $phone, $hash]);
        $_SESSION['flash_success'] = 'Registration successful! Please log in.';
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
?>

<div class="narrow">
  <div class="form-card">
    <h2>Create your account</h2>
    <p class="form-sub">Register as a citizen to search routes and apply for a season pass.</p>

    <?php foreach ($errors as $err): ?>
      <div class="alert alert-error"><?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="register.php" novalidate>
      <div class="form-group">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" required
               value="<?= htmlspecialchars($old['full_name']) ?>" placeholder="e.g. Nimal Perera">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="nic">NIC Number</label>
          <input type="text" id="nic" name="nic" required
                 value="<?= htmlspecialchars($old['nic']) ?>" placeholder="200012345678">
        </div>
        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" required
                 value="<?= htmlspecialchars($old['phone']) ?>" placeholder="07XXXXXXXX">
        </div>
      </div>
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required
               value="<?= htmlspecialchars($old['email']) ?>" placeholder="you@example.com">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required minlength="6">
        </div>
        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Register</button>
      <p class="form-foot">Already have an account? <a href="login.php">Login here</a></p>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
