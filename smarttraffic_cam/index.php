<?php
require_once 'config.php';

// Perbaikan: Bersihkan tanda '/' baik di awal maupun di akhir parameter 'url'
$url = isset($_GET['url']) ? trim($_GET['url'], '/') : 'dashboard';
$url = explode('/', $url);

$page = $url[0];
$action = isset($url[1]) ? $url[1] : 'index';
$id = isset($url[2]) ? $url[2] : null;

// ... sisa kode routing map ke bawah tetap sama ...

if ($page === 'auth') {
    $controller = new AuthController();
    if ($action === 'login') $controller->login();
    elseif ($action === 'register') $controller->register();
    elseif ($action === 'logout') $controller->logout();
} elseif ($page === 'dashboard') {
    $controller = new DashboardController();
    $controller->index();
} elseif ($page === 'monitoring') {
    $controller = new MonitoringController();
    if ($action === 'index') $controller->index();
    elseif ($action === 'create') $controller->create();
    elseif ($action === 'edit') $controller->edit($id);
    elseif ($action === 'delete') $controller->delete($id);
} else {
    http_response_code(404);
    echo "<h1>404 Halaman Tidak Ditemukan</h1>";
}