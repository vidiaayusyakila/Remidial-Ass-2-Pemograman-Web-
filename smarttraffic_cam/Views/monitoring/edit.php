<?php

$item = $item ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="card shadow-sm col-md-8 mx-auto">
        <div class="card-header bg-warning text-dark"><h5>Edit Data Monitoring</h5></div>
        <div class="card-body">
            <form action="<?= BASE_URL ?>/monitoring/edit/<?= $item['id'] ?? '' ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Lokasi CCTV</label>
                    <input type="text" name="lokasi_cctv" class="form-control" value="<?= htmlspecialchars($item['lokasi_cctv'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label>Waktu Monitoring</label>
                    <input type="datetime-local" name="waktu_monitoring" class="form-control" value="<?= isset($item['waktu_monitoring']) ? date('Y-m-d\TH:i', strtotime($item['waktu_monitoring'])) : '' ?>" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah Kendaraan</label>
                    <input type="number" name="jumlah_kendaraan" class="form-control" value="<?= $item['jumlah_kendaraan'] ?? '' ?>" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required><?= htmlspecialchars($item['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label>File Bukti Saat Ini: </label> <span class="text-info"><?= $item['foto_bukti'] ?? '' ?></span><br>
                    <label class="mt-2">Ganti File Bukti Baru (Kosongkan jika tidak ingin mengubah)</label>
                    <input type="file" name="foto_bukti" class="form-control" accept="image/*">
                </div>
                <div class="d-flex justify-content-between">
                    <a href="<?= BASE_URL ?>/monitoring" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>