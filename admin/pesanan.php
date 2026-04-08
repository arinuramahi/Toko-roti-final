<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
$query = mysqli_query($koneksi, "SELECT * FROM orders ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Orders — RoyalBakery Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root { --sand:#c8a882; --dust:#d4956a; --espresso:#4a3728; --linen:#f5f0e8; --white:#fffef9; }
        body { background: var(--linen); font-family: 'Plus Jakarta Sans', sans-serif; }
        .card { border-radius:20px; border: none; box-shadow: 0 4px 16px rgba(61,43,31,0.08); }
        .btn-outline-primary { color: var(--espresso) !important; border-color: var(--sand) !important; }
        .btn-outline-primary:hover { background: var(--sand) !important; color: var(--espresso) !important; }
        .btn-primary { background: var(--espresso) !important; border-color: var(--espresso) !important; color: var(--linen) !important; }
        .btn-primary:hover { background: #6b4f3a !important; }
    </style>
</head>

<body>

<div class="container mt-5">
    <a href="index.php" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
    <h3 class="mb-4 text-center fw-bold" style="font-family:'Playfair Display',serif;color:var(--espresso);">Orders</h3>

    <?php while($row = mysqli_fetch_assoc($query)): ?>

    <?php
    $order_id = $row['id'];

    $items = mysqli_query($koneksi, "
        SELECT p.nama, p.gambar, oi.qty 
        FROM order_items oi
        JOIN produk p ON oi.produk_id = p.id
        WHERE oi.order_id = '$order_id'
    ");
    ?>

   <div class="card mb-4 shadow-sm">
    <div class="card-body">

        <!-- HEADER -->
        <div class="d-flex justify-content-between mb-3">
            <div>
                <strong style="color:var(--espresso);">Order #<?= $row['id']; ?></strong><br>
                <small class="text-muted"><?= $row['created_at']; ?></small>
            </div>

            <form method="POST" action="update_status.php" class="d-flex">
                <input type="hidden" name="order_id" value="<?= $row['id']; ?>">

                <select name="status" class="form-select form-select-sm me-2">
                    <option value="pending" <?= $row['status']=='pending'?'selected':'' ?>>Pending</option>
                    <option value="diproses" <?= $row['status']=='diproses'?'selected':'' ?>>Processing</option>
                    <option value="selesai" <?= $row['status']=='selesai'?'selected':'' ?>>Completed</option>
                </select>

                <button class="btn btn-sm btn-primary">Update</button>
            </form>
        </div>

        <!-- DATA PEMBELI -->
        <div class="mb-3 p-3 rounded" style="background:#f8f9fa;">
            <strong><?= htmlspecialchars($row['nama']); ?></strong><br>
            <small><?= htmlspecialchars($row['email']); ?></small><br>
            <small><?= htmlspecialchars($row['alamat']); ?></small>
        </div>

        <!-- PRODUK -->
        <?php while($item = mysqli_fetch_assoc($items)): ?>
            <div class="d-flex align-items-center mb-2">

                <img src="../view_image.php?file=<?= htmlspecialchars(basename($item['gambar'])) ?>" 
                     style="width:50px;height:50px;border-radius:10px;margin-right:10px;object-fit:cover;">

                <div>
                    <?= htmlspecialchars($item['nama']); ?><br>
                    <small>x<?= $item['qty']; ?></small>
                </div>

            </div>
        <?php endwhile; ?>

        <hr>

        <!-- TOTAL -->
        <div class="d-flex justify-content-between">
            <span style="color:var(--espresso);">Total</span>
            <strong style="color:var(--dust);">Rp <?= number_format($row['total']); ?></strong>
        </div>

        <div class="d-flex justify-content-between">
            <span style="color:var(--espresso);">Shipping</span>
            <span>Rp <?= number_format($row['ongkir']); ?></span>
        </div>

    </div>
</div>

    <?php endwhile; ?>

</div>

</body>
</html>