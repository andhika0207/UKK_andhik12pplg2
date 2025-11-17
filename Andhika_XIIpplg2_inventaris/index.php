<?php
require 'config/db.php';

// handle search, filter & pagination
 $q = $_GET['q'] ?? '';
 $kat = $_GET['kategori'] ?? '';
 $page = max(1, intval($_GET['page'] ?? 1));
 $perPage = 10;
 $offset = ($page - 1) * $perPage;

 $where = [];
 $params = [];
 $types = '';

// filter nama
if ($q !== '') {
    $where[] = "b.nama LIKE ?";
    $params[] = "%$q%";
    $types .= 's';
}
// filter kategori
if ($kat !== '') {
    $where[] = "b.kategori_id = ?";
    $params[] = $kat;
    $types .= 'i';
}

 $where_sql = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// ==========================
// Hitung total data
// ==========================
 $sql_count = "SELECT COUNT(*) as c FROM barang b $where_sql";
 $stmt = $conn->prepare($sql_count);
if ($types !== '') {
    $bind = array_merge([$types], $params);
    $refs = [];
    foreach ($bind as $key => $value) {
        $refs[$key] = &$bind[$key];
    }
    call_user_func_array([$stmt, 'bind_param'], $refs);
}
 $stmt->execute();
 $total = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
 $pages = max(1, ceil($total / $perPage));

// ==========================
// Ambil data barang
// ==========================
 $sql = "SELECT b.*, k.nama as kategori 
        FROM barang b 
        LEFT JOIN kategori k ON b.kategori_id = k.id 
        $where_sql 
        ORDER BY b.id DESC 
        LIMIT ? OFFSET ?";

 $stmt = $conn->prepare($sql);
 $params2 = $params;
 $types2 = $types . 'ii';
 $params2[] = $perPage;
 $params2[] = $offset;

 $bind = array_merge([$types2], $params2);
 $refs = [];
foreach ($bind as $key => $value) {
    $refs[$key] = &$bind[$key];
}
call_user_func_array([$stmt, 'bind_param'], $refs);

 $stmt->execute();
 $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// ==========================
// Ambil kategori untuk filter
// ==========================
 $cats = $conn->query('SELECT * FROM kategori ORDER BY nama')->fetch_all(MYSQLI_ASSOC);

// ==========================
// Ambil data stok per kategori untuk grafik
// ==========================
 $sql_stok = "SELECT k.nama as kategori, SUM(b.stok) as total_stok 
             FROM barang b 
             LEFT JOIN kategori k ON b.kategori_id = k.id 
             GROUP BY k.id 
             ORDER BY k.nama";
 $stok_data = $conn->query($sql_stok)->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inventaris Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <style>
    :root {
      --primary-color: #4361ee;
      --secondary-color: #3f37c9;
      --accent-color: #4cc9f0;
      --light-color: #f8f9fa;
      --dark-color: #212529;
      --success-color: #06ffa5;
      --danger-color: #ff006e;
    }
    
    body {
      background-color: #f0f2f5;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
    }
    
    .navbar {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .navbar-brand {
      font-weight: 700;
      font-size: 1.5rem;
      color: white !important;
      letter-spacing: 1px;
    }
    
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      transition: transform 0.3s ease;
    }
    
    .card:hover {
      transform: translateY(-5px);
    }
    
    .card-header {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      font-weight: 600;
      border-bottom: none;
      padding: 1rem 1.5rem;
    }
    
    .btn {
      border-radius: 8px;
      font-weight: 500;
      padding: 0.5rem 1.2rem;
      transition: all 0.3s ease;
      border: none;
    }
    
    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }
    
    .btn-primary:hover {
      background-color: var(--secondary-color);
      border-color: var(--secondary-color);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(67, 97, 238, 0.3);
    }
    
    .btn-warning {
      background-color: #ff9e00;
      color: white;
    }
    
    .btn-warning:hover {
      background-color: #e68a00;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(255, 158, 0, 0.3);
    }
    
    .btn-danger {
      background-color: var(--danger-color);
    }
    
    .btn-danger:hover {
      background-color: #d4005e;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(255, 0, 110, 0.3);
    }
    
    .btn-success {
      background-color: var(--success-color);
      color: #333;
    }
    
    .btn-success:hover {
      background-color: #00d98a;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(6, 255, 165, 0.3);
    }
    
    .table {
      border-radius: 10px;
      overflow: hidden;
    }
    
    .table thead th {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      border: none;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .table tbody tr {
      transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
      background-color: rgba(67, 97, 238, 0.05);
      transform: scale(1.01);
    }
    
    .form-control, .form-select {
      border-radius: 8px;
      border: 1px solid #ddd;
      padding: 0.7rem;
      transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
    }
    
    .pagination {
      margin-top: 2rem;
    }
    
    .page-link {
      border-radius: 8px;
      margin: 0 3px;
      color: var(--primary-color);
      border: 1px solid #ddd;
      transition: all 0.3s ease;
    }
    
    .page-item.active .page-link {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }
    
    .page-link:hover {
      background-color: rgba(67, 97, 238, 0.1);
      transform: translateY(-2px);
    }
    
    .alert {
      border-radius: 10px;
      border: none;
      padding: 1rem 1.5rem;
    }
    
    .alert-success {
      background-color: rgba(6, 255, 165, 0.2);
      color: #00a854;
    }
    
    .chart-container {
      position: relative;
      height: 300px;
      margin-top: 2rem;
      padding: 1rem;
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }
    
    .section-title {
      font-weight: 700;
      color: var(--dark-color);
      margin-bottom: 1.5rem;
      position: relative;
      padding-bottom: 0.5rem;
    }
    
    .section-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 50px;
      height: 3px;
      background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
      border-radius: 2px;
    }
    
    .stats-card {
      background: linear-gradient(135deg, #f5f7fa, #e4e8f0);
      border-radius: 15px;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s ease;
    }
    
    .stats-card:hover {
      transform: translateY(-5px);
    }
    
    .stats-card .stats-icon {
      font-size: 2.5rem;
      color: var(--primary-color);
      margin-bottom: 1rem;
    }
    
    .stats-card h5 {
      font-weight: 700;
      color: var(--dark-color);
      margin-bottom: 0.5rem;
    }
    
    .stats-card p {
      color: #6c757d;
      margin: 0;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="bi bi-box-seam me-2"></i>Inventaris
    </a>
    <div class="d-flex gap-2">
      <a class="btn btn-light btn-sm" href="barang/tambah.php">
        <i class="bi bi-plus-circle me-1"></i>Tambah Barang
      </a>
      <a class="btn btn-outline-light btn-sm" href="kategori/index.php">
        <i class="bi bi-tags me-1"></i>Kategori
      </a>
      <a class="btn btn-success btn-sm" href="export/export_excel.php">
        <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
      </a>
      <a class="btn btn-danger btn-sm" href="export/export_pdf.php" target="_blank">
        <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
      </a>
    </div>
  </div>
</nav>

<div class="container my-4">
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="stats-card text-center">
        <div class="stats-icon">
          <i class="bi bi-box"></i>
        </div>
        <h5><?= $total ?></h5>
        <p>Total Barang</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card text-center">
        <div class="stats-icon">
          <i class="bi bi-tags"></i>
        </div>
        <h5><?= count($cats) ?></h5>
        <p>Kategori</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card text-center">
        <div class="stats-icon">
          <i class="bi bi-currency-dollar"></i>
        </div>
        <h5>Rp <?= number_format(array_sum(array_column($res, 'harga')), 0, ',', '.') ?></h5>
        <p>Total Nilai (Halaman)</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card text-center">
        <div class="stats-icon">
          <i class="bi bi-bar-chart"></i>
        </div>
        <h5><?= $pages ?></h5>
        <p>Total Halaman</p>
      </div>
    </div>
  </div>
  
  <div class="card p-4">
    <h4 class="section-title">Daftar Barang</h4>
    
    <form class="row g-3 mb-4" method="get">
      <div class="col-md-5">
        <div class="input-group">
          <span class="input-group-text bg-primary text-white border-0">
            <i class="bi bi-search"></i>
          </span>
          <input name="q" value="<?= htmlspecialchars($q) ?>" class="form-control border-start-0" placeholder="Cari nama barang...">
        </div>
      </div>
      <div class="col-md-4">
        <select name="kategori" class="form-select">
          <option value="">-- Semua Kategori --</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $kat == $c['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <button class="btn btn-primary w-100">
          <i class="bi bi-funnel me-1"></i>Filter
        </button>
      </div>
    </form>

    <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div>
          <?= htmlspecialchars($_GET['msg']) ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Tanggal Masuk</th>
            <th width="120">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php if (count($res)): ?>
          <?php foreach ($res as $r): ?>
            <tr>
              <td><span class="badge bg-primary"><?= $r['id'] ?></span></td>
              <td><?= htmlspecialchars($r['nama']) ?></td>
              <td><?= htmlspecialchars($r['kategori'] ?? '-') ?></td>
              <td>
                <span class="badge <?= $r['stok'] > 10 ? 'bg-success' : ($r['stok'] > 5 ? 'bg-warning' : 'bg-danger') ?>">
                  <?= $r['stok'] ?>
                </span>
              </td>
              <td>Rp <?= number_format($r['harga'], 0, ',', '.') ?></td>
              <td><?= htmlspecialchars($r['tanggal_masuk']) ?></td>
              <td>
                <div class="btn-group" role="group">
                  <a class="btn btn-sm btn-warning" href="barang/edit.php?id=<?= $r['id'] ?>">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a class="btn btn-sm btn-danger" href="barang/delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Hapus barang ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center py-4">
              <div class="text-muted">
                <i class="bi bi-inbox display-1 d-block"></i>
                Tidak ada data barang
              </div>
            </td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- pagination -->
    <nav>
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <li class="page-item <?= $i == $page ? 'active' : '' ?>">
            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  </div>
  
  <div class="chart-container">
    <h5 class="section-title">Grafik Stok per Kategori</h5>
    <canvas id="stokChart"></canvas>
  </div>
</div>

<script>
  // Data untuk grafik
  const stokData = <?= json_encode($stok_data) ?>;
  
  // Ekstrak label dan data
  const labels = stokData.map(item => item.kategori);
  const data = stokData.map(item => parseInt(item.total_stok));
  
  // Buat grafik
  const ctx = document.getElementById('stokChart').getContext('2d');
  const stokChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Total Stok',
        data: data,
        backgroundColor: [
          'rgba(67, 97, 238, 0.7)',
          'rgba(76, 201, 240, 0.7)',
          'rgba(255, 158, 0, 0.7)',
          'rgba(255, 0, 110, 0.7)',
          'rgba(6, 255, 165, 0.7)',
          'rgba(131, 56, 236, 0.7)',
          'rgba(252, 196, 25, 0.7)',
          'rgba(40, 180, 99, 0.7)'
        ],
        borderColor: [
          'rgba(67, 97, 238, 1)',
          'rgba(76, 201, 240, 1)',
          'rgba(255, 158, 0, 1)',
          'rgba(255, 0, 110, 1)',
          'rgba(6, 255, 165, 1)',
          'rgba(131, 56, 236, 1)',
          'rgba(252, 196, 25, 1)',
          'rgba(40, 180, 99, 1)'
        ],
        borderWidth: 1,
        borderRadius: 5
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          backgroundColor: 'rgba(0, 0, 0, 0.7)',
          titleFont: {
            size: 14,
            weight: 'bold'
          },
          bodyFont: {
            size: 13
          },
          padding: 10,
          cornerRadius: 5
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0, 0, 0, 0.05)'
          },
          ticks: {
            font: {
              size: 12
            }
          }
        },
        x: {
          grid: {
            display: false
          },
          ticks: {
            font: {
              size: 12
            }
          }
        }
      }
    }
  });
</script>
</body>
</html>