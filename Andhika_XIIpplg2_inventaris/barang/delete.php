<?php
require '../config/db.php';
$id = intval($_GET['id'] ?? 0);
if($id){
  $conn->query('DELETE FROM barang WHERE id='.$id);
}
header('Location: ../index.php?msg=' . urlencode('Barang berhasil dihapus'));
exit;
