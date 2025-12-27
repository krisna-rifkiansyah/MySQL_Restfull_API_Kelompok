<?php
include 'koneksi.php';

// Ambil data JSON yang dikirim Flutter
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (isset($data['id'])) {
    $id = $data['id'];

    // Hapus data berdasarkan ID
    $stmt = $conn->prepare("DELETE FROM transactions WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Data berhasil dihapus"]);
    } else {
        echo json_encode(["message" => "Gagal menghapus data"]);
    }
} else {
    echo json_encode(["message" => "ID tidak ditemukan"]);
}
?>