<?php
require 'koneksi.php'; require 'functions.php';
$nama_depan = trim($_POST['nama_depan'] ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name = trim($_POST['user_name'] ?? '');
$password = trim($_POST['password'] ?? '');
if ($nama_depan === '' || $nama_belakang === '' || $user_name === '' || $password === '') json_response('error', 'Semua field wajib diisi.');
$foto = upload_file('foto', 'uploads_penulis', false, '') ?: 'default.png';
$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = mysqli_prepare($koneksi, "INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'sssss', $nama_depan, $nama_belakang, $user_name, $hash, $foto);
if (!mysqli_stmt_execute($stmt)) json_response('error', 'Gagal menyimpan penulis. Username mungkin sudah digunakan.');
json_response('success', 'Penulis berhasil ditambahkan.');
?>
