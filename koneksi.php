<?php
$koneksi = mysqli_connect("localhost", "root", "", "toko_roti_db");

// cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>