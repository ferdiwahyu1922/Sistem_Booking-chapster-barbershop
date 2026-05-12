<?php
require 'koneksi.php';

// kalau tombol submit ditekan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_input = $_POST['username']; // ambil inputan username
    $pass_input = $_POST['password']; // ambil inputan password

    // query buat ngecek user
    $query = $koneksi->prepare("SELECT id, password, role FROM users WHERE username = ?");
    $query->bind_param("s", $user_input);
    $query->execute();
    $hasil = $query->get_result();

    // cek kalau ada datanya
    if ($hasil->num_rows > 0) {
        $data_user = $hasil->fetch_assoc();
        // verifikasi password pake hash
        if (password_verify($pass_input, $data_user['password'])) {
            // bikin session
            $_SESSION['user_id'] = $data_user['id'];
            $_SESSION['role'] = $data_user['role'];
            $_SESSION['username'] = $user_input;

            // lempar ke dashboard admin karena user ga kepake
            if ($data_user['role'] == 'admin') {
                header("Location: halaman_admin.php");
            } else {
                header("Location: halaman_user.php");
            }
            exit();
        } else {
            $pesan_error = "Password salah brow!";
        }
    } else {
        $pesan_error = "Username gak ketemu nih!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - WW Barbershop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: linear-gradient(180deg, rgba(17,19,26,.85), rgba(15,16,22,.65));
            border: 1px solid rgba(212,175,55,.18);
            border-radius: var(--radius);
            padding: 40px 30px;
            box-shadow: var(--shadow);
            text-align: center;
        }
        .auth-logo {
            color: var(--gold);
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 8px;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .auth-subtitle {
            color: var(--muted);
            margin-bottom: 30px;
            font-size: 14px;
        }
        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
            text-align: left;
        }
        .auth-form .field {
            margin-bottom: 0;
        }
        .error-msg {
            background: rgba(255, 77, 77, 0.1);
            border: 1px solid rgba(255, 77, 77, 0.3);
            color: #ffb4b4;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            text-align: left;
        }
        .auth-links {
            margin-top: 24px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 14px;
            color: var(--muted);
        }
        .auth-links a {
            color: var(--gold);
            transition: color 0.2s ease;
        }
        .auth-links a:hover {
            color: #fff;
        }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card reveal">
        <div class="auth-logo">WW Barbershop</div>
        <div class="auth-subtitle">Silakan masuk ke akun Anda</div>

        <?php if(isset($pesan_error)): ?>
            <div class="error-msg"><?php echo htmlspecialchars($pesan_error); ?></div>
        <?php endif; ?>

        <form class="auth-form" method="POST" action="">
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username Anda" required autocomplete="username">
            </div>
            
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn primary" style="width: 100%; margin-top: 10px;">Masuk</button>
        </form>

        <div class="auth-links">
            <div><a href="index.php">← Kembali ke Beranda</a></div>
        </div>
    </div>
</div>

</body>
</html>
