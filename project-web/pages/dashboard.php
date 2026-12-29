<?php
require_once __DIR__ . '/../config/koneksi.php'; wajib_login();
$jumlah_buku = (int)$pdo->query('SELECT COUNT(*) FROM buku')->fetchColumn();
$jumlah_anggota = (int)$pdo->query('SELECT COUNT(*) FROM anggota')->fetchColumn();
$dipinjam = (int)$pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status='Dipinjam'")->fetchColumn();
$kembali = (int)$pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status='Dikembalikan'")->fetchColumn();
$terbaru = $pdo->query("SELECT p.*, a.nama AS nama_anggota, b.judul FROM peminjaman p JOIN anggota a ON p.anggota_id=a.id JOIN buku b ON p.buku_id=b.id ORDER BY p.id DESC LIMIT 5")->fetchAll();
header_halaman('Dashboard', 'dashboard');
?>
<section class="welcome"><div><p class="eyebrow">RINGKASAN PERPUSTAKAAN</p><h1>Selamat datang di PustakaKu! 👋</h1><p>Kelola buku, anggota, dan peminjaman dengan lebih mudah.</p></div><div class="welcome-icon">📚</div></section>
<div class="stats">
<div class="stat"><span class="stat-icon purple">▤</span><p>Total Buku</p><strong><?=$jumlah_buku?></strong><small>Koleksi terdaftar</small></div>
<div class="stat"><span class="stat-icon blue">♙</span><p>Total Anggota</p><strong><?=$jumlah_anggota?></strong><small>Anggota perpustakaan</small></div>
<div class="stat"><span class="stat-icon orange">⇄</span><p>Sedang Dipinjam</p><strong><?=$dipinjam?></strong><small>Buku belum kembali</small></div>
<div class="stat"><span class="stat-icon green">✓</span><p>Dikembalikan</p><strong><?=$kembali?></strong><small>Transaksi selesai</small></div>
</div>
<section class="panel"><div class="panel-head"><div><h2>Peminjaman Terbaru</h2><p>Aktivitas transaksi perpustakaan.</p></div><a class="btn secondary" href="peminjaman.php">Lihat Semua</a></div><div class="table-wrap"><table><thead><tr><th>Nama Anggota</th><th>Judul Buku</th><th>Tanggal Pinjam</th><th>Batas Kembali</th><th>Status</th></tr></thead><tbody>
<?php if(!$terbaru):?><tr><td colspan="5" class="empty">Belum ada data peminjaman.</td></tr><?php endif;?>
<?php foreach($terbaru as $r):?><tr><td><?=e($r['nama_anggota'])?></td><td><?=e($r['judul'])?></td><td><?=e($r['tanggal_pinjam'])?></td><td><?=e($r['tanggal_kembali'])?></td><td><span class="status <?=$r['status']==='Dipinjam'?'warning':'success'?>"><?=e($r['status'])?></span></td></tr><?php endforeach;?>
</tbody></table></div></section>
<?php footer_halaman(); ?>
