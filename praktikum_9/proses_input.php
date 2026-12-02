<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses tidak valid. Silakan isi lewat <a href='form_input.php'>form_input.php</a>.");
}

$name     = mysqli_real_escape_string($conn, $_POST['name']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = "INSERT INTO users (name, email, password)
          VALUES ('$name', '$email', '$password')";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil disimpan!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
<p><a href="form_input.php">Tambah lagi</a> | <a href="tampilan_data.php">Lihat data</a></p>