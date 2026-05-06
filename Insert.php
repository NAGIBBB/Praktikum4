<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "webpro";

//membuat koneksi
$conn = new mysqli($host, $username, $password, $database);

//cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {

    $nim = $_POST ["nim"]; 
    $nama = $_POST ["nama"];
    $jurusan = $_POST ["jurusan"];

    //Query untuk masukan data
    $sql = "INSERT INTO Data_Mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nim, $nama, $jurusan);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal memasukkan data";
    }

}
?>
