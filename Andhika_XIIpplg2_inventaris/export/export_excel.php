<?php
require '../config/db.php';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=inventaris_export.csv');
$out = fopen('php://output','w');
fputcsv($out, ['ID','Nama','Kategori','Stok','Harga','Tanggal Masuk']);
$res = $conn->query('SELECT b.*, k.nama as kategori FROM barang b LEFT JOIN kategori k ON b.kategori_id=k.id ORDER BY b.id DESC');
while($r = $res->fetch_assoc()){
    fputcsv($out, [$r['id'],$r['nama'],$r['kategori'],$r['stok'],$r['harga'],$r['tanggal_masuk']]);
}
fclose($out);
exit;
