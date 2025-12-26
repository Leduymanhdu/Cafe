<?php
require_once __DIR__ . '/../core/Database.php';

class Voucher {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    /**
     * Kiểm tra và áp dụng mã giảm giá
     */
    public function applyVoucher($code, $orderTotal, $userId) {
        $sql = "SELECT * FROM ma_giam_gia 
                WHERE ma_code = :code 
                AND trang_thai = 'active'
                AND ngay_bat_dau <= NOW()
                AND ngay_ket_thuc >= NOW()";
        
        $voucher = $this->db->fetchOne($sql, ['code' => $code]);
        
        if (!$voucher) {
            return ['success' => false, 'message' => 'Mã giảm giá không tồn tại hoặc đã hết hạn'];
        }
        
        // Check minimum order amount
        if ($orderTotal < $voucher['don_hang_toi_thieu']) {
            return [
                'success' => false, 
                'message' => 'Đơn hàng tối thiểu ' . number_format($voucher['don_hang_toi_thieu']) . ' VNĐ để áp dụng mã này'
            ];
        }
        
        // Check quantity
        if ($voucher['so_luong'] !== null && $voucher['da_su_dung'] >= $voucher['so_luong']) {
            return ['success' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng'];
        }
        
        // Calculate discount
        $discount = 0;
        if ($voucher['loai_giam'] === 'phan_tram') {
            $discount = $orderTotal * ($voucher['gia_tri_giam'] / 100);
            if ($voucher['giam_toi_da'] && $discount > $voucher['giam_toi_da']) {
                $discount = $voucher['giam_toi_da'];
            }
        } else {
            $discount = $voucher['gia_tri_giam'];
        }
        
        return [
            'success' => true,
            'voucher_id' => $voucher['id'],
            'discount' => $discount,
            'code' => $code,
            'description' => $voucher['mo_ta']
        ];
    }
    
    /**
     * Ghi nhận sử dụng voucher
     */
    public function recordUsage($voucherId, $orderId, $userId, $discountAmount) {
        try {
            // Insert usage history
            $insertSql = "INSERT INTO lich_su_voucher (ma_giam_gia_id, don_hang_id, user_id, gia_tri_giam) 
                         VALUES (:vid, :oid, :uid, :amount)";
            $this->db->query($insertSql, [
                'vid' => $voucherId,
                'oid' => $orderId,
                'uid' => $userId,
                'amount' => $discountAmount
            ]);
            
            // Update voucher usage count
            $updateSql = "UPDATE ma_giam_gia SET da_su_dung = da_su_dung + 1 WHERE id = :id";
            $this->db->query($updateSql, ['id' => $voucherId]);
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Lấy danh sách voucher khả dụng
     */
    public function getAvailableVouchers($orderTotal = 0) {
        $sql = "SELECT * FROM ma_giam_gia 
                WHERE trang_thai = 'active'
                AND ngay_bat_dau <= NOW()
                AND ngay_ket_thuc >= NOW()
                AND (so_luong IS NULL OR da_su_dung < so_luong)";
        
        if ($orderTotal > 0) {
            $sql .= " AND don_hang_toi_thieu <= :total";
            return $this->db->fetchAll($sql, ['total' => $orderTotal]);
        }
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Admin: Lấy tất cả voucher
     */
    public function getAllVouchers() {
        $sql = "SELECT *, 
                (so_luong - da_su_dung) as con_lai
                FROM ma_giam_gia 
                ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Admin: Tạo voucher mới
     */
    public function createVoucher($data) {
        $sql = "INSERT INTO ma_giam_gia 
                (ma_code, mo_ta, loai_giam, gia_tri_giam, giam_toi_da, don_hang_toi_thieu, 
                 so_luong, ngay_bat_dau, ngay_ket_thuc, trang_thai) 
                VALUES (:code, :desc, :type, :value, :maxval, :minval, :qtyval, :start, :end, :status)";
        
        return $this->db->query($sql, [
            'code' => $data['ma_code'],
            'desc' => $data['mo_ta'],
            'type' => $data['loai_giam'],
            'value' => $data['gia_tri_giam'],
            'maxval' => $data['giam_toi_da'] ?? 0,
            'minval' => $data['don_hang_toi_thieu'],
            'qtyval' => $data['so_luong'] ?? 0,
            'start' => $data['ngay_bat_dau'],
            'end' => $data['ngay_ket_thuc'],
            'status' => $data['trang_thai']
        ]);
    }
    
    /**
     * Admin: Cập nhật voucher
     */
    public function updateVoucher($id, $data) {
        $sql = "UPDATE ma_giam_gia 
                SET mo_ta = :desc, trang_thai = :status
                WHERE id = :id";
        
        return $this->db->query($sql, [
            'id' => $id,
            'desc' => $data['mo_ta'],
            'status' => $data['trang_thai']
        ]);
    }
    
    /**
     * Admin: Xóa voucher
     */
    public function deleteVoucher($id) {
        $sql = "DELETE FROM ma_giam_gia WHERE id = :id";
        return $this->db->query($sql, ['id' => $id]);
    }
}
