<?php
/**
 * Footer Layout
 */
?>

<!-- Footer -->
<footer class="footer mt-5">
    <div class="container-fluid bg-dark text-white py-5">
        <div class="row">
            <!-- Company Info -->
            <div class="col-md-3 mb-4">
                <h5><i class="fas fa-shoe-prints"></i> <?php echo APP_NAME; ?></h5>
                <p class="text-muted">Cung cấp giày thể thao chính hãng từ các thương hiệu hàng đầu thế giới.</p>
                <div>
                    <a href="#" class="text-white me-2"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Links -->
            <div class="col-md-3 mb-4">
                <h5>Danh Mục</h5>
                <ul class="list-unstyled text-muted">
                    <li><a href="#" class="text-decoration-none text-muted">Adidas</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Nike</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Jordan</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Giày Da</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="col-md-3 mb-4">
                <h5>Hỗ Trợ</h5>
                <ul class="list-unstyled text-muted">
                    <li><a href="#" class="text-decoration-none text-muted">Liên Hệ</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Chính Sách Bảo Mật</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Điều Khoản Sử Dụng</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Đổi Trả</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-md-3 mb-4">
                <h5>Liên Hệ</h5>
                <p class="text-muted">
                    <i class="fas fa-map-marker-alt"></i> Địa chỉ<br>
                    <i class="fas fa-phone"></i> 0900 000 000<br>
                    <i class="fas fa-envelope"></i> info@webshop.com
                </p>
            </div>
        </div>

        <hr class="bg-secondary">
        <div class="text-center text-muted">
            <p>&copy; 2024 <?php echo APP_NAME; ?>. Tất cả quyền được bảo vệ.</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?php echo ASSETS_URL; ?>js/main.js"></script>
</body>
</html>
