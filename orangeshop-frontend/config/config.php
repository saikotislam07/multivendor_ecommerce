<?php
require_once 'session.php';
// INCLUDE PDO DATABASE CONNECTION
require_once 'db.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth.php';

define('BASE_URL', 'http://localhost/orange/orangeshop-frontend');
define('API_BASE_URL', 'http://localhost/orange/php-backend/api'); 
// CHANGE ONLY THIS IF BACKEND PATH DIFFERS

function isLoggedIn() {
    return isset($_SESSION['user']);
}


