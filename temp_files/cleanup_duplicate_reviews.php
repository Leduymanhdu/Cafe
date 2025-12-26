<?php
/**
 * Script dọn dẹp đánh giá trùng lặp
 * Chạy file này 1 lần rồi XÓA ĐI
 */

require_once __DIR__ . '/core/Database.php';

echo "<!DOCTYPE html>";
echo "<html><head><meta charset='UTF-8'><title>Dọn dẹp đánh giá trùng</title></head><body>";
echo "<h2>🧹 Dọn dẹp đánh giá trùng lặp</h2>";

try {
    $db = new Database();
    
    // Bước 1: Tìm các đánh giá trùng
    echo "<h3>Bước 1: Tìm đánh giá trùng</h3>";
    $duplicatesSql = "
        SELECT user_id, sanpham_id, COUNT(*) as so_lan, GROUP_CONCAT(id ORDER BY id) as ids
        FROM danh_gia_san_pham 
        GROUP BY user_id, sanpham_id 
        HAVING COUNT(*) > 1
    ";
    
    $duplicates = $db->fetchAll($duplicatesSql);
    
    if (empty($duplicates)) {
        echo "<p style='color: green;'>✓ Không tìm thấy đánh giá trùng nào!</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Tìm thấy " . count($duplicates) . " nhóm đánh giá trùng:</p>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>User ID</th><th>Sản phẩm ID</th><th>Số lần</th><th>Các ID</th></tr>";
        
        foreach ($duplicates as $dup) {
            echo "<tr>";
            echo "<td>{$dup['user_id']}</td>";
            echo "<td>{$dup['sanpham_id']}</td>";
            echo "<td>{$dup['so_lan']}</td>";
            echo "<td>{$dup['ids']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Bước 2: Xóa các bản trùng (giữ lại ID nhỏ nhất - bản đầu tiên)
        echo "<h3>Bước 2: Xóa các bản trùng</h3>";
        
        $deletedCount = 0;
        foreach ($duplicates as $dup) {
            $ids = explode(',', $dup['ids']);
            $keepId = $ids[0]; // Giữ lại ID đầu tiên (nhỏ nhất)
            $deleteIds = array_slice($ids, 1); // Xóa các ID còn lại
            
            if (!empty($deleteIds)) {
                $placeholders = implode(',', array_fill(0, count($deleteIds), '?'));
                $deleteSql = "DELETE FROM danh_gia_san_pham WHERE id IN ($placeholders)";
                
                $stmt = $db->getConnection()->prepare($deleteSql);
                $stmt->execute($deleteIds);
                
                $deleted = $stmt->rowCount();
                $deletedCount += $deleted;
                
                echo "<p>• User {$dup['user_id']} - Sản phẩm {$dup['sanpham_id']}: ";
                echo "Giữ ID {$keepId}, xóa " . count($deleteIds) . " bản (IDs: " . implode(', ', $deleteIds) . ")</p>";
            }
        }
        
        echo "<p style='color: green; font-weight: bold;'>✓ Đã xóa tổng cộng {$deletedCount} đánh giá trùng!</p>";
    }
    
    // Bước 3: Kiểm tra lại
    echo "<h3>Bước 3: Kiểm tra lại</h3>";
    $checkDuplicates = $db->fetchAll($duplicatesSql);
    
    if (empty($checkDuplicates)) {
        echo "<p style='color: green; font-weight: bold;'>✓✓✓ HOÀN TẤT! Không còn đánh giá trùng nào!</p>";
    } else {
        echo "<p style='color: red;'>✗ Vẫn còn " . count($checkDuplicates) . " nhóm đánh giá trùng. Vui lòng kiểm tra lại!</p>";
    }
    
    echo "<hr>";
    echo "<p style='color: red; font-weight: bold;'>⚠ QUAN TRỌNG: Sau khi chạy xong, hãy XÓA file cleanup_duplicate_reviews.php này đi!</p>";
    echo "<p><a href='views/pages/product-detail.php?id=13'>← Quay lại trang sản phẩm</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Lỗi: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}

echo "</body></html>";
