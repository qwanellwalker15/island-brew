<?php
/**
 * db.php - creates one PDO connection ($pdo) used by every page.
 * PDO + prepared statements = protection against SQL injection.
 */
require_once __DIR__ . '/config.php';
session_start();   // sessions keep the user logged in

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false]
    );
} catch (PDOException $e) {
    die('Database connection failed. Check includes/config.php.');
}

/** Escape output so user text can never run as HTML/JS (XSS protection). */
function e($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }

/** CSRF protection: a secret token stored in the session and in every form. */
function csrf_token() {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check() {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
        http_response_code(403); die('Invalid form token.');
    }
}
