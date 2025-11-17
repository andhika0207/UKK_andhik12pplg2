<?php
require '../config/db.php';

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['tambah'])){
  $nama = trim($_POST['nama']);
  if($nama!=='') {
    $stmt = $conn->prepare('INSERT INTO kategori (nama) VALUES (?)');
    $stmt->bind_param('s',$nama); $stmt->execute();
    header('Location: index.php'); exit;
  }
}

$cats = $conn->query('SELECT * FROM kategori')->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Manajemen Kategori</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container my-4">
  <a href="../index.php" class="btn btn-secondary mb-3">Kembali</a>
  <div class="row">
    <div class="col-md-4">
      <div class="card p-3">
        <h5>Tambah Kategori</h5>
        <form method="post"><input type="hidden" name="tambah" value="1">
          <div class="mb-2"><input name="nama" class="form-control" placeholder="Nama kategori" required></div>
          <button class="btn btn-primary">Tambah</button>
        </form>
      </div>
    </div>
    <div class="col-md-8">
      <table class="table"><thead><tr><th>#</th><th>Nama</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach($cats as $c): ?>
          <tr><td><?php echo $c['id']; ?></td><td><?php echo htmlspecialchars($c['nama']); ?></td>
            <td><a class="btn btn-sm btn-warning" href="edit.php?id=<?php echo $c['id']; ?>">Edit</a>
                <a class="btn btn-sm btn-danger" href="delete.php?id=<?php echo $c['id']; ?>" onclick="return confirm('Hapus kategori?')">Hapus</a></td></tr>
        <?php endforeach; ?>
      </tbody></table>
    </div>
  </div>
</div>
</body></html>
