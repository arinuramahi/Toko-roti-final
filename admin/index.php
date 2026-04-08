<?php
session_start();
if (
    !isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true
) {
    header("Location: login.php");
    exit();
}
require_once "../config/database.php";

// CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION["csrf_token"];

// Pagination
$page = isset($_GET["page"]) ? max(1, intval($_GET["page"])) : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Ambil produk
$stmt_produk = $pdo->query("SELECT * FROM produk ORDER BY id ASC");
$produk_list = $stmt_produk->fetchAll(PDO::FETCH_ASSOC);

// Statistik
$total_produk = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$total_stok = $pdo->query("SELECT SUM(stok) FROM produk")->fetchColumn();

// Kategori
$kategori_stats = [];
$stmt_kat = $pdo->query("SELECT kategori, COUNT(*) as jumlah FROM produk GROUP BY kategori");
foreach ($stmt_kat as $row) {
    $kategori_stats[$row["kategori"]] = $row["jumlah"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root { --sand:#c8a882; --dust:#d4956a; --espresso:#4a3728; --linen:#f5f0e8; --white:#fffef9; }
        body { background: var(--linen); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--espresso); }
        .card { border:none; box-shadow:0 2px 12px rgba(61,43,31,0.08); border-radius: 16px; }
        .table img { width:50px; height:50px; object-fit:cover; border-radius:8px; }
        .btn-primary { background: var(--dust) !important; border-color: var(--dust) !important; color: white !important; }
        .btn-primary:hover { background: #c07d54 !important; border-color: #c07d54 !important; }
        .btn-outline-primary { color: var(--espresso) !important; border-color: var(--sand) !important; }
        .btn-outline-primary:hover { background: var(--sand) !important; color: var(--espresso) !important; }
        .btn-warning { background: var(--sand) !important; border-color: var(--sand) !important; color: var(--espresso) !important; }
        .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.4rem; }
        .stat-card-1 { background: linear-gradient(135deg, #5c4232, #7a5c48); }
        .stat-card-2 { background: linear-gradient(135deg, var(--dust), #e0a882); }
        .stat-card-3 { background: linear-gradient(135deg, var(--sand), #ddc09a); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg" style="background: var(--espresso);">
    <div class="container">
        <a class="navbar-brand" style="color: var(--linen);">🥐 RoyalBakery <span style="color: var(--linen); font-size: 0.75rem; letter-spacing: 2px;">ADMIN</span></a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="pesanan.php" style="color:var(--linen);">
                <i class="bi bi-receipt"></i> Orders
            </a>
            <a class="nav-link" href="../index.php" target="_blank" style="color:var(--linen);">
                <i class="bi bi-eye"></i> View Store
            </a>
            <a class="nav-link" href="logout.php" style="color: var(--linen);">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container my-5">

<div class="container my-5">
        <div class="row">
            <div class="col-12">
                <?php if (isset($_GET["success"])): ?>
                    <div class="alert alert-dismissible" style="background:#fdf6ee;border:1px solid #e8d5b7;color:#7a5c3a; fade show" role="alert">
                        <i class="bi bi-check-circle"></i> Product added successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET["error"])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars(
                            $_GET["error"],
                        ) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

    <!-- DASHBOARD -->
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card stat-card-1 text-white">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6>Total Products</h6>
                        <h3><?= $total_produk ?></h3>
                    </div>
                    <i class="bi bi-box h1"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card stat-card-2 text-white">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6>Total Stock</h6>
                        <h3><?= $total_stok ?></h3>
                    </div>
                    <i class="bi bi-archive h1"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card stat-card-3 text-white">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6>Categories</h6>
                        <h3><?= count($kategori_stats) ?></h3>
                    </div>
                    <i class="bi bi-tags h1"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- HEADER -->
    <div class="d-flex justify-content-between mb-4">
        <h2>Manage Products</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahProdukModal">
            <i class="bi bi-plus-circle"></i> Add Product
        </button>
    </div>

    <!-- TABLE -->
    <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($produk_list as $produk): ?>
                                    <tr>
                                        <td><?= $produk["id"] ?></td>
                                        <td>
                                            <img src="../view_image.php?file=<?= htmlspecialchars(
                                                basename($produk["gambar"]),
                                            ) ?>"
                                                 alt="<?= htmlspecialchars(
                                                     $produk["nama"],
                                                 ) ?>"
                                                 onerror="this.onerror=null;this.src='../view_image.php?file=placeholder.jpg';">
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars(
                                                $produk["nama"],
                                            ) ?></strong>
                                            <br>
                                            <small class="text-muted"><?= htmlspecialchars(
                                                substr(
                                                    $produk["deskripsi"],
                                                    0,
                                                    50,
                                                ),
                                            ) ?>...</small>
                                        </td>
                                        <td>
                                            <span class="badge" style="background:#e8d5b7;color:var(--espresso);"><?= htmlspecialchars(
                                                $produk["kategori"],
                                            ) ?></span>
                                        </td>
                                        <td>
                                            <strong style="color:var(--dust);">Rp <?= number_format(
                                                $produk["harga"],
                                                0,
                                                ",",
                                                ".",
                                            ) ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $produk[
                                                "stok"
                                            ] > 10
                                                ? "success"
                                                : ($produk["stok"] > 0
                                                    ? "warning"
                                                    : "danger") ?>">
                                                <?= $produk["stok"] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" class="btn btn-outline-primary"
                                                        onclick="editProduk(<?= $produk[
                                                            "id"
                                                        ] ?>)">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-danger"
                                                        onclick="hapusProduk(<?= $produk[
                                                            "id"
                                                        ] ?>)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Produk -->
    <div class="modal fade" id="tambahProdukModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTambahProduk" action="proses_produk.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                        $csrf_token,
                    ) ?>">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="nama" name="nama" required>
                                </div>
                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">Description</label>
                                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="harga" class="form-label">Price</label>
                                            <input type="number" class="form-control" id="harga" name="harga" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="stok" class="form-label">Stock</label>
                                            <input type="number" class="form-control" id="stok" name="stok" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="kategori" class="form-label">Category</label>
                                    <select class="form-select" id="kategori" name="kategori" required>
                                        <option value="">Select Category</option>
                                        <option value="Roti">Bread</option>
                                        <option value="Kue">Cake</option>
                                        <option value="Pastry">Pastry</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="gambar" class="form-label">Product Image</label>
                                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required>
                                    <div class="form-text">Format: JPG, PNG, WebP. Maximum 2MB</div>
                                </div>
                                <div id="preview-gambar" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn" style="background:#ede8df;color:var(--espresso);border:none;border-radius:10px;" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Produk -->
    <div class="modal fade" id="editProdukModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEditProduk" action="../api/update_product.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                        $csrf_token,
                    ) ?>">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="edit_nama" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="edit_nama" name="nama" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_deskripsi" class="form-label">Description</label>
                                    <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3" required></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="edit_harga" class="form-label">Price</label>
                                            <input type="number" class="form-control" id="edit_harga" name="harga" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="edit_stok" class="form-label">Stock</label>
                                            <input type="number" class="form-control" id="edit_stok" name="stok" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_kategori" class="form-label">Category</label>
                                    <select class="form-select" id="edit_kategori" name="kategori" required>
                                        <option value="">Select Category</option>
                                        <option value="Roti">Bread</option>
                                        <option value="Kue">Cake</option>
                                        <option value="Pastry">Pastry</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="edit_gambar" class="form-label">Product Image</label>
                                    <input type="file" class="form-control" id="edit_gambar" name="gambar" accept="image/*">
                                    <div class="form-text">Format: JPG, PNG, WebP. Maximum 2MB (Optional for update)</div>
                                </div>
                                <div id="edit_preview-gambar" class="mt-2"></div>
                                <div id="current_image" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn" style="background:#ede8df;color:var(--espresso);border:none;border-radius:10px;" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview gambar untuk form tambah
        document.getElementById('gambar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview-gambar');

            if (file) {
                // Validasi ukuran file (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 2MB.');
                    e.target.value = '';
                    preview.innerHTML = '';
                    return;
                }

                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Tipe file tidak didukung. Gunakan JPG, PNG, atau WebP.');
                    e.target.value = '';
                    preview.innerHTML = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 150px;">`;
                }
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '';
            }
        });

        // Preview gambar untuk form edit
        document.getElementById('edit_gambar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('edit_preview-gambar');

            if (file) {
                // Validasi ukuran file (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 2MB.');
                    e.target.value = '';
                    preview.innerHTML = '';
                    return;
                }

                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Tipe file tidak didukung. Gunakan JPG, PNG, atau WebP.');
                    e.target.value = '';
                    preview.innerHTML = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 150px;">`;
                }
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '';
            }
        });

        // Validasi form tambah sebelum submit
        document.getElementById('formTambahProduk').addEventListener('submit', function(e) {
            const nama = document.getElementById('nama').value.trim();
            const deskripsi = document.getElementById('deskripsi').value.trim();
            const harga = document.getElementById('harga').value;
            const stok = document.getElementById('stok').value;
            const kategori = document.getElementById('kategori').value;
            const gambar = document.getElementById('gambar').files[0];

            if (!nama || !deskripsi || !harga || !stok || !kategori) {
                alert('Semua field harus diisi!');
                e.preventDefault();
                return;
            }

            if (!gambar) {
                alert('Gambar produk wajib diupload!');
                e.preventDefault();
                return;
            }

            // Show loading state
            const submitBtn = e.target.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menyimpan...';
            submitBtn.disabled = true;
        });

        // Validasi form edit sebelum submit
        document.getElementById('formEditProduk').addEventListener('submit', function(e) {
            const nama = document.getElementById('edit_nama').value.trim();
            const deskripsi = document.getElementById('edit_deskripsi').value.trim();
            const harga = document.getElementById('edit_harga').value;
            const stok = document.getElementById('edit_stok').value;
            const kategori = document.getElementById('edit_kategori').value;

            if (!nama || !deskripsi || !harga || !stok || !kategori) {
                alert('Semua field harus diisi!');
                e.preventDefault();
                return;
            }

            // Show loading state
            const submitBtn = e.target.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengupdate...';
            submitBtn.disabled = true;
        });

        // Fungsi edit produk
        async function editProduk(id) {
            try {
                const response = await fetch(`../api/get_product.php?id=${id}`);
                const result = await response.json();
                console.log("Edit Produk API Response:", result); // Debugging log

                if (result.status === 'success') {
                    const produk = result.data;

                    // Isi form edit
                    document.getElementById('edit_id').value = produk.id;
                    document.getElementById('edit_nama').value = produk.nama;
                    document.getElementById('edit_deskripsi').value = produk.deskripsi;
                    document.getElementById('edit_harga').value = produk.harga;
                    document.getElementById('edit_stok').value = produk.stok;
                    document.getElementById('edit_kategori').value = produk.kategori;

                    // Tampilkan gambar saat ini
                    document.getElementById('current_image').innerHTML = `
                        <div class="alert" style="background:#fdf6ee;border:1px solid #e0d0b8;color:#7a5c3a;border-radius:12px;">
                            <strong>Gambar Saat Ini:</strong><br>
                            <img src="../view_image.php?file=${produk.gambar}" class="img-fluid rounded mt-2" style="max-height: 100px;"
                                 onerror="this.onerror=null;this.src='../view_image.php?file=placeholder.jpg';">
                        </div>
                    `;

                    // Reset preview gambar baru
                    document.getElementById('edit_preview-gambar').innerHTML = '';
                    document.getElementById('edit_gambar').value = '';

                    // Tampilkan modal
                    const editModal = new bootstrap.Modal(document.getElementById('editProdukModal'));
                    editModal.show();
                } else {
                    alert('Gagal mengambil data produk: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengambil data produk');
            }
        }

        // Fungsi hapus produk
        async function hapusProduk(id) {
            if (confirm('Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.')) {
                try {
                    const formData = new FormData();
                    formData.append('id', id);
                    formData.append('csrf_token', '<?= $csrf_token ?>');
                    console.log("Hapus Produk ID:", id); // Debugging log

                    const response = await fetch('../api/delete_product.php', {
                        method: 'POST',
                        body: formData
                    });

                    const result = await response.json();

                    if (result.status === 'success') {
                        alert('Product deleted successfully!');
                        location.reload(); // Reload halaman untuk update tabel
                    } else {
                        alert('Gagal menghapus produk: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus produk');
                }
            }
        }

        // Handle form edit submit
        document.getElementById('formEditProduk').addEventListener('submit', async function(e) {
            e.preventDefault();
            console.log("Form Edit Produk Submitted"); // Debugging log

            try {
                const formData = new FormData(this);

                const response = await fetch('../api/update_product.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.status === 'success') {
                    alert('Product updated successfully!');
                    location.reload(); // Reload halaman untuk update tabel
                } else {
                    alert('Gagal mengupdate produk: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengupdate produk');
            }
        });
    </script>

    <?php if ($total_pages > 1): ?>
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-center mt-4">
        <li class="page-item<?= $page <= 1 ? " disabled" : "" ?>">
          <a class="page-link" href="?page=<?= $page -
              1 ?>" tabindex="-1">&laquo; Prev</a>
        </li>
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <li class="page-item<?= $i == $page ? " active" : "" ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item<?= $page >= $total_pages ? " disabled" : "" ?>">
          <a class="page-link" href="?page=<?= $page + 1 ?>">Next &raquo;</a>
        </li>
      </ul>
    </nav>
    <?php endif; ?>

</body>
</html>
