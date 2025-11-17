<?php
require '../config/db.php';
$res = $conn->query('SELECT b.*, k.nama as kategori FROM barang b LEFT JOIN kategori k ON b.kategori_id=k.id ORDER BY b.id DESC')->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Export PDF - Inventaris</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@media print {
  .no-print { display: none; }
}
</style>
</head><body>
<div class="container my-4">
  <h4>Daftar Barang - Export PDF</h4>
  <p>Gunakan Print -> Save as PDF pada browser untuk menyimpan sebagai PDF.</p>
  <table class="table table-bordered">
    <thead><tr><th>ID</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Tanggal</th></tr></thead>
    <tbody>
    <?php foreach($res as $r): ?>
      <tr><td><?php echo $r['id']; ?></td><td><?php echo htmlspecialchars($r['nama']); ?></td><td><?php echo htmlspecialchars($r['kategori']); ?></td><td><?php echo $r['stok']; ?></td><td><?php echo number_format($r['harga'],2,',','.'); ?></td><td><?php echo $r['tanggal_masuk']; ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <div class="no-print">
    <button class="btn btn-primary" onclick="window.print()">Print / Save as PDF</button>
    <a class="btn btn-secondary" href="../index.php">Kembali</a>
  </div>
</div>
</body></html>
