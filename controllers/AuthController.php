<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/Session.php';

/**
 * Authentication Controller
 * Xử lý đăng nhập, đăng ký, đăng xuất
 */
class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Xử lý đăng nhập
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'Vui lòng nhập tên đăng nhập và mật khẩu';
            return false;
        }

        $user = $this->userModel->login($username, $password);
        if ($user) {
            // Lưu full user data vào session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['tendangnhap'],
                'hoten' => $user['hoten'],
                'email' => $user['email'],
                'loaithanhvien' => $user['loaithanhvien']
            ];
            $_SESSION['success'] = 'Đăng nhập thành công';
            return true;
        } else {
            $_SESSION['error'] = 'Tên đăng nhập hoặc mật khẩu không đúng';
            return false;
        }
    }

    /**
     * Xử lý đăng ký
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $data = [
            'tendangnhap' => $_POST['username'] ?? '',
            'matkhau' => $_POST['password'] ?? '',
            'hoten' => $_POST['fullname'] ?? '',
            'email' => $_POST['email'] ?? ''
        ];

        // Validate
        if (empty($data['tendangnhap']) || empty($data['matkhau']) || empty($data['hoten'])) {
            $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin';
            return false;
        }

        if ($this->userModel->register($data)) {
            $_SESSION['success'] = 'Đăng ký thành công, vui lòng đăng nhập';
            return true;
        } else {
            $_SESSION['error'] = 'Tên đăng nhập đã tồn tại';
            return false;
        }
    }

    /**
     * Xử lý đăng xuất
     */
    public function logout() {
        Session::logout();
        $_SESSION['success'] = 'Đăng xuất thành công';
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }
}
?>
