<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "biodata"; // Sesuai dengan file SQL Anda

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>