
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

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if ($authController->login()) {
        redirect(APP_URL);
    }
}

include './views/layouts/header.php';
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card" style="box-shadow: 0 4px 16px rgba(0,0,0,0.1);">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-sign-in-alt"></i> Đăng Nhập
                    </h2>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Tên Đăng Nhập</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mật Khẩu</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <button type="submit" name="login" class="btn btn-danger btn-block w-100">
                            <i class="fas fa-sign-in-alt"></i> Đăng Nhập
                        </button>
                    </form>

                    <hr>

                    <p class="text-center text-muted">
                        Chưa có tài khoản? <a href="<?php echo APP_URL; ?>/register.php">Đăng ký ngay</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include './views/layouts/footer.php'; ?>
