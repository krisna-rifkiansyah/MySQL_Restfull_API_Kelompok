<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'expense_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["message" => "Koneksi Gagal: " . $conn->connect_error]));
}

header('Content-Type: application/json');
?>