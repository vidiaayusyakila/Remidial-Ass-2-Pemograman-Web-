<?php
$data = $data ?? [];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Monitoring CCTV</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Hasil Pemantauan CCTV</h3>

        <div>
            <a href="<?= BASE_URL ?>dashboard" class="btn btn-secondary">
                Kembali ke Dashboard
            </a>

            <a href="<?= BASE_URL ?>monitoring/create" class="btn btn-success">
                + Tambah Data
            </a>
        </div>
    </div>

    <table class="table table-bordered table-hover align-middle">

        <thead class="table-dark">
            <tr>
                <th>Lokasi CCTV</th>
                <th>Waktu Monitoring</th>
                <th>Jumlah Kendaraan</th>
                <th>Status Kemacetan</th>
                <th>Deskripsi</th>
                <th>Foto Bukti</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php if (empty($data)) : ?>
            <tr>
                <td colspan="7" class="text-center">
                    Belum ada data pemantauan.
                </td>
            </tr>
        <?php else : ?>

            <?php foreach ($data as $row) : ?>

                <tr>

                    <td><?= htmlspecialchars($row['lokasi_cctv']) ?></td>

                    <td><?= htmlspecialchars($row['waktu_monitoring']) ?></td>

                    <td><?= htmlspecialchars($row['jumlah_kendaraan']) ?></td>

                    <td>
                        <?php
                        $badgeClass = 'bg-danger';

                        if ($row['status_kemacetan'] === 'Lancar') {
                            $badgeClass = 'bg-success';
                        } elseif ($row['status_kemacetan'] === 'Padat') {
                            $badgeClass = 'bg-warning text-dark';
                        }
                        ?>

                        <span class="badge <?= $badgeClass ?>">
                            <?= htmlspecialchars($row['status_kemacetan']) ?>
                        </span>
                    </td>

                    <td><?= htmlspecialchars($row['deskripsi']) ?></td>

                    <td style="width:180px">

    <?php if (!empty($row['foto_bukti'])) : ?>

        <img
            src="<?= ASSET_URL ?>/Uploads/<?= urlencode($row['foto_bukti']) ?>"
            alt="Foto Bukti"
            class="img-thumbnail mb-2"
            width="120"
        >

        <br>

        <a
            href="<?= ASSET_URL ?>/Uploads/<?= urlencode($row['foto_bukti']) ?>"
            target="_blank"
            class="btn btn-info btn-sm mt-2"
        >
            Lihat File
        </a>

    <?php else : ?>

        <span class="text-muted">
            Tidak ada file
        </span>

    <?php endif; ?>

</td>

                    <td style="width:140px">

                        <a href="<?= BASE_URL ?>monitoring/edit/<?= $row['id'] ?>"
                           class="btn btn-warning btn-sm mb-1">
                            Edit
                        </a>

                        <br>

                        <a href="<?= BASE_URL ?>monitoring/delete/<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>

    </table>

</div>

</body>
</html>