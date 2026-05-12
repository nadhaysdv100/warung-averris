<?php
$hostname = "localhost";
$username = "root";
$password = "";
$db = "warung_averris";

$conn = mysqli_connect($hostname, $username, $password, $db);

if($conn) {
    echo "";
} else {
    echo "Koneksi gagal: " . mysqli_connect_error();
}
?>