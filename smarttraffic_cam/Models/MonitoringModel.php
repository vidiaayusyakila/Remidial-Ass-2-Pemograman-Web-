<?php
class MonitoringModel {
    private $db;

    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }

    public function getAllByUserId($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM monitoring WHERE user_id = ? ORDER BY waktu_monitoring DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getLatestByUserId($user_id, $limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM monitoring WHERE user_id = ? ORDER BY waktu_monitoring DESC LIMIT ?");
        $stmt->bindValue(1, $user_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getStatsByUserId($user_id) {
        $stmt = $this->db->prepare("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status_kemacetan = 'Lancar' THEN 1 ELSE 0 END) as lancar,
                SUM(CASE WHEN status_kemacetan = 'Padat' THEN 1 ELSE 0 END) as padat,
                SUM(CASE WHEN status_kemacetan = 'Macet' THEN 1 ELSE 0 END) as macet
            FROM monitoring WHERE user_id = ?
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM monitoring WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function insert($data) {
        $stmt = $this->db->prepare("INSERT INTO monitoring (user_id, lokasi_cctv, waktu_monitoring, jumlah_kendaraan, status_kemacetan, deskripsi, foto_bukti) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['user_id'], $data['lokasi_cctv'], $data['waktu_monitoring'],
            $data['jumlah_kendaraan'], $data['status_kemacetan'], $data['deskripsi'], $data['foto_bukti']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE monitoring SET lokasi_cctv = ?, waktu_monitoring = ?, jumlah_kendaraan = ?, status_kemacetan = ?, deskripsi = ?, foto_bukti = ? WHERE id = ?");
        return $stmt->execute([
            $data['lokasi_cctv'], $data['waktu_monitoring'], $data['jumlah_kendaraan'],
            $data['status_kemacetan'], $data['deskripsi'], $data['foto_bukti'], $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM monitoring WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Untuk kebutuhan API Global
    public function apiGetAll() {
        $stmt = $this->db->query("SELECT * FROM monitoring ORDER BY waktu_monitoring DESC");
        return $stmt->fetchAll();
    }
}