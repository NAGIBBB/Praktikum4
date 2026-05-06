<?php
//konfigurasi datebase
$host = "localhost";
$username = "root";
$password = "";
$database = "webpro";

//membuat koneksi
$conn = new mysqli(hostname: $host, username: $username, password: $password, database: $database);

//cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {
    echo "Koneksi berhasil";
}

//tutup koneksi
$conn->close();
?>