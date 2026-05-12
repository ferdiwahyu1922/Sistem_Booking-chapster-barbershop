<?php
require 'koneksi.php';

$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

$stmt = $koneksi->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
$stmt->bind_param("s", $hashed_password);

if ($stmt->execute()) {
    echo "<h1>Sukses!</h1>";
    echo "<p>Password admin telah diperbarui menjadi <b>admin123</b>.</p>";
    echo "<a href='login.php'>Kembali ke halaman Login</a>";
} else {
    echo "<h1>Error</h1>";
    echo "<p>Gagal mengupdate password: " . $koneksi->error . "</p>";
}
?>
