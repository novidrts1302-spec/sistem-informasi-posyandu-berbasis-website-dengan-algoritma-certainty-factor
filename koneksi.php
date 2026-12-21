<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "sip06"; // Sesuaikan nama database di phpMyAdmin Anda

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>