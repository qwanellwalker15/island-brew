<?php
/** admin_messages.php - admin reads/deletes contact form messages. */
require_once 'includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pdo->prepare('DELETE FROM messages WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
}
$msgs = $pdo->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();
$title = 'Messages';
include 'includes/header.php';
?>
<div class="container py-5">
  <h1 class="mb-4">Contact messages</h1>
  <?php if (!$msgs): ?><p>No messages yet.</p><?php endif; ?>
  <?php foreach ($msgs as $m): ?>
    <div class="card ib-card mb-3"><div class="card-body">
      <div class="d-flex justify-content-between">
        <h2 class="h6 mb-1"><?= e($m['subject']) ?></h2>
        <small class="text-muted"><?= e($m['created_at']) ?></small>
      </div>
      <p class="small mb-2">From <?= e($m['name']) ?> (<a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a>)</p>
      <p><?= nl2br(e($m['body'])) ?></p>
      <form method="post" onsubmit="return confirm('Delete this message?');">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
        <button class="btn btn-sm btn-outline-danger">Delete</button>
      </form>
    </div></div>
  <?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
