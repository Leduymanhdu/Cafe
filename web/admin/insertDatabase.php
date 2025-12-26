<?php
include('../libs/config.php');

try {
    // Bắt đầu giao dịch
    $conn->beginTransaction();

    // Thêm nhân viên
    $sql = "INSERT INTO NHANVIEN (TENNV, USERNAME, PWD) VALUES (:tennv, :username, :pwd)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':tennv' => 'Nguyễn Đăng',
        ':username' => 'dang',
        ':pwd' => password_hash('123', PASSWORD_DEFAULT)
    ]);

    // Thêm loại sản phẩm
    $sql = "INSERT IGNORE INTO loai_sp (tenloai, ghichu) VALUES (:tenloai, :ghichu)";
    $stmt = $conn->prepare($sql);
    $loai_sp_data = [
        ['Nike', 'Nhật bản trên 20 năm'],
        ['Adidas', 'Nhật bản'],
        ['LaForce', 'LG Electronics'],
        ['Jordan', 'Công ty công nghiệp Sony, gọi tắt là Sony']
    ];
    foreach ($loai_sp_data as $data) {
        $stmt->execute([':tenloai' => $data[0], ':ghichu' => $data[1]]);
    }

    // Thêm sản phẩm
    $sql = "INSERT INTO san_pham (idlsp, tensp, hinhsp, thongtinsp, gianhap) VALUES (:idlsp, :tensp, :hinhsp, :thongtinsp, :gianhap)";
    $stmt = $conn->prepare($sql);
    $san_pham_data = [
        [2, 'Giày Thể Thao Nike Air Force 1 Low White Black CT3839-100 Màu Trắng Đen Size 40', 'nike11.jpg', "Mã SP: h094566\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu sắc: Trắng, đen\nChất liệu: Da cao cấp", 0],
        [2, 'Giày Tennis/Pickleball Nike Air Zoom Challenge FQ4155-101 Màu Trắng/Hồng Size 38.5', '2.jpg', "Mã SP: h094566\nXuất xứ: Mỹ\nGiới tính: Nữ\nMàu sắc: Trắng phối hồng\nChất liệu: Vải cao cấp", 0],
        [2, 'Giày Thể Thao Nam Nike Air Jordan 1 Low Alternate Bred Toe 553560-066 Màu Đỏ Phối Đen Size 38.5', '3.jpg', "Mã SP: h174429\nXuất xứ: Mỹ\nGiới tính: Nam\nMàu sắc: Đỏ phối đen\nChất liệu: Da cao cấp", 0],
        [2, 'Giày Thể Thao Nike Air Jordan 1 Elevate Low Shoes DH7004-109 Màu Đen Trắng Size 35.5', '4.jpg', "Mã SP: h157427\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu sắc: Đen trắng\nChất liệu: Da cao cấp", 0],
        [4, 'Giày da nam Oxford họa tiết vân da rắn GNLABC001-D', '1.jpg', "Giày Oxford nam mũi nhọn dập vân da rắn\nĐế: Cao su nguyên khối\nChất liệu: Da bò cao cấp\nMàu: Đen bóng\nXuất xứ: LaForce", 0],
        [4, 'Giày Derby buộc dây đế chunky cao cấp GNLA12-602-D', '22.jpg', "Giày Derby đế cao su chunky hiện đại\nChất liệu: Da bò nhập khẩu\nMàu: Đen\nXuất xứ: LaForce", 0],
        [4, 'Giày tây nam Cap Toe Derby da bóng GNLAJD6576-107-D', '33.jpg', "Captoe Derby da bóng\nĐế: Phíp khâu chắc chắn\nChất liệu: Da bò cao cấp\nMàu: Đen\nXuất xứ: LaForce", 0],
        [4, 'Giày nam Penny Loafer da lộn nâu đỏ GNLA0828-N', '44.jpg', "Giày Penny Loafer da lộn\nĐế: Phíp chắc chắn\nDa bò thật cao cấp\nMàu: Nâu đỏ\nXuất xứ: LaForce", 0],
        [3, 'Giày Air Force 1 Low x Louis Vuitton "Metallic Gold"', 'giay_air.png', "SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp", 0],
        [3, 'Giày Nike Air Jordan 1 Low "Panda"', 'jordan.png', "SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp", 19000000],
        [3, 'Giày Nike Air Jordan 4 Retro "Pine Green"', 'jordan4.png', "SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp", 5000000],
        [3, 'Giày Nike Wmns Air Jordan 1 Low "White Wolf Grey" DC0774-105', 'jodanlow.png', "SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp", 5000000],
        [1, 'Giày Adidas Forum Low ‘‘Core Black’’ IG5513', 'adidas1.png', "SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp", 5000000],
        [1, 'Giày Adidas NMD_CS1 Primeknit ‘‘Gore-Tex’’ BY9404', 'adidas2.jpeg', "SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp", 5000000],
        [1, 'Giày Adidas Samba OG ‘‘Talchum Pack ‑ Scarlet’’ IG8905', 'adidas3.png', "SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp", 5000000],
        [1, 'Giày Adidas Stan Smith ‘‘Mid Navy’’ M20325', 'adidas4.jpeg', "SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp", 5000000]
    ];
    foreach ($san_pham_data as $data) {
        $stmt->execute([
            ':idlsp' => $data[0],
            ':tensp' => $data[1],
            ':hinhsp' => $data[2],
            ':thongtinsp' => $data[3],
            ':gianhap' => $data[4]
        ]);
    }

    // Commit giao dịch
    $conn->commit();
    echo "Thêm dữ liệu mẫu thành công!";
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