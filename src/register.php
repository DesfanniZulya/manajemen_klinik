<?php
error_reporting(0);
include 'index.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

// Ambil data sesuai key JSON dari Flutter
$name = $data['nama'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);

// Cek email dulu
$check = $con->query("SELECT * FROM users WHERE email='$email'");
if($check->num_rows > 0){
    echo json_encode(["success" => false, "message" => "Email sudah terdaftar"]);
    exit;
}

// Insert data
$sql = "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password')";
    
if ($con->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Register berhasil"]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal register: " . $con->error]);
}
?>