<?php
require_once __DIR__ . '/../config/koneksi.php'; wajib_login(); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $judul=trim($_POST['judul']??'');$penulis=trim($_POST['penulis']??'');$isbn=trim($_POST['isbn']??'');$kategori=trim($_POST['kategori']??'');$stok=max(0,(int)($_POST['stok']??0));$gambar=null;
    if($judul===''||$penulis===''||$kategori==='')$error='Judul, penulis, dan kategori wajib diisi.';
    if(!$error && !empty($_FILES['gambar']['name'])){
        $f=$_FILES['gambar'];$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
        if($f['error']!==UPLOAD_ERR_OK||!in_array($ext,['jpg','jpeg','png','webp'],true)||$f['size']>2*1024*1024)$error='Gambar harus JPG, PNG, WEBP dan maksimal 2 MB.';
        else{$gambar=bin2hex(random_bytes(8)).'.'.$ext;move_uploaded_file($f['tmp_name'],__DIR__.'/../assets/uploads/'.$gambar);}
    }
    if(!$error){$st=$pdo->prepare('INSERT INTO buku(judul,penulis,isbn,kategori,stok,gambar) VALUES(?,?,?,?,?,?)');$st->execute([$judul,$penulis,$isbn,$kategori,$stok,$gambar]);header('Location: buku.php');exit;}
}
header_halaman('Tambah Buku','buku');
?>
<div class="page-title"><div><h1>Tambah Buku</h1><p>Tambahkan koleksi baru ke perpustakaan.</p></div><a class="btn secondary" href="buku.php">← Kembali</a></div>
<section class="panel form-panel"><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post" enctype="multipart/form-data" class="form-grid"><div class="field"><label>Judul Buku *</label><input name="judul" required value="<?=e($_POST['judul']??'')?>"></div><div class="field"><label>Nama Penulis *</label><input name="penulis" required value="<?=e($_POST['penulis']??'')?>"></div><div class="field"><label>ISBN</label><input name="isbn" value="<?=e($_POST['isbn']??'')?>"></div><div class="field"><label>Kategori *</label><input name="kategori" required placeholder="Contoh: Novel"></div><div class="field"><label>Jumlah Stok</label><input type="number" min="0" name="stok" value="<?=e($_POST['stok']??1)?>"></div><div class="field"><label>Upload Sampul Buku</label><input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"></div><div class="form-actions"><button class="btn primary">Simpan Buku</button><a class="btn light" href="buku.php">Batal</a></div></form></section>
<?php footer_halaman(); ?>
