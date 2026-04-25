<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/config.php';
require_once '../config/api.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = apiRequest('/auth/login', 'POST', $_POST);
    if (!empty($res['user'])) {
        $_SESSION['user'] = $res['user'];
        header("Location: /orange/orangeshop-frontend/{$_SESSION['user']['role']}/dashboard.php");
        exit;
    }
    $error = 'Invalid credentials';
}
include '../components/header.php';
include '../components/navbar.php';
?>
<form method="post" class="max-w-md mx-auto mt-10 bg-white p-6 rounded">
    <h2 class="text-xl mb-4">Login</h2>
    <input name="email" class="w-full mb-3 p-2 border" placeholder="Email">
    <input name="password" type="password" class="w-full mb-3 p-2 border" placeholder="Password">
    <button class="bg-orange-600 text-white w-full p-2">Login</button> <br>
    <p>If you don't have an account. Please register first </p>
    <?php if (!empty($error)) echo "<p class='text-red-500'>$error</p>"; ?>
</form>
<?php include '../components/footer.php'; ?>
