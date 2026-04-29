<?php
function json_response($status, $message, $data = null) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function upload_file($field, $folder, $required = false, $oldFile = '') {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        if ($required) json_response('error', 'File wajib diunggah.');
        return $oldFile;
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) json_response('error', 'Upload file gagal.');
    if ($_FILES[$field]['size'] > 2 * 1024 * 1024) json_response('error', 'Ukuran file maksimal 2 MB.');

    $tmp = $_FILES[$field]['tmp_name'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if (!array_key_exists($mime, $allowed)) json_response('error', 'Tipe file harus JPG, PNG, GIF, atau WEBP.');

    $filename = uniqid($field . '_', true) . '.' . $allowed[$mime];
    $dest = rtrim($folder, '/') . '/' . $filename;
    if (!move_uploaded_file($tmp, $dest)) json_response('error', 'Gagal menyimpan file.');

    if ($oldFile && $oldFile !== 'default.png') {
        $oldPath = rtrim($folder, '/') . '/' . $oldFile;
        if (is_file($oldPath)) unlink($oldPath);
    }
    return $filename;
}

function tanggal_indonesia() {
    date_default_timezone_set('Asia/Jakarta');
    $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bulan = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
    $sekarang = new DateTime();
    return $hari[$sekarang->format('w')] . ', ' . $sekarang->format('j') . ' ' . $bulan[(int)$sekarang->format('n')] . ' ' . $sekarang->format('Y') . ' | ' . $sekarang->format('H:i');
}
?>
