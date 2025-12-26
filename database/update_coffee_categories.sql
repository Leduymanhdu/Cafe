-- Cập nhật danh mục từ giày sang loại cà phê
-- Xóa sản phẩm cũ trước (nếu cần giữ database sạch)
-- DELETE FROM `sanpham1`;

-- Cập nhật danh mục hiện có thành các loại cà phê
UPDATE `sanpham_nhom` SET `tennhom` = 'Cà Phê Espresso', `ghichu` = 'Cà phê pha máy đậm đà, hương vị mạnh mẽ' WHERE `id` = 1;
UPDATE `sanpham_nhom` SET `tennhom` = 'Cà Phê Latte', `ghichu` = 'Cà phê espresso pha với sữa tươi, béo ngọt' WHERE `id` = 2;
UPDATE `sanpham_nhom` SET `tennhom` = 'Cà Phê Cappuccino', `ghichu` = 'Espresso với sữa bọt mềm mịn, vị đắng nhẹ' WHERE `id` = 3;
UPDATE `sanpham_nhom` SET `tennhom` = 'Cà Phê Americano', `ghichu` = 'Espresso pha loãng, vị thanh nhẹ' WHERE `id` = 4;

-- Thêm các danh mục mới (nếu chưa đủ)
INSERT INTO `sanpham_nhom` (`tennhom`, `ghichu`, `enable`, `created_at`) 
SELECT 'Cà Phê Mocha', 'Cà phê pha socola, kem tươi thơm ngon', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM `sanpham_nhom` WHERE `id` = 5);

INSERT INTO `sanpham_nhom` (`tennhom`, `ghichu`, `enable`, `created_at`) 
SELECT 'Cà Phê Phin', 'Cà phê truyền thống Việt Nam, đậm đà', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM `sanpham_nhom` WHERE `id` = 6);

INSERT INTO `sanpham_nhom` (`tennhom`, `ghichu`, `enable`, `created_at`) 
SELECT 'Cà Phê Sữa Đá', 'Cà phê phin kết hợp sữa đặc, mát lạnh', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM `sanpham_nhom` WHERE `id` = 7);

INSERT INTO `sanpham_nhom` (`tennhom`, `ghichu`, `enable`, `created_at`) 
SELECT 'Cold Brew', 'Cà phê ủ lạnh 12-24h, vị ngọt tự nhiên', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM `sanpham_nhom` WHERE `id` = 8);

INSERT INTO `sanpham_nhom` (`tennhom`, `ghichu`, `enable`, `created_at`) 
SELECT 'Cà Phê Specialty', 'Cà phê đặc sản từ các vùng trồng nổi tiếng', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM `sanpham_nhom` WHERE `id` = 9);

-- Cập nhật mô tả sản phẩm mẫu
UPDATE `sanpham1` SET 
    `mota` = 'Cà phê nguyên chất, rang xay tại quán. Hương vị đậm đà, thơm ngon.' 
WHERE `mota` IS NULL OR `mota` = '';
