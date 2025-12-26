<?php
require_once __DIR__ . '/../core/Database.php';

/**
 * User Model
 * Xử lý tài khoản người dùng
 */
class User extends Database {
    protected $table = 'taikhoan';

    /**
     * Đăng nhập
     */
    public function login($username, $password) {
        $username = $this->escape($username);
        $password = $this->escape($password);
        $sql = "SELECT * FROM {$this->table} WHERE tendangnhap = '$username' AND matkhau = '$password' AND enable = 1";
        return $this->fetchOne($sql);
    }

    /**
     * Lấy người dùng theo username
     */
    public function getUserByUsername($username) {
        $username = $this->escape($username);
        $sql = "SELECT * FROM {$this->table} WHERE tendangnhap = '$username'";
        return $this->fetchOne($sql);
    }

    /**
     * Đăng ký tài khoản
     */
    public function register($data) {
        // Kiểm tra user đã tồn tại
        if ($this->getUserByUsername($data['tendangnhap'])) {
            return false;
        }

        $tendangnhap = $this->escape($data['tendangnhap']);
        $matkhau = $this->escape($data['matkhau']);
        $hoten = $this->escape($data['hoten']);
        $email = $this->escape($data['email']);
        $role = isset($data['loaithanhvien']) ? intval($data['loaithanhvien']) : 0;

        $sql = "INSERT INTO {$this->table} (tendangnhap, matkhau, hoten, email, loaithanhvien, enable) 
                VALUES ('$tendangnhap', '$matkhau', '$hoten', '$email', $role, 1)";
        return $this->query($sql);
    }

    /**
     * Lấy tất cả người dùng
     */
    public function getAllUsers($showDisabled = false) {
        $whereClause = $showDisabled ? "" : "WHERE enable = 1";
        $sql = "SELECT * FROM {$this->table} $whereClause ORDER BY tendangnhap ASC";
        return $this->fetchAll($sql);
    }

    /**
     * Lấy người dùng theo ID
     */
    public function getUserById($id) {
        $id = $this->escape($id);
        $sql = "SELECT * FROM {$this->table} WHERE id = $id";
        return $this->fetchOne($sql);
    }

    /**
     * Xóa người dùng theo username (xóa vĩnh viễn)
     */
    public function deleteUser($username) {
        $username = $this->escape($username);
        $sql = "DELETE FROM {$this->table} WHERE tendangnhap = '$username'";
        return $this->query($sql);
    }

    /**
     * Xóa người dùng theo ID (xóa vĩnh viễn)
     */
    public function deleteUserById($id) {
        $id = $this->escape($id);
        $sql = "DELETE FROM {$this->table} WHERE id = $id";
        return $this->query($sql);
    }

    /**
     * Đếm tổng người dùng
     */
    public function countAll($showDisabled = false) {
        $whereClause = $showDisabled ? "" : "WHERE enable = 1";
        $sql = "SELECT COUNT(*) as total FROM {$this->table} $whereClause";
        $result = $this->fetchOne($sql);
        return $result['total'] ?? 0;
    }

    /**
     * Kiểm tra user tồn tại
     */
    public function userExists($username) {
        $username = $this->escape($username);
        $sql = "SELECT id FROM {$this->table} WHERE tendangnhap = '$username' AND enable = 1 LIMIT 1";
        return $this->fetchOne($sql) !== null;
    }

    /**
     * Cập nhật tài khoản
     */
    public function updateUser($username, $data) {
        $username = $this->escape($username);
        $set = [];
        foreach ($data as $key => $value) {
            if ($key !== 'tendangnhap' && $key !== 'id') {
                $set[] = "$key = '" . $this->escape($value) . "'";
            }
        }
        if (empty($set)) {
            return true;
        }
        $setString = implode(', ', $set);
        $sql = "UPDATE {$this->table} SET $setString WHERE tendangnhap = '$username'";
        return $this->query($sql);
    }

    /**
     * Cập nhật tài khoản theo ID
     */
    public function updateUserById($id, $data) {
        $id = $this->escape($id);
        $set = [];
        foreach ($data as $key => $value) {
            if ($key !== 'id') {
                $set[] = "$key = '" . $this->escape($value) . "'";
            }
        }
        if (empty($set)) {
            return true;
        }
        $setString = implode(', ', $set);
        $sql = "UPDATE {$this->table} SET $setString WHERE id = $id";
        return $this->query($sql);
    }

    /**
     * Đếm người dùng theo role
     */
    public function countByRole($role) {
        $role = intval($role);
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE loaithanhvien = $role AND enable = 1";
        $result = $this->fetchOne($sql);
        return $result['total'] ?? 0;
    }
}
?>
