<?php
include 'koneksi.php';
if (isset($_POST['register'])) {
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($koneksi, "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password')");
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — RoyalBakery</title>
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
        .card-head { background: var(--sand); color: var(--espresso); text-align: center; padding: 26px 24px; }
        .card-head h4 { font-family: 'Playfair Display', serif; margin: 0; font-size: 1.4rem; }
        .card-body { padding: 36px; background: var(--white); }
        .form-label { font-weight: 600; font-size: 0.82rem; color: var(--espresso); text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control { border-radius: 12px; border: 1.5px solid #ddd3c3; padding: 12px 16px; color: var(--espresso); background: var(--linen); }
        .form-control:focus { border-color: var(--sand); box-shadow: 0 0 0 3px rgba(200,168,130,0.2); background: var(--white); }
        .btn-submit { background: var(--sand); color: var(--espresso); border: none; border-radius: 14px; padding: 14px; font-weight: 700; font-size: 1rem; width: 100%; transition: 0.25s; }
        .btn-submit:hover { background: #b8936e; color: white; transform: translateY(-2px); }
        .link-accent { color: var(--dust); text-decoration: none; font-weight: 600; }
        .link-accent:hover { color: var(--espresso); }
        .link-back { color: #9a8070; text-decoration: none; font-size: 0.9rem; }
        .link-back:hover { color: var(--espresso); }
        .divider { border-color: #e8dfd0; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="brand">🥐 RoyalBakery</div>
    <p class="brand-sub">Join our community</p>
    <div class="card">
        <div class="card-head">
            <h4><i class="bi bi-person-plus me-2"></i>Create Account</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="nama" class="form-control" placeholder="Your name" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button name="register" class="btn-submit">Create Account</button>
            </form>
            <div class="text-center mt-4">
                <a href="login.php" class="link-accent">Already have an account? <strong>Sign in</strong></a>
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
