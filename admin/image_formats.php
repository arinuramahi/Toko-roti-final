<?php
// File untuk menampilkan informasi format gambar yang didukung
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Formats — RoyalBakery Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --sand:#c8a882; --dust:#d4956a; --espresso:#4a3728; --linen:#f5f0e8; --white:#fffef9; }
        body { background: var(--linen); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--espresso); }
        .card { border: none; border-radius: 20px; box-shadow: 0 4px 16px rgba(61,43,31,0.08); }
        .card-header-custom { background: var(--espresso); color: var(--linen); border-radius: 20px 20px 0 0; padding: 20px 24px; }
        .card-header-custom h4 { font-family: 'Playfair Display', serif; margin: 0; }
        .format-card { border: 2px solid #e8ddd5; border-radius: 14px; padding: 20px; text-align: center; transition: 0.2s; }
        .format-card:hover { border-color: var(--dust); background: #fdf6ee; }
        .format-icon { font-size: 2.5rem; margin-bottom: 8px; }
        .icon-jpg { color: var(--dust); }
        .icon-png { color: var(--dust); }
        .icon-webp { color: var(--espresso); }
        .spec-list { list-style: none; padding: 0; }
        .spec-list li { padding: 12px 0; border-bottom: 1px solid #f0e8df; display: flex; align-items: center; gap: 10px; }
        .spec-list li:last-child { border-bottom: none; }
        .spec-list li i { color: var(--dust); }
        .info-box { background: #fdf6ee; border: 1px solid #e8d5b7; border-radius: 14px; padding: 18px 20px; color: #7a5c3a; }
        .btn-back-admin { background: var(--espresso); color: var(--linen); border: none; border-radius: 12px; padding: 10px 24px; font-weight: 600; text-decoration: none; transition: 0.2s; display: inline-block; }
        .btn-back-admin:hover { background: #5c3d2e; color: white; }
        .btn-debug { background: transparent; border: 2px solid #d4c4b5; color: var(--espresso); border-radius: 12px; padding: 10px 24px; font-weight: 600; text-decoration: none; transition: 0.2s; display: inline-block; }
        .btn-debug:hover { border-color: var(--espresso); color: var(--espresso); }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header-custom">
                        <h4><i class="bi bi-image me-2"></i> Supported Image Formats</h4>
                    </div>
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">📸 Supported Formats</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="format-card">
                                    <div class="format-icon icon-jpg"><i class="bi bi-file-earmark-image"></i></div>
                                    <h6 class="fw-bold">JPEG / JPG</h6>
                                    <p class="small text-muted mb-0">Kompatibilitas tinggi, ukuran kecil, didukung semua browser</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="format-card">
                                    <div class="format-icon icon-png"><i class="bi bi-file-earmark-image"></i></div>
                                    <h6 class="fw-bold">PNG</h6>
                                    <p class="small text-muted mb-0">Kualitas lossless, mendukung transparansi, bagus untuk grafik</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="format-card">
                                    <div class="format-icon icon-webp"><i class="bi bi-file-earmark-image"></i></div>
                                    <h6 class="fw-bold">WebP</h6>
                                    <p class="small text-muted mb-0">Ukuran sangat kecil, kualitas tinggi, format modern</p>
                                </div>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3">📋 Upload Specifications</h5>
                        <ul class="spec-list mb-4">
                            <li><i class="bi bi-check-circle-fill"></i> <span><strong>Max File Size:</strong> 2MB per file</span></li>
                            <li><i class="bi bi-check-circle-fill"></i> <span><strong>Accepted Formats:</strong> JPG, JPEG, PNG, WebP</span></li>
                            <li><i class="bi bi-check-circle-fill"></i> <span><strong>Resolution:</strong> Minimum 300×300 pixels</span></li>
                            <li><i class="bi bi-check-circle-fill"></i> <span><strong>Aspect Ratio:</strong> Recommended 1:1 or 4:3</span></li>
                        </ul>

                        <h5 class="fw-bold mb-3">💡 Upload Tips</h5>
                        <div class="info-box mb-4">
                            <ul class="mb-0 ps-3">
                                <li>Use images with a clean, white background</li>
                                <li>Ensure the product is clearly visible and in focus</li>
                                <li>Compress your image if the file size is too large</li>
                                <li>WebP format offers the smallest file size with high quality</li>
                                <li>Use the debug page to test uploads if issues arise</li>
                            </ul>
                        </div>

                        <h5 class="fw-bold mb-3">🔧 Image Compression Tools</h5>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Online:</h6>
                                <ul>
                                    <li><a href="https://tinypng.com" target="_blank" style="color:var(--dust);">TinyPNG</a></li>
                                    <li><a href="https://squoosh.app" target="_blank" style="color:var(--dust);">Squoosh (Google)</a></li>
                                    <li><a href="https://convertio.co" target="_blank" style="color:var(--dust);">Convertio</a></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold">Desktop:</h6>
                                <ul>
                                    <li>GIMP (Gratis)</li>
                                    <li>Photoshop</li>
                                    <li>Paint.NET</li>
                                </ul>
                            </div>
                        </div>

                        <div class="d-flex gap-3 flex-wrap">
                            <a href="index.php" class="btn-back-admin">
                                <i class="bi bi-arrow-left me-1"></i> Back to Admin
                            </a>
                            <a href="../debug.php" class="btn-debug">
                                <i class="bi bi-tools me-1"></i> Debug Page
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
