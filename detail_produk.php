<?php
require_once "config/database.php";

// Ambil ID produk dari parameter URL
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// Ambil data produk
try {
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
    $stmt->execute([$id]);
    $produk = $stmt->fetch();

    if (!$produk) {
        header("Location: index.php");
        exit();
    }
} catch (PDOException $e) {
    header("Location: index.php");
    exit();
}

session_start();
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$add_success = false;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {
    $cart = &$_SESSION["cart"];
    $pid = $produk["id"];
    $qty = max(1, intval($_POST["qty"] ?? 1));
    if ($produk["stok"] >= $qty) {
        if (isset($cart[$pid])) {
            $cart[$pid]["qty"] += $qty;
        } else {
            $cart[$pid] = [
                "id" => $produk["id"],
                "nama" => $produk["nama"],
                "harga" => $produk["harga"],
                "gambar" => $produk["gambar"],
                "qty" => $qty,
            ];
        }
        $add_success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produk["nama"]) ?> - Royal Bakery</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root { --sand:#c8a882; --dust:#d4956a; --espresso:#4a3728; --linen:#f5f0e8; --white:#fffef9; }
        body { background-color: var(--linen); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--espresso); }
        h1, h2, h3, .navbar-brand { font-family: 'Playfair Display', serif; }

        .navbar { background: white !important; padding: 15px 0; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .navbar-brand { font-size: 1.5rem; font-weight: 800; color: var(--espresso); }

        /* Tombol Back Custom */
        .btn-back { 
            display: inline-flex; align-items: center; color: var(--espresso); 
            text-decoration: none; font-weight: 600; font-size: 0.9rem;
            transition: 0.3s; margin-bottom: 25px;
        }
        .btn-back i { margin-right: 8px; transition: 0.3s; }
        .btn-back:hover { color: var(--dust); }
        .btn-back:hover i { transform: translateX(-5px); }

        /* Frame Gambar Utama */
        .product-container { background: white; border-radius: 30px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.03); padding: 40px; }
        .img-frame { 
            width: 100%; height: 450px; border-radius: 20px; 
            overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.08); 
        }
        .img-frame img { width: 100%; height: 100%; object-fit: cover; }
        
        .price-tag { font-size: 2.5rem; color: var(--dust); font-weight: 700; font-family: 'Playfair Display', serif; }
        .category-badge { background: var(--dust); color: white; padding: 5px 20px; border-radius: 30px; font-size: 0.8rem; letter-spacing: 1px; }
        
        .btn-gold { background: var(--dust); color: white; border-radius: 12px; padding: 15px 30px; font-weight: 600; border: none; transition: 0.3s; }
        .btn-gold:hover { background: #c07d54; color: white; transform: translateY(-3px); }

        .qty-input { border-radius: 12px; border: 2px solid #eee; padding: 10px; width: 80px; text-align: center; font-weight: 600; }
        
        /* Card Rekomendasi */
        .card-related { border: none; border-radius: 20px; transition: 0.3s; background: white; height: 100%; overflow: hidden; }
        .card-related:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        .related-img-container { height: 200px; width: 100%; overflow: hidden; }
        .related-img-container img { width: 100%; height: 100%; object-fit: cover; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">RoyalBakery.</a>
            <div class="ms-auto">
                <a href="cart.php" style="border:2px solid var(--espresso);color:var(--espresso);border-radius:30px;padding:8px 22px;font-weight:600;text-decoration:none;font-size:0.9rem;transition:0.2s;" class="">
                    <i class="bi bi-bag"></i> Cart (<?= count($_SESSION['cart']) ?>)
                </a>
            </div>
        </div>
    </nav>

<main class="container my-5">
    <a href="index.php" class="btn-back mb-4">
        <i class="bi bi-arrow-left"></i> Back to Collection
    </a>

    <div class="product-container shadow-lg border-0">
       <div class="row g-0 align-items-stretch"> <div class="col-lg-4 col-md-5"> <div class="img-frame h-100" style="border-radius: 20px 0 0 20px; max-height: 500px; overflow: hidden; background: #f8f9fa;">
            <?php 
                $file_utama = basename($produk["gambar"]);
            ?>
            <img src="view_image.php?file=<?= htmlspecialchars($file_utama) ?>"
                 alt="<?= htmlspecialchars($produk["nama"]) ?>"
                 class="img-fluid w-100 h-100"
                 style="object-fit: cover; transition: 0.5s;"
                 onmouseover="this.style.transform='scale(1.05)'"
                 onmouseout="this.style.transform='scale(1)'"
                 onerror="this.onerror=null;this.src='view_image.php?file=placeholder.jpg';">
        </div>
    </div>

    <div class="col-lg-8 col-md-7 p-md-5 p-4 d-flex flex-column justify-content-center">
        <div class="mb-auto">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="category-badge"><?= strtoupper($produk["kategori"]) ?></span>
            </div>
            
            <h1 class="fw-bold mb-3" style="font-size: 2.5rem; color: var(--espresso);"><?= htmlspecialchars($produk["nama"]) ?></h1>
            
            <div class="row mb-4">
                <div class="col-auto me-4">
                    <small class="text-muted d-block mb-1">Premium Price</small>
                    <span class="price-tag" style="font-size: 2rem;">Rp <?= number_format($produk["harga"], 0, ",", ".") ?></span>
                </div>
                <div class="col-auto ps-4 border-start">
                    <small class="text-muted d-block mb-1">Availability</small>
                    <span class="fw-bold" style="color: <?= $produk['stok'] > 0 ? '#6a8a60' : 'var(--dust)' ?>;">
    <i class="bi bi-box-seam me-1"></i> <?= $produk["stok"] > 0 ? $produk["stok"] . ' units ready' : 'Sold Out' ?>
</span>
                </div>
            </div>

            <div class="description-box mb-4 py-3 border-top">
                <h6 class="fw-bold text-uppercase small text-gold mb-2" style="letter-spacing: 2px; color: var(--dust);">Product Story</h6>
                <p class="text-muted" style="line-height: 1.6; font-size: 1rem; max-width: 90%;">
                    <?= nl2br(htmlspecialchars($produk["deskripsi"])) ?>
                </p>
            </div>
        </div>

        <div class="cart-section pt-4 border-top">
            <?php if ($add_success): ?>
                <div class="alert border-0" style="background:#fdf6ee;border:1px solid #e8d5b7 !important;color:#7a5c3a; rounded-4 mb-4 shadow-sm animate__animated animate__fadeInUp">
                    <i class="bi bi-check-all me-2"></i> 
                    Success! Item added. <a href="cart.php" class="alert-link fw-bold">Open Cart &rarr;</a>
                </div>
            <?php endif; ?>

            <form method="POST" class="row g-3">
                <input type="hidden" name="add_to_cart" value="1">
                <div class="col-md-2 col-4">
                    <label class="small text-muted mb-1 fw-bold">Qty</label>
                    <input type="number" name="qty" value="1" min="1" max="<?= $produk["stok"] ?>" 
                           class="qty-input w-100 shadow-sm" style="border-color: #ddd;" <?= $produk["stok"] < 1 ? "disabled" : "" ?>>
                </div>
                <div class="col-md-7 col-8 d-flex align-items-end">
                    <button type="submit" class="btn btn-gold w-100 py-3 shadow-sm fw-bold" <?= $produk["stok"] < 1 ? "disabled" : "" ?>>
                        <i class="bi bi-cart-plus-fill me-2"></i> 
                        <?= $produk["stok"] < 1 ? "RESTOCKING SOON" : "ADD TO CART" ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
    </div>

    <div class="mt-5 pt-5">
        <div class="d-flex align-items-center justify-content-between mb-5">
            <hr class="flex-grow-1">
            <h3 class="mx-4 fw-bold">Our Other Masterpieces</h3>
            <hr class="flex-grow-1">
        </div>
        <div class="row g-4 justify-content-center" id="related-products">
            <div class="col-12 text-center py-5">
                <div class="spinner-border" style="color:var(--sand);" role="status"></div>
            </div>
        </div>
    </div>
</main>

    <footer class="bg-white border-top py-5 text-center mt-5">
        <p class="text-muted small">&copy; 2026 Royal Bakery Premium. All Rights Reserved.</p>
    </footer>

<script>
    async function loadRelatedProducts() {
        try {
            const response = await fetch(`api/get_products.php?kategori=${encodeURIComponent('<?= $produk["kategori"] ?>')}`);
            const result = await response.json();

            if (result.status === 'success') {
                const related = result.data.filter(p => p.id != <?= $produk["id"] ?>).slice(0, 8); 
                const container = document.getElementById('related-products');
                container.innerHTML = '';

                if (related.length === 0) {
                    container.innerHTML = '<div class="col-12 text-center text-muted">No other masterpieces found.</div>';
                    return;
                }

                related.forEach(p => {
    // 1. AMBIL NAMA FILENYA SAJA (Menghapus folder seperti 'assets/' jika ada di DB)
    // Contoh: 'assets/produk/roti.jpg' menjadi 'roti.jpg'
    const fullPath = p.gambar;
    const fileNameOnly = fullPath.split('/').pop(); 
    
    // 2. Masukkan ke view_image.php
    const finalImg = `view_image.php?file=${encodeURIComponent(fileNameOnly)}`;
    const detailLink = `detail_produk.php?id=${p.id}`;
    
    container.innerHTML += `
        <div class="col-lg-3 col-md-6 mb-4"> 
            <div class="card-related shadow-sm" style="background: white; border-radius: 20px; overflow: hidden; height: 100%; display: flex; flex-direction: column;">
                <div class="related-img-container" style="height: 200px; width: 100%; overflow: hidden; background: #eee;">
                    <img src="${finalImg}" 
                         alt="${p.nama}" 
                         class="img-fluid product-image w-100"
                         style="height: 100%; object-fit: cover;"
                         onerror="this.onerror=null; this.src='https://via.placeholder.com/400x300?text=Check+Assets+Folder';">
                </div>
                <div class="p-4 text-center d-flex flex-column flex-grow-1">
                    <h6 class="fw-bold mb-2" style="font-family: 'Playfair Display', serif;">${p.nama}</h6>
                    <p class="text-gold fw-bold mb-3" style="color: #c5a059;">${p.harga_formatted}</p>
                    <div class="mt-auto">
                        <a href="${detailLink}" style="border:1.5px solid var(--espresso);color:var(--espresso);border-radius:20px;padding:6px;font-weight:600;font-size:0.8rem;text-decoration:none;display:block;text-align:center;background:transparent;" class="" style="font-size: 0.8rem; font-weight: 600;">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    `;
});
            }
        } catch (e) { 
            console.error('Error:', e);
        }
    }
    document.addEventListener('DOMContentLoaded', loadRelatedProducts);
</script>
</body>
</html>