<?php
session_start();

// file ini buat koneksi ke database mysql
$host = 'localhost';
$user = 'root';
$pass = 'Admin123'; // password db
$db_name = 'ww_barbershop';

try {
    // nyambungin ke db pake mysqli
    $koneksi = new mysqli($host, $user, $pass, $db_name);
    
    if ($koneksi->connect_error) {
        die("Koneksi gagal bro: " . $koneksi->connect_error);
    }
} catch (Exception $e) {
    die("Server lagi error: " . $e->getMessage() . "<br><br><i>Silakan periksa pengaturan username, password, dan nama database di file koneksi.php.</i>");
}
?>
