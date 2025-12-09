<?php
// read.php - ambil semua data mahasiswa
header("Content-Type: application/json");
require_once 'db.php';

$result = mysqli_query($koneksi, "SELECT id, nama, nim FROM mahasiswa");

if ($result) {
    $rows = [];
    while ($r = mysqli_fetch_assoc($result)) {
        $rows[] = $r;
    }
    echo json_encode(["success" => true, "data" => $rows]);
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Gagal membaca data: " . mysqli_error($koneksi)]);
}

mysqli_close($koneksi);
