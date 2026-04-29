<?php
require 'koneksi.php'; require 'functions.php';
$nama = trim($_POST['nama_kategori'] ?? '');
$ket = trim($_POST['keterangan'] ?? '');
if ($nama === '') json_response('error', 'Nama kategori wajib diisi.');
$stmt = mysqli_prepare($koneksi, "INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, 'ss', $nama, $ket);
if (!mysqli_stmt_execute($stmt)) json_response('error', 'Gagal menyimpan kategori. Nama kategori mungkin sudah ada.');
json_response('success', 'Kategori berhasil ditambahkan.');
?>
