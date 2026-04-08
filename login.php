<?php
session_start();
include 'koneksi.php';

$error = "";
if (isset($_POST['login'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $result   = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    $user     = mysqli_fetch_assoc($result);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Incorrect email or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — RoyalBakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --sand:#c8a882; --dust:#d4956a; --espresso:#4a3728; --linen:#f5f0e8; --white:#fffef9; }
        body { background: var(--linen); font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .wrapper { width: 100%; max-width: 420px; padding: 20px; }
        .brand { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--espresso); text-align: center; margin-bottom: 6px; }
        .brand-sub { text-align: center; color: var(--sand); font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 28px; }
        .card { border: none; border-radius: 24px; box-shadow: 0 10px 40px rgba(74,55,40,0.1); overflow: hidden; }
        .card-head { background: var(--espresso); color: var(--linen); text-align: center; padding: 26px 24px; }
        .card-head h4 { font-family: 'Playfair Display', serif; margin: 0; font-size: 1.4rem; }
        .card-body { padding: 36px; background: var(--white); }
        .form-label { font-weight: 600; font-size: 0.82rem; color: var(--espresso); text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control { border-radius: 12px; border: 1.5px solid #ddd3c3; padding: 12px 16px; color: var(--espresso); background: var(--linen); }
        .form-control:focus { border-color: var(--sand); box-shadow: 0 0 0 3px rgba(200,168,130,0.2); background: var(--white); }
        .btn-submit { background: var(--dust); color: white; border: none; border-radius: 14px; padding: 14px; font-weight: 700; font-size: 1rem; width: 100%; transition: 0.25s; }
        .btn-submit:hover { background: #c07d54; transform: translateY(-2px); }
        .link-accent { color: var(--dust); text-decoration: none; font-weight: 600; }
        .link-accent:hover { color: var(--espresso); }
        .link-back { color: #9a8070; text-decoration: none; font-size: 0.9rem; }
        .link-back:hover { color: var(--espresso); }
        .alert-err { border-radius: 12px; background: #fdeee6; border: 1px solid #e8c4aa; color: #7a3c22; padding: 12px 16px; font-size: 0.9rem; }
        .divider { border-color: #e8dfd0; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="brand">🥐 RoyalBakery</div>
    <p class="brand-sub">Welcome back</p>
    <div class="card">
        <div class="card-head">
            <h4><i class="bi bi-person me-2"></i>Sign In</h4>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert-err mb-4"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required autofocus placeholder="your@email.com">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" name="login" class="btn-submit mb-3">Sign In</button>
            </form>
            <div class="text-center mt-3">
                <a href="register.php" class="link-accent">Don't have an account? <strong>Sign up</strong></a>
            </div>
            <hr class="divider my-4">
            <div class="text-center">
                <a href="index.php" class="link-back"><i class="bi bi-arrow-left me-1"></i>Back to Store</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
