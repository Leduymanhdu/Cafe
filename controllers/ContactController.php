<?php
require_once __DIR__ . '/../models/Contact.php';

/**
 * Contact Controller
 */
class ContactController {
    private $contactModel;

    public function __construct() {
        $this->contactModel = new Contact();
    }

    /**
     * Gửi liên hệ
     */
    public function submit($data) {
        // Validate
        if (empty($data['hoten']) || empty($data['email']) || empty($data['noidung'])) {
            return ['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin'];
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Email không hợp lệ'];
        }

        if ($this->contactModel->create($data)) {
            return ['success' => true, 'message' => 'Gửi liên hệ thành công. Chúng tôi sẽ phản hồi sớm'];
        } else {
            return ['success' => false, 'message' => 'Lỗi khi gửi liên hệ'];
        }
    }

    /**
     * Lấy tất cả liên hệ (admin)
     */
    public function getAll() {
        return $this->contactModel->getAll();
    }

    /**
     * Xóa liên hệ
     */
    public function delete($id) {
        return $this->contactModel->delete($id);
    }
}
?>
