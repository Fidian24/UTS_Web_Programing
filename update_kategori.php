<?php
require 'koneksi.php';

header('Content-Type: application/json; charset=utf-8');

$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama_kategori'] ?? '');
$ket = trim($_POST['keterangan'] ?? '');

if ($id <= 0 || $nama === '') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data tidak lengkap.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = mysqli_prepare($koneksi, "UPDATE kategori_artikel SET nama_kategori=?, keterangan=? WHERE id=?");
mysqli_stmt_bind_param($stmt, 'ssi', $nama, $ket, $id);

if (!mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal memperbarui kategori. Nama kategori mungkin sudah ada.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'status' => 'success',
    'message' => 'Kategori berhasil diperbarui.'
], JSON_UNESCAPED_UNICODE);
exit;
?>