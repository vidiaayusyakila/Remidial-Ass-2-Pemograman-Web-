<?php

class MonitoringController
{
    private $monitoringModel;
    private $uploadDir;

    public function __construct()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }

        $this->monitoringModel = new MonitoringModel();

        $this->uploadDir = __DIR__ . '/../Uploads/';

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }

    public function index()
    {
        $data = $this->monitoringModel->getAllByUserId(
            $_SESSION['user']['id']
        );

        require_once 'Views/monitoring/index.php';
    }

    private function hitungStatus($jumlah)
    {
        if ($jumlah >= 0 && $jumlah <= 20) {
            return 'Lancar';
        }

        if ($jumlah >= 21 && $jumlah <= 50) {
            return 'Padat';
        }

        return 'Macet';
    }

    public function create()
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $lokasi = trim($_POST['lokasi_cctv']);
            $waktu = trim($_POST['waktu_monitoring']);
            $jumlah = (int) $_POST['jumlah_kendaraan'];
            $deskripsi = trim($_POST['deskripsi']);

            $filename = '';

            // Validasi form
            if (
                empty($lokasi) ||
                empty($waktu) ||
                empty($deskripsi)
            ) {
                $error = 'Semua data wajib diisi!';
            }

            // Upload file
            if (empty($error)) {

                if (
                    isset($_FILES['foto_bukti']) &&
                    $_FILES['foto_bukti']['error'] === UPLOAD_ERR_OK
                ) {

                    $ext = strtolower(
                        pathinfo(
                            $_FILES['foto_bukti']['name'],
                            PATHINFO_EXTENSION
                        )
                    );

                    $allowed = ['jpg', 'jpeg', 'png'];

                    if (!in_array($ext, $allowed)) {

                        $error = 'File harus JPG, JPEG, atau PNG!';

                    } else {

                        $filename = time() . '_' . uniqid() . '.' . $ext;

                        $targetFile =
                            $this->uploadDir . $filename;

                        if (
                            !move_uploaded_file(
                                $_FILES['foto_bukti']['tmp_name'],
                                $targetFile
                            )
                        ) {
                            $error = 'Gagal upload file!';
                        }
                    }

                } else {

                    $error = 'Foto bukti wajib diupload!';
                }
            }

            if (empty($error)) {

                $status =
                    $this->hitungStatus($jumlah);

                $this->monitoringModel->insert([
                    'user_id' => $_SESSION['user']['id'],
                    'lokasi_cctv' => $lokasi,
                    'waktu_monitoring' => $waktu,
                    'jumlah_kendaraan' => $jumlah,
                    'status_kemacetan' => $status,
                    'deskripsi' => $deskripsi,
                    'foto_bukti' => $filename
                ]);

                header('Location: ' . BASE_URL . 'monitoring');
                exit;
            }
        }

        require_once 'Views/monitoring/create.php';
    }

    public function edit($id)
    {
        $item = $this->monitoringModel->findById($id);

        if (
            !$item ||
            $item['user_id'] != $_SESSION['user']['id']
        ) {
            die('Data tidak ditemukan atau akses ditolak.');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $lokasi = trim($_POST['lokasi_cctv']);
            $waktu = trim($_POST['waktu_monitoring']);
            $jumlah = (int) $_POST['jumlah_kendaraan'];
            $deskripsi = trim($_POST['deskripsi']);

            $filename = $item['foto_bukti'];

            // Jika upload file baru
            if (
                isset($_FILES['foto_bukti']) &&
                $_FILES['foto_bukti']['error'] === UPLOAD_ERR_OK
            ) {

                $ext = strtolower(
                    pathinfo(
                        $_FILES['foto_bukti']['name'],
                        PATHINFO_EXTENSION
                    )
                );

                $allowed = ['jpg', 'jpeg', 'png'];

                if (in_array($ext, $allowed)) {

                    // Hapus file lama
                    $oldFile =
                        $this->uploadDir .
                        $item['foto_bukti'];

                    if (
                        !empty($item['foto_bukti']) &&
                        file_exists($oldFile)
                    ) {
                        unlink($oldFile);
                    }

                    $filename =
                        time() .
                        '_' .
                        uniqid() .
                        '.' .
                        $ext;

                    $targetFile =
                        $this->uploadDir .
                        $filename;

                    if (
                        !move_uploaded_file(
                            $_FILES['foto_bukti']['tmp_name'],
                            $targetFile
                        )
                    ) {
                        $error =
                            'Gagal upload file baru!';
                    }

                } else {

                    $error =
                        'File harus JPG, JPEG, atau PNG!';
                }
            }

            if (empty($error)) {

                $status =
                    $this->hitungStatus($jumlah);

                $this->monitoringModel->update(
                    $id,
                    [
                        'lokasi_cctv' => $lokasi,
                        'waktu_monitoring' => $waktu,
                        'jumlah_kendaraan' => $jumlah,
                        'status_kemacetan' => $status,
                        'deskripsi' => $deskripsi,
                        'foto_bukti' => $filename
                    ]
                );

                header('Location: ' . BASE_URL . 'monitoring');
                exit;
            }
        }

        require_once 'Views/monitoring/edit.php';
    }

    public function delete($id)
    {
        $item =
            $this->monitoringModel->findById($id);

        if (
            $item &&
            $item['user_id'] ==
            $_SESSION['user']['id']
        ) {

            $file =
                $this->uploadDir .
                $item['foto_bukti'];

            if (
                !empty($item['foto_bukti']) &&
                file_exists($file)
            ) {
                unlink($file);
            }

            $this->monitoringModel->delete($id);
        }

        header('Location: ' . BASE_URL . 'monitoring');
        exit;
    }
}