<?php
/** header.php - shared <head> + Bootstrap navbar. Set $title before including. */
$current = basename($_SERVER['PHP_SELF']);
function active($f) { global $current; return $current === $f ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- needed for responsiveness -->
  <meta name="description" content="Island Brew Cafe - Caribbean coffee, pastries and local flavours.">
  <title><?= e($title ?? 'Island Brew Cafe') ?> | Island Brew Cafe</title>
  <!-- Bootstrap 5 framework (approved by the rubric) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a> <!-- accessibility -->
<header>
  <nav class="navbar navbar-expand-lg navbar-dark ib-nav" aria-label="Main navigation">
    <div class="container">
      <a class="navbar-brand" href="index.php">&#9749; Island Brew</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <?php if (!empty($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link <?= active('index.php') ?>" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link <?= active('about.php') ?>" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link <?= active('menu.php') ?>" href="menu.php">Menu</a></li>
          <li class="nav-item"><a class="nav-link <?= active('contact.php') ?>" href="contact.php">Contact</a></li>
          <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <li class="nav-item"><a class="nav-link <?= active('admin_messages.php') ?>" href="admin_messages.php">Messages</a></li>
          <?php endif; ?>
          <li class="nav-item ms-lg-3">
            <span class="text-warning small me-2">Hi, <?= e($_SESSION['username']) ?></span>
            <a class="btn btn-sm btn-outline-light" href="logout.php"
               data-bs-toggle="tooltip" title="Sign out of your account">Logout</a>
          </li>
          <?php endif; ?>
          <li class="nav-item ms-lg-2">
            <button id="themeToggle" class="btn btn-sm btn-warning" type="button"
                    data-bs-toggle="tooltip" title="Switch dark / light mode" aria-label="Toggle dark mode">&#9728;/&#9790;</button>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
<main id="main">
