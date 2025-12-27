<?php
include 'koneksi.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (isset($data['id']) && isset($data['title'])) {
    $id     = $data['id'];
    $title  = $data['title'];
    $amount = $data['amount'];
    $type   = $data['type'];
    $date   = $data['date'];

    $stmt = $conn->prepare("UPDATE transactions SET title=?, amount=?, type=?, date=? WHERE id=?");
    $stmt->bind_param("sdssi", $title, $amount, $type, $date, $id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Berhasil diupdate"]);
    } else {
        echo json_encode(["message" => "Gagal update"]);
    }
} else {
    echo json_encode(["message" => "Data tidak lengkap"]);
}
?>