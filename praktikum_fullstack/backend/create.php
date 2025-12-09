<?php
// create.php - tambahkan data mahasiswa
header("Content-Type: application/json");
require_once 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['nama']) || !isset($data['nim'])) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Parameter tidak lengkap"]);
    exit;
}

$nama = $data['nama'];
$nim  = $data['nim'];

$stmt = mysqli_prepare($koneksi, "INSERT INTO mahasiswa (nama, nim) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $nama, $nim);
$ok = mysqli_stmt_execute($stmt);

if ($ok) {
    echo json_encode([
        "success" => true,
        "message" => "Data disimpan",
        "id" => mysqli_insert_id($koneksi)
    ]);
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Gagal menyimpan: " . mysqli_stmt_error($stmt)]);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
