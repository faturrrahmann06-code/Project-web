<?php
require_once __DIR__ . '/../config/koneksi.php';
if (isset($_SESSION['user_id'])) { header('Location: ../pages/dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, nama, username, password FROM users WHERE username = ?');
    $stmt->execute([$user]);
    $data = $stmt->fetch();
    if ($data && password_verify($pass, $data['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['username'] = $data['username'];
        header('Location: ../pages/dashboard.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login Perpustakaan</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="auth-body"><div class="auth-card"><div class="brand-icon big">P</div><p class="eyebrow">SELAMAT DATANG</p><h1>Login PustakaKu</h1><p class="muted">Masuk untuk mengelola perpustakaan.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><label>Username</label><input name="username" required placeholder="Masukkan username"><label>Password</label><input type="password" name="password" required placeholder="Masukkan password"><button class="btn primary full">Login</button></form>
<p class="auth-note">Belum punya akun? <a href="register.php">Daftar di sini</a></p><p class="auth-note">Akun demo: admin / admin123</p></div></body></html>
