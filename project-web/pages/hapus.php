<?php
require_once __DIR__ . '/../config/koneksi.php'; wajib_login();
$id=(int)($_GET['id']??0);
try {
    $st=$pdo->prepare('DELETE FROM buku WHERE id=?');
    $st->execute([$id]);
} catch(PDOException $e) {
    $_SESSION['pesan']='Buku tidak dapat dihapus karena masih tercatat dalam transaksi peminjaman.';
}
header('Location: buku.php'); exit;
