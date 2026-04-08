<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$query   = mysqli_query($koneksi, "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History — RoyalBakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --sand:#c8a882; --dust:#d4956a; --espresso:#4a3728; --linen:#f5f0e8; --white:#fffef9; }
        body { background: var(--linen); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--espresso); }
        .page-title { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--espresso); }
        .btn-back { border: 1.5px solid #ddd3c3; color: var(--espresso); border-radius: 10px; padding: 8px 18px; font-weight: 600; font-size: 0.88rem; text-decoration: none; transition: 0.2s; display: inline-block; }
        .btn-back:hover { background: var(--espresso); color: var(--linen); border-color: var(--espresso); }
        .btn-shop { background: var(--dust); color: white; border: none; border-radius: 12px; padding: 12px 30px; font-weight: 700; text-decoration: none; display: inline-block; transition: 0.2s; }
        .btn-shop:hover { background: #c07d54; color: white; }
        .order-card { border: none; border-radius: 20px; background: var(--white); box-shadow: 0 4px 16px rgba(74,55,40,0.06); transition: 0.2s; }
        .order-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(74,55,40,0.1); }
        .badge-pending    { background: #f5ede4; color: var(--dust); border-radius: 20px; padding: 5px 14px; font-size: 0.78rem; font-weight: 700; }
        .badge-processing { background: #ede8df; color: var(--espresso); border-radius: 20px; padding: 5px 14px; font-size: 0.78rem; font-weight: 700; }
        .badge-done       { background: #e6f0e4; color: #3a6b35; border-radius: 20px; padding: 5px 14px; font-size: 0.78rem; font-weight: 700; }
        .total-val { color: var(--dust); font-weight: 700; }
        .divider { border-color: #f0ebe2; }
        .empty-icon { font-size: 3rem; color: #ddd3c3; }
    </style>
</head>
<body>
<div class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <a href="index.php" class="btn-back"><i class="bi bi-arrow-left me-1"></i>Back to Store</a>
        <a href="akun.php" class="btn-back"><i class="bi bi-person me-1"></i>My Account</a>
    </div>

    <h2 class="page-title text-center mb-5">Order History</h2>

    <?php if (mysqli_num_rows($query) == 0): ?>
        <div class="text-center py-5">
            <div class="empty-icon"><i class="bi bi-bag"></i></div>
            <p class="mt-3" style="color:#9a8070;">You haven't placed any orders yet.</p>
            <a href="index.php" class="btn-shop mt-2">Start Shopping</a>
        </div>
    <?php else: ?>

        <?php while ($row = mysqli_fetch_assoc($query)):
            $order_id = $row['id'];
            $items = mysqli_query($koneksi, "
                SELECT p.nama, p.gambar, oi.qty
                FROM order_items oi
                JOIN produk p ON oi.produk_id = p.id
                WHERE oi.order_id = '$order_id'
            ");
        ?>
        <div class="card order-card mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <strong>Order #<?= $row['id'] ?></strong>
                    <?php
                    $status = $row['status'];
                    if ($status == 'pending')         echo '<span class="badge-pending"><i class="bi bi-clock me-1"></i>Pending</span>';
                    elseif ($status == 'diproses')    echo '<span class="badge-processing"><i class="bi bi-gear me-1"></i>Processing</span>';
                    else                              echo '<span class="badge-done"><i class="bi bi-check-circle me-1"></i>Completed</span>';
                    ?>
                </div>

                <?php while ($item = mysqli_fetch_assoc($items)): ?>
                <div class="d-flex align-items-center mb-3">
                    <img src="view_image.php?file=<?= htmlspecialchars(basename($item['gambar'])) ?>"
                         style="width:54px;height:54px;object-fit:cover;border-radius:10px;margin-right:14px;"
                         onerror="this.onerror=null;this.src='view_image.php?file=placeholder.jpg';">
                    <div>
                        <div class="fw-semibold"><?= htmlspecialchars($item['nama']) ?></div>
                        <small style="color:#9a8070;">Qty: <?= $item['qty'] ?></small>
                    </div>
                </div>
                <?php endwhile; ?>

                <hr class="divider">
                <div class="d-flex justify-content-between align-items-center">
                    <small style="color:#9a8070;"><i class="bi bi-calendar3 me-1"></i><?= $row['created_at'] ?></small>
                    <span class="total-val">Rp <?= number_format($row['total']) ?></span>
                </div>
            </div>
        </div>
        <?php endwhile; ?>

    <?php endif; ?>
</div>
</body>
</html>
