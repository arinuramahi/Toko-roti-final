<?php
require_once '../config/database.php';

session_start();

// 1. Pastikan koneksi database tersedia (PDO)
if (!isset($pdo)) {
    die('Koneksi database tidak tersedia. Pastikan konfigurasi di config/database.php sudah benar dan menggunakan variabel $pdo.');
}

// 2. Validasi CSRF Token
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? null)) {
    header('Location: index.php?error=' . urlencode('CSRF token tidak valid'));
    exit;
}

// 3. Proses hanya jika metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validasi input dasar
        $nama = trim($_POST['nama'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $harga = floatval($_POST['harga'] ?? 0);
        $stok = intval($_POST['stok'] ?? 0);
        $kategori = trim($_POST['kategori'] ?? '');

        if (empty($nama) || empty($deskripsi) || $harga <= 0 || $stok < 0 || empty($kategori)) {
            throw new Exception('Semua field harus diisi dengan benar.');
        }

        // Proses upload gambar
        $gambar_path = '';
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['gambar'];
            
            // Validasi tipe file
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!in_array($file['type'], $allowed_types)) {
                throw new Exception('Tipe file tidak didukung (Gunakan JPG, PNG, atau WebP).');
            }

            // Validasi ukuran (Maks 2MB)
            if ($file['size'] > 2 * 1024 * 1024) {
                throw new Exception('Ukuran file terlalu besar (Maksimal 2MB).');
            }

            // Buat folder assets jika belum ada
            if (!is_dir('../assets/')) {
                mkdir('../assets/', 0755, true);
            }

            // Generate nama file unik agar tidak bentrok
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'produk_' . time() . '_' . uniqid() . '.' . $extension;
            $upload_path = '../assets/' . $filename;

            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                $gambar_path = 'assets/' . $filename;
            } else {
                throw new Exception('Gagal mengupload gambar ke server.');
            }
        } else {
            throw new Exception('Gambar produk wajib diupload.');
        }

        // Insert ke Database menggunakan PDO
        $sql = "INSERT INTO produk (nama, deskripsi, harga, gambar, kategori, stok) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$nama, $deskripsi, $harga, $gambar_path, $kategori, $stok]);

        if ($result) {
            header('Location: index.php?success=' . urlencode('Product added successfully!'));
            exit;
        } else {
            throw new Exception('Gagal menyimpan data ke database.');
        }

    } catch (Exception $e) {
        // Jika error, hapus gambar yang sudah terlanjur terupload (jika ada)
        if (!empty($upload_path) && file_exists($upload_path)) {
            unlink($upload_path);
        }
        header('Location: index.php?error=' . urlencode($e->getMessage()));
        exit;
    }
} else {
    // Jika diakses langsung tanpa POST (langsung tembak URL)
    header('Location: index.php');
    exit;
}