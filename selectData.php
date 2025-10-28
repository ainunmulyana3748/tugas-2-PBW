<?php
include "koneksi1.php";

$sql = "SELECT * FROM barang";
$hasil = $conn->query($sql);

if ($hasil->num_rows > 0) {
    while ($row = $hasil->fetch_assoc()) {
        echo $row["id"] . " - " . $row["nama"] . " - " . $row["hrg"] . "<br />";
    }
} else {
    echo "Jumlah record: 0";
}

$conn->close();
