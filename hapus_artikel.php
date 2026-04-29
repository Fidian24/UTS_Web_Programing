<?php
require 'koneksi.php'; require 'functions.php';
$id = (int)($_POST['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT gambar FROM artikel WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$row) json_response('error', 'Artikel tidak ditemukan.');
$stmt = mysqli_prepare($koneksi, "DELETE FROM artikel WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
if (!mysqli_stmt_execute($stmt)) json_response('error', 'Gagal menghapus artikel.');
if (is_file('uploads_artikel/'.$row['gambar'])) unlink('uploads_artikel/'.$row['gambar']);
json_response('success', 'Artikel berhasil dihapus.');
?>
