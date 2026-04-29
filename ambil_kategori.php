<?php
require 'koneksi.php';
header('Content-Type: application/json; charset=utf-8');
$res = mysqli_query($koneksi, "SELECT id, nama_kategori, keterangan FROM kategori_artikel ORDER BY id DESC");
$data = [];
while ($row = mysqli_fetch_assoc($res)) $data[] = $row;
echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>
