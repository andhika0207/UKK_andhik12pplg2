<?php
require '../config/db.php';
$id = intval($_GET['id'] ?? 0);
if(!$id) die('ID tidak valid');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nama = trim($_POST['nama']);
  if($nama!==''){
    $stmt = $conn->prepare('UPDATE kategori SET nama=? WHERE id=?');
    $stmt->bind_param('si',$nama,$id); $stmt->execute();
    header('Location: index.php'); exit;
  }
}
$row = $conn->query('SELECT * FROM kategori WHERE id='.$id)->fetch_assoc();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit Kategori</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container my-4">
  <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>
  <div class="card p-3">
    <h5>Edit Kategori</h5>
    <form method="post"><div class="mb-2"><input name="nama" class="form-control" value="<?php echo htmlspecialchars($row['nama']); ?>" required></div><button class="btn btn-primary">Simpan</button></form>
  </div>
</div>
</body></html>
