<?php
include "koneksi1.php";

$sql  = "INSERT INTO barang (id, nama, hrg, jml, keterangan, foto) 
VALUES (3, 'Aglonema RoDud Anjamani', 65000, 10, NULL, 'aglonemaRoDudAnjamani.jpg');";
$sql .= "INSERT INTO barang (id, nama, hrg, jml, keterangan, foto) 
VALUES (4, 'Aglonema Venus', 65000, 10, '-', 'aglonemaVenus.jpg');";

if ($conn->multi_query($sql) === TRUE) {
    echo "New records created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
