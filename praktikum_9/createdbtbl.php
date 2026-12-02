<?php
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$dbname = "web_praktikum";
if (mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbname")) {
    echo "Database '$dbname' berhasil dibuat.<br>";
} else {
    echo "Error membuat database: " . mysqli_error($conn) . "<br>";
}

mysqli_select_db($conn, $dbname);

$sql_tabel = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if (mysqli_query($conn, $sql_tabel)) {
    echo "Tabel 'users' berhasil dibuat.";
} else {
    echo "Error membuat tabel: " . mysqli_error($conn);
}

mysqli_close($conn);
?>