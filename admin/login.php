<?php
session_start();
require_once '../config/database.php';
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php'); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $stmt = $pdo->prepare('SELECT * FROM admin WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in']  = true;
            $_SESSION['admin_username']   = $admin['username'];
            header('Location: index.php'); exit;
        } else {
            $error = 'Incorrect username or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — RoyalBakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --sand:#c8a882; --dust:#d4956a; --espresso:#4a3728; --linen:#f5f0e8; --white:#fffef9; }
        body { background: var(--espresso); font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .wrapper { width: 100%; max-width: 420px; padding: 20px; }
        .brand { font-family: 'Playfair Display', serif; font-size: 1.9rem; color: var(--linen); text-align: center; margin-bottom: 6px; }
        .brand-sub { text-align: center; color: var(--sand); font-size: 0.8rem; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 28px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.35); overflow: hidden; }
        .card-head { background: var(--sand); color: var(--espresso); text-align: center; padding: 26px 24px; }
        .card-head h4 { font-family: 'Playfair Display', serif; margin: 0; font-size: 1.4rem; }
        .card-body { padding: 36px; background: var(--white); }
        .form-label { font-weight: 600; font-size: 0.82rem; color: var(--espresso); text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control { border-radius: 12px; border: 1.5px solid #ddd3c3; padding: 12px 16px; color: var(--espresso); background: var(--linen); }
        .form-control:focus { border-color: var(--sand); box-shadow: 0 0 0 3px rgba(200,168,130,0.2); background: var(--white); }
        .btn-submit { background: var(--espresso); color: var(--linen); border: none; border-radius: 14px; padding: 14px; font-weight: 700; font-size: 1rem; width: 100%; transition: 0.25s; }
        .btn-submit:hover { background: #6b4f3a; transform: translateY(-2px); }
        .link-back { color: #9a8070; text-decoration: none; font-size: 0.9rem; }
        .link-back:hover { color: var(--espresso); }
        .alert-err { border-radius: 12px; background: #fdeee6; border: 1px solid #e8c4aa; color: #7a3c22; padding: 12px 16px; font-size: 0.9rem; }
        .divider { border-color: #e8dfd0; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="brand">🥐 RoyalBakery</div>
    <p class="brand-sub">Admin Panel</p>
    <div class="card">
        <div class="card-head">
            <h4><i class="bi bi-shield-lock me-2"></i>Admin Login</h4>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert-err mb-4"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" autocomplete="off">
                <div class="mb-4">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button type="submit" class="btn-submit">Sign In</button>
            </form>
            <hr class="divider mt-4">
            <div class="text-center">
                <a href="../index.php" class="link-back"><i class="bi bi-arrow-left me-1"></i>Back to Store</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
