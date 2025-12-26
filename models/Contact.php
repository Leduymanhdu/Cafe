<?php
/**
 * Contact/Feedback Model
 */
class Contact extends Database {
    protected $table = 'lienhe';

    /**
     * Tạo liên hệ mới
     */
    public function create($data) {
        $hoten = $this->escape($data['hoten']);
        $email = $this->escape($data['email']);
        $dienthoai = $this->escape($data['dienthoai']);
        $tieude = $this->escape($data['tieude']);
        $noidung = $this->escape($data['noidung']);
        $ngaytao = date('Y-m-d H:i:s');

        $sql = "INSERT INTO {$this->table} (hoten, email, dienthoai, tieude, noidung, ngaytao) 
                VALUES ('$hoten', '$email', '$dienthoai', '$tieude', '$noidung', '$ngaytao')";
        return $this->query($sql);
    }

    /**
     * Lấy tất cả liên hệ (admin)
     */
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY ngaytao DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Xóa liên hệ
     */
    public function delete($id) {
        $id = $this->escape($id);
        $sql = "DELETE FROM {$this->table} WHERE id = $id";
        return $this->query($sql);
    }
}
?>
