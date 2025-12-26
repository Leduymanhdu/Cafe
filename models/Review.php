<?php
require_once __DIR__ . '/../core/Database.php';

class Review {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Thêm đánh giá sản phẩm
     */
    public function addReview($sanphamId, $userId, $soSao, $tieuDe, $noiDung, $donHangId = null) {
        // Insert review (không check duplicate nữa vì đã check ở API)
        $sql = "INSERT INTO danh_gia_san_pham 
                (sanpham_id, user_id, don_hang_id, so_sao, tieu_de, noi_dung) 
                VALUES (:pid, :uid, :oid, :star, :title, :content)";
        
        $params = [
            'pid' => $sanphamId,
            'uid' => $userId,
            'oid' => $donHangId,  // Có thể là NULL
            'star' => $soSao,
            'title' => $tieuDe,
            'content' => $noiDung
        ];
        
        $result = $this->db->query($sql, $params);
        
        if ($result) {
            return ['success' => true, 'message' => 'Cảm ơn bạn đã đánh giá!'];
        }
        
        return ['success' => false, 'message' => 'Có lỗi xảy ra, vui lòng thử lại'];
    }
    
    /**
     * Lấy đánh giá của sản phẩm
     */
    public function getProductReviews($sanphamId, $status = 'approved') {
        $sql = "SELECT dg.*, t.tendangnhap, kh.tenkh 
                FROM danh_gia_san_pham dg
                JOIN taikhoan t ON dg.user_id = t.id
                LEFT JOIN khach_hang kh ON kh.taikhoan_id = t.id
                WHERE dg.sanpham_id = :pid AND dg.trang_thai = :status
                ORDER BY dg.created_at DESC";
        
        return $this->db->fetchAll($sql, ['pid' => $sanphamId, 'status' => $status]);
    }
    
    /**
     * Lấy thống kê rating của sản phẩm
     */
    public function getProductRatingStats($sanphamId) {
        $sql = "SELECT 
                COUNT(*) as total_reviews,
                AVG(so_sao) as avg_rating,
                SUM(CASE WHEN so_sao = 5 THEN 1 ELSE 0 END) as five_star,
                SUM(CASE WHEN so_sao = 4 THEN 1 ELSE 0 END) as four_star,
                SUM(CASE WHEN so_sao = 3 THEN 1 ELSE 0 END) as three_star,
                SUM(CASE WHEN so_sao = 2 THEN 1 ELSE 0 END) as two_star,
                SUM(CASE WHEN so_sao = 1 THEN 1 ELSE 0 END) as one_star
                FROM danh_gia_san_pham 
                WHERE sanpham_id = :pid AND trang_thai = 'approved'";
        
        return $this->db->fetchOne($sql, ['pid' => $sanphamId]);
    }
    
    /**
     * Kiểm tra user đã mua sản phẩm chưa
     */
    public function canUserReview($sanphamId, $userId) {
        // Kiểm tra user đã đánh giá chưa
        $checkSql = "SELECT id FROM danh_gia_san_pham 
                     WHERE sanpham_id = :pid AND user_id = :uid";
        $existing = $this->db->fetchOne($checkSql, ['pid' => $sanphamId, 'uid' => $userId]);
        
        if ($existing) {
            return false; // Đã đánh giá rồi
        }
        
        // Kiểm tra đã mua hàng chưa
        $sql = "SELECT COUNT(*) as count 
                FROM don_hang dh
                LEFT JOIN dathang dt ON dt.don_hang_id = dh.iddh
                JOIN khach_hang kh ON kh.idkh = dh.idkh
                WHERE (dt.sanpham_id = :pid OR dh.idsp = :pid)
                AND kh.taikhoan_id = :uid
                AND dh.trangthai IN ('Đã giao', 'Hoàn thành')";
        
        $result = $this->db->fetchOne($sql, ['pid' => $sanphamId, 'uid' => $userId]);
        return ($result && $result['count'] > 0);
    }
    
    /**
     * Admin: Lấy tất cả đánh giá
     */
    public function getAllReviews($status = null) {
        $sql = "SELECT dg.*, t.tendangnhap, p.tensp 
                FROM danh_gia_san_pham dg
                JOIN taikhoan t ON dg.user_id = t.id
                JOIN sanpham1 p ON dg.sanpham_id = p.masp";
        
        if ($status) {
            $sql .= " WHERE dg.trang_thai = :status";
            return $this->db->fetchAll($sql, ['status' => $status]);
        }
        
        $sql .= " ORDER BY dg.created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Admin: Duyệt/từ chối đánh giá
     */
    public function updateReviewStatus($id, $status) {
        $sql = "UPDATE danh_gia_san_pham SET trang_thai = :status WHERE id = :id";
        return $this->db->query($sql, ['id' => $id, 'status' => $status]);
    }
    
    /**
     * Admin: Xóa đánh giá
     */
    public function deleteReview($id) {
        $sql = "DELETE FROM danh_gia_san_pham WHERE id = :id";
        return $this->db->query($sql, ['id' => $id]);
    }
}
