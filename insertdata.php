<?php 

$host = "localhost";
$username = "root";
$password = "";
$database = "webpro";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {

    $nim = "12345678";
    $nama = "Budi Santoso";
    $jurusan = "Teknik Informatika";

    $sql = "INSERT INTO Data_Mahasiswa (NIM, Nama, Jurusan) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sss", $nim, $nama, $jurusan);

    if ($stmt->execute()) {
        echo "Data berhasil ditambahkan!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Menutup koneksi utama
$conn->close();
?>