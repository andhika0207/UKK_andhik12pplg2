<?php
require '../config/db.php';
$id = intval($_GET['id'] ?? 0);
if(!$id) die('ID tidak valid');
$errors = [];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nama = trim($_POST['nama']);
  $kategori = $_POST['kategori_id']?:null;
  $stok = intval($_POST['stok']);
  $harga = floatval($_POST['harga']);
  $tanggal = $_POST['tanggal']?:null;

  if($nama==='') $errors[] = 'Nama barang tidak boleh kosong';
  if($stok < 0) $errors[] = 'Stok tidak boleh negatif';
  if($harga < 0) $errors[] = 'Harga tidak boleh negatif';

  if(empty($errors)){
    $stmt = $conn->prepare('UPDATE barang SET nama=?, kategori_id=?, stok=?, harga=?, tanggal_masuk=? WHERE id=?');
    $stmt->bind_param('siidsi',$nama,$kategori,$stok,$harga,$tanggal,$id);
    $stmt->execute();
    header('Location: ../index.php?msg=' . urlencode('Barang berhasil diubah')); exit;
  }
}

$row = $conn->query('SELECT * FROM barang WHERE id='.$id)->fetch_assoc();
$cats = $conn->query('SELECT * FROM kategori')->fetch_all(MYSQLI_ASSOC);
if(!$row) die('Barang tidak ditemukan');
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container my-4">
  <a href="../index.php" class="btn btn-secondary mb-3">Kembali</a>
  <div class="card p-3">
    <h4>Edit Barang</h4>
    <?php if($errors): ?><div class="alert alert-danger"><ul><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div><?php endif; ?>
    <form method="post">
      <div class="mb-2"><label>Nama</label><input name="nama" class="form-control" value="<?php echo htmlspecialchars($row['nama']); ?>" required></div>
      <div class="mb-2"><label>Kategori</label><select name="kategori_id" class="form-control"><option value="">-- pilih --</option><?php foreach($cats as $c) echo '<option value="'.$c['id'].'" '.($row['kategori_id']==$c['id']?'selected':'').'>'.htmlspecialchars($c['nama']).'</option>'; ?></select></div>
      <div class="mb-2"><label>Stok</label><input name="stok" type="number" class="form-control" value="<?php echo $row['stok']; ?>" required></div>
      <div class="mb-2"><label>Harga</label><input name="harga" type="number" step="0.01" class="form-control" value="<?php echo $row['harga']; ?>" required></div>
      <div class="mb-2"><label>Tanggal Masuk</label><input name="tanggal" type="date" class="form-control" value="<?php echo $row['tanggal_masuk']; ?>"></div>
      <button class="btn btn-primary">Simpan Perubahan</button>
    </form>
  </div>
</div>
</body></html>
