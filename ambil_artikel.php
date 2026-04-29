<?php
require 'koneksi.php';
header('Content-Type: application/json; charset=utf-8');
$sql = "SELECT a.id, a.judul, a.isi, a.gambar, a.hari_tanggal, p.nama_depan, p.nama_belakang, k.nama_kategori
        FROM artikel a
        JOIN penulis p ON a.id_penulis = p.id
        JOIN kategori_artikel k ON a.id_kategori = k.id
        ORDER BY a.id DESC";
$res = mysqli_query($koneksi, $sql);
$data = [];
while ($row = mysqli_fetch_assoc($res)) $data[] = $row;
echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>
