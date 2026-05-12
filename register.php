<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Default register is always customer
    $role = 'customer';

    $stmt = $koneksi->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);
    
    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Username sudah terdaftar atau terjadi kesalahan!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar - WW Barbershop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-container { max-width: 400px; margin: 100px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .auth-form { display: flex; flex-direction: column; gap: 15px; }
        .auth-form input { padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body style="background: #f4f4f4;">
<div class="container">
    <div class="auth-container">
        <h2 style="text-align: center; margin-bottom: 20px;">Daftar Akun</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form class="auth-form" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn primary" style="width: 100%;">Daftar</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">Sudah punya akun? <a href="login.php">Login</a></p>
        <p style="text-align: center; margin-top: 5px;"><a href="index.php">Kembali ke Home</a></p>
    </div>
</div>
</body>
</html>
