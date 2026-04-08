<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . '/config/database.php';

// 1. KONEKSI DATABASE
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", 
        DB_USER, 
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['harga'] * $item['qty'];
}

$ongkir = 10000;
$grand_total = $total + $ongkir;

$success = false;
$error = "";
$ordered_items = [];
$final_total = 0;

// 2. PROSES FORM CHECKOUT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart)) {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $metode = $_POST['metode_pembayaran'] ?? '';
    
    // VALIDASI INPUT
    if (!$nama || !$email || !$alamat) {
        $error = 'Please fill in all delivery details.';
    } elseif (!$metode) {
        $error = 'Please select a payment method.';
    } else {
        try {
            $pdo->beginTransaction();

            foreach ($cart as $id_produk => $item) {
                // Update stock
                $stmt = $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE id = ? AND stok >= ?");
                $stmt->execute([$item['qty'], $id_produk, $item['qty']]);
                
                // rowCount 0 = not enough stock
                if ($stmt->rowCount() == 0) {
                    throw new Exception("Sorry, stock for " . htmlspecialchars($item['nama']) . " is insufficient.");
                }
            }

            // Save to orders
$stmt = $pdo->prepare("
    INSERT INTO orders (user_id, nama, email, alamat, total, ongkir, status) 
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([
    $_SESSION['user_id'],
    $nama,
    $email,
    $alamat,
    $grand_total,
    $ongkir,
    'pending'
]);

$order_id = $pdo->lastInsertId();

// Save order items
foreach ($cart as $id_produk => $item) {
    $stmt = $pdo->prepare("
        INSERT INTO order_items (order_id, produk_id, qty, harga) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        $order_id,
        $id_produk,
        $item['qty'],
        $item['harga']
    ]);
}

$pdo->commit();

            // Simpan data untuk halaman sukses
            $success = true;
            $selected_method = $metode;
            $ordered_items = $cart; 
            $final_total = $grand_total;
            
            // Clear cart
            $_SESSION['cart'] = []; 
            $cart = [];

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}

function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — RoyalBakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root { --gold: #c5a059; --dark: #3d2b1f; --cream: #fdfaf6; }
        body { background-color: var(--linen); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--espresso); }
        h1, h2, h3, .navbar-brand { font-family: 'Playfair Display', serif; }

        .navbar { background: white !important; padding: 15px 0; border-bottom: 1px solid #eee; }
        .checkout-card { background: white; border-radius: 25px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.03); }
        
        /* Payment Method Custom Styling */
        .btn-check { display: none; }
        .payment-option {
            border: 2px solid #eee;
            border-radius: 15px;
            padding: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            position: relative;
        }
        .payment-option:hover { border-color: var(--dust); background: #fffcf7; }
        .payment-option i { font-size: 1.6rem; margin-right: 15px; color: #aaa; transition: 0.3s; }

        /* Style saat Radio Terpilih */
        .btn-check:checked + .payment-option {
            border-color: var(--dust);
            background: #fffcf7;
            box-shadow: 0 5px 15px rgba(197, 160, 89, 0.15);
            transform: translateY(-2px);
        }
        .btn-check:checked + .payment-option i { color: var(--dust); }
        .btn-check:checked + .payment-option::after {
            content: "\F26E";
            font-family: "bootstrap-icons";
            position: absolute;
            right: 20px;
            color: var(--dust);
            font-size: 1.3rem;
        }

        /* Error Shaking Animation */
        .is-invalid-payment { border-color: #dc3545 !important; animation: shake 0.4s; }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .product-img { width: 55px; height: 55px; object-fit: cover; border-radius: 12px; }
        .form-control { border-radius: 12px; padding: 12px; border: 1.5px solid #ddd3c3; background:var(--linen); color:var(--espresso); }
        .form-control:focus { border-color: var(--dust); box-shadow: none; }
        .btn-gold { background: var(--dust); color: white; border-radius: 12px; padding: 15px; font-weight: 700; border: none; width: 100%; transition: 0.3s; }
        .btn-gold:hover { background: #c07d54; transform: translateY(-2px); }
    </style>
</head>
<body>

    <nav class="navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php" style="font-family:'Playfair Display',serif;font-weight:800;color:var(--espresso);">RoyalBakery.</a>
        </div>
    </nav>

    <div class="container my-5">
        <?php if ($success): ?>
            <div class="row justify-content-center py-5">
                <div class="col-md-8">
                    <div class="checkout-card p-5 text-center shadow-lg">
                        <i class="bi bi-shield-check display-1" style="color:var(--terra) mb-4"></i>
                        <h2 class="fw-bold">Payment Confirmed!</h2>
                        <p class="text-muted">Order processed via <b><?= strtoupper($selected_method) ?></b>.</p>
                        
                        <div class="text-start mx-auto mt-4 p-4 rounded-4" style="max-width: 500px; background: var(--linen);">
                            <h6 class="fw-bold mb-3">Order Summary:</h6>
                            <?php foreach ($ordered_items as $item): ?>
    <div class="d-flex justify-content-between small mb-2">
        <span><?= htmlspecialchars($item['nama']) ?> (x<?= $item['qty'] ?>)</span>
        <span><?= rupiah($item['harga'] * $item['qty']) ?></span>
    </div>
<?php endforeach; ?>

<div class="d-flex justify-content-between small mt-2">
    <span>Shipping</span>
    <span><?= rupiah($ongkir) ?></span>
</div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total Amount</span>
                                <span style="color:var(--terra)"><?= rupiah($final_total) ?></span>
                            </div>
                        </div>

                        <a href="index.php" class="btn rounded-pill" style="background:var(--espresso);color:#f5e6d3; px-5 mt-5 shadow">Return to Shop</a>
                    </div>
                </div>
            </div>

        <?php elseif (empty($cart)): ?>
            <div class="text-center py-5">
                <h2 class="fw-bold">Your Basket is Empty</h2>
                <p class="text-muted">Looks like you haven't added any pastries yet.</p>
                <a href="index.php" class="btn btn-gold w-auto px-5 mt-3">Start Shopping</a>
            </div>

        <?php else: ?>
            <h2 class="fw-bold mb-5 text-center">Checkout Details</h2>

            <div class="row g-4">
                <div class="col-lg-7">
                    <form method="POST" id="checkoutForm">
                        <div class="checkout-card p-4 p-md-5 mb-4">
                            <h5 class="fw-bold mb-4 border-bottom pb-2">1. Delivery Information</h5>
                            
                            <?php if ($error): ?>
                                <div class="alert alert-danger py-2 small border-0 shadow-sm mb-4">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="small fw-bold text-muted mb-1">Full Name</label>
                                    <input type="text" class="form-control" name="nama" placeholder="Enter your name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold text-muted mb-1">Email Address</label>
                                    <input type="email" class="form-control" name="email" placeholder="example@mail.com" required>
                                </div>
                                <div class="col-12">
                                    <label class="small fw-bold text-muted mb-1">Shipping Address</label>
                                    <textarea class="form-control" name="alamat" rows="3" placeholder="Street name, building, apartment..." required></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="checkout-card p-4 p-md-5">
                            <h5 class="fw-bold mb-4 border-bottom pb-2">2. Payment Method</h5>
                            
                            <div id="paymentGroup">
                                <input type="radio" class="btn-check" name="metode_pembayaran" id="qris" value="qris">
                                <label class="payment-option w-100" for="qris">
                                    <i class="bi bi-qr-code-scan"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">QRIS / Digital Wallet</h6>
                                        <small class="text-muted">Gopay, OVO, ShopeePay</small>
                                    </div>
                                </label>

                                <input type="radio" class="btn-check" name="metode_pembayaran" id="va" value="bank_transfer">
                                <label class="payment-option w-100" for="va">
                                    <i class="bi bi-bank"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Bank Transfer</h6>
                                        <small class="text-muted">BCA, Mandiri, BNI (Manual Check)</small>
                                    </div>
                                </label>

                                <input type="radio" class="btn-check" name="metode_pembayaran" id="cc" value="credit_card">
                                <label class="payment-option w-100" for="cc">
                                    <i class="bi bi-credit-card-2-front"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Credit Card</h6>
                                        <small class="text-muted">Visa / Mastercard / JCB</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-lg-5">
                    <div class="checkout-card p-4 sticky-top" style="top: 100px;">
                        <h5 class="fw-bold mb-4">Summary</h5>
                        <div class="mb-4">
                            <?php foreach ($cart as $item): ?>
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                                <div class="d-flex align-items-center">
                                    <img src="view_image.php?file=<?= htmlspecialchars(basename($item['gambar'])) ?>" class="product-img me-3">
                                    <div>
                                        <h6 class="mb-0 small fw-bold"><?= htmlspecialchars($item['nama']) ?></h6>
                                        <small class="text-muted">Qty: <?= $item['qty'] ?></small>
                                    </div>
                                </div>
                                <span class="small fw-bold"><?= rupiah($item['harga'] * $item['qty']) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="d-flex justify-content-between">
    <span>Subtotal</span>
    <span><?= rupiah($total) ?></span>
</div>

<div class="d-flex justify-content-between">
    <span>Shipping</span>
    <span><?= rupiah($ongkir) ?></span>
</div>

<div class="d-flex justify-content-between mb-4">
    <span class="h5 fw-bold">Grand Total</span>
    <span class="h5 fw-bold text-gold" style="color:var(--dust)"><?= rupiah($grand_total) ?></span>
</div>

                        <button type="submit" form="checkoutForm" class="btn btn-gold py-3 shadow-lg">
                            COMPLETE PURCHASE <i class="bi bi-lock-fill ms-2"></i>
                        </button>
                        <p class="text-center text-muted small mt-3"><i class="bi bi-shield-lock me-1"></i> SSL Encrypted & Secure Payment</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer class="bg-white border-top py-5 text-center mt-5">
        <p class="text-muted small">&copy; 2026 Royal Bakery Premium. All Rights Reserved.</p>
    </footer>

<script>
document.getElementById('checkoutForm').onsubmit = function(e) {
    const methods = document.getElementsByName('metode_pembayaran');
    const paymentOptions = document.querySelectorAll('.payment-option');
    let selected = false;
    
    for (const method of methods) {
        if (method.checked) {
            selected = true;
            break;
        }
    }
    
    if (!selected) {
        e.preventDefault(); // Mencegah submit form
        
        // Add shake animation
        paymentOptions.forEach(opt => {
            opt.classList.add('is-invalid-payment');
        });

        // Tampilkan peringatan
        alert('Please select a payment method first.');

        // Remove animation class
        setTimeout(() => {
            paymentOptions.forEach(opt => opt.classList.remove('is-invalid-payment'));
        }, 1000);

        // Scroll to payment section
        document.getElementById('paymentGroup').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
};
</script>

</body>
</html>