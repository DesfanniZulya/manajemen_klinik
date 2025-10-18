<?php
error_reporting(0);
ini_set('display_errors', 0);

// ✅ Izinkan akses dari Flutter (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// ✅ Tangani preflight request dari Flutter
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include 'index.php';
header('Content-Type: application/json; charset=utf-8');

// ✅ Ambil semua data pegawai dari tabel employees
$sql = "SELECT id, nama, role, phone, email, department FROM pegawai ORDER BY id DESC";
$result = $con->query($sql);

$data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode([
        "success" => true,
        "message" => "Data pegawai berhasil diambil",
        "data" => $data
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Tidak ada data pegawai ditemukan",
        "data" => []
    ]);
}
?>
