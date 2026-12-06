<?php
/** register.php - creates a user. The FIRST user registered becomes the admin. */
require_once 'includes/db.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Server-side validation (never trust JavaScript alone)
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) $errors[] = 'Username: 3-30 letters, numbers or underscores.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))       $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8)                            $errors[] = 'Password must be at least 8 characters.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $errors[] = 'That username or email is already registered.';
        } else {
            $isFirst = ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0);
            $role = $isFirst ? 'admin' : 'user';
            $hash = password_hash($password, PASSWORD_DEFAULT);   // bcrypt hash
            $pdo->prepare('INSERT INTO users (username,email,password_hash,role) VALUES (?,?,?,?)')
                ->execute([$username, $email, $hash, $role]);
            header('Location: login.php?registered=1'); exit;
        }
    }
}
$title = 'Register';
include 'includes/header.php';
?>
<div class="container py-5" style="max-width:460px">
  <div class="card shadow-sm ib-card p-4">
    <h1 class="h3 mb-3 text-center">Create account</h1>
    <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2" role="alert"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" id="registerForm" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3"><label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" required value="<?= e($_POST['username'] ?? '') ?>"></div>
      <div class="mb-3"><label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
      <div class="mb-3"><label for="password" class="form-label">Password (min 8 characters)</label>
        <input type="password" class="form-control" id="password" name="password" required minlength="8">
        <div class="progress mt-2" style="height:6px"><div id="pwBar" class="progress-bar" style="width:0"></div></div></div>
      <button class="btn btn-ib w-100" type="submit">Register</button>
    </form>
    <p class="text-center mt-3 mb-0">Already registered? <a href="login.php">Log in</a></p>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
