<?php
include 'koneksi.php';

$id    = (int) $_POST['id'];
$name  = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);

$query = "UPDATE users SET name='$name', email='$email'
          WHERE id=$id";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil diupdate!";
} else {
    echo "Error: " . mysqli_error($conn);
}
echo "<br><a href='index.php'>Kembali ke daftar</a>";
?>