<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "sim_bansungai";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>