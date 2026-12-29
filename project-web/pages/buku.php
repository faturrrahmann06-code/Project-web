<?php
require_once __DIR__ . '/../config/koneksi.php'; wajib_login();
$q=trim($_GET['q']??''); $kategori=trim($_GET['kategori']??'');
$sql="SELECT * FROM buku WHERE (judul LIKE :q OR penulis LIKE :q OR isbn LIKE :q)"; $param=['q'=>"%$q%"];
if($kategori!==''){$sql.=" AND kategori=:kategori";$param['kategori']=$kategori;}
$sql.=" ORDER BY id DESC";$stmt=$pdo->prepare($sql);$stmt->execute($param);$data=$stmt->fetchAll();
$kategori_list=$pdo->query("SELECT DISTINCT kategori FROM buku ORDER BY kategori")->fetchAll(PDO::FETCH_COLUMN);
header_halaman('Data Buku','buku');
?>
<div class="page-title"><div><h1>Data Buku</h1><p>Kelola koleksi buku perpustakaan.</p></div><a class="btn primary" href="tambah.php">＋ Tambah Buku</a></div>
<form class="filter" method="get"><input name="q" value="<?=e($q)?>" placeholder="Cari judul, penulis, atau ISBN..."><select name="kategori"><option value="">Semua Kategori</option><?php foreach($kategori_list as $k):?><option value="<?=e($k)?>" <?=$kategori===$k?'selected':''?>><?=e($k)?></option><?php endforeach;?></select><button class="btn secondary">Cari</button><a class="btn light" href="buku.php">Reset</a></form>
<section class="panel"><div class="panel-head"><div><h2>Daftar Koleksi Buku</h2><p><?=count($data)?> data ditemukan.</p></div></div><div class="table-wrap"><table><thead><tr><th>Judul Buku</th><th>ISBN</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
<?php if(!$data):?><tr><td colspan="6" class="empty">Data buku tidak ditemukan.</td></tr><?php endif;?>
<?php foreach($data as $r):?><tr><td><div class="book-title"><?php if($r['gambar']):?><img src="../assets/uploads/<?=e($r['gambar'])?>" alt="Sampul"><?php else:?><span class="cover">📘</span><?php endif;?><b><?=e($r['judul'])?></b></div></td><td><?=e($r['isbn']?:'-')?></td><td><?=e($r['penulis'])?></td><td><span class="tag"><?=e($r['kategori'])?></span></td><td><?=e($r['stok'])?></td><td class="actions"><a href="edit.php?id=<?=$r['id']?>">Edit</a><a class="delete" href="hapus.php?id=<?=$r['id']?>" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a></td></tr><?php endforeach;?>
</tbody></table></div></section>
<?php footer_halaman(); ?>
