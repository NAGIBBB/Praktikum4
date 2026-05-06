<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "webpro";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$nim = $_POST["nim"];
$nama = $_POST["nama"];
$jurusan = $_POST["jurusan"];

$sql = "INSERT INTO Data_Mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nim, $nama, $jurusan);

if ($stmt->execute()) {
    echo "Data berhasil dimasukkan";
    exit();
} else {
    echo " Eror ";
}
?>