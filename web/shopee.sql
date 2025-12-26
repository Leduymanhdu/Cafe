-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 04, 2024 at 09:06 AM
-- Server version: 5.7.36
-- PHP Version: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `chitiet_sp`
--
CREATE TABLE NHANVIEN (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    TENNV VARCHAR(255),
    USERNAME VARCHAR(100),
    PWD VARCHAR(100),
    ROLE ENUM('admin', 'user') NOT NULL DEFAULT 'user'
);
INSERT INTO NHANVIEN (TEN, USERNAME, PASSWORD, ROLE) VALUES
('Admin User', 'admin', 'admin123', 'admin'),
('Regular User', 'user1', 'user123', 'user');

-- INSERT INTO NHANVIEN (TENNV, USERNAME, PWD, ROLE) VALUES 
-- ('Admin User', 'admin', 'admin123', 'admin'),
-- ('Regular User', 'user1', 'user123', 'user');

-- CREATE TABLE NHANVIEN (
--     IDNV INT AUTO_INCREMENT PRIMARY KEY,
--     USERNAME VARCHAR(50) NOT NULL UNIQUE,
--     PWD VARCHAR(255) NOT NULL,
--     ROLE ENUM('admin', 'user') NOT NULL DEFAULT 'user'
-- );

-- -- Thêm dữ liệu mẫu
-- INSERT INTO NHANVIEN (TENNV, USERNAME, PWD, ROLE) VALUES 
-- ('Admin User', 'admin', 'admin123', 'admin'),
-- ('Regular User', 'user1', 'user123', 'user');

DROP TABLE IF EXISTS `chitiet_sp`;
CREATE TABLE IF NOT EXISTS `chitiet_sp` (
  `idctsp` int(11) NOT NULL AUTO_INCREMENT,
  `idsp` int(11) NOT NULL,
  `tenct` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `hinhct` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `thongtinct` text COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`idctsp`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `chitiet_sp`
--

INSERT INTO `chitiet_sp` (`idctsp`, `idsp`, `tenct`, `hinhct`, `thongtinct`) VALUES
(1, 5, 'Acer TravelMate B3 TMB311 31 P49D N5030 (NX.VNFSV.005)', 'hinh2.jpg', 'Model\r\n\r\nLaptop MSI Prestige 14 A11SC 203VN\r\n\r\nCPU\r\n\r\nIntel® i7-1195G7 Gen 11th (2.9GHz upto 5.0GHz, 4 Cores, 8 Threads, 12MB Cache)\r\n\r\nRAM\r\n\r\n16GB LPDDR4 4267MHz Onboard\r\n\r\nỔ cứng\r\n\r\nSSD 512GB M.2 PCIe (1 slot)\r\n\r\nCD/DVD\r\n\r\nNone\r\n\r\nCard VGA\r\n\r\nNvidia GeForce® GTX 1650 4GB GDDR6 + Intel® Iris® Xe Graphics\r\n\r\nMàn hình\r\n\r\n14.1-inch FHD (1920x1080), tấm nền IPS, 100% sRGB, viền mỏng, chống chói, góc mở 180*.\r\n\r\nKết nối\r\n\r\nKiller Wi-Fi 6E 802.11ax + Bluetooth 5.2\r\n\r\nTích hợp\r\n\r\n2 x USB Type-C (support Thunderbolt™4 / DisplayPort / PowerDelivery)\r\n1 x USB 3.1\r\n1 x MicroSD Reader Card\r\n1 x Camera HD 720P\r\n1 x FingerPrint\r\n1 x Jack Audio™ 3.5mm with Hi-Res Audio\r\n2 x Speaker \r\n\r\nBàn phím\r\n\r\nChiclet keyboard with Led\r\n\r\nPin\r\n\r\n52WHrs Li-ion Battery\r\n\r\nTrọng lượng\r\n\r\n1.29 kg\r\n\r\nKích thước\r\n\r\n319 x 219 x 15.9 mm (Dài x Rộng x Dày)\r\n\r\nHệ điều hành\r\n\r\nWindows 10 bản quyền\r\n\r\nMàu sắc\r\n\r\nMàu trắng (White)\r\n\r\nTình trạng\r\n\r\nMới 100%, hàng chính hãng, đầy đủ phụ kiện\r\n\r\nThời gian bảo hành\r\n\r\nBảo hành 24 tháng chính hãng tại TTBH MSI toàn quốc'),
(2, 5, 'HP 340s G7 i3 1005G1 (240Q4PA)', 'hình.jpg', 'Model\r\n\r\nLaptop MSI Prestige 14 A11SC 203VN\r\n\r\nCPU\r\n\r\nIntel® i7-1195G7 Gen 11th (2.9GHz upto 5.0GHz, 4 Cores, 8 Threads, 12MB Cache)\r\n\r\nRAM\r\n\r\n16GB LPDDR4 4267MHz Onboard\r\n\r\nỔ cứng\r\n\r\nSSD 512GB M.2 PCIe (1 slot)\r\n\r\nCD/DVD\r\n\r\nNone\r\n\r\nCard VGA\r\n\r\nNvidia GeForce® GTX 1650 4GB GDDR6 + Intel® Iris® Xe Graphics\r\n\r\nMàn hình\r\n\r\n14.1-inch FHD (1920x1080), tấm nền IPS, 100% sRGB, viền mỏng, chống chói, góc mở 180*.\r\n\r\nKết nối\r\n\r\nKiller Wi-Fi 6E 802.11ax + Bluetooth 5.2\r\n\r\nTích hợp\r\n\r\n2 x USB Type-C (support Thunderbolt™4 / DisplayPort / PowerDelivery)\r\n1 x USB 3.1\r\n1 x MicroSD Reader Card\r\n1 x Camera HD 720P\r\n1 x FingerPrint\r\n1 x Jack Audio™ 3.5mm with Hi-Res Audio\r\n2 x Speaker \r\n\r\nBàn phím\r\n\r\nChiclet keyboard with Led\r\n\r\nPin\r\n\r\n52WHrs Li-ion Battery\r\n\r\nTrọng lượng\r\n\r\n1.29 kg\r\n\r\nKích thước\r\n\r\n319 x 219 x 15.9 mm (Dài x Rộng x Dày)\r\n\r\nHệ điều hành\r\n\r\nWindows 10 bản quyền\r\n\r\nMàu sắc\r\n\r\nMàu trắng (White)\r\n\r\nTình trạng\r\n\r\nMới 100%, hàng chính hãng, đầy đủ phụ kiện\r\n\r\nThời gian bảo hành\r\n\r\nBảo hành 24 tháng chính hãng tại TTBH MSI toàn quốc'),
(3, 5, 'HP 340s G7 i3 1005G1 2023', 'hinh2.jpg', 'Model\r\n\r\nLaptop MSI Prestige 14 A11SC 203VN\r\n\r\nCPU\r\n\r\nIntel® i7-1195G7 Gen 11th (2.9GHz upto 5.0GHz, 4 Cores, 8 Threads, 12MB Cache)\r\n\r\nRAM\r\n\r\n16GB LPDDR4 4267MHz Onboard\r\n\r\nỔ cứng\r\n\r\nSSD 512GB M.2 PCIe (1 slot)\r\n\r\nCD/DVD\r\n\r\nNone\r\n\r\nCard VGA\r\n\r\nNvidia GeForce® GTX 1650 4GB GDDR6 + Intel® Iris® Xe Graphics\r\n\r\nMàn hình\r\n\r\n14.1-inch FHD (1920x1080), tấm nền IPS, 100% sRGB, viền mỏng, chống chói, góc mở 180*.\r\n\r\nKết nối\r\n\r\nKiller Wi-Fi 6E 802.11ax + Bluetooth 5.2\r\n\r\nTích hợp\r\n\r\n2 x USB Type-C (support Thunderbolt™4 / DisplayPort / PowerDelivery)\r\n1 x USB 3.1\r\n1 x MicroSD Reader Card\r\n1 x Camera HD 720P\r\n1 x FingerPrint\r\n1 x Jack Audio™ 3.5mm with Hi-Res Audio\r\n2 x Speaker \r\n\r\nBàn phím\r\n\r\nChiclet keyboard with Led\r\n\r\nPin\r\n\r\n52WHrs Li-ion Battery\r\n\r\nTrọng lượng\r\n\r\n1.29 kg\r\n\r\nKích thước\r\n\r\n319 x 219 x 15.9 mm (Dài x Rộng x Dày)\r\n\r\nHệ điều hành\r\n\r\nWindows 10 bản quyền\r\n\r\nMàu sắc\r\n\r\nMàu trắng (White)\r\n\r\nTình trạng\r\n\r\nMới 100%, hàng chính hãng, đầy đủ phụ kiện\r\n\r\nThời gian bảo hành\r\n\r\nBảo hành 24 tháng chính hãng tại TTBH MSI toàn quốc'),
(4, 5, 'MacBook Air M1 2020 7-core GPU', 'hinh2.jpg', 'Model\r\n\r\nLaptop MSI Prestige 14 A11SC 203VN\r\n\r\nCPU\r\n\r\nIntel® i7-1195G7 Gen 11th (2.9GHz upto 5.0GHz, 4 Cores, 8 Threads, 12MB Cache)\r\n\r\nRAM\r\n\r\n16GB LPDDR4 4267MHz Onboard\r\n\r\nỔ cứng\r\n\r\nSSD 512GB M.2 PCIe (1 slot)\r\n\r\nCD/DVD\r\n\r\nNone\r\n\r\nCard VGA\r\n\r\nNvidia GeForce® GTX 1650 4GB GDDR6 + Intel® Iris® Xe Graphics\r\n\r\nMàn hình\r\n\r\n14.1-inch FHD (1920x1080), tấm nền IPS, 100% sRGB, viền mỏng, chống chói, góc mở 180*.\r\n\r\nKết nối\r\n\r\nKiller Wi-Fi 6E 802.11ax + Bluetooth 5.2\r\n\r\nTích hợp\r\n\r\n2 x USB Type-C (support Thunderbolt™4 / DisplayPort / PowerDelivery)\r\n1 x USB 3.1\r\n1 x MicroSD Reader Card\r\n1 x Camera HD 720P\r\n1 x FingerPrint\r\n1 x Jack Audio™ 3.5mm with Hi-Res Audio\r\n2 x Speaker \r\n\r\nBàn phím\r\n\r\nChiclet keyboard with Led\r\n\r\nPin\r\n\r\n52WHrs Li-ion Battery\r\n\r\nTrọng lượng\r\n\r\n1.29 kg\r\n\r\nKích thước\r\n\r\n319 x 219 x 15.9 mm (Dài x Rộng x Dày)\r\n\r\nHệ điều hành\r\n\r\nWindows 10 bản quyền\r\n\r\nMàu sắc\r\n\r\nMàu trắng (White)\r\n\r\nTình trạng\r\n\r\nMới 100%, hàng chính hãng, đầy đủ phụ kiện\r\n\r\nThời gian bảo hành\r\n\r\nBảo hành 24 tháng chính hãng tại TTBH MSI toàn quốc');

-- --------------------------------------------------------

--
-- Table structure for table `dathang`
--

DROP TABLE IF EXISTS `dathang`;
CREATE TABLE IF NOT EXISTS `dathang` (
  `idkh` int(11) NOT NULL AUTO_INCREMENT,
  `tenkh` text COLLATE utf8_unicode_ci NOT NULL,
  `gt` text COLLATE utf8_unicode_ci NOT NULL,
  `diachi` text COLLATE utf8_unicode_ci NOT NULL,
  `dienthoai` text COLLATE utf8_unicode_ci NOT NULL,
  `email` text COLLATE utf8_unicode_ci NOT NULL,
  `Ngaysinh` text COLLATE utf8_unicode_ci NOT NULL,
  `cmnd` text COLLATE utf8_unicode_ci NOT NULL,
  `thanhtoan` text COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`idkh`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `dathang`
--

INSERT INTO `dathang` (`idkh`, `tenkh`, `gt`, `diachi`, `dienthoai`, `email`, `Ngaysinh`, `cmnd`, `thanhtoan`) VALUES
(1, 'Nguyễn Đăng', '1', 'Nguyễn Hữu Cảnh Q7', '0907538649', 'dang@hotec.edu.vn', '1/1/2002', '32534546546', '3');

-- --------------------------------------------------------

--
-- Table structure for table `don_hang`
--

DROP TABLE IF EXISTS `don_hang`;
CREATE TABLE IF NOT EXISTS `don_hang` (
  `iddh` int(11) NOT NULL AUTO_INCREMENT,
  `idkh` int(11) NOT NULL,
  `idsp` int(11) NOT NULL,
  `ngaydh` text COLLATE utf8_unicode_ci NOT NULL,
  `sl` int(11) NOT NULL,
  PRIMARY KEY (`iddh`)
) ENGINE=MyISAM AUTO_INCREMENT=36 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `don_hang`
--

INSERT INTO `don_hang` (`iddh`, `idkh`, `idsp`, `ngaydh`, `sl`) VALUES
(29, 126, 1, '28/09/2022 - 08:34:12', 3),
(28, 125, 9, '27/09/2022 - 00:12:05', 3),
(27, 125, 1, '27/09/2022 - 00:12:05', 2),
(30, 127, 1, '04/03/2024 - 06:50:50', 1),
(31, 127, 9, '04/03/2024 - 06:50:50', 1),
(32, 127, 4, '04/03/2024 - 06:50:50', 1),
(33, 128, 1, '04/03/2024 - 07:59:30', 1),
(34, 128, 2, '04/03/2024 - 07:59:30', 1),
(35, 129, 1, '04/03/2024 - 08:00:51', 1);

-- --------------------------------------------------------

--
-- Table structure for table `khach_hang`
--

DROP TABLE IF EXISTS `khach_hang`;
CREATE TABLE IF NOT EXISTS `khach_hang` (
  `idkh` int(11) NOT NULL AUTO_INCREMENT,
  `tenkh` text COLLATE utf8_unicode_ci NOT NULL,
  `dcgiaohang` text COLLATE utf8_unicode_ci NOT NULL,
  `diachi` text COLLATE utf8_unicode_ci NOT NULL,
  `email` text COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`idkh`)
) ENGINE=MyISAM AUTO_INCREMENT=130 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `khach_hang`
--

INSERT INTO `khach_hang` (`idkh`, `tenkh`, `dcgiaohang`, `diachi`, `email`) VALUES
(126, 'Nguyễn Đăng', '32432', 'Nguyễn Hữu Cảnh Q7', 'dang@hotec.edu.vn'),
(125, 'Nguyễn Đăng', '0904567890', 'Nguyễn Hữu Cảnh Q7', 'dang@hotec.edu.vn'),
(127, 'Đăng', '35435435', 'tân Bình TPHCM', 'dang@gmail.comvn'),
(128, 'Đăng', '123456', 'tân Bình TPHCM', 'dang@gmail.comvn'),
(129, 'Đăng', '123456', 'tân Bình TPHCM', 'nguyengiaquangdang@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `loai_sp`
--

DROP TABLE IF EXISTS `loai_sp`;
CREATE TABLE IF NOT EXISTS `loai_sp` (
  `idlsp` int(11) NOT NULL AUTO_INCREMENT,
  `tenloai` text COLLATE utf8_unicode_ci NOT NULL,
  `ghichu` text COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`idlsp`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `loai_sp`
--

INSERT INTO `loai_sp` (`idlsp`, `tenloai`, `ghichu`) VALUES
(1, 'Adidas', 'Nhật bản trên 20 năm'),
(2, 'Jordan', 'Nhật bản'),
(3, 'Giày da', 'LG Electronics'),
(4, 'Nike', 'Công ty công nghiệp Sony, gọi tắt là Sony');

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_code` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `product_name` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `product_desc` tinytext COLLATE utf8_unicode_ci NOT NULL,
  `product_img_name` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_code` (`product_code`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_code`, `product_name`, `product_desc`, `product_img_name`, `price`) VALUES
(1, 'PD1001', 'Android Phone FX1', 'Di sertakan secara rambang yang lansung tidak munasabah. Jika anda ingin menggunakan Lorem Ipsum, anda perlu memastikan bahwa tiada apa yang', 'android-phone.jpg', '200.50'),
(2, 'PD1002', 'Television DXT', 'Ia menggunakan kamus yang mengandungi lebih 200 ayat Latin, bersama model dan struktur ayat Latin, untuk menghasilkan Lorem Ipsum yang munasabah.', 'lcd-tv.jpg', '500.85'),
(3, 'PD1003', 'External Hard Disk', 'Ada banyak versi dari mukasurat-mukasurat Lorem Ipsum yang sedia ada, tetapi kebanyakkannya telah diubahsuai, lawak jenaka diselitkan, atau ayat ayat yang', 'external-hard-disk.jpg', '100.00'),
(4, 'PD1004', 'Wrist Watch GE2', 'Memalukan akan terselit didalam di tengah tengah kandungan text. Semua injin Lorem Ipsum didalam Internet hanya mengulangi text, sekaligus menjadikan injin kami sebagai yang terunggul dan tepat sekali di Internet.', 'wrist-watch.jpg', '400.30');

-- --------------------------------------------------------

--
-- Table structure for table `san_pham`
--

DROP TABLE IF EXISTS `san_pham`;
CREATE TABLE IF NOT EXISTS `san_pham` (
  `idsp` int(250) NOT NULL AUTO_INCREMENT,
  `idlsp` int(11) NOT NULL,
  `tensp` text COLLATE utf8_unicode_ci NOT NULL,
  `hinhsp` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `thongtinsp` text COLLATE utf8_unicode_ci NOT NULL,
  `gianhap` double NOT NULL,
  PRIMARY KEY (`idsp`)
) ENGINE=MyISAM AUTO_INCREMENT=5557 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `san_pham`
--

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user'
);

-- Thêm tài khoản mẫu
INSERT INTO users (username, password, role) VALUES 
('admin', 'admin123', 'admin');

INSERT INTO `san_pham` (`idsp`, `idlsp`, `tensp`, `hinhsp`, `thongtinsp`, `gianhap`) VALUES
        (1, 1, 'Giày Thể Thao Nike Air Force 1 Low White Black CT3839-100 Màu Trắng Đen Size 40', 'nike11.jpg', 'Mã SP: h094566 \n Xuất xứ: Mỹ\nGiới tính: Unisex\nMàu sắc: Trắng, đen\nChất liệu: Da cao cấp', 0),
        (2, 1, 'Giày Tennis/Pickleball Nike Air Zoom Challenge FQ4155-101 Màu Trắng/Hồng Size 38.5', '2.jpg', 'Mã SP: h094566\nXuất xứ: Mỹ\nGiới tính: Nữ\nMàu sắc: Trắng phối hồng\nChất liệu: Vải cao cấp', 0),
        (3, 2, 'Giày Thể Thao Nam Nike Air Jordan 1 Low Alternate Bred Toe 553560-066 Màu Đỏ Phối Đen Size 38.5', '3.jpg', 'Mã SP: h174429\nXuất xứ: Mỹ\nGiới tính: Nam\nMàu sắc: Đỏ phối đen\nChất liệu: Da cao cấp', 0),
        (4, 2, 'Giày Thể Thao Nike Air Jordan 1 Elevate Low Shoes DH7004-109 Màu Đen Trắng Size 35.5', '4.jpg', 'Mã SP: h157427\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu sắc: Đen trắng\nChất liệu: Da cao cấp', 0),
        (5, 2, 'Giày da nam Oxford họa tiết vân da rắn GNLABC001-D', '1.jpg', 'Giày Oxford nam mũi nhọn dập vân da rắn\nĐế: Cao su nguyên khối\nChất liệu: Da bò cao cấp\nMàu: Đen bóng\nXuất xứ: LaForce', 0),
        (6, 2, 'Giày Derby buộc dây đế chunky cao cấp GNLA12-602-D', '22.jpg', 'Giày Derby đế cao su chunky hiện đại\nChất liệu: Da bò nhập khẩu\nMàu: Đen\nXuất xứ: LaForce', 0),
        (7, 2, 'Giày tây nam Cap Toe Derby da bóng GNLAJD6576-107-D', '33.jpg', 'Captoe Derby da bóng\nĐế: Phíp khâu chắc chắn\nChất liệu: Da bò cao cấp\nMàu: Đen\nXuất xứ: LaForce', 0),
        (8, 2, 'Giày nam Penny Loafer da lộn nâu đỏ GNLA0828-N', '44.jpg', 'Giày Penny Loafer da lộn\nĐế: Phíp chắc chắn\nDa bò thật cao cấp\nMàu: Nâu đỏ\nXuất xứ: LaForce', 0),
        (9, 2, 'Giày Air Force 1 Low x Louis Vuitton ''Metallic Gold''', 'giay air.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 0),
        (11, 2, 'Giày Nike Air Jordan 1 Low ''Panda''', 'jordan.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 19000000),
        (12, 1, 'Giày Nike Air Jordan 4 Retro ''Pine Green''', 'jordan4.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000),
        (122, 1, 'Giày Nike Wmns Air Jordan 1 Low ''White Wolf Grey'' DC0774-105', 'jodanlow.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000),
        (123, 1, 'Giày Adidas Forum Low ‘‘Core Black’’ IG5513', 'adidas1.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000),
        (124, 1, 'Giày Adidas NMD_CS1 Primeknit ‘‘Gore-Tex’’ BY9404', 'adidas2.jpeg', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000),
        (125, 1, 'Giày Adidas Samba OG ‘‘Talchum Pack ‑ Scarlet’’ IG8905', 'adidas3.png', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000),
        (126, 1, 'Giày Adidas Stan Smith ‘‘Mid Navy’’ M20325', 'adidas4.jpeg', 'SP: j232324\nXuất xứ: Mỹ\nGiới tính: Unisex\nMàu: Vàng\nChất liệu: Vải cao cấp', 5000000)";

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

--
-- Indexes for dumped tables
--

--
-- Indexes for table `loai_sp`
--
ALTER TABLE `loai_sp` ADD FULLTEXT KEY `tenloai` (`tenloai`);
ALTER TABLE `loai_sp` ADD FULLTEXT KEY `ghichu` (`ghichu`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

