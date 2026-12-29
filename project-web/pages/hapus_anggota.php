<?php
require_once __DIR__ . '/../config/koneksi.php';wajib_login();$id=(int)($_GET['id']??0);
try{$st=$pdo->prepare('DELETE FROM anggota WHERE id=?');$st->execute([$id]);}catch(PDOException $e){$_SESSION['pesan']='Anggota tidak dapat dihapus karena masih memiliki riwayat peminjaman.';}
header('Location: anggota.php');exit;
