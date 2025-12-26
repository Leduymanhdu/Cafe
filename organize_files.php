<?php
/**
 * Script tự động sắp xếp file cho gọn gàng
 * Chạy 1 lần rồi XÓA
 */

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Sắp xếp file</title></head><body>";
echo "<h2>🗂️ Sắp xếp lại cấu trúc thư mục</h2>";
echo "<style>body{font-family:Arial;padding:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

$moved = 0;
$errors = 0;

// Tạo thư mục đích
$dirs = [
    'legacy_system' => 'Hệ thống cũ (legacy)',
    'docs' => 'Tài liệu',
    'temp_files' => 'File tạm thời'
];

foreach ($dirs as $dir => $desc) {
    if (!is_dir(__DIR__ . '/' . $dir)) {
        mkdir(__DIR__ . '/' . $dir, 0777, true);
        echo "<p class='success'>✓ Tạo thư mục: $dir ($desc)</p>";
    }
}

// Danh sách file hệ thống cũ cần chuyển vào legacy_system/
$legacyFiles = [
    // PHP files cũ
    'bill.php', 'bill_admin.php',
    'cart.php', 'cart_admin.php', 'cart_wrapper.php',
    'cat.php', 'category.php',
    'checkout.php',
    'chitiet.php', 'chitiet1.php',
    'contact.php', 'contact.html',
    'dangki.php',
    'form.php', 'formsanpham.php', 'formsanpham_nhom.php',
    'fullsp.php',
    'function.php', 'function_bill_admin.php', 'function_cart_admin.php',
    'function_lienhe.php', 'function_nhomsanpham.php', 'function_sanpham.php',
    'function_taikhoan.php',
    'headerquantri.php',
    'huy_don_hang.php',
    'ketnoi.php',
    'lienhe.php', 'lienhe1.php',
    'order-detail.php', 'orders.php',
    'product-detail.php', 'products.php',
    'sanpham.php', 'sanpham_nhom.php',
    'search.php',
    'suasanpham.php', 'suasanpham_nhom.php', 'suataikhoan.php',
    'taikhoan.php',
    'thuvien.php',
    'timkiemsp.php',
    'tintuc.php', 'tintuc1.php', 'tintuc2.php', 'tintuc3.php',
    'xemdonhang_dadat.php',
    'xoabill.php', 'xoacart.php', 'xoaform.php', 'xoalienhe.php',
    'xoasanpham.php', 'xoasanpham_nhom.php',
    
    // CSS/HTML cũ
    'style.css', 'hi.css',
    'index.html',
];

// Danh sách file tài liệu cần chuyển vào docs/
$docFiles = [
    'ADMIN_CHANGES.md',
    'ADMIN_GUIDE.md',
    'API_DOCUMENTATION.md',
    'CHANGELOG.md',
    'COMPLETION_SUMMARY.md',
    'FINAL_REPORT.md',
    'INDEX.md',
    'INSTALLATION.md',
    'PROJECT_ANALYSIS.md',
    'README.md',
    'START_HERE.md',
];

// Danh sách file tạm/rác cần chuyển vào temp_files/
$tempFiles = [
    'cleanup_duplicate_reviews.php',
    'debug_reviews.php',
    'close()',
    'connect_error)',
    'fetch_assoc()',
    'query(\'DESCRIBE',
    'query(\'SHOW',
];

// Di chuyển legacy files
echo "<h3>📦 Di chuyển file hệ thống cũ...</h3>";
foreach ($legacyFiles as $file) {
    $source = __DIR__ . '/' . $file;
    $dest = __DIR__ . '/legacy_system/' . $file;
    
    if (file_exists($source)) {
        if (rename($source, $dest)) {
            echo "<p class='success'>✓ $file → legacy_system/</p>";
            $moved++;
        } else {
            echo "<p class='error'>✗ Lỗi di chuyển: $file</p>";
            $errors++;
        }
    }
}

// Di chuyển doc files
echo "<h3>📚 Di chuyển file tài liệu...</h3>";
foreach ($docFiles as $file) {
    $source = __DIR__ . '/' . $file;
    $dest = __DIR__ . '/docs/' . $file;
    
    if (file_exists($source)) {
        if (rename($source, $dest)) {
            echo "<p class='success'>✓ $file → docs/</p>";
            $moved++;
        } else {
            echo "<p class='error'>✗ Lỗi di chuyển: $file</p>";
            $errors++;
        }
    }
}

// Di chuyển temp files
echo "<h3>🗑️ Di chuyển file tạm thời...</h3>";
foreach ($tempFiles as $file) {
    $source = __DIR__ . '/' . $file;
    $dest = __DIR__ . '/temp_files/' . $file;
    
    if (file_exists($source)) {
        if (rename($source, $dest)) {
            echo "<p class='success'>✓ $file → temp_files/</p>";
            $moved++;
        } else {
            echo "<p class='error'>✗ Lỗi di chuyển: $file</p>";
            $errors++;
        }
    }
}

// Di chuyển thư mục cũ
echo "<h3>📁 Di chuyển thư mục cũ...</h3>";
$legacyDirs = [
    'cart' => 'legacy_system/cart',
    'form' => 'legacy_system/form',
    'quantri' => 'legacy_system/quantri',
    'assetss' => 'legacy_system/assetss',
];

foreach ($legacyDirs as $source => $dest) {
    $sourcePath = __DIR__ . '/' . $source;
    $destPath = __DIR__ . '/' . $dest;
    
    if (is_dir($sourcePath)) {
        if (rename($sourcePath, $destPath)) {
            echo "<p class='success'>✓ $source/ → $dest/</p>";
            $moved++;
        } else {
            echo "<p class='error'>✗ Lỗi di chuyển thư mục: $source/</p>";
            $errors++;
        }
    }
}

// Tóm tắt
echo "<hr>";
echo "<h3>📊 Kết quả:</h3>";
echo "<p class='success'><strong>✓ Đã di chuyển: $moved file/thư mục</strong></p>";
if ($errors > 0) {
    echo "<p class='error'><strong>✗ Lỗi: $errors</strong></p>";
}

echo "<hr>";
echo "<h3>📂 Cấu trúc mới:</h3>";
echo "<pre>";
echo "web/
├── 📁 api/              (API endpoints)
├── 📁 assets/           (CSS, JS, images hiện tại)
├── 📁 controllers/      (Controllers)
├── 📁 core/             (Core classes)
├── 📁 database/         (Database migrations)
├── 📁 handlers/         (Request handlers)
├── 📁 includes/         (Helper functions)
├── 📁 models/           (Models)
├── 📁 upload/           (Uploaded files)
├── 📁 views/            (Views - trang người dùng & admin)
├── 📁 web/              (?)
│
├── 📁 legacy_system/    ⬅️ HỆ THỐNG CŨ
│   ├── bill.php, cart.php, sanpham.php...
│   ├── function_*.php
│   ├── cart/, form/, quantri/, assetss/
│   └── ... (tất cả file PHP cũ)
│
├── 📁 docs/             ⬅️ TÀI LIỆU
│   └── README.md, CHANGELOG.md, API_DOCUMENTATION.md...
│
├── 📁 temp_files/       ⬅️ FILE TẠM/RÁC
│   └── cleanup_*.php, debug_*.php...
│
├── index.php           (Trang chủ mới)
├── login.php           (Đăng nhập)
├── register.php        (Đăng ký)
├── logout.php          (Đăng xuất)
└── webbanhang.sql      (Database)
";
echo "</pre>";

echo "<hr>";
echo "<p class='info'><strong>⚠️ LƯU Ý:</strong></p>";
echo "<ul>";
echo "<li>Các file đang hoạt động được giữ nguyên ở thư mục gốc</li>";
echo "<li>File cũ đã chuyển vào <strong>legacy_system/</strong> - có thể xóa sau khi test</li>";
echo "<li>Tài liệu đã chuyển vào <strong>docs/</strong></li>";
echo "<li>File tạm đã chuyển vào <strong>temp_files/</strong> - có thể xóa ngay</li>";
echo "<li><strong style='color:red;'>Nhớ XÓA file organize_files.php này sau khi chạy xong!</strong></li>";
echo "</ul>";

echo "<hr>";
echo "<p><a href='index.php'>← Về trang chủ</a></p>";

echo "</body></html>";
