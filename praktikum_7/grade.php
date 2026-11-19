<?php
$nama = "Rafif an naafi";
echo "Nama: " . $nama . "<br>";
$nilai = 85;

if ($nilai >= 90) {
    echo "Nilai $nilai: Grade A";
} elseif ($nilai >= 80) {
    echo "Nilai $nilai: Grade B";
} elseif ($nilai >= 70) {
    echo "Nilai $nilai: Grade C";
} else {
    echo "Nilai $nilai: Grade D";
}
?>