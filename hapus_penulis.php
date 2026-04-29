<?php
require 'koneksi.php'; require 'functions.php';
$id = (int)($_POST['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) total FROM artikel WHERE id_penulis=?");
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
$count = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
if ($count > 0) json_response('error', 'Penulis tidak dapat dihapus karena masih memiliki artikel.');
$stmt = mysqli_prepare($koneksi, "SELECT foto FROM penulis WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$stmt = mysqli_prepare($koneksi, "DELETE FROM penulis WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
if (!mysqli_stmt_execute($stmt)) json_response('error', 'Gagal menghapus penulis.');
if ($row && $row['foto'] !== 'default.png' && is_file('uploads_penulis/'.$row['foto'])) unlink('uploads_penulis/'.$row['foto']);
json_response('success', 'Penulis berhasil dihapus.');
?>
