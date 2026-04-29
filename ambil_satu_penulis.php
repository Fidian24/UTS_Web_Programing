<?php
require 'koneksi.php'; require 'functions.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT id, nama_depan, nama_belakang, user_name, password, foto FROM penulis WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
if (!$row) json_response('error', 'Data penulis tidak ditemukan.');
json_response('success', 'OK', $row);
?>
