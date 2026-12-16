<?php
include 'koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM users");

echo "<h2>Data Pengguna</h2>";
echo "<a href='create.php'>Tambah Pengguna</a><br><br>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
    echo "<td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='delete.php?id={$row['id']}'>Hapus</a>
          </td>";
    echo "</tr>";
}
echo "</table>";
?>