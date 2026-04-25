<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

$db = new Database();
$pdo = $db->getConnection();

$errors = [];
$success = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Validation
    if ($name === '') {
        $errors[] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (!in_array($role, ['buyer', 'seller'])) {
        $errors[] = "Invalid user role selected.";
    }

    // Check duplicate email
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = "Email already registered.";
        }
    }

    // Insert user
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $approval_status = ($role === 'seller') ? 'pending' : 'approved';

        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, role, approval_status)
            VALUES (?, ?, ?, ?, ?)
        ");

        if ($stmt->execute([$name, $email, $hashedPassword, $role, $approval_status])) {
            $success = "Registration successful! You can now login" . ($role === 'seller' ? " once approved by an admin." : ".");
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
    }
}
include '../components/header.php';
include '../components/navbar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | OrangeShop</title>

    <!-- Main Theme CSS -->
    <link rel="stylesheet" href="../assets/css/main.css">
</head>
<body>

<div class="container">

    <div style="max-width:420px; margin:3rem auto;">
        <div class="card">

            <h2>Create Account</h2>
            <p class="text-muted">Register as a buyer or seller</p>

            <!-- Errors -->
            <?php if (!empty($errors)): ?>
                <div class="alert-error">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Success -->
            <?php if (!empty($success)): ?>
                <div class="alert-success">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="grid">

                <div>
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" required>
                </div>

                <div>
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div>
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>

                <div>
                    <label for="role">Register As</label>
                    <select name="role" id="role" required>
                        <option value="">Select role</option>
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        Create Account
                    </button>
                </div>

            </form>

            <p class="text-muted" style="margin-top:1rem;">
                Already have an account?
                <a href="login.php" style="color:var(--orange); font-weight:600;">
                    Login
                </a>
            </p>

        </div>
    </div>

</div>

</body>
</html>
<?php include '../components/footer.php'; ?>