<?php
session_start();
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['qty'];
    }
}
require_once __DIR__ . '/config/database.php';

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$kategori_filter = $_GET['kategori'] ?? 'semua';
$search_filter   = $_GET['search'] ?? '';
$sort_filter     = $_GET['sort'] ?? 'default';

$query_str = "SELECT * FROM produk WHERE 1=1";
$params = [];

if ($kategori_filter !== 'semua') {
    $query_str .= " AND kategori = ?";
    $params[] = $kategori_filter;
}
if (!empty($search_filter)) {
    $query_str .= " AND (nama LIKE ? OR deskripsi LIKE ?)";
    $params[] = "%$search_filter%";
    $params[] = "%$search_filter%";
}
if ($sort_filter === 'rendah-tinggi')       $query_str .= " ORDER BY harga ASC";
elseif ($sort_filter === 'tinggi-rendah')   $query_str .= " ORDER BY harga DESC";
else                                         $query_str .= " ORDER BY id DESC";

$stmt = $pdo->prepare($query_str);
$stmt->execute($params);
$daftar_produk = $stmt->fetchAll();

$kat_stmt = $pdo->query("SELECT DISTINCT kategori FROM produk");
$kategori_list = $kat_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Royal Bakery | Premium Taste</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --sand:   #c8a882;
            --dust:   #d4956a;
            --espresso: #4a3728;
            --linen:  #f5f0e8;
            --white:  #fffef9;
        }
        body { background-color: var(--linen); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--espresso); }
        h1, h2, h3, .navbar-brand { font-family: 'Playfair Display', serif; }

        /* Navbar */
        .navbar { background: var(--white) !important; padding: 18px 0; box-shadow: 0 2px 12px rgba(74,55,40,0.06); }
        .navbar-brand { font-size: 1.8rem; font-weight: 800; color: var(--espresso) !important; }
        .cart-icon { color: var(--espresso); transition: 0.2s; }
        .cart-icon:hover { color: var(--dust); }
        .badge-cart { background: var(--dust); font-size: 0.6rem; }
        .btn-nav-outline { border: 2px solid var(--espresso); color: var(--espresso); border-radius: 30px; padding: 8px 22px; font-weight: 600; text-decoration: none; transition: 0.2s; font-size: 0.9rem; }
        .btn-nav-outline:hover { background: var(--espresso); color: var(--linen); }
        .btn-nav-fill { background: var(--espresso); color: var(--linen); border-radius: 30px; padding: 8px 22px; font-weight: 600; text-decoration: none; transition: 0.2s; font-size: 0.9rem; border: 2px solid var(--espresso); }
        .btn-nav-fill:hover { background: #6b4f3a; border-color: #6b4f3a; color: var(--linen); }

        /* Hero */
        .hero {
            background: linear-gradient(rgba(74,55,40,0.55), rgba(74,55,40,0.55)),
                        url('https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=2072&auto=format&fit=crop');
            background-size: cover; background-position: center; height: 60vh;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            text-align: center; color: var(--linen);
        }
        .hero h1 { font-size: 3.5rem; margin-bottom: 15px; }
        .hero p { color: rgba(245,240,232,0.85); }

        /* Filter Bar */
        .filter-bar {
            background: var(--white); padding: 28px 30px; border-radius: 20px;
            box-shadow: 0 8px 28px rgba(74,55,40,0.07); margin-top: -50px; position: relative;
        }
        .filter-bar .form-label { color: var(--espresso); font-size: 0.78rem; letter-spacing: 0.5px; }
        .form-control, .form-select { border: 1.5px solid #e0d5c5; border-radius: 12px; padding: 10px 14px; color: var(--espresso); background: var(--white); }
        .form-control:focus, .form-select:focus { border-color: var(--sand); box-shadow: 0 0 0 3px rgba(200,168,130,0.18); }
        .btn-filter { background: var(--espresso); color: var(--linen); border: none; border-radius: 12px; padding: 10px; font-weight: 600; width: 100%; transition: 0.2s; }
        .btn-filter:hover { background: #6b4f3a; color: var(--linen); }

        /* Product Card */
        .card-product {
            border: none; border-radius: 20px; overflow: hidden; background: var(--white);
            transition: 0.3s ease; height: 100%; box-shadow: 0 4px 16px rgba(74,55,40,0.06);
        }
        .card-product:hover { transform: translateY(-8px); box-shadow: 0 16px 36px rgba(74,55,40,0.13); }
        .img-container { height: 220px; overflow: hidden; position: relative; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .card-product:hover img { transform: scale(1.08); }
        .badge-cat {
            position: absolute; top: 14px; left: 14px;
            background: rgba(245,240,232,0.92); color: var(--espresso);
            padding: 4px 14px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;
        }
        .product-name { font-weight: 700; font-size: 1rem; color: var(--espresso); margin-bottom: 4px; }
        .product-desc { font-size: 0.83rem; color: #9a8070; margin-bottom: 12px; }
        .product-price { font-weight: 700; font-size: 1.05rem; color: var(--dust); }
        .product-stock { font-size: 0.8rem; color: #b0998a; }

        .btn-view { background: var(--sand); color: white; border-radius: 10px; padding: 9px; font-weight: 600; width: 100%; border: none; transition: 0.2s; font-size: 0.9rem; }
        .btn-view:hover { background: #b8936e; color: white; }
        .btn-add-cart { background: var(--espresso); color: var(--linen); border-radius: 10px; padding: 9px; font-weight: 600; width: 100%; border: none; transition: 0.2s; font-size: 0.9rem; }
        .btn-add-cart:hover { background: #6b4f3a; color: var(--linen); }
        .btn-add-cart:disabled { background: #c8b8a8; color: #f5f0e8; cursor: not-allowed; }

        footer { background: var(--white); border-top: 1px solid #e8dfd0; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">🥐 RoyalBakery</a>
        <div class="d-flex align-items-center gap-3">
            <a href="cart.php" class="cart-icon nav-link position-relative d-none d-md-flex align-items-center">
                <i class="bi bi-bag" style="font-size:1.4rem;"></i>
                <?php if ($cart_count > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill badge-cart" style="font-size:0.6rem;">
                        <?= $cart_count ?>
                    </span>
                <?php endif; ?>
            </a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="akun.php" class="btn-nav-fill"><?= htmlspecialchars($_SESSION['nama']) ?></a>
            <?php else: ?>
                <a href="login.php" class="btn-nav-outline">Login</a>
                <a href="register.php" class="btn-nav-fill">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<header class="hero">
    <h1>Baking Memories Since 1992</h1>
    <p class="lead">Premium Ingredients &bull; Handcrafted with Love &bull; Delivered Fresh</p>
</header>

<main class="container mb-5">
    <div class="filter-bar mb-5">
        <form action="index.php" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">SEARCH</label>
                <input type="text" name="search" class="form-control" placeholder="What are you craving?" value="<?= htmlspecialchars($search_filter) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">CATEGORY</label>
                <select name="kategori" class="form-select">
                    <option value="semua">All Categories</option>
                    <?php foreach ($kategori_list as $kat): ?>
                        <option value="<?= $kat['kategori'] ?>" <?= $kategori_filter == $kat['kategori'] ? 'selected' : '' ?>>
                            <?= ucfirst($kat['kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">SORT BY</label>
                <select name="sort" class="form-select">
                    <option value="default"        <?= $sort_filter == 'default'        ? 'selected' : '' ?>>Newest</option>
                    <option value="rendah-tinggi"   <?= $sort_filter == 'rendah-tinggi'  ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="tinggi-rendah"   <?= $sort_filter == 'tinggi-rendah'  ? 'selected' : '' ?>>Price: High to Low</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn-filter">Filter</button>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <?php if (count($daftar_produk) > 0): ?>
            <?php foreach ($daftar_produk as $produk): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card-product">
                        <div class="img-container">
                            <span class="badge-cat"><?= strtoupper($produk['kategori']) ?></span>
                            <img src="view_image.php?file=<?= htmlspecialchars(basename($produk['gambar'])) ?>"
                                 alt="<?= htmlspecialchars($produk['nama']) ?>"
                                 onerror="this.onerror=null;this.src='view_image.php?file=placeholder.jpg';">
                        </div>
                        <div class="p-4">
                            <p class="product-name"><?= htmlspecialchars($produk['nama']) ?></p>
                            <p class="product-desc text-truncate"><?= htmlspecialchars($produk['deskripsi']) ?></p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="product-price">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></span>
                                <span class="product-stock">Stock: <?= $produk['stok'] ?></span>
                            </div>
                            <a href="detail_produk.php?id=<?= $produk['id'] ?>" class="btn-view mb-2 d-block text-center text-decoration-none">
                                View Details
                            </a>
                            <form method="POST" action="detail_produk.php?id=<?= $produk['id'] ?>">
                                <input type="hidden" name="add_to_cart" value="1">
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="btn-add-cart" <?= $produk['stok'] < 1 ? 'disabled' : '' ?>>
                                    <i class="bi bi-cart-plus me-1"></i>
                                    <?= $produk['stok'] < 1 ? 'Out of Stock' : 'Add to Cart' ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-search" style="font-size:3rem;color:#c8b8a8;"></i>
                <p class="mt-3" style="color:#9a8070;">No products found. Try a different keyword!</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer class="py-5 text-center">
    <div class="container">
        <h2 class="navbar-brand" style="color:var(--espresso);">RoyalBakery.</h2>
        <p style="color:#9a8070;">Baking the world a better place, one cake at a time.</p>
        <div class="mb-4" style="font-size:1.4rem;color:var(--sand);">
            <i class="bi bi-instagram mx-2"></i>
            <i class="bi bi-facebook mx-2"></i>
            <i class="bi bi-whatsapp mx-2"></i>
        </div>
        <p class="small" style="color:#b0998a;">&copy; 2026 Royal Bakery Premium. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
