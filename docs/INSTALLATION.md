# 🚀 HƯỚNG DẪN CÀI ĐẶT & CHẠY DỰ ÁN WEBSHOP

## ✅ BƯỚC 1: CÀI ĐẶT XAMPP

### 1.1 Tải XAMPP

- Truy cập: https://www.apachefriends.org
- Chọn phiên bản mới nhất
- Download file cài đặt

### 1.2 Cài Đặt XAMPP

- Chạy file installer
- Chọn đường dẫn cài đặt (ví dụ: C:\xampp)
- Khi hỏi có cài đặt Apache và MySQL → Chọn **Yes**
- Hoàn thành cài đặt

### 1.3 Khởi Động XAMPP

- Mở **XAMPP Control Panel**
- Click **Start** cho:
  - **Apache** (web server)
  - **MySQL** (database)
- Chờ đến khi status chuyển sang **Running** (xanh lá)

---

## ✅ BƯỚC 2: CHUẨN BỊ DỰ ÁN

### 2.1 Copy Thư Mục Dự Án

- Thư mục dự án phải nằm trong: `C:\xampp\htdocs\`
- Nếu chưa có thư mục con, hãy tạo thư mục `web`
  - Mở File Explorer
  - Vào `C:\xampp\htdocs\`
  - Tạo mới thư mục tên `web`
- Copy tất cả file dự án vào thư mục `web`

### 2.2 Kiểm Tra Cấu Trúc Thư Mục

```
C:\xampp\htdocs\web\
├── core/
├── models/
├── controllers/
├── views/
├── includes/
├── upload/
├── assets/
├── index.php
├── login.php
├── register.php
├── logout.php
├── webbanhang.sql
└── README.md
```

---

## ✅ BƯỚC 3: CÀI ĐẶT DATABASE

### 3.1 Phương Pháp 1: Sử Dụng phpMyAdmin (Dễ Nhất)

1. **Mở phpMyAdmin**

   - Truy cập: `http://localhost/phpmyadmin`
   - Đăng nhập bằng:
     - Username: `root`
     - Password: (để trống)

2. **Tạo Database Mới**

   - Click **"New"** (góc trái)
   - Nhập Database name: `webbanhang`
   - Encoding: Chọn `utf8mb4_unicode_ci`
   - Click **Create**

3. **Import SQL File**
   - Chọn database `webbanhang` vừa tạo
   - Click tab **Import**
   - Click **Choose File** → Chọn file `webbanhang.sql`
   - Click **Import**
   - Đợi thông báo "Import successful"

### 3.2 Phương Pháp 2: Sử Dụng Command Line

```bash
# Mở Command Prompt (cmd) với quyền Admin
# Chuyển đến thư mục XAMPP
cd C:\xampp\mysql\bin

# Chạy lệnh import
mysql -u root < C:\xampp\htdocs\web\webbanhang.sql

# Kiểm tra xem đã tạo thành công
mysql -u root -e "USE webbanhang; SHOW TABLES;"
```

---

## ✅ BƯỚC 4: CẬP NHẬT CẤU HÌNH

### 4.1 Kiểm Tra File Config

1. Mở file: `C:\xampp\htdocs\web\core\Config.php`

2. Kiểm tra các cấu hình sau:

```php
// Đường dẫn website (thay 'web' nếu dự án đặt tên khác)
define('APP_URL', 'http://localhost/web');

// Cấu hình database
define('DB_HOST', 'localhost');      // Để nguyên
define('DB_USER', 'root');           // Để nguyên
define('DB_PASS', '');               // Để nguyên (không có password)
define('DB_NAME', 'webbanhang');     // Tên database phải đúng

// Đây là các cấu hình khác, giữ nguyên
define('DB_CHARSET', 'utf8mb4');
define('APP_NAME', 'WebShop');
```

3. **Nếu database đặt tên khác**, sửa `DB_NAME` thành tên đó

4. **Lưu file**

---

## ✅ BƯỚC 5: CHẠY DỰ ÁN

### 5.1 Truy Cập Website

Mở trình duyệt và truy cập:

```
http://localhost/web
```

Bạn sẽ thấy trang chủ với:

- Logo WebShop
- Menu điều hướng
- Sản phẩm nổi bật
- Danh mục sản phẩm

### 5.2 Đăng Nhập

#### Admin (Quản Trị Viên):

```
URL: http://localhost/web/login.php
Username: admin
Password: admin123
```

Sau khi đăng nhập, bạn sẽ thấy menu **"Admin"** ở góc trên phải

#### Khách Hàng (Customer):

```
URL: http://localhost/web/login.php
Username: user1
Password: user123
```

### 5.3 Đăng Ký Tài Khoản Mới

1. Click **"Đăng Ký"** ở trang chủ
2. Điền form:
   - Họ Tên
   - Tên Đăng Nhập (unique)
   - Email
   - Mật Khẩu
3. Click **"Đăng Ký"**
4. Đăng nhập bằng tài khoản mới

---

## ✅ BƯỚC 6: HƯỚNG DẪN SỬ DỤNG

### Cho Khách Hàng:

| Chức Năng        | Cách Thực Hiện                        |
| ---------------- | ------------------------------------- |
| **Xem Sản Phẩm** | Menu → Sản Phẩm, hoặc lên trang chủ   |
| **Tìm Kiếm**     | Sử dụng ô tìm kiếm ở thanh header     |
| **Xem Chi Tiết** | Click "Xem Chi Tiết" trên sản phẩm    |
| **Thêm Vào Giỏ** | Chọn số lượng → Click "Thêm Vào Giỏ"  |
| **Xem Giỏ Hàng** | Click icon giỏ hàng ở góc trên phải   |
| **Thanh Toán**   | Ở trang giỏ hàng → Click "Thanh Toán" |
| **Xem Đơn Hàng** | Click "Đơn Hàng" ở menu               |
| **Liên Hệ**      | Menu → Liên Hệ → Điền form → Gửi      |

### Cho Admin:

| Chức Năng              | Cách Thực Hiện                                        |
| ---------------------- | ----------------------------------------------------- |
| **Dashboard**          | Đăng nhập → Click "Admin" → Dashboard                 |
| **Quản Lý Sản Phẩm**   | Admin → Sản Phẩm → Thêm/Sửa/Xóa                       |
| **Thêm Sản Phẩm**      | Click "Thêm Sản Phẩm" → Điền form → Lưu               |
| **Sửa Sản Phẩm**       | Chọn sản phẩm → Click ✏️ sửa                          |
| **Xóa Sản Phẩm**       | Chọn sản phẩm → Click 🗑️ xóa                          |
| **Quản Lý Người Dùng** | Admin → Người Dùng → Xem/Xóa                          |
| **Quản Lý Đơn Hàng**   | Admin → Đơn Hàng → Xem chi tiết → Cập nhật trạng thái |
| **Quản Lý Liên Hệ**    | Admin → Liên Hệ → Xem/Xóa phản hồi                    |

---

## ⚠️ TROUBLESHOOTING (Khắc Phục Sự Cố)

### Lỗi: "Connection refused" hoặc "Cannot connect to database"

**Nguyên nhân**: MySQL chưa chạy hoặc config sai

**Giải pháp**:

1. Mở XAMPP Control Panel
2. Kiểm tra MySQL đang **Running**
3. Kiểm tra file `core/Config.php`:
   - `DB_HOST` = `localhost`
   - `DB_NAME` = `webbanhang`
4. Nếu vẫn lỗi, restart MySQL

### Lỗi: "404 Not Found"

**Nguyên nhân**: Đường dẫn sai hoặc thư mục không đúng

**Giải pháp**:

1. Kiểm tra thư mục dự án nằm ở `C:\xampp\htdocs\web`
2. Kiểm tra URL: `http://localhost/web`
3. Nếu dự án ở thư mục khác (ví dụ `myshop`), URL phải là `http://localhost/myshop`
4. Cập nhật `APP_URL` trong `core/Config.php` tương ứng

### Lỗi: "Table doesn't exist"

**Nguyên nhân**: Database chưa import hoặc import thất bại

**Giải pháp**:

1. Mở phpMyAdmin: `http://localhost/phpmyadmin`
2. Kiểm tra database `webbanhang` có tồn tại không
3. Nếu không, tạo mới và import file `webbanhang.sql`
4. Kiểm tra các bảng đã được tạo: `taikhoan`, `sanpham1`, v.v.

### Lỗi: "Access denied" khi đăng nhập

**Nguyên nhân**: Tài khoản sai hoặc database chưa import dữ liệu mẫu

**Giải pháp**:

1. Kiểm tra dùng đúng tài khoản:
   - Admin: username=`admin`, password=`admin123`
   - User: username=`user1`, password=`user123`
2. Nếu không có tài khoản, import lại file SQL
3. Hoặc đăng ký tài khoản mới

### Lỗi: Upload hình không thành công

**Nguyên nhân**: Thư mục `upload` không có quyền ghi

**Giải pháp**:

1. Kiểm tra thư mục `C:\xampp\htdocs\web\upload` tồn tại
2. Click chuột phải → **Properties** → **Security**
3. Cho phép **Modify** cho **NETWORK SERVICE** hoặc **Everyone**
4. Click **Apply** → **OK**

---

## 📞 LIÊN HỆ HỖ TRỢ

Nếu gặp vấn đề khác:

1. Kiểm tra cả **Console** (F12) để xem lỗi JavaScript
2. Kiểm tra **Network tab** để xem request/response
3. Xem file log MySQL: `C:\xampp\mysql\data\`
4. Đọc README.md để hiểu rõ cấu trúc dự án

---

## ✨ CẤU HÌNH BỔ SUNG (Tùy Chọn)

### Đặt Cổng MySQL Khác (Nếu Port 3306 Bị Chiếm)

1. Mở XAMPP Control Panel → MySQL → Config
2. Sửa file `my.ini`
3. Tìm dòng `port=3306`
4. Thay thành port khác, ví dụ: `port=3307`
5. Cập nhật trong `core/Config.php`:
   ```php
   define('DB_HOST', 'localhost:3307');
   ```

### Thay Đổi Tên Thư Mục Dự Án

Nếu đặt tên khác (ví dụ: `myshop` thay vì `web`):

1. Cập nhật `core/Config.php`:
   ```php
   define('APP_URL', 'http://localhost/myshop');
   ```
2. Truy cập: `http://localhost/myshop`

---

**Chúc bạn cài đặt thành công! 🎉**
