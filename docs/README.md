# WebShop - Hệ Thống Bán Giày Thể Thao Trực Tuyến

## 📋 Giới Thiệu Dự Án

WebShop là một ứng dụng web bán hàng hoàn chỉnh được xây dựng bằng PHP và MySQL. Ứng dụng cung cấp các tính năng:

### 🎯 Chức Năng Cho Khách Hàng:

- ✅ Đăng ký/Đăng nhập tài khoản
- ✅ Duyệt sản phẩm theo danh mục
- ✅ Tìm kiếm sản phẩm
- ✅ Xem chi tiết sản phẩm
- ✅ Thêm sản phẩm vào giỏ hàng
- ✅ Thanh toán đơn hàng
- ✅ Xem lịch sử đơn hàng
- ✅ Gửi phản hồi/liên hệ

### 👨‍💼 Chức Năng Cho Admin:

- ✅ Dashboard thống kê
- ✅ Quản lý người dùng
- ✅ Quản lý sản phẩm (Thêm/Sửa/Xóa)
- ✅ Quản lý danh mục sản phẩm
- ✅ Quản lý đơn hàng
- ✅ Quản lý liên hệ/phản hồi
- ✅ Xem báo cáo thống kê

## 🏗️ Cấu Trúc Dự Án

```
webbanhang/
├── core/
│   ├── Database.php          # Quản lý kết nối MySQL
│   ├── Config.php            # Cấu hình toàn cục
│   └── Session.php           # Quản lý session
├── models/
│   ├── Product.php           # Xử lý dữ liệu sản phẩm
│   ├── User.php              # Xử lý tài khoản
│   ├── Order.php             # Xử lý đơn hàng
│   └── Contact.php           # Xử lý liên hệ
├── controllers/
│   ├── AuthController.php    # Xử lý đăng nhập/đăng ký
│   ├── ProductController.php # Xử lý sản phẩm
│   ├── CartController.php    # Xử lý giỏ hàng
│   ├── AdminController.php   # Xử lý admin
│   └── ContactController.php # Xử lý liên hệ
├── views/
│   ├── layouts/
│   │   ├── header.php        # Header chung
│   │   └── footer.php        # Footer chung
│   ├── pages/
│   │   ├── products.php      # Danh sách sản phẩm
│   │   ├── product-detail.php# Chi tiết sản phẩm
│   │   ├── cart.php          # Giỏ hàng
│   │   ├── search.php        # Tìm kiếm
│   │   ├── category.php      # Sản phẩm theo danh mục
│   │   ├── orders.php        # Đơn hàng của khách
│   │   └── contact.php       # Liên hệ
│   └── admin/
│       ├── dashboard.php     # Trang chủ admin
│       ├── users.php         # Quản lý người dùng
│       ├── products.php      # Quản lý sản phẩm
│       ├── add-product.php   # Thêm sản phẩm
│       ├── edit-product.php  # Sửa sản phẩm
│       ├── orders.php        # Quản lý đơn hàng
│       └── contacts.php      # Quản lý liên hệ
├── includes/
│   └── helpers.php           # Các hàm trợ giúp
├── upload/                   # Thư mục lưu ảnh sản phẩm
├── assets/                   # CSS, JS, fonts
├── index.php                 # Trang chủ
├── login.php                 # Đăng nhập
├── register.php              # Đăng ký
├── logout.php                # Đăng xuất
└── webbanhang.sql           # Database schema
```

## 💻 Yêu Cầu Hệ Thống

- PHP 7.4 trở lên
- MySQL 5.7 trở lên
- XAMPP hoặc web server tương tự
- Modern web browser

## 🚀 Cài Đặt & Chạy Dự Án

### 1. **Chuẩn Bị XAMPP**

```bash
# Tải XAMPP từ: https://www.apachefriends.org
# Cài đặt và khởi động XAMPP Control Panel
# Khởi động Apache và MySQL
```

### 2. **Clone/Copy Dự Án**

```bash
# Copy thư mục webbanhang vào: C:\xampp\htdocs\web
# Hoặc nếu chọn tên khác: C:\xampp\htdocs\your_project_name
```

### 3. **Cài Đặt Database**

```bash
# Mở phpMyAdmin: http://localhost/phpmyadmin
# Hoặc chạy lệnh MySQL trong command line:
mysql -u root < webbanhang.sql

# Hoặc import file webbanhang.sql thông qua phpMyAdmin
```

### 4. **Cập Nhật Đường Dẫn (Nếu Cần)**

Mở file `core/Config.php` và kiểm tra:

```php
// Đảm bảo đường dẫn đúng:
define('APP_URL', 'http://localhost/web'); // Thay 'web' bằng tên thư mục nếu khác
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Để trống nếu không có password
define('DB_NAME', 'webbanhang');
```

### 5. **Truy Cập Website**

```
Trang chủ: http://localhost/web
Đăng nhập Admin: http://localhost/web/login.php
  - Username: admin
  - Password: admin123
```

## 📚 Hướng Dẫn Sử Dụng

### Cho Khách Hàng:

1. **Đăng Ký**: Nhấp "Đăng Ký" → Điền thông tin → Submit
2. **Đăng Nhập**: Nhập username/password → Đăng nhập
3. **Tìm Kiếm**: Sử dụng ô tìm kiếm để tìm sản phẩm
4. **Duyệt Danh Mục**: Click vào danh mục để xem sản phẩm
5. **Thêm Vào Giỏ**: Click "Thêm Vào Giỏ" trên sản phẩm
6. **Thanh Toán**: Xem giỏ hàng → Điền thông tin → Thanh toán
7. **Xem Đơn Hàng**: Menu "Đơn Hàng" → Xem lịch sử
8. **Liên Hệ**: Menu "Liên Hệ" → Điền form → Gửi

### Cho Admin:

1. **Đăng Nhập**: Sử dụng tài khoản admin
2. **Dashboard**: Xem thống kê tổng quan
3. **Quản Lý Sản Phẩm**:
   - Thêm mới: Click "Thêm Sản Phẩm"
   - Sửa: Click icon sửa
   - Xóa: Click icon xóa
4. **Quản Lý Người Dùng**: Xem danh sách, xóa nếu cần
5. **Quản Lý Đơn Hàng**: Cập nhật trạng thái đơn hàng
6. **Quản Lý Liên Hệ**: Xem phản hồi từ khách hàng

## 🔐 Bảo Mật (Security Improvements Needed)

⚠️ **Lưu Ý**: Dự án hiện tại sử dụng các tính năng cơ bản. Để production-ready, cần:

- ✅ Mã hóa mật khẩu sử dụng `password_hash()`
- ✅ Sử dụng Prepared Statements để chống SQL injection
- ✅ Thêm CSRF token protection
- ✅ Validate input trên cả phía client và server
- ✅ Sử dụng HTTPS
- ✅ Implement rate limiting
- ✅ Thêm file upload security

## 📦 Database Schema

### Bảng Chính:

**taikhoan** (User Accounts)

- id, tendangnhap, matkhau, hoten, email, loaithanhvien, enable

**sanpham_nhom** (Categories)

- id, tennhom, ghichu, enable

**sanpham1** (Products)

- masp, tensp, mota, dongiagoc, dongiamoi, soluong, nhom_id, img1-4

**khach_hang** (Customers)

- id, hoten, email, dienthoai, diachi, taikhoan_id

**don_hang** (Orders)

- id, khach_hang_id, ngaydat, tongtien, trangthaidon

**dathang** (Order Items)

- id, don_hang_id, sanpham_id, soluong, dongia

**lienhe** (Contact)

- id, hoten, email, tieude, noidung, created_at

## 🎨 Công Nghệ Sử Dụng

- **Frontend**: Bootstrap 5.3, jQuery, Font Awesome 6.4
- **Backend**: PHP 7.4+, MySQL 5.7+
- **Architecture**: MVC (Model-View-Controller)
- **Database**: MySQL with InnoDB
- **Styling**: CSS3, Responsive Design
- **Icons**: Font Awesome

## 📝 Tài Khoản Mặc Định

```
Admin:
- Username: admin
- Password: admin123

Customer Sample:
- Username: user1
- Password: user123
```

## 🐛 Troubleshooting

### Lỗi kết nối database:

1. Kiểm tra MySQL đang chạy
2. Kiểm tra thông tin kết nối trong `core/Config.php`
3. Kiểm tra database đã được tạo

### Lỗi 404:

1. Kiểm tra đường dẫn trong `core/Config.php`
2. Kiểm tra tên thư mục trong htdocs
3. Restart Apache

### Lỗi upload hình:

1. Kiểm tra thư mục `upload/` có quyền ghi
2. Kiểm tra PHP.ini settings

## 📧 Liên Hệ & Hỗ Trợ

- Email: info@webshop.com
- Điện thoại: 0900 000 000
- Địa chỉ: 123 Nguyễn Hữu Cảnh, Q7, TPHCM

## 📄 License

Dự án này được cấp phép dưới Creative Commons License.

---

**Phiên bản**: 1.0.0  
**Ngày cập nhật**: 2024  
**Tác giả**: WebShop Team
