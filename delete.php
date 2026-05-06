<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "webpro";


$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error){
    die("koneksi gagal: ".$conn->connect_error);
}

if($_SERVER["REQUEST_METHOD"]== "POST"){
    $id = $_POST["id"];


$sql = "DELETE FROM data_mahasiswa WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
        header(header: "Location: index.php "); // Redirect ke halaman utama
        exit();
    } else {
        echo "Gagal menghapus data: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>