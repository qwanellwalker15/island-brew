<?php
/**
 * menu.php - shows the menu to every logged-in user.
 * Admins also get full CRUD: Create, Read, Update, Delete (all with prepared statements).
 */
require_once 'includes/auth.php';
$categories = ['Coffee','Tea','Pastry','Lunch'];
$flash = '';
$edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    require_admin();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'delete' && $id) {                                   // DELETE
        $pdo->prepare('DELETE FROM menu_items WHERE id = ?')->execute([$id]);
        $flash = 'Item deleted.';
    } elseif (in_array($action, ['create','update'], true)) {
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = $_POST['price'] ?? '';
        $cat = $_POST['category'] ?? '';
        if ($name === '' || $desc === '' || !is_numeric($price) || $price < 0 || !in_array($cat, $categories, true)) {
            $flash = 'Please fill in all fields correctly.';
        } elseif ($action === 'create') {                                // CREATE
            $pdo->prepare('INSERT INTO menu_items (name,description,price,category) VALUES (?,?,?,?)')
                ->execute([$name,$desc,$price,$cat]);
            $flash = 'Item added.';
        } else {                                                         // UPDATE
            $pdo->prepare('UPDATE menu_items SET name=?, description=?, price=?, category=? WHERE id=?')
                ->execute([$name,$desc,$price,$cat,$id]);
            $flash = 'Item updated.';
        }
    }
}

if (is_admin() && isset($_GET['edit'])) {                                // load row to edit
    $s = $pdo->prepare('SELECT * FROM menu_items WHERE id = ?');
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch() ?: null;
}

$items = $pdo->query('SELECT * FROM menu_items ORDER BY category, name')->fetchAll();   // READ
$title = 'Menu';
include 'includes/header.php';
?>
<div class="container py-5">
  <h1 class="mb-4">Our menu</h1>
  <?php if ($flash): ?><div class="alert alert-info" role="status"><?= e($flash) ?></div><?php endif; ?>

  <div class="mb-4" role="group" aria-label="Filter menu by category">
    <button class="btn btn-sm btn-ib filter-btn active" data-filter="all">All</button>
    <?php foreach ($categories as $c): ?>
      <button class="btn btn-sm btn-outline-secondary filter-btn" data-filter="<?= e($c) ?>"><?= e($c) ?></button>
    <?php endforeach; ?>
  </div>

  <div class="row g-4" id="menuGrid">
    <?php foreach ($items as $it): ?>
    <div class="col-md-6 col-lg-4 menu-item" data-cat="<?= e($it['category']) ?>">
      <div class="card ib-card h-100 hover-lift">
        <div class="card-body">
          <span class="badge bg-secondary mb-2"><?= e($it['category']) ?></span>
          <h2 class="h5"><?= e($it['name']) ?></h2>
          <p><?= e($it['description']) ?></p>
          <strong>$<?= number_format($it['price'], 2) ?></strong>
          <?php if (is_admin()): ?>
          <div class="mt-3 d-flex gap-2">
            <a class="btn btn-sm btn-outline-primary" href="menu.php?edit=<?= (int)$it['id'] ?>#form">Edit</a>
            <form method="post" class="d-inline" onsubmit="return confirm('Delete this item?');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
            </form>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if (is_admin()): ?>
  <hr class="my-5">
  <section id="form" class="card ib-card p-4" style="max-width:600px">
    <h2 class="h4"><?= $edit ? 'Edit item' : 'Add new item (admin)' ?></h2>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
      <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <div class="mb-2"><label class="form-label" for="name">Name</label>
        <input class="form-control" id="name" name="name" required value="<?= e($edit['name'] ?? '') ?>"></div>
      <div class="mb-2"><label class="form-label" for="description">Description</label>
        <input class="form-control" id="description" name="description" required maxlength="255" value="<?= e($edit['description'] ?? '') ?>"></div>
      <div class="row">
        <div class="col-6 mb-2"><label class="form-label" for="price">Price ($)</label>
          <input class="form-control" id="price" name="price" type="number" step="0.01" min="0" required value="<?= e($edit['price'] ?? '') ?>"></div>
        <div class="col-6 mb-2"><label class="form-label" for="category">Category</label>
          <select class="form-select" id="category" name="category">
            <?php foreach ($categories as $c): ?>
              <option <?= (($edit['category'] ?? '') === $c) ? 'selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select></div>
      </div>
      <button class="btn btn-ib" type="submit"><?= $edit ? 'Save changes' : 'Add item' ?></button>
      <?php if ($edit): ?><a class="btn btn-link" href="menu.php">Cancel</a><?php endif; ?>
    </form>
  </section>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
