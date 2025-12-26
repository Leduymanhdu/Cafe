<?php
require_once __DIR__ . '/../../core/Config.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/Review.php';

// Kiểm tra đăng nhập
if (!Session::isLoggedIn()) {
    redirect(APP_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
}

$db = new Database();
$reviewModel = new Review();

// Lấy user ID
$userSql = "SELECT id FROM taikhoan WHERE tendangnhap = :user";
$userData = $db->fetchOne($userSql, ['user' => Session::getUser()]);

if (!$userData) {
    redirect(APP_URL);
}

$userId = $userData['id'];

// Lấy tất cả đánh giá của user
$sql = "SELECT dg.*, p.tensp, p.img1 
        FROM danh_gia_san_pham dg
        JOIN sanpham1 p ON dg.sanpham_id = p.masp
        WHERE dg.user_id = :uid
        ORDER BY dg.created_at DESC";
$myReviews = $db->fetchAll($sql, ['uid' => $userId]);

include __DIR__ . '/../layouts/header.php';
?>

<main class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-star"></i> Đánh Giá Của Tôi
            </h2>

            <?php if (empty($myReviews)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    Bạn chưa có đánh giá nào. 
                    <a href="<?php echo APP_URL; ?>/views/pages/products.php">Mua sắm ngay</a> để có thể đánh giá sản phẩm!
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($myReviews as $review): ?>
                        <div class="col-12">
                            <div class="card review-card" data-review-id="<?php echo $review['id']; ?>">
                                <div class="card-body">
                                    <div class="row">
                                        <!-- Product Image -->
                                        <div class="col-md-2">
                                            <a href="<?php echo APP_URL; ?>/views/pages/product-detail.php?id=<?php echo $review['sanpham_id']; ?>">
                                                <?php if (!empty($review['img1'])): ?>
                                                    <img src="<?php echo UPLOAD_URL . escape($review['img1']); ?>" 
                                                         alt="<?php echo escape($review['tensp']); ?>"
                                                         class="img-fluid rounded" style="max-height: 100px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 100px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </a>
                                        </div>

                                        <!-- Review Content -->
                                        <div class="col-md-8">
                                            <h5 class="mb-2">
                                                <a href="<?php echo APP_URL; ?>/views/pages/product-detail.php?id=<?php echo $review['sanpham_id']; ?>" class="text-decoration-none">
                                                    <?php echo escape($review['tensp']); ?>
                                                </a>
                                            </h5>

                                            <!-- Rating Display -->
                                            <div class="mb-2 rating-display">
                                                <div class="text-warning">
                                                    <?php for ($i = 0; $i < $review['so_sao']; $i++): ?>
                                                        <i class="fas fa-star"></i>
                                                    <?php endfor; ?>
                                                    <?php for ($i = $review['so_sao']; $i < 5; $i++): ?>
                                                        <i class="far fa-star"></i>
                                                    <?php endfor; ?>
                                                    <span class="ms-2"><?php echo $review['so_sao']; ?>/5</span>
                                                </div>
                                            </div>

                                            <!-- Review Title (Display) -->
                                            <?php if (!empty($review['tieu_de'])): ?>
                                                <h6 class="review-title-display"><?php echo escape($review['tieu_de']); ?></h6>
                                            <?php endif; ?>

                                            <!-- Review Content (Display) -->
                                            <p class="mb-2 review-content-display"><?php echo nl2br(escape($review['noi_dung'])); ?></p>

                                            <!-- Edit Form (Hidden) -->
                                            <div class="review-edit-form" style="display: none;">
                                                <div class="mb-3">
                                                    <label class="form-label">Đánh giá của bạn</label>
                                                    <div class="rating-input-edit">
                                                        <?php for ($star = 5; $star >= 1; $star--): ?>
                                                            <input type="radio" name="edit_so_sao_<?php echo $review['id']; ?>" 
                                                                   value="<?php echo $star; ?>" 
                                                                   id="edit_star<?php echo $star; ?>_<?php echo $review['id']; ?>"
                                                                   <?php echo ($review['so_sao'] == $star) ? 'checked' : ''; ?>>
                                                            <label for="edit_star<?php echo $star; ?>_<?php echo $review['id']; ?>">
                                                                <i class="fas fa-star"></i>
                                                            </label>
                                                        <?php endfor; ?>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Tiêu đề</label>
                                                    <input type="text" class="form-control edit-title" 
                                                           value="<?php echo escape($review['tieu_de'] ?? ''); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Nội dung</label>
                                                    <textarea class="form-control edit-content" rows="4"><?php echo escape($review['noi_dung']); ?></textarea>
                                                </div>
                                                <button type="button" class="btn btn-primary btn-sm save-edit-btn">
                                                    <i class="fas fa-save"></i> Lưu
                                                </button>
                                                <button type="button" class="btn btn-secondary btn-sm cancel-edit-btn">
                                                    Hủy
                                                </button>
                                            </div>

                                            <div class="d-flex align-items-center gap-3 mt-2">
                                                <small class="text-muted">
                                                    <i class="far fa-clock"></i> <?php echo formatDate($review['created_at']); ?>
                                                </small>
                                                <span class="badge bg-<?php 
                                                    echo $review['trang_thai'] == 'approved' ? 'success' : 
                                                        ($review['trang_thai'] == 'pending' ? 'warning' : 'danger'); 
                                                ?>">
                                                    <?php 
                                                    echo $review['trang_thai'] == 'approved' ? 'Đã duyệt' : 
                                                        ($review['trang_thai'] == 'pending' ? 'Chờ duyệt' : 'Từ chối'); 
                                                    ?>
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="col-md-2 text-end action-buttons">
                                            <div class="d-flex flex-column gap-2">
                                                <button class="btn btn-outline-primary btn-sm w-100 edit-review-btn" title="Sửa">
                                                    <i class="fas fa-edit"></i> Sửa
                                                </button>
                                                <button class="btn btn-outline-danger btn-sm w-100 delete-review-btn" title="Xóa">
                                                    <i class="fas fa-trash"></i> Xóa
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<style>
.review-card {
    transition: box-shadow 0.3s;
    border: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.review-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.action-buttons {
    min-width: 120px;
}

.action-buttons .btn {
    white-space: nowrap;
}

/* Rating Input for Edit */
.rating-input-edit {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}

.rating-input-edit input[type="radio"] {
    display: none;
}

.rating-input-edit label {
    cursor: pointer;
    font-size: 1.5rem;
    color: #ddd;
    transition: color 0.2s;
}

.rating-input-edit label:hover,
.rating-input-edit label:hover ~ label,
.rating-input-edit input[type="radio"]:checked ~ label {
    color: #ffc107;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Review
    document.querySelectorAll('.edit-review-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const card = this.closest('.review-card');
            card.querySelector('.rating-display').style.display = 'none';
            card.querySelector('.review-title-display')?.style.setProperty('display', 'none');
            card.querySelector('.review-content-display').style.display = 'none';
            card.querySelector('.review-edit-form').style.display = 'block';
            card.querySelector('.action-buttons').style.display = 'none';
        });
    });

    // Cancel Edit
    document.querySelectorAll('.cancel-edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const card = this.closest('.review-card');
            card.querySelector('.rating-display').style.display = 'block';
            card.querySelector('.review-title-display')?.style.removeProperty('display');
            card.querySelector('.review-content-display').style.display = 'block';
            card.querySelector('.review-edit-form').style.display = 'none';
            card.querySelector('.action-buttons').style.display = 'block';
        });
    });

    // Save Edit
    document.querySelectorAll('.save-edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const card = this.closest('.review-card');
            const reviewId = card.dataset.reviewId;
            const editForm = card.querySelector('.review-edit-form');
            
            const soSao = editForm.querySelector('input[name^="edit_so_sao"]:checked')?.value;
            const tieuDe = editForm.querySelector('.edit-title').value;
            const noiDung = editForm.querySelector('.edit-content').value;

            if (!soSao || !noiDung.trim()) {
                alert('Vui lòng chọn số sao và nhập nội dung');
                return;
            }

            const formData = new FormData();
            formData.append('review_id', reviewId);
            formData.append('so_sao', soSao);
            formData.append('tieu_de', tieuDe);
            formData.append('noi_dung', noiDung);

            fetch('<?php echo APP_URL; ?>/api/user/update-review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✓ ' + data.message);
                    location.reload();
                } else {
                    alert('✗ ' + data.message);
                }
            })
            .catch(error => {
                alert('Lỗi: ' + error);
            });
        });
    });

    // Delete Review
    document.querySelectorAll('.delete-review-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Bạn có chắc muốn xóa đánh giá này?')) {
                return;
            }

            const card = this.closest('.review-card');
            const reviewId = card.dataset.reviewId;

            fetch('<?php echo APP_URL; ?>/api/user/delete-review.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ review_id: reviewId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✓ ' + data.message);
                    card.remove();
                    
                    // Check if no reviews left
                    if (document.querySelectorAll('.review-card').length === 0) {
                        location.reload();
                    }
                } else {
                    alert('✗ ' + data.message);
                }
            })
            .catch(error => {
                alert('Lỗi: ' + error);
            });
        });
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
