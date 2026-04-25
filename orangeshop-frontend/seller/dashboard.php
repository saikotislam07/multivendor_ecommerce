<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/config.php';
requireAuth('seller');
include '../components/header.php';
include '../components/navbar.php';
?>
<h1 class="text-2xl p-6">Seller Dashboard</h1>
<?php include '../components/footer.php'; ?>
