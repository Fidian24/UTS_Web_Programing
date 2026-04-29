<?php
require 'koneksi.php'; require 'functions.php';
$id = (int)($_POST['id'] ?? 0);
$nama_depan = trim($_POST['nama_depan'] ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name = trim($_POST['user_name'] ?? '');
$password = trim($_POST['password'] ?? '');
if ($id <= 0 || $nama_depan === '' || $nama_belakang === '' || $user_name === '') json_response('error', 'Data tidak lengkap.');
$stmt = mysqli_prepare($koneksi, "SELECT foto, password FROM penulis WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
$old = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$old) json_response('error', 'Penulis tidak ditemukan.');
$foto = upload_file('foto', 'uploads_penulis', false, $old['foto']);
if ($password !== '') {
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = mysqli_prepare($koneksi, "UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'sssssi', $nama_depan, $nama_belakang, $user_name, $hash, $foto, $id);
} else {
    $stmt = mysqli_prepare($koneksi, "UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, foto=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'ssssi', $nama_depan, $nama_belakang, $user_name, $foto, $id);
}
if (!mysqli_stmt_execute($stmt)) json_response('error', 'Gagal memperbarui penulis. Username mungkin sudah digunakan.');
json_response('success', 'Penulis berhasil diperbarui.');
?>
