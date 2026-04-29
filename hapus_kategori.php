<?php
require 'koneksi.php'; require 'functions.php';
$id = (int)($_POST['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) total FROM artikel WHERE id_kategori=?");
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
$count = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
if ($count > 0) json_response('error', 'Kategori tidak dapat dihapus karena masih memiliki artikel.');
$stmt = mysqli_prepare($koneksi, "DELETE FROM kategori_artikel WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
if (!mysqli_stmt_execute($stmt)) json_response('error', 'Gagal menghapus kategori.');
json_response('success', 'Kategori berhasil dihapus.');
?>
