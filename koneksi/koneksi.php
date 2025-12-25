<?php
$server   = "localhost";
$username = "root";
$password = "182006";
$database = "management-archive";

$db = mysqli_connect($server, $username, $password, $database);

// cek koneksi
if (!$db) {
    die('Koneksi Database Gagal : ' . mysqli_connect_error());
}
?>