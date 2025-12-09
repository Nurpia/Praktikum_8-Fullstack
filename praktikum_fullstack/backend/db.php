<?php
// db.php - koneksi database
$server = "localhost";
$user = "root";
$password = "";
$database = "praktikum_fullstack";

$koneksi = mysqli_connect($server, $user, $password, $database);

if (!$koneksi) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Koneksi database gagal: " . mysqli_connect_error()]);
    exit;
}
