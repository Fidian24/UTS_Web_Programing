<?php
require 'koneksi.php'; require 'functions.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT id, nama_kategori, keterangan FROM kategori_artikel WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$row) json_response('error', 'Kategori tidak ditemukan.');
json_response('success', 'OK', $row);
?>
