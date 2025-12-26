<?php
include('C:/laragon/www/web/libs/config.php');

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$idsp = $_REQUEST["id"] ?? '';
if (!$idsp) {
    header("location: index.php");
    exit();
}

try {
    $sql = "SELECT IDSP, TENSP, GIANHAP, HINHSP, THONGTINSP FROM SAN_PHAM WHERE IDSP = :idsp";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->execute([':idsp' => $idsp]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $result = null;
    }

    if (!$result) {
        echo "Sản phẩm không tồn tại.";
        exit();
    }

    $idsp = $result["IDSP"];
    $tensp = $result["TENSP"];
    $hinhsp = "images/" . $result["HINHSP"];
    $thongtinsp = $result["THONGTINSP"] ?: "Đang cập nhật thông tin sản phẩm.";
    $price = $result["GIANHAP"];
    $gianhap = number_format($price, 0, ',', '.');
    $giacu = number_format($price + ($price * 10 / 100), 0, ',', '.');
    
    // Get reviews for this product (if review table exists)
    $reviews = [];
    $avgRating = 0;
    $totalReviews = 0;
    $starDistribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
    
    try {
        // Check if review tables exist first
        $checkTable = $conn->query("SHOW TABLES LIKE 'danh_gia_san_pham'");
        if ($checkTable && $checkTable->rowCount() > 0) {
            // Get average rating and total reviews
            $statsSql = "SELECT 
                            COUNT(*) as total,
                            AVG(so_sao) as avg_rating,
                            SUM(CASE WHEN so_sao = 5 THEN 1 ELSE 0 END) as star_5,
                            SUM(CASE WHEN so_sao = 4 THEN 1 ELSE 0 END) as star_4,
                            SUM(CASE WHEN so_sao = 3 THEN 1 ELSE 0 END) as star_3,
                            SUM(CASE WHEN so_sao = 2 THEN 1 ELSE 0 END) as star_2,
                            SUM(CASE WHEN so_sao = 1 THEN 1 ELSE 0 END) as star_1
                         FROM danh_gia_san_pham 
                         WHERE sanpham_id = :idsp AND trang_thai = 'approved'";
            $statsStmt = $conn->prepare($statsSql);
            if ($statsStmt) {
                $statsStmt->execute([':idsp' => $idsp]);
                $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $stats = null;
            }
            
            if ($stats) {
                $totalReviews = $stats['total'];
                $avgRating = round($stats['avg_rating'], 1);
                $starDistribution = [
                    5 => $stats['star_5'],
                    4 => $stats['star_4'],
                    3 => $stats['star_3'],
                    2 => $stats['star_2'],
                    1 => $stats['star_1']
                ];
            }
            
            // Get approved reviews
            $reviewSql = "SELECT dg.*, u.tendangnhap as username 
                         FROM danh_gia_san_pham dg
                         LEFT JOIN taikhoan u ON u.id = dg.taikhoan_id
                         WHERE dg.sanpham_id = :idsp AND dg.trang_thai = 'approved'
                         ORDER BY dg.ngay_tao DESC
                         LIMIT 10";
            $reviewStmt = $conn->prepare($reviewSql);
            if ($reviewStmt) {
                $reviewStmt->execute([':idsp' => $idsp]);
                $reviews = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);
            }
        }
    } catch (PDOException $e) {
        // Silently fail if review table doesn't exist
    }
    
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
    exit();
}
?>

<!-- Inline CSS for Review Section -->
<style>
    .rating-stars {
        color: #ffc107;
        font-size: 1.2rem;
    }
    .rating-input {
        display: inline-flex;
        gap: 8px;
        font-size: 2.5rem;
        direction: ltr;
    }
    .rating-input input[type="radio"] {
        display: none;
    }
        .rating-input label {
            cursor: pointer;
            color: #ddd;
            transition: all 0.2s;
        }
        .rating-input label:hover {
            color: #ffc107;
            transform: scale(1.1);
        }
        .rating-input input[type="radio"]:checked ~ label,
        .rating-input label.selected {
            color: #ffc107;
        }
        .review-card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background: #fafafa;
        }
        .star-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        .star-bar .progress {
            flex: 1;
            height: 10px;
        }
        .star-bar span {
            min-width: 30px;
        }
        #review-message {
            margin-top: 10px;
        }
</style>

<div class="content">
    <div class="main">
        <div class="product">
                <div class="preview-pic tab-content">
                    <div class="tab-pane fade show active" id="pic-1">
                        <img src="<?php echo htmlspecialchars($hinhsp); ?>" alt="<?php echo htmlspecialchars($tensp); ?>">
                    </div>
                    <div class="tab-pane fade" id="pic-2">
                        <img src="<?php echo htmlspecialchars($hinhsp); ?>" alt="<?php echo htmlspecialchars($tensp); ?>">
                    </div>
                    <div class="tab-pane fade" id="pic-3">
                        <img src="<?php echo htmlspecialchars($hinhsp); ?>" alt="<?php echo htmlspecialchars($tensp); ?>">
                    </div>
                </div>
                <ul class="preview-thumbnail nav nav-tabs">
                    <li class="nav-item active">
                        <a href="#pic-1" data-bs-toggle="tab" class="nav-link">
                            <img src="<?php echo htmlspecialchars($hinhsp); ?>" alt="Image 1">
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#pic-2" data-bs-toggle="tab" class="nav-link">
                            <img src="<?php echo htmlspecialchars($hinhsp); ?>" alt="Image 2">
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#pic-3" data-bs-toggle="tab" class="nav-link">
                            <img src="<?php echo htmlspecialchars($hinhsp); ?>" alt="Image 3">
                        </a>
                    </li>
                </ul>
                <div class="product-info">
                    <h5 class="product-title text-danger"><?php echo htmlspecialchars($tensp); ?></h5>
                    <p class="product-description"><?php echo nl2br(htmlspecialchars($thongtinsp)); ?></p>
                    <small class="text-muted">Giá cũ: <s><?php echo htmlspecialchars($giacu); ?> VNĐ</s></small>
                    <h6 class="price">Giá hiện tại: <span><?php echo htmlspecialchars($gianhap); ?> VNĐ</span></h6>
                    
                    <?php if ($totalReviews > 0): ?>
                    <div class="rating-summary mb-3">
                        <div class="rating-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star<?php echo $i <= floor($avgRating) ? '' : ($i - $avgRating < 1 ? '-half-alt' : ' text-muted'); ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <small class="text-muted"><?php echo $avgRating; ?>/5 - <?php echo $totalReviews; ?> đánh giá</small>
                    </div>
                    <?php endif; ?>
                    
                    <p class="vote"><strong>100%</strong> hàng <strong>Chất lượng</strong>, đảm bảo <strong>Uy tín</strong>!</p>
                    <form method="post" action="user/add_to_cart.php">
                        <div class="input-group mb-3">
                            <span class="input-group-text">Số lượng đặt mua</span>
                            <input type="number" name="quantity" min="1" max="10" class="form-control text-center" value="1" required>
                        </div>
                        <input type="hidden" name="product_code" value="<?php echo $idsp; ?>">
                        <input type="hidden" name="type" value="addcart">
                        <button type="submit" class="btn btn-danger btn-lg">
                            <i class="fa fa-shopping-cart"></i> Thêm vào giỏ hàng
                        </button>
                        <a href="../index.php?page=cart" class="btn btn-outline-primary btn-lg">
                            <i class="fa fa-eye"></i> Xem giỏ hàng
                        </a>
                    </form>
                </div>
            </div>
            
            <!-- Reviews Section -->
            <div class="mt-5" style="clear: both; width: 100%;">
                <hr>
                <h4><i class="fas fa-star"></i> Đánh Giá Sản Phẩm</h4>
                
                <?php if ($totalReviews > 0): ?>
                    <!-- Rating Stats -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="text-center">
                                <h2 class="display-4"><?php echo $avgRating; ?></h2>
                                <div class="rating-stars mb-2">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star<?php echo $i <= floor($avgRating) ? '' : ' text-muted'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="text-muted"><?php echo $totalReviews; ?> đánh giá</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <?php foreach ([5, 4, 3, 2, 1] as $star): ?>
                                <div class="star-bar">
                                    <span><?php echo $star; ?> <i class="fas fa-star text-warning"></i></span>
                                    <div class="progress">
                                        <div class="progress-bar bg-warning" style="width: <?php echo $totalReviews > 0 ? ($starDistribution[$star] / $totalReviews * 100) : 0; ?>%"></div>
                                    </div>
                                    <span><?php echo $starDistribution[$star]; ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary">
                        <i class="fas fa-info-circle"></i> Sản phẩm này chưa có đánh giá. Hãy là người đầu tiên đánh giá!
                    </div>
                <?php endif; ?>
                
                <!-- Review Form -->
                <?php if (isset($_SESSION['username'])): ?>
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5><i class="fas fa-edit"></i> Viết Đánh Giá</h5>
                            <div id="review-message"></div>
                            <form id="reviewForm">
                                <div class="mb-3">
                                    <label class="form-label">Đánh giá của bạn <span class="text-danger">*</span></label>
                                    <div class="rating-input" id="rating-stars">
                                        <input type="radio" name="rating" value="1" id="star1">
                                        <label for="star1" title="1 sao"><i class="fas fa-star"></i></label>
                                        <input type="radio" name="rating" value="2" id="star2">
                                        <label for="star2" title="2 sao"><i class="fas fa-star"></i></label>
                                        <input type="radio" name="rating" value="3" id="star3">
                                        <label for="star3" title="3 sao"><i class="fas fa-star"></i></label>
                                        <input type="radio" name="rating" value="4" id="star4">
                                        <label for="star4" title="4 sao"><i class="fas fa-star"></i></label>
                                        <input type="radio" name="rating" value="5" id="star5">
                                        <label for="star5" title="5 sao"><i class="fas fa-star"></i></label>
                                    </div>
                                    <small class="text-muted" id="selected-rating"></small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tiêu đề</label>
                                    <input type="text" class="form-control" id="review-title" placeholder="Tóm tắt đánh giá của bạn">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nội dung đánh giá <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="review-content" rows="4" placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm này..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Gửi Đánh Giá</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-sign-in-alt"></i> Vui lòng <a href="../index.php?page=login" class="alert-link">đăng nhập</a> để viết đánh giá
                    </div>
                <?php endif; ?>
                
                <!-- Reviews List -->
                <?php if (!empty($reviews)): ?>
                    <h5 class="mt-4 mb-3"><i class="fas fa-comments"></i> Đánh giá từ khách hàng</h5>
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-card">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($review['username'] ?? 'Khách hàng'); ?></strong>
                                    <div class="rating-stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star<?php echo $i <= $review['so_sao'] ? '' : ' text-muted'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <small class="text-muted"><i class="fas fa-calendar"></i> <?php echo date('d/m/Y', strtotime($review['ngay_tao'])); ?></small>
                            </div>
                            <?php if (!empty($review['tieu_de'])): ?>
                                <h6 class="mt-2"><?php echo htmlspecialchars($review['tieu_de']); ?></h6>
                            <?php endif; ?>
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($review['noi_dung'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="sidebar" style="flex: 30%; padding: 20px; background-color: #f0f0f0;">
            <h3>Danh mục</h3>
            <ul>
                <li><a href="#">Nike</a></li>
                <li><a href="#">Adidas</a></li>
                <li><a href="#">Jordan</a></li>
                <li><a href="#">LaForce</a></li>
            </ul>
        </div>
    </div>
    
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Review script loaded');
        
        // Star rating interaction - simpler approach
        const ratingContainer = document.querySelector('.rating-input');
        const ratingLabels = document.querySelectorAll('.rating-input label');
        const selectedRatingText = document.getElementById('selected-rating');
        
        if (ratingContainer) {
            ratingLabels.forEach(function(label, index) {
                label.addEventListener('click', function(e) {
                    e.preventDefault();
                    const starValue = index + 1; // Since we're going 1-5 now
                    const inputId = this.getAttribute('for');
                    const input = document.getElementById(inputId);
                    
                    if (input) {
                        input.checked = true;
                        
                        // Update visual feedback
                        ratingLabels.forEach(function(lbl, i) {
                            if (i <= index) {
                                lbl.style.color = '#ffc107';
                            } else {
                                lbl.style.color = '#ddd';
                            }
                        });
                        
                        // Show selected rating
                        if (selectedRatingText) {
                            selectedRatingText.textContent = '✓ Bạn đã chọn ' + starValue + ' sao';
                            selectedRatingText.style.color = '#28a745';
                        }
                        
                        console.log('Selected rating:', starValue);
                    }
                });
                
                // Hover effect
                label.addEventListener('mouseenter', function() {
                    const index = Array.from(ratingLabels).indexOf(this);
                    ratingLabels.forEach(function(lbl, i) {
                        if (i <= index) {
                            lbl.style.color = '#ffc107';
                        }
                    });
                });
            });
            
            // Reset color on mouse leave if not selected
            ratingContainer.addEventListener('mouseleave', function() {
                const checkedInput = document.querySelector('.rating-input input[type="radio"]:checked');
                if (checkedInput) {
                    const checkedIndex = parseInt(checkedInput.value) - 1;
                    ratingLabels.forEach(function(lbl, i) {
                        if (i <= checkedIndex) {
                            lbl.style.color = '#ffc107';
                        } else {
                            lbl.style.color = '#ddd';
                        }
                    });
                } else {
                    ratingLabels.forEach(function(lbl) {
                        lbl.style.color = '#ddd';
                    });
                }
            });
        }
        
        // Review form submission
        const reviewForm = document.getElementById('reviewForm');
        if (reviewForm) {
            reviewForm.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form submitted');
                
                const rating = document.querySelector('input[name="rating"]:checked');
                const title = document.getElementById('review-title').value.trim();
                const content = document.getElementById('review-content').value.trim();
                const messageDiv = document.getElementById('review-message');
                
                // Clear previous message
                messageDiv.innerHTML = '';
                
                // Validation
                if (!rating) {
                    messageDiv.innerHTML = '<div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle"></i> <strong>Lỗi!</strong> Vui lòng chọn số sao đánh giá! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                    messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    return;
                }
                
                if (!content) {
                    messageDiv.innerHTML = '<div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle"></i> <strong>Lỗi!</strong> Vui lòng nhập nội dung đánh giá! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                    messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    return;
                }
                
                // Show loading
                messageDiv.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Đang gửi đánh giá của bạn...</div>';
                
                // Prepare form data
                const formData = new FormData();
                formData.append('sanpham_id', '<?php echo $idsp; ?>');
                formData.append('so_sao', rating.value);
                formData.append('tieu_de', title);
                formData.append('noi_dung', content);
                
                console.log('Sending data:', {
                    sanpham_id: '<?php echo $idsp; ?>',
                    so_sao: rating.value,
                    tieu_de: title,
                    noi_dung: content
                });
                
                // Send to server
                fetch('../api/add_review.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Server response:', data);
                    if (data.success) {
                        messageDiv.innerHTML = '<div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle"></i> <strong>Thành công!</strong> ' + data.message + ' <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                        reviewForm.reset();
                        
                        // Reset star colors
                        ratingLabels.forEach(function(lbl) {
                            lbl.style.color = '#ddd';
                        });
                        if (selectedRatingText) {
                            selectedRatingText.textContent = '';
                        }
                        
                        // Reload page after 2 seconds
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    } else {
                        messageDiv.innerHTML = '<div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-times-circle"></i> <strong>Lỗi!</strong> ' + data.message + ' <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                    }
                    messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                })
                .catch(error => {
                    console.error('Error:', error);
                    messageDiv.innerHTML = '<div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-triangle"></i> <strong>Lỗi!</strong> Không thể kết nối đến server. Vui lòng kiểm tra đường dẫn API hoặc thử lại sau. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                    messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                });
            });
        }
    });
</script>

<?php
$conn = null;
?>
?>