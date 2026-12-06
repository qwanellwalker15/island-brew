<?php
/** about.php - static information page (protected). */
require_once 'includes/auth.php';
$title = 'About';
include 'includes/header.php';
?>
<div class="container py-5">
  <div class="row align-items-center g-5">
    <div class="col-md-6">
      <h1>Our story</h1>
      <p>Island Brew Cafe is a fictional coffee shop created for a web design final project. Founded on the idea that
         great coffee should taste like home, we blend classic espresso with Caribbean spices and pastries.</p>
      <p>Our mission is to serve quality food and drinks, support local farmers, and give the community a relaxed place to meet.</p>
      <h2 class="h4 mt-4">Opening hours</h2>
      <table class="table table-sm">
        <caption class="visually-hidden">Opening hours</caption>
        <thead><tr><th scope="col">Day</th><th scope="col">Hours</th></tr></thead>
        <tbody>
          <tr><td>Mon - Fri</td><td>7:00 am - 6:00 pm</td></tr>
          <tr><td>Saturday</td><td>8:00 am - 4:00 pm</td></tr>
          <tr><td>Sunday</td><td>Closed</td></tr>
        </tbody>
      </table>
    </div>
    <div class="col-md-6"><img src="images/cafe.svg" class="img-fluid rounded" alt="Illustration of the Island Brew Cafe storefront"></div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
