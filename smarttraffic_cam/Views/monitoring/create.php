<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="card shadow-sm col-md-8 mx-auto">
        <div class="card-header bg-success text-white"><h5>Form Catat Hasil Monitoring</h5></div>
        <div class="card-body">
            <?php if(!empty($error)): ?> <div class="alert alert-danger"><?= $error ?></div> <?php endif; ?>
            <form action="<?= BASE_URL ?>/monitoring/create" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Lokasi CCTV</label>
                    <input type="text" name="lokasi_cctv" class="form-control" placeholder="Contoh: Simpang Lima" required>
                </div>
                <div class="mb-3">
                    <label>Waktu Monitoring</label>
                    <input type="datetime-local" name="waktu_monitoring" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Jumlah Kendaraan</label>
                    <input type="number" name="jumlah_kendaraan" class="form-control" min="0" required>
                    <small class="text-muted">*Status kalkulasi otomatis: 0-20 Lancar, 21-50 Padat, >50 Macet</small>
                </div>
                <div class="mb-3">
                    <label>Deskripsi Kondisi Jalan</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Unggah Tangkapan Layar CCTV (Format: png, jpg, jpeg)</label>
                    <input type="file" name="foto_bukti" class="form-control" accept="image/*" required>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="<?= BASE_URL ?>/monitoring" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>