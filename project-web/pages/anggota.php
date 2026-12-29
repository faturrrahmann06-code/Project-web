<?php
require_once __DIR__ . '/../config/koneksi.php';wajib_login();
$q=trim($_GET['q']??'');$st=$pdo->prepare('SELECT * FROM anggota WHERE nama LIKE ? OR kode_anggota LIKE ? OR email LIKE ? ORDER BY id DESC');$like="%$q%";$st->execute([$like,$like,$like]);$data=$st->fetchAll();
header_halaman('Data Anggota','anggota');
?>
<div class="page-title"><div><h1>Data Anggota</h1><p>Kelola anggota perpustakaan.</p></div><a class="btn primary" href="tambah_anggota.php">＋ Tambah Anggota</a></div>
<form class="filter" method="get"><input name="q" value="<?=e($q)?>" placeholder="Cari nama, kode anggota, atau email..."><button class="btn secondary">Cari</button><a class="btn light" href="anggota.php">Reset</a></form>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>Kode Anggota</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Alamat</th><th>Aksi</th></tr></thead><tbody><?php if(!$data):?><tr><td colspan="6" class="empty">Belum ada data anggota.</td></tr><?php endif;?><?php foreach($data as $r):?><tr><td><?=e($r['kode_anggota'])?></td><td><b><?=e($r['nama'])?></b></td><td><?=e($r['email']?:'-')?></td><td><?=e($r['telepon']?:'-')?></td><td><?=e($r['alamat']?:'-')?></td><td class="actions"><a href="edit_anggota.php?id=<?=$r['id']?>">Edit</a><a class="delete" href="hapus_anggota.php?id=<?=$r['id']?>" onclick="return confirm('Hapus anggota ini?')">Hapus</a></td></tr><?php endforeach;?></tbody></table></div></section>
<?php footer_halaman(); ?>
