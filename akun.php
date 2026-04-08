<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account — RoyalBakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --sand:#c8a882; --dust:#d4956a; --espresso:#4a3728; --linen:#f5f0e8; --white:#fffef9; }
        body { background: var(--linen); font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .wrapper { width: 100%; max-width: 440px; padding: 20px; }
        .brand { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--espresso); text-align: center; margin-bottom: 6px; }
        .brand-sub { text-align: center; color: var(--sand); font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 28px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 10px 40px rgba(74,55,40,0.1); overflow: hidden; }
        .card-head { background: var(--espresso); color: var(--linen); text-align: center; padding: 30px 24px; }
        .avatar { width: 68px; height: 68px; background: var(--sand); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-size: 1.8rem; }
        .card-head h5 { font-family: 'Playfair Display', serif; font-size: 1.3rem; margin: 0; }
        .card-head p { color: var(--sand); font-size: 0.85rem; margin: 4px 0 0; }
        .card-body { padding: 32px; background: var(--white); }
        .btn-menu { display: block; width: 100%; padding: 14px 18px; border-radius: 14px; font-weight: 600; font-size: 0.92rem; text-align: left; text-decoration: none; border: 1.5px solid transparent; transition: 0.22s; }
        .btn-menu-outline { border-color: #e0d5c5; color: var(--espresso); background: transparent; }
        .btn-menu-outline:hover { border-color: var(--sand); background: #faf5ee; color: var(--espresso); }
        .btn-menu-sand { background: var(--sand); color: var(--espresso); }
        .btn-menu-sand:hover { background: #b8936e; color: white; transform: translateY(-2px); }
        .btn-menu-danger { background: #f5ede4; color: var(--dust); border-color: #f0ddd0; }
        .btn-menu-danger:hover { background: var(--dust); color: white; transform: translateY(-2px); }
        .divider { border-color: #e8dfd0; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="brand">🥐 RoyalBakery</div>
    <p class="brand-sub">My Account</p>
    <div class="card">
        <div class="card-head">
            <div class="avatar">👤</div>
            <h5>Hello, <?= htmlspecialchars($_SESSION['nama']) ?>!</h5>
            <p>Welcome to RoyalBakery</p>
        </div>
        <div class="card-body">
            <div class="d-grid gap-3">
                <a href="riwayat.php" class="btn-menu btn-menu-sand">
                    <i class="bi bi-bag-check me-2"></i>Order History
                </a>
                <a href="index.php" class="btn-menu btn-menu-outline">
                    <i class="bi bi-house me-2"></i>Back to Store
                </a>
                <hr class="divider my-1">
                <a href="logout.php" class="btn-menu btn-menu-danger">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
