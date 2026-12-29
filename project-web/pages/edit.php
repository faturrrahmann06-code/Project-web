<?php
require_once __DIR__ . '/../config/koneksi.php'; wajib_login();
$id=(int)($_GET['id']??0);$st=$pdo->prepare('SELECT * FROM buku WHERE id=?');$st->execute([$id]);$buku=$st->fetch();
if(!$buku){header('Location: buku.php');exit;}$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $judul=trim($_POST['judul']??'');$penulis=trim($_POST['penulis']??'');$isbn=trim($_POST['isbn']??'');$kategori=trim($_POST['kategori']??'');$stok=max(0,(int)($_POST['stok']??0));$gambar=$buku['gambar'];
    if($judul===''||$penulis===''||$kategori==='')$error='Judul, penulis, dan kategori wajib diisi.';
    if(!$error&&!empty($_FILES['gambar']['name'])){$f=$_FILES['gambar'];$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));if($f['error']!==UPLOAD_ERR_OK||!in_array($ext,['jpg','jpeg','png','webp'],true)||$f['size']>2097152)$error='File gambar tidak valid atau lebih dari 2 MB.';else{$gambar=bin2hex(random_bytes(8)).'.'.$ext;move_uploaded_file($f['tmp_name'],__DIR__.'/../assets/uploads/'.$gambar);if($buku['gambar']&&is_file(__DIR__.'/../assets/uploads/'.$buku['gambar']))unlink(__DIR__.'/../assets/uploads/'.$buku['gambar']);}}
    if(!$error){$up=$pdo->prepare('UPDATE buku SET judul=?,penulis=?,isbn=?,kategori=?,stok=?,gambar=? WHERE id=?');$up->execute([$judul,$penulis,$isbn,$kategori,$stok,$gambar,$id]);header('Location: buku.php');exit;}
}
header_halaman('Edit Buku','buku');
?>
<div class="page-title"><div><h1>Edit Buku</h1><p>Ubah informasi koleksi buku.</p></div><a class="btn secondary" href="buku.php">← Kembali</a></div>
<section class="panel form-panel"><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post" enctype="multipart/form-data" class="form-grid"><div class="field"><label>Judul Buku *</label><input name="judul" required value="<?=e($_POST['judul']??$buku['judul'])?>"></div><div class="field"><label>Nama Penulis *</label><input name="penulis" required value="<?=e($_POST['penulis']??$buku['penulis'])?>"></div><div class="field"><label>ISBN</label><input name="isbn" value="<?=e($_POST['isbn']??$buku['isbn'])?>"></div><div class="field"><label>Kategori *</label><input name="kategori" required value="<?=e($_POST['kategori']??$buku['kategori'])?>"></div><div class="field"><label>Stok</label><input type="number" min="0" name="stok" value="<?=e($_POST['stok']??$buku['stok'])?>"></div><div class="field"><label>Ganti Sampul</label><input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"></div><div class="form-actions"><button class="btn primary">Simpan Perubahan</button><a class="btn light" href="buku.php">Batal</a></div></form></section>
<?php footer_halaman(); ?>
