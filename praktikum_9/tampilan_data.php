<?php
include 'koneksi.php';

// Kolom password sengaja tidak diambil
$query  = "SELECT id, name, email FROM users";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}
?>
<h2>Data Pengguna</h2>
<table border="1" cellpadding="5">
    <tr><th>ID</th><th>Nama</th><th>Email</th></tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
    </tr>
    <?php } ?>
</table>
<p><a href="form_input.php">Tambah pengguna</a></p>