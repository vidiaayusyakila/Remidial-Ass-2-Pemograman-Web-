<?php
class DashboardController {
    private $monitoringModel;

    public function __construct() {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
        $this->monitoringModel = new MonitoringModel();
    }

    public function index() {
        $user = $_SESSION['user'];
        $stats = $this->monitoringModel->getStatsByUserId($user['id']);
        $latestData = $this->monitoringModel->getLatestByUserId($user['id']);
        require_once 'Views/dashboard.php';
    }
}