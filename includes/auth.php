<?php
/**
 * auth.php - include at the top of every protected page.
 * Visitors who are not logged in are sent to login.php (rubric requirement).
 */
require_once __DIR__ . '/db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

function is_admin() { return ($_SESSION['role'] ?? '') === 'admin'; }

/** Use on admin-only pages. */
function require_admin() {
    if (!is_admin()) { http_response_code(403); die('Admins only.'); }
}
