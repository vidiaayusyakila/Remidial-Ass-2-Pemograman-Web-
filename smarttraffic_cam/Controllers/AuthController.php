<?php
class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function register() {
        if (isset($_SESSION['user'])) header('Location: ' . BASE_URL . '/dashboard');
        
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            if (empty($nama) || empty($email) || empty($password)) {
                $error = "Semua field wajib diisi!";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Format email tidak valid!";
            } elseif (strlen($password) < 6) {
                $error = "Password minimal harus 6 karakter!";
            } else {
                if ($this->userModel->findByEmail($email)) {
                    $error = "Email sudah terdaftar!";
                } else {
                    $this->userModel->register($nama, $email, $password);
                    header('Location: ' . BASE_URL . '/auth/login');
                    exit;
                }
            }
        }
        require_once 'Views/auth/register.php';
    }

    public function login() {
        if (isset($_SESSION['user'])) header('Location: ' . BASE_URL . '/dashboard');

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $user = $this->userModel->findByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                header('Location: ' . BASE_URL . '/dashboard');
                exit;
            } else {
                $error = "Email atau password salah!";
            }
        }
        require_once 'Views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . '/auth/login');
        exit;
    }
}