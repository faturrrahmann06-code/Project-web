<?php
require_once __DIR__ . '/../config/koneksi.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nama === '' || $username === '' || strlen($password) < 6) {
        $error = 'Isi semua data. Password minimal 6 karakter.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (nama, username, password) VALUES (?, ?, ?)');
            $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php?daftar=berhasil'); exit;
        } catch (PDOException $e) {
            $error = 'Username sudah digunakan.';
        }
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Registrasi Admin</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="auth-body"><div class="auth-card"><div class="brand-icon big">P</div><p class="eyebrow">BUAT AKUN</p><h1>Registrasi Admin</h1><p class="muted">Buat akun untuk masuk ke aplikasi.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><label>Nama Lengkap</label><input name="nama" required><label>Username</label><input name="username" required><label>Password (minimal 6 karakter)</label><input type="password" name="password" required minlength="6"><button class="btn primary full">Daftar</button></form><p class="auth-note">Sudah punya akun? <a href="login.php">Login</a></p></div></body></html>
