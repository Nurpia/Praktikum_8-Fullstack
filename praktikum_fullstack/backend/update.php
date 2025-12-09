<?php
// update.php - perbarui data mahasiswa
header("Content-Type: application/json");
require_once 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['id']) || !isset($data['nama']) || !isset($data['nim'])) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Parameter tidak lengkap"]);
    exit;
}

$id   = intval($data['id']);
$nama = $data['nama'];
$nim  = $data['nim'];

$stmt = mysqli_prepare($koneksi, "UPDATE mahasiswa SET nama = ?, nim = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "ssi", $nama, $nim, $id);
$ok = mysqli_stmt_execute($stmt);

if ($ok) {
    echo json_encode(["success" => true, "message" => "Data diperbarui"]);
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Gagal memperbarui: " . mysqli_stmt_error($stmt)]);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
