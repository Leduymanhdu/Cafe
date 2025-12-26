<?php
require_once './core/Config.php';
require_once './core/Session.php';
require_once './includes/helpers.php';
require_once './controllers/AuthController.php';

// Redirect nếu đã đăng nhập
if (Session::isLoggedIn()) {
    redirect(APP_URL);
}

$authController = new AuthController();

// Handle register
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    if ($authController->register()) {
        redirect(APP_URL . '/login.php');
    }
}

include './views/layouts/header.php';
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card" style="box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-user-plus"></i> Đăng Ký Tài Khoản
                    </h2>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="fullname" class="form-label">Họ Tên</label>
                            <input type="text" class="form-control" id="fullname" name="fullname" required>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Tên Đăng Nhập</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mật Khẩu</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <button type="submit" name="register" class="btn btn-danger btn-block w-100">
                            <i class="fas fa-user-plus"></i> Đăng Ký
                        </button>
                    </form>

                    <hr>

                    <p class="text-center text-muted">
                        Đã có tài khoản? <a href="<?php echo APP_URL; ?>/login.php">Đăng nhập ngay</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include './views/layouts/footer.php'; ?>
