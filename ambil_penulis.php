<?php
require 'koneksi.php';
header('Content-Type: application/json; charset=utf-8');
$sql = "SELECT id, nama_depan, nama_belakang, user_name, password, foto FROM penulis ORDER BY id DESC";
$res = mysqli_query($koneksi, $sql);
$data = [];
while ($row = mysqli_fetch_assoc($res)) $data[] = $row;
echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>
