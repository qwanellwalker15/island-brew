<?php
/** index.php - Home page (protected: login required). */
require_once 'includes/auth.php';
$title = 'Home';
$featured = $pdo->query('SELECT name, description, price FROM menu_items ORDER BY id DESC LIMIT 3')->fetchAll();
include 'includes/header.php';
?>
<section class="hero text-center text-white d-flex align-items-center">
  <div class="container fade-in">
    <h1 class="display-3 fw-bold">Island Brew Cafe</h1>
    <p class="lead">Small-batch coffee, local spice and island hospitality.</p>
    <a href="menu.php" class="btn btn-ib btn-lg me-2">See the menu</a>
    <a href="contact.php" class="btn btn-outline-light btn-lg">Visit us</a>
  </div>
</section>

<section class="container py-5">
  <h2 class="text-center mb-4">Fresh on the menu</h2>
  <div class="row g-4">
    <?php foreach ($featured as $f): ?>
    <div class="col-md-4">
      <article class="card ib-card h-100 hover-lift">
        <img src="images/cup.svg" class="card-img-top p-4" alt="Illustration of a steaming coffee cup">
        <div class="card-body">
          <h3 class="h5"><?= e($f['name']) ?></h3>
          <p><?= e($f['description']) ?></p>
          <strong>$<?= number_format($f['price'], 2) ?></strong>
        </div>
      </article>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="container py-4">
  <div class="row text-center g-4">
    <div class="col-md-4"><h3 class="h5">&#127807; Locally sourced</h3><p>Nutmeg, cocoa and cinnamon from island farms.</p></div>
    <div class="col-md-4"><h3 class="h5">&#9749; Roasted fresh</h3><p>Beans roasted weekly in small batches.</p></div>
    <div class="col-md-4"><h3 class="h5">&#128154; Community first</h3><p>A friendly space for students and neighbours.</p></div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
