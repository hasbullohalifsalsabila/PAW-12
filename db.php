<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'crud_books'; 

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    // Tampilkan error jika koneksi gagal
    die('Connection failed: ' . mysqli_connect_error());
}