<?php
include('../libs/config.php');

try {
    // Thiết lập chế độ lỗi PDO
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Bắt đầu giao dịch
    $conn->beginTransaction();

    // Tạo bảng NHANVIEN
    $sql = "CREATE TABLE IF NOT EXISTS NHANVIEN (
        MANV INT(11) UNSIGNED NOT NULL PRIMARY KEY AUTO_INCREMENT,
        TENNV VARCHAR(200) NOT NULL, 
        USERNAME TEXT NOT NULL,  
        PWD VARCHAR(100),
        ROLE VARCHAR(50) NOT NULL DEFAULT 'user'
    )";
    $conn->exec($sql);

    // Thêm cột ROLE nếu bảng đã tồn tại
    $sql = "ALTER TABLE NHANVIEN ADD COLUMN ROLE VARCHAR(50) NOT NULL DEFAULT 'user'";
    try {
        $conn->exec($sql);
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column name') === false) {
            throw $e; // Chỉ ném lỗi nếu không phải lỗi cột đã tồn tại
        }
    }

    // Tạo bảng USER
    $sql = "CREATE TABLE IF NOT EXISTS USER (
        ID INT(11) UNSIGNED NOT NULL PRIMARY KEY AUTO_INCREMENT,
        USERNAME VARCHAR(255) NOT NULL,
        PWD VARCHAR(255) NOT NULL,
        ROLE VARCHAR(50) NOT NULL
    )";
    $conn->exec($sql);

    // Tạo bảng LOAI_SP
    $sql = "CREATE TABLE IF NOT EXISTS LOAI_SP (
        IDLSP INT(11) UNSIGNED NOT NULL PRIMARY KEY AUTO_INCREMENT,
        TENLOAI VARCHAR(200),                 
        GHICHU TEXT
    )";
    $conn->exec($sql);

    // Tạo bảng SAN_PHAM
    $sql = "CREATE TABLE IF NOT EXISTS SAN_PHAM (
        IDSP INT(11) UNSIGNED NOT NULL PRIMARY KEY AUTO_INCREMENT,
        IDLSP INT(11) UNSIGNED NOT NULL,
        TENSP VARCHAR(200),                 
        THONGTINSP TEXT,
        HINHSP VARCHAR(100), 
        GIANHAP DOUBLE,
        CONSTRAINT pk_loai_sp FOREIGN KEY (IDLSP) REFERENCES LOAI_SP(IDLSP)
    )";
    $conn->exec($sql);

    // Tạo bảng CT_SANPHAM
    $sql = "CREATE TABLE IF NOT EXISTS CT_SANPHAM (
        ID INT(11) UNSIGNED NOT NULL PRIMARY KEY AUTO_INCREMENT,
        IDSP INT(11) UNSIGNED NOT NULL,  
        TOMTAT TEXT NOT NULL, 
        THONGTIN TEXT NULL, 
        HINHANH VARCHAR(100), 
        CONSTRAINT pk_sp_ctsp FOREIGN KEY (IDSP) REFERENCES SAN_PHAM(IDSP)
    )";
    $conn->exec($sql);

    // Tạo bảng KHACH_HANG
    $sql = "CREATE TABLE IF NOT EXISTS KHACH_HANG (
        IDKH INT(11) UNSIGNED NOT NULL PRIMARY KEY AUTO_INCREMENT,            
        TENKH VARCHAR(200), 
        DCGIAOHANG VARCHAR(200), 
        DIACHI VARCHAR(200),            
        EMAIL VARCHAR(200)
    )";
    $conn->exec($sql);

    // Tạo bảng DON_HANG
    $sql = "CREATE TABLE IF NOT EXISTS DON_HANG (
        IDDH INT(11) UNSIGNED NOT NULL PRIMARY KEY AUTO_INCREMENT,
        IDKH INT(11) UNSIGNED NOT NULL,
        IDSP INT(11) UNSIGNED NOT NULL,  
        NGAYDH TEXT,  
        SL INT(11),
        CONSTRAINT pk_KH_DH FOREIGN KEY (IDKH) REFERENCES KHACH_HANG(IDKH),
        CONSTRAINT pk_SP_DH FOREIGN KEY (IDSP) REFERENCES SAN_PHAM(IDSP)
    )";
    $conn->exec($sql);

    // Thêm nhân viên
    $sql = "INSERT INTO NHANVIEN (TENNV, USERNAME, PWD, ROLE) VALUES (N'Nguyễn Đăng', 'dang', :pwd, 'admin')";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['pwd' => password_hash('123', PASSWORD_DEFAULT)]);

    // Thêm user
    $sql = "INSERT INTO USER (USERNAME, PWD, ROLE) VALUES ('admin', :pwd, 'admin')";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['pwd' => password_hash('admin123', PASSWORD_DEFAULT)]);

    // Thêm loại sản phẩm
    $sql = "INSERT IGNORE INTO LOAI_SP (IDLSP, TENLOAI, GHICHU) VALUES
        (1, 'Nike', 'Nhật bản trên 20 năm'),
        (2, 'Adidas', 'Nhật bản'),
        (3, 'LaForce', 'LG Electronics'),
        (4, 'Jordan', 'Công ty công nghiệp Sony, gọi tắt là Sony')";
    $conn->exec($sql);

    // Thêm sản phẩm
    $sql = "INSERT INTO SAN_PHAM (IDLSP, TENSP, HINHSP, THONGTINSP, GIANHAP) VALUES
        (2, 'Giày Thể Thao Nike Air Force 1 Low White Black CT3839-100 Màu Trắng Đen Size 40', 'nike11.jpg', 'Mã SP: h094566\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu sắc: Trắng, đen\nChất liệu: Da cao cấp', 0),
        (2, 'Giày Tennis/Pickleball Nike Air Zoom Challenge FQ4155-101 Màu Trắng/Hồng Size 38.5', '2.jpg', 'Mã SP: h094566\nXuất xứ: Mỹ\nGiới tính: Nữ\nMàu sắc: Trắng phối hồng\nChất liệu: Vải cao cấp', 0),
        (2, 'Giày Thể Thao Nam Nike Air Jordan 1 Low Alternate Bred Toe 553560-066 Màu Đỏ Phối Đen Size 38.5', '3.jpg', 'Mã SP: h174429\nXuất xứ: Mỹ\nGiới tính: Nam\nMàu sắc: Đỏ phối đen\nChất liệu: Da cao cấp', 0),
        (2, 'Giày Thể Thao Nike Air Jordan 1 Elevate Low Shoes DH7004-109 Màu Đen Trắng Size 35.5', '4.jpg', 'Mã SP: h157427\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu sắc: Đen trắng\nChất liệu: Da cao cấp', 0),
        (4, 'Giày da nam Oxford họa tiết vân da rắn GNLABC001-D', '1.jpg', 'Giày Oxford nam mũi nhọn dập vân da rắn\nĐế: Cao su nguyên khối\nChất liệu: Da bò cao cấp\nMàu: Đen bóng\nXuất xứ: LaForce', 0),
        (4, 'Giày Derby buộc dây đế chunky cao cấp GNLA12-602-D', '22.jpg', 'Giày Derby đế cao su chunky hiện đại\nChất liệu: Da bò nhập khẩu\nMàu: Đen\nXuất xứ: LaForce', 0),
        (4, 'Giày tây nam Cap Toe Derby da bóng GNLAJD6576-107-D', '33.jpg', 'Captoe Derby da bóng\nĐế: Phíp khâu chắc chắn\nChất liệu: Da bò cao cấp\nMàu: Đen\nXuất xứ: LaForce', 0),
        (4, 'Giày nam Penny Loafer da lộn nâu đỏ GNLA0828-N', '44.jpg', 'Giày Penny Loafer da lộn\nĐế: Phíp chắc chắn\nDa bò thật cao cấp\nMàu: Nâu đỏ\nXuất xứ: LaForce', 0),
        (3, 'Giày Air Force 1 Low x Louis Vuitton ''Metallic Gold''', 'giay_air.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 0),
        (3, 'Giày Nike Air Jordan 1 Low ''Panda''', 'jordan.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 19000000),
        (3, 'Giày Nike Air Jordan 4 Retro ''Pine Green''', 'jordan4.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000),
        (3, 'Giày Nike Wmns Air Jordan 1 Low ''White Wolf Grey'' DC0774-105', 'jodanlow.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000),
        (1, 'Giày Adidas Forum Low ‘‘Core Black’’ IG5513', 'adidas1.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000),
        (1, 'Giày Adidas NMD_CS1 Primeknit ‘‘Gore-Tex’’ BY9404', 'adidas2.jpeg', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000),
        (1, 'Giày Adidas Samba OG ‘‘Talchum Pack ‑ Scarlet’’ IG8905', 'adidas3.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000),
        (1, 'Giày Adidas Stan Smith ‘‘Mid Navy’’ M20325', 'adidas4.jpeg', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000)";
    $conn->exec($sql);

    // Commit giao dịch
    $conn->commit();
    echo "Tạo bảng và thêm dữ liệu mẫu thành công!";
} catch (PDOException $e) {
    // Rollback nếu có lỗi
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo "Lỗi: " . $e->getMessage();
} finally {
    $conn = null;
}
?>