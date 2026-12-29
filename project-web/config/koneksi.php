<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$dbname = 'perpustakaan_sederhana';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database perpustakaan_sederhana sudah diimpor.');
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function wajib_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../auth/login.php');
        exit;
    }
}

function header_halaman($judul, $aktif = '') {
    $nama = e($_SESSION['nama'] ?? 'Admin');
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($judul) . ' - Perpustakaan Sederhana</title>';
    echo '<link rel="stylesheet" href="../assets/css/style.css"></head><body>';
    echo '<div class="layout"><aside class="sidebar">';
    echo '<a class="brand" href="dashboard.php"><span class="brand-icon">P</span><span>Pustaka<span class="brand-accent">Ku</span></span></a>';
    echo '<p class="nav-label">MENU UTAMA</p><nav>';
    $menu = [
        'dashboard' => ['Dashboard', 'dashboard.php', '▦'],
        'buku' => ['Data Buku', 'buku.php', '▤'],
        'anggota' => ['Data Anggota', 'anggota.php', '♙'],
        'peminjaman' => ['Peminjaman', 'peminjaman.php', '⇄']
    ];
    foreach ($menu as $key => $item) {
        $class = $aktif === $key ? ' class="active"' : '';
        echo '<a' . $class . ' href="' . $item[1] . '"><span>' . $item[2] . '</span>' . $item[0] . '</a>';
    }
    echo '</nav><div class="sidebar-user"><div class="avatar">A</div><div><b>' . $nama . '</b><small>Administrator</small></div><a href="../auth/logout.php" title="Logout">↗</a></div>';
    echo '</aside><div class="main"><header class="topbar"><div><small>SISTEM INFORMASI PERPUSTAKAAN</small><b>' . e($judul) . '</b></div><span class="user-greeting">Halo, ' . $nama . '</span></header><main class="content">';
}

function footer_halaman() {
    echo '</main><footer class="footer">© ' . date('Y') . ' PustakaKu · Aplikasi Perpustakaan Sederhana</footer></div></div></body></html>';
}
