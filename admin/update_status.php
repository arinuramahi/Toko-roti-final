<?php
include '../koneksi.php';

$order_id = $_POST['order_id'];
$status = $_POST['status'];

mysqli_query($koneksi, "UPDATE orders SET status='$status' WHERE id='$order_id'");

header("Location: pesanan.php");
exit;