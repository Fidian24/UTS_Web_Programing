<?php
require 'koneksi.php'; require 'functions.php';
$id = (int)($_POST['id'] ?? 0);
$id_penulis = (int)($_POST['id_penulis'] ?? 0);
$id_kategori = (int)($_POST['id_kategori'] ?? 0);
$judul = trim($_POST['judul'] ?? '');
$isi = trim($_POST['isi'] ?? '');
if ($id <= 0 || $id_penulis <= 0 || $id_kategori <= 0 || $judul === '' || $isi === '') json_response('error', 'Data artikel tidak lengkap.');
$stmt = mysqli_prepare($koneksi, "SELECT gambar FROM artikel WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt);
$old = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$old) json_response('error', 'Artikel tidak ditemukan.');
$gambar = upload_file('gambar', 'uploads_artikel', false, $old['gambar']);
$stmt = mysqli_prepare($koneksi, "UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?");
mysqli_stmt_bind_param($stmt, 'iisssi', $id_penulis, $id_kategori, $judul, $isi, $gambar, $id);
if (!mysqli_stmt_execute($stmt)) json_response('error', 'Gagal memperbarui artikel.');
json_response('success', 'Artikel berhasil diperbarui.');
?>
