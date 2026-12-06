<?php
/** logout.php - destroys the session and returns to login. */
require_once 'includes/db.php';
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
