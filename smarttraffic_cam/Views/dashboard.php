<?php

$user = $user ?? [];
$stats = $stats ?? [];
$latestData = $latestData ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Smart Traffic Cam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Smart Traffic Cam</a>
        <div class="navbar-nav ms-auto">
            <span class="navbar-text me-3 text-light">Halo, <strong><?= htmlspecialchars($user['nama'] ?? 'User') ?></strong></span>
            <a class="btn btn-sm btn-danger" href="<?= BASE_URL ?>/auth/logout">Logout</a>
        </div>
    </div>
</nav>
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h3>Dashboard Sistem</h3>
            <a href="<?= BASE_URL ?>/monitoring" class="btn btn-primary mt-2">Kelola Data Monitoring CCTV</a>
        </div>
    </div>
    
    <div class="row text-center mb-4">
        <div class="col-md-3"><div class="card bg-info text-white p-3"><h5>Total Data</h5><h2><?= $stats['total'] ?? 0 ?></h2></div></div>
        <div class="col-md-3"><div class="card bg-success text-white p-3"><h5>Status Lancar</h5><h2><?= $stats['lancar'] ?? 0 ?></h2></div></div>
        <div class="col-md-3"><div class="card bg-warning text-dark p-3"><h5>Status Padat</h5><h2><?= $stats['padat'] ?? 0 ?></h2></div></div>
        <div class="col-md-3"><div class="card bg-danger text-white p-3"><h5>Status Macet</h5><h2><?= $stats['macet'] ?? 0 ?></h2></div></div>
    </div>

    <h4>5 Monitoring Terakhir</h4>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Lokasi</th>
                    <th>Waktu</th>
                    <th>Jumlah Kendaraan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($latestData as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['lokasi_cctv']) ?></td>
                    <td><?= $row['waktu_monitoring'] ?></td>
                    <td><?= $row['jumlah_kendaraan'] ?></td>
                    <td><span class="badge bg-<?= $row['status_kemacetan'] == 'Lancar' ? 'success' : ($row['status_kemacetan'] == 'Padat' ? 'warning text-dark' : 'danger') ?>"><?= $row['status_kemacetan'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>