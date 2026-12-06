<?php
/** login.php - verifies credentials against the MySQL users table. */
require_once 'includes/db.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Prepared statement: user input is never concatenated into SQL
    $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);           // prevents session fixation
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        header('Location: index.php'); exit;
    }
    $error = 'Invalid username or password.';
}
$title = 'Login';
include 'includes/header.php';
?>
<div class="container py-5" style="max-width:460px">
  <div class="card shadow-sm ib-card p-4">
    <h1 class="h3 mb-3 text-center">Welcome back</h1>
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" id="loginForm" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" required autocomplete="username">
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
      </div>
      <button class="btn btn-ib w-100" type="submit">Log in</button>
    </form>
    <p class="text-center mt-3 mb-0">New here? <a href="register.php">Create an account</a></p>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
