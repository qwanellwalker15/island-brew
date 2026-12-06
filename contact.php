<?php
/** contact.php - contact form; messages are stored in the MySQL `messages` table. */
require_once 'includes/auth.php';
$errors = []; $sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['body'] ?? '');

    if ($name === '' || mb_strlen($name) > 100)            $errors[] = 'Please enter your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))        $errors[] = 'Please enter a valid email.';
    if ($subject === '' || mb_strlen($subject) > 150)      $errors[] = 'Please enter a subject.';
    if (mb_strlen($body) < 10)                             $errors[] = 'Message must be at least 10 characters.';

    if (!$errors) {
        $pdo->prepare('INSERT INTO messages (name,email,subject,body) VALUES (?,?,?,?)')
            ->execute([$name,$email,$subject,$body]);
        $sent = true;
    }
}
$title = 'Contact';
include 'includes/header.php';
?>
<div class="container py-5">
  <div class="row g-5">
    <div class="col-md-5">
      <h1>Contact us</h1>
      <p>Questions, catering or feedback? Send us a message and the admin will get back to you.</p>
      <p class="mb-1"><strong>Address:</strong> Grand Anse, St. George's, Grenada</p>
      <p class="mb-1"><strong>Phone:</strong> (473) 555-0142</p>
      <p><strong>Email:</strong> hello@islandbrew.example</p>
      <div class="ratio ratio-4x3">
        <iframe title="Map of St. George's, Grenada" loading="lazy"
          src="https://www.openstreetmap.org/export/embed.html?bbox=-61.78%2C12.02%2C-61.72%2C12.07&amp;layer=mapnik"></iframe>
      </div>
    </div>
    <div class="col-md-7">
      <?php if ($sent): ?>
        <div class="alert alert-success" role="status">Thank you! Your message was sent.</div>
      <?php endif; ?>
      <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2" role="alert"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post" id="contactForm" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="name">Name</label>
          <input class="form-control" id="name" name="name" required value="<?= $sent ? '' : e($_POST['name'] ?? $_SESSION['username']) ?>"></div>
        <div class="mb-3"><label class="form-label" for="email">Email</label>
          <input class="form-control" id="email" name="email" type="email" required value="<?= $sent ? '' : e($_POST['email'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label" for="subject">Subject</label>
          <input class="form-control" id="subject" name="subject" required value="<?= $sent ? '' : e($_POST['subject'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label" for="body">Message</label>
          <textarea class="form-control" id="body" name="body" rows="5" required minlength="10"><?= $sent ? '' : e($_POST['body'] ?? '') ?></textarea>
          <div class="form-text"><span id="charCount">0</span> characters</div></div>
        <button class="btn btn-ib" type="submit">Send message</button>
      </form>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
