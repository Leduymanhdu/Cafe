<?php
require_once __DIR__ . '/../core/Database.php';

/**
 * Order Model
 * Xử lý đơn hàng
 */
class Order extends Database {
    protected $orderTable = 'don_hang';
    protected $customerTable = 'khach_hang';
    protected $orderDetailTable = 'dathang';

    /**
     * Tạo đơn hàng
     */
    public function createOrder($customerId, $items) {
        $customerId = $this->escape($customerId);
        // Sử dụng định dạng datetime chuẩn cho MySQL
        $date = date('Y-m-d H:i:s');

        foreach ($items as $item) {
            $idsp = $this->escape($item['masp']);
            $soluong = intval($item['soluong']);

            // Lấy giá bán hiện tại của sản phẩm để tính tổng tiền dòng
            $prod = $this->fetchOne("SELECT dongiamoi FROM sanpham1 WHERE masp = $idsp");
            $dongiamoi = floatval($prod['dongiamoi'] ?? 0);
            $tiendon = $dongiamoi * max(1, $soluong);

            // Đặt trạng thái mặc định là 'Chờ duyệt'
            $sql = "INSERT INTO {$this->orderTable} (idkh, idsp, ngaydh, sl, tiendon, trangthai) 
                    VALUES ($customerId, $idsp, '$date', $soluong, $tiendon, 'Chờ duyệt')";
            $this->query($sql);
        }
        return true;
    }

    /**
     * Lấy đơn hàng theo khách hàng
     */
    public function getOrdersByCustomer($customerId) {
        $customerId = $this->escape($customerId);
        $sql = "SELECT * FROM {$this->orderTable} WHERE idkh = $customerId ORDER BY iddh DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Lấy chi tiết đơn hàng
     */
    public function getOrderDetails($orderId) {
        $orderId = $this->escape($orderId);
        $sql = "SELECT * FROM {$this->orderTable} WHERE iddh = $orderId";
        return $this->fetchAll($sql);
    }

    /**
     * Cập nhật trạng thái đơn hàng
     */
    public function updateOrderStatus($orderId, $status) {
        $sql = "UPDATE {$this->orderTable} SET trangthai = :status WHERE iddh = :id";
        return $this->query($sql, ['status' => $status, 'id' => (int)$orderId]);
    }

    /**
     * Hủy đơn hàng
     */
    public function cancelOrder($orderId) {
        return $this->updateOrderStatus($orderId, 'Đã hủy');
    }

    /**
     * Lấy tất cả đơn hàng (admin)
     */
    public function getAllOrders($status = null) {
        $whereClause = '';
        if ($status) {
            $status = $this->escape($status);
            $whereClause = "WHERE o.trangthai = '$status'";
        }
        $sql = "SELECT o.*, k.tenkh, k.email FROM {$this->orderTable} o 
                LEFT JOIN {$this->customerTable} k ON o.idkh = k.idkh 
                $whereClause
                ORDER BY o.ngaydh DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Lấy đơn hàng theo ID
     */
    public function getOrderById($orderId) {
        $orderId = $this->escape($orderId);
        $sql = "SELECT o.*, k.tenkh, k.email, k.dienthoai, k.diachi FROM {$this->orderTable} o 
                LEFT JOIN {$this->customerTable} k ON o.idkh = k.idkh 
                WHERE o.iddh = $orderId";
        return $this->fetchOne($sql);
    }

    /**
     * Đếm đơn hàng theo trạng thái
     */
    public function countByStatus($status) {
        $status = $this->escape($status);
        $sql = "SELECT COUNT(*) as total FROM {$this->orderTable} WHERE trangthai = '$status'";
        $result = $this->fetchOne($sql);
        return $result['total'] ?? 0;
    }

    /**
     * Đếm tổng đơn hàng
     */
    public function countAll() {
        $sql = "SELECT COUNT(*) as total FROM {$this->orderTable}";
        $result = $this->fetchOne($sql);
        return $result['total'] ?? 0;
    }

    /**
     * Lấy các trạng thái khác nhau
     */
    public function getStatuses() {
        $sql = "SELECT DISTINCT trangthai FROM {$this->orderTable} ORDER BY trangthai ASC";
        return $this->fetchAll($sql);
    }

    /**
     * Xóa đơn hàng theo ID (xóa vĩnh viễn)
     */
    public function deleteOrder($orderId) {
        $orderId = intval($orderId);
        $sql = "DELETE FROM {$this->orderTable} WHERE iddh = $orderId";
        return $this->query($sql);
    }

    /**
     * Doanh thu theo ngày trong khoảng N ngày gần đây (chỉ tính đơn master: idsp IS NULL, đã giao)
     */
    public function getRevenueByDays($days = 7) {
        $days = max(1, intval($days));
        $sql = "SELECT DATE(ngaydh) as ngay, SUM(tiendon) as doanhthu
                FROM {$this->orderTable}
                WHERE idsp IS NULL AND trangthai = 'Đã giao' AND DATE(ngaydh) >= DATE_SUB(CURDATE(), INTERVAL $days DAY)
                GROUP BY DATE(ngaydh)
                ORDER BY DATE(ngaydh) ASC";
        return $this->fetchAll($sql);
    }

    /**
     * Tổng doanh thu trong khoảng N ngày gần đây (chỉ tính đơn master, đã giao)
     */
    public function getTotalRevenueByDays($days = 7) {
        $days = max(1, intval($days));
        $sql = "SELECT SUM(tiendon) as total
                FROM {$this->orderTable}
                WHERE idsp IS NULL AND trangthai = 'Đã giao' AND DATE(ngaydh) >= DATE_SUB(CURDATE(), INTERVAL $days DAY)";
        $row = $this->fetchOne($sql);
        return floatval($row['total'] ?? 0);
    }

    /**
     * Tạo khách hàng
     */
    public function createCustomer($data) {
        $tenkh = $this->escape($data['tenkh']);
        $diachi = $this->escape($data['diachi']);
        $email = $this->escape($data['email']);
        $dienthoai = isset($data['dienthoai']) ? $this->escape($data['dienthoai']) : '';

        $sql = "INSERT INTO {$this->customerTable} (tenkh, diachi, email, dienthoai) 
                VALUES ('$tenkh', '$diachi', '$email', '$dienthoai')";
        
        if ($this->query($sql)) {
            return $this->lastInsertId();
        }
        return false;
    }
}
?>
