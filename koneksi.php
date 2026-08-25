<?php
$host = "localhost";
$user = "root";
$pass = ""; // Sesuaikan dengan password database Anda
$db   = "db_genz_edukasi";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>