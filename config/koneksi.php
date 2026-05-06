<?php
define('DB_HOST', '127.0.0.1'); 
define('DB_USER', 'root');      
define('DB_PASS', '');          
define('DB_NAME', 'db_absensi_siswa'); 
define('DB_PORT', 3333);

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>