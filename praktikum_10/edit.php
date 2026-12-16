<?php
include 'koneksi.php';

$id = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>
<form action="update.php" method="POST">
    <input type="hidden" name="id"
           value="<?php echo $row['id']; ?>">
    Nama: <input type="text" name="name"
           value="<?php echo htmlspecialchars($row['name']); ?>">
    <br>
    Email: <input type="email" name="email"
           value="<?php echo htmlspecialchars($row['email']); ?>">
    <br>
    <input type="submit" value="Update">
</form>