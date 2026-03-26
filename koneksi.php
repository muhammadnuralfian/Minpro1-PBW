<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "minpro2_pbw";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>