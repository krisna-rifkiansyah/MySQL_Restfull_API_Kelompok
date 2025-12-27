<?php
include 'koneksi.php';

// Ambil input JSON dari Flutter
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if(isset($data['title']) && isset($data['amount'])) {
    $title  = $data['title'];
    $amount = $data['amount'];
    $type   = $data['type'];
    $date   = $data['date'];

    $stmt = $conn->prepare("INSERT INTO transactions (title, amount, type, date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $title, $amount, $type, $date);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Berhasil disimpan"]);
    } else {
        echo json_encode(["message" => "Gagal menyimpan"]);
    }
} else {
    echo json_encode(["message" => "Data tidak lengkap"]);
}
?>