<?php
// config/db.php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'andhika_12pplg2_inventaris';

$conn = new mysqli($DB_HOST,$DB_USER,$DB_PASS);
if($conn->connect_error) die('Koneksi DB gagal: '.$conn->connect_error);
$conn->select_db($DB_NAME) or die('Database tidak ditemukan. Import inventaris.sql dan coba lagi.');
?>