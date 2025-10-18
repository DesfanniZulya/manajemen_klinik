<?php
// ✅ IZINKAN AKSES DARI SEMUA ORIGIN (penting buat Flutter)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// ✅ TANGANI REQUEST OPTIONS DARI FLUTTER (biar gak error preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include 'index.php';
header('Content-Type: application/json; charset=utf-8');

// ✅ Ambil input JSON dari Flutter
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Data JSON tidak terbaca"]);
    exit;
}

$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "Email dan password wajib diisi"]);
    exit;
}

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $con->query($sql);

if (!$result) {
    echo json_encode(["success" => false, "message" => "Query error: " . $con->error]);
    exit;
}

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        echo json_encode([
            "success" => true,
            "message" => "Login berhasil",
            "user" => $row
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Password salah"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Email tidak ditemukan"]);
}
?>