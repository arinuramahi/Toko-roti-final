<?php
session_start();
$cart = $_SESSION['cart'] ?? [];

// Remove invalid cart items
foreach ($cart as $id => $item) {
    if (!isset($item['harga']) || !isset($item['nama']) || !isset($item['qty']) || !isset($item['id'])) {
        unset($cart[$id]);
    }
}
$_SESSION['cart'] = $cart;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_qty'])) {
        foreach ($_POST['qty'] as $id => $qty) {
            $qty = max(1, intval($qty));
            if (isset($cart[$id])) $cart[$id]['qty'] = $qty;
        }
        $_SESSION['cart'] = $cart;
        header('Location: cart.php'); exit;
    } elseif (isset($_POST['remove_item'])) {
        $id = $_POST['remove_item'];
        unset($cart[$id]);
        $_SESSION['cart'] = $cart;
        header('Location: cart.php'); exit;
    }
}

function rupiah($angka) { return 'Rp ' . number_format($angka, 0, ',', '.'); }
$total = 0;
foreach ($cart as $item) $total += ($item['harga'] ?? 0) * ($item['qty'] ?? 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart — RoyalBakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --sand:#c8a882; --dust:#d4956a; --espresso:#4a3728; --linen:#f5f0e8; --white:#fffef9; }
        body { background: var(--linen); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--espresso); }
        .navbar { background: var(--white) !important; border-bottom: 1px solid #e8dfd0; padding: 16px 0; }
        .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--espresso) !important; font-weight: 800; }
        .btn-back { border: 1.5px solid #ddd3c3; color: var(--espresso); border-radius: 10px; padding: 8px 18px; font-weight: 600; font-size: 0.88rem; text-decoration: none; transition: 0.2s; display: inline-block; }
        .btn-back:hover { background: var(--espresso); color: var(--linen); border-color: var(--espresso); }
        .page-title { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--espresso); }
        .cart-box { background: var(--white); border-radius: 20px; overflow: hidden; box-shadow: 0 4px 20px rgba(74,55,40,0.07); }
        .cart-box thead { background: #ede8df; }
        .cart-box thead th { color: var(--espresso); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; border: none; padding: 14px 20px; }
        .cart-box tbody td { border-color: #f0ebe2; padding: 16px 20px; vertical-align: middle; }
        .form-control { border-radius: 10px; border: 1.5px solid #ddd3c3; background: var(--linen); color: var(--espresso); }
        .form-control:focus { border-color: var(--sand); box-shadow: 0 0 0 3px rgba(200,168,130,0.18); }
        .btn-remove { background: #f5ede4; border: none; color: var(--dust); border-radius: 8px; padding: 8px 12px; transition: 0.2s; }
        .btn-remove:hover { background: var(--dust); color: white; }
        .btn-update { background: #ede8df; border: none; color: var(--espresso); border-radius: 10px; padding: 10px 22px; font-weight: 600; transition: 0.2s; font-size: 0.9rem; }
        .btn-update:hover { background: var(--espresso); color: var(--linen); }
        .btn-checkout { background: var(--dust); border: none; color: white; border-radius: 10px; padding: 10px 26px; font-weight: 700; transition: 0.2s; text-decoration: none; display: inline-block; font-size: 0.95rem; }
        .btn-checkout:hover { background: #c07d54; color: white; transform: translateY(-2px); }
        .total-label { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--espresso); }
        .total-val { color: var(--dust); font-weight: 700; }
        .empty-box { background: var(--white); border: 1px solid #e8dfd0; border-radius: 16px; padding: 24px 28px; color: #9a8070; }
        .empty-box a { color: var(--dust); font-weight: 700; text-decoration: none; }
        footer { background: var(--white); border-top: 1px solid #e8dfd0; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="index.php">🥐 RoyalBakery</a>
            <a href="index.php" class="btn-back"><i class="bi bi-arrow-left me-1"></i>Back to Store</a>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="page-title mb-4">Shopping Cart</h2>

        <?php if (empty($cart)): ?>
            <div class="empty-box">
                <i class="bi bi-bag me-2"></i> Your cart is empty.
                <a href="index.php">Shop now &rarr;</a>
            </div>
        <?php else: ?>
        <form method="POST">
            <div class="cart-box mb-4">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="view_image.php?file=<?= htmlspecialchars(basename($item['gambar'] ?? '')) ?>"
                                         style="width:58px;height:58px;object-fit:cover;border-radius:10px;"
                                         onerror="this.onerror=null;this.src='view_image.php?file=placeholder.jpg';">
                                    <span class="ms-3 fw-bold"><?= htmlspecialchars($item['nama'] ?? '-') ?></span>
                                </div>
                            </td>
                            <td><?= rupiah($item['harga'] ?? 0) ?></td>
                            <td style="max-width:100px;">
                                <input type="number" name="qty[<?= $item['id'] ?? 0 ?>]" value="<?= $item['qty'] ?? 1 ?>" min="1" class="form-control">
                            </td>
                            <td class="fw-bold"><?= rupiah(($item['harga'] ?? 0) * ($item['qty'] ?? 1)) ?></td>
                            <td>
                                <button type="submit" name="remove_item" value="<?= $item['id'] ?? 0 ?>" class="btn-remove">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <a href="index.php" class="btn-back"><i class="bi bi-arrow-left me-1"></i>Continue Shopping</a>
                <div class="text-end">
                    <p class="total-label mb-2">Total: <span class="total-val"><?= rupiah($total) ?></span></p>
                    <button type="submit" name="update_qty" class="btn-update me-2">
                        <i class="bi bi-arrow-repeat me-1"></i>Update
                    </button>
                    <a href="checkout.php" class="btn-checkout">
                        Checkout <i class="bi bi-credit-card ms-1"></i>
                    </a>
                </div>
            </div>
        </form>
        <?php endif; ?>
    </div>

    <footer class="text-center py-4 mt-5">
        <p class="mb-0 small" style="color:#9a8070;">&copy; 2026 Royal Bakery Premium. All Rights Reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
