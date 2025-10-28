<!-- koneksi database prosedural -->

<?php
$servername = "localhost";
$username = "root";
$password = "";
$db = "dborder";

// create connection
$conn = mysqli_connect($servername, $username, $password, $db);

// check condition connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo ("connection successfuly");
echo "<br>";
