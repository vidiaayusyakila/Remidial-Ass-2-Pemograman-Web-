<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With");

chdir(dirname(__DIR__)); 

require_once 'config.php'; 

$model = new MonitoringModel();


$method = $_SERVER['REQUEST_METHOD'];
$uri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$id = (isset($uri[3]) && is_numeric($uri[3])) ? intval($uri[3]) : null;

switch($method) {
    case 'GET':
        if ($id) {
            $data = $model->findById($id);
            if ($data) {
                echo json_encode(["status" => true, "data" => $data]);
            } else {
                http_response_code(404);
                echo json_encode(["status" => false, "message" => "Data tidak ditemukan."]);
            }
        } else {
            $data = $model->apiGetAll();
            echo json_encode(["status" => true, "data" => $data]);
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if (!isset($input['user_id'], $input['lokasi_cctv'], $input['jumlah_kendaraan'])) {
            http_response_code(400);
            echo json_encode(["status" => false, "message" => "Data input tidak lengkap."]);
            break;
        }
        
        // Penentuan status logika internal API
        $jumlah = intval($input['jumlah_kendaraan']);
        $status = ($jumlah <= 20) ? 'Lancar' : (($jumlah <= 50) ? 'Padat' : 'Macet');

        $payload = [
            'user_id' => $input['user_id'],
            'lokasi_cctv' => $input['lokasi_cctv'],
            'waktu_monitoring' => $input['waktu_monitoring'] ?? date('Y-m-d H:i:s'),
            'jumlah_kendaraan' => $jumlah,
            'status_kemacetan' => $status,
            'deskripsi' => $input['deskripsi'] ?? '',
            'foto_bukti' => $input['foto_bukti'] ?? 'default.png'
        ];

        if ($model->insert($payload)) {
            echo json_encode(["status" => true, "message" => "Data monitoring berhasil ditambahkan via API."]);
        }
        break;

    case 'PUT':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["status" => false, "message" => "ID tidak disertakan."]);
            break;
        }
        $existing = $model->findById($id);
        if (!$existing) {
            http_response_code(404);
            echo json_encode(["status" => false, "message" => "Data tidak ditemukan."]);
            break;
        }

        $input = json_decode(file_get_contents("php://input"), true);
        $jumlah = isset($input['jumlah_kendaraan']) ? intval($input['jumlah_kendaraan']) : $existing['jumlah_kendaraan'];
        $status = ($jumlah <= 20) ? 'Lancar' : (($jumlah <= 50) ? 'Padat' : 'Macet');

        $payload = [
            'lokasi_cctv' => $input['lokasi_cctv'] ?? $existing['lokasi_cctv'],
            'waktu_monitoring' => $input['waktu_monitoring'] ?? $existing['waktu_monitoring'],
            'jumlah_kendaraan' => $jumlah,
            'status_kemacetan' => $status,
            'deskripsi' => $input['deskripsi'] ?? $existing['deskripsi'],
            'foto_bukti' => $input['foto_bukti'] ?? $existing['foto_bukti']
        ];

        if ($model->update($id, $payload)) {
            echo json_encode(["status" => true, "message" => "Data monitoring ID $id berhasil diperbarui."]);
        }
        break;

    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["status" => false, "message" => "ID tidak disertakan."]);
            break;
        }
        $existing = $model->findById($id);
        if ($existing) {
            if (file_exists('../Uploads/' . $existing['foto_bukti'])) {
                unlink('../Uploads/' . $existing['foto_bukti']);
            }
            $model->delete($id);
            echo json_encode(["status" => true, "message" => "Data monitoring ID $id berhasil dihapus."]);
        } else {
            http_response_code(404);
            echo json_encode(["status" => false, "message" => "Data tidak ditemukan."]);
        }
        break;
}