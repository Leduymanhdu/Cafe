# 📊ADMIN DASHBOARD - HỆ THỐNG QUẢN LÝ

Một hệ thống admin dashboard chuyên nghiệp, hiện đại và đầy đủ tính năng được xây dựng cho quán cà phê.

---

## ✨ CÁC TÍNH NĂNG CHÍNH

### 1️⃣ **DASHBOARD - Trang Chính**

- 📈 Thống kê tổng quan: Người dùng, Sản phẩm, Đơn hàng, Doanh thu
- 🎯 Phân chia chi tiết: Admin/Khách hàng
- ⚠️ Cảnh báo đơn hàng chờ duyệt
- 📊 Doanh thu 7 ngày & 30 ngày
- 🚀 Hành động nhanh (Quick Actions)

### 2️⃣ **QUẢN LÝ SẢN PHẨM**

- ➕ **Thêm sản phẩm** mới với:
  - Tên sản phẩm
  - Mô tả chi tiết
  - Giá gốc & Giá bán (hỗ trợ discount)
  - Danh mục
  - Số lượng kho
  - Ảnh sản phẩm (upload)
- ✏️ **Sửa sản phẩm**: Cập nhật thông tin chi tiết
- 🗑️ **Xóa sản phẩm**: Xóa vĩnh viễn khỏi hệ thống
- 📋 **Danh sách sản phẩm** với:
  - Tìm kiếm
  - Lọc theo danh mục
  - Hiển thị ảnh thumbnail
  - Trạng thái hoạt động/ẩn
  - Cảnh báo kho hết (< 10 sp)

### 3️⃣ **QUẢN LÝ NGƯỜI DÙNG**

- 👥 **Danh sách người dùng** với thông tin:
  - Tên đăng nhập
  - Họ tên
  - Email
  - Điện thoại
  - Vai trò (Admin/Khách)
  - Trạng thái
- ➕ **Thêm người dùng** mới
- ✏️ **Sửa thông tin**: Cập nhật tên, email, vai trò, mật khẩu
- 🗑️ **Xóa người dùng**: Xóa vĩnh viễn khỏi hệ thống
- 🔐 **Bảo mật**: Chỉ admin có quyền

### 4️⃣ **DUYỆT ĐƠN HÀNG**

- 📦 **Danh sách đơn hàng** với:
  - Mã đơn hàng (#ID)
  - Tên & Email khách hàng
  - Tổng tiền
  - Ngày đặt hàng
  - Trạng thái hiện tại
- 🔄 **Trạng thái đơn hàng**:
  - ⏳ Chờ duyệt
  - ✅ Đã duyệt
  - 🚚 Đang giao
  - ✔️ Đã giao
  - ❌ Đã hủy
- 📊 **Lọc theo trạng thái**: Xem đơn hàng theo tình trạng
- 👁️ **Chi tiết đơn hàng**: Xem danh sách sản phẩm, địa chỉ giao, etc
- 🗑️ **Xóa đơn hàng**

---

## 🎨 GIAO DIỆN & THIẾT KẾ

### Layout

- 🖼️ **Sidebar Navigation** cố định bên trái
- 📱 **Responsive Design**: Mobile, Tablet, Desktop
- 🎯 **Modern UI** với các màu sắc tương phản

### Bảng Quản Lý

- ✨ Thiết kế chuyên nghiệp với borders & shadows
- 🔍 Tìm kiếm & lọc dữ liệu
- ✅ Checkbox chọn hàng loạt
- 🎨 Badge trạng thái có màu

### Biểu Mẫu

- 📝 Form layout chuẩn
- ✔️ Validation (Client & Server)
- 💾 Lưu & Reset buttons

### CSS Classes

- `.stat-card` - Card thống kê
- `.admin-table` - Bảng dữ liệu
- `.badge` - Nhãn trạng thái
- `.modal` - Modal dialog
- `.form-container` - Container form

---

## 📁 CẤU TRÚC THƯ MỤC

```
admin/
├── layout-header.php          # Header & Navigation
├── layout-footer.php          # Footer
├── dashboard.php              # Trang Dashboard
├── products.php               # Quản lý sản phẩm
├── add-product.php            # Thêm sản phẩm
├── edit-product.php           # Sửa sản phẩm
├── users.php                  # Quản lý người dùng
├── orders.php                 # Duyệt đơn hàng
└── assets/
    ├── admin-style.css        # CSS admin
    └── admin-script.js        # JavaScript admin

api/admin/
├── delete-product.php         # API xóa sản phẩm
├── delete-user.php            # API xóa người dùng
└── delete-order.php           # API xóa đơn hàng

controllers/
├── AdminController.php        # Controller chính (CẬP NHẬT)

models/
├── Product.php                # Model sản phẩm (CẬP NHẬT)
├── User.php                   # Model người dùng (CẬP NHẬT)
└── Order.php                  # Model đơn hàng (CẬP NHẬT)
```

---

## 🔧 CÁC METHODS CONTROLLER

### AdminController

#### Dashboard

```php
$admin->dashboard()
// Returns: stats, totalUsers, totalProducts, totalOrders, etc
```

#### Products

```php
$admin->getProducts($page, $limit)
$admin->getProductDetail($id)
$admin->createProduct($data)
$admin->updateProduct($id, $data)
$admin->deleteProduct($id)
$admin->getCategories()
```

#### Users

```php
$admin->getUsers($page, $limit)
$admin->getUserDetail($id)
$admin->createUser($data)
$admin->updateUserData($id, $data)
$admin->deleteUserData($id)
```

#### Orders

```php
$admin->getOrders($status, $page, $limit)
$admin->getOrderDetail($id)
$admin->updateOrderStatus($orderId, $status)
$admin->getOrderStatuses()
$admin->deleteOrder($orderId)
```

---

## 🎯 CÁCH SỬ DỤNG

### Truy cập Admin Panel

```
http://localhost:8888/web/views/admin/dashboard.php
```

### Yêu cầu Quyền

- Phải là **Admin** (`loaithanhvien = 1`)
- Phải có **session** hợp lệ

### Thêm Sản Phẩm

1. Vào **Quản Lý Sản Phẩm** → **Thêm Sản Phẩm**
2. Điền thông tin (tên, giá, danh mục, kho)
3. Upload ảnh (optional)
4. Click **Thêm Sản Phẩm**

### Duyệt Đơn Hàng

1. Vào **Duyệt Đơn Hàng**
2. Chọn **trạng thái** từ dropdown
3. Click **Lưu** để cập nhật
4. Click **Chi Tiết** để xem thông tin chi tiết

### Quản Lý Người Dùng

1. Vào **Quản Lý Người Dùng**
2. Click **Thêm Người Dùng** để tạo mới
3. Click **Sửa** để cập nhật thông tin
4. Click **Xóa** để xóa vĩnh viễn tài khoản

---

## 💾 DATABASE SCHEMA

### taikhoan (Users)

```sql
id, tendangnhap, matkhau, hoten, email,
dienthoai, diachi, loaithanhvien, enable, created_at, updated_at
```

### sanpham1 (Products)

```sql
masp, tensp, mota, dongiagoc, dongiamoi, soluong,
nhom_id, img1-4, diemnoibat, diem, ngaydang, enable, created_at, updated_at
```

### sanpham_nhom (Categories)

```sql
id, tennhom, ghichu, enable, created_at, updated_at
```

### don_hang (Orders)

```sql
iddh, idkh, idsp, ngaydh, tiendon, sl,
trangthai, ghichuthem, enable, created_at, updated_at
```

### khach_hang (Customers)

```sql
idkh, tenkh, email, dienthoai, diachi, taikhoan_id, created_at
```

---

## 🔒 BẢO MẬT

### Authentication

- ✅ Kiểm tra `loaithanhvien = 1` (chỉ Admin)
- ✅ Session validation
- ✅ Escape output (XSS prevention)

### Data Validation

- ✅ Server-side validation
- ✅ Type casting (int, float, string)
- ✅ Required fields check

### SQL Injection Prevention

- ✅ Using `escape()` function
- ✅ Prepared statements support

### API Protection

- ✅ POST method required
- ✅ Admin role check
- ✅ ID validation

---

## 🎨 STYLING FEATURES

### Color Palette

- Primary: #2c3e50 (Dark Blue)
- Secondary: #3498db (Sky Blue)
- Success: #27ae60 (Green)
- Danger: #e74c3c (Red)
- Warning: #f39c12 (Orange)

### Responsive Breakpoints

- Desktop: > 768px
- Tablet: 576px - 768px
- Mobile: < 576px

### Animations

- Smooth transitions
- Hover effects
- Button ripple effects
- Sidebar smooth scroll

---

## 📋 CHECKLIST HOÀN THÀNH

- [x] Dashboard với thống kê
- [x] Quản lý sản phẩm (thêm, sửa, xóa)
- [x] Quản lý người dùng (thêm, sửa, xóa)
- [x] Duyệt đơn hàng (cập nhật trạng thái)
- [x] Giao diện responsive
- [x] API endpoints
- [x] Bảo mật cơ bản
- [x] Validation
- [x] Pagination
- [x] Search & Filter

---

## 🚀 TÍNH NĂNG MỞ RỘNG (Future)

- [ ] Export Excel/PDF
- [ ] Advanced Analytics & Charts
- [ ] Backup & Restore
- [ ] Email Notifications
- [ ] Multi-language Support
- [ ] Dark Mode
- [ ] Activity Logs
- [ ] Role-Based Access Control (RBAC)
- [ ] 2FA (Two-Factor Authentication)
- [ ] API Rate Limiting

---

## 📞 LIÊN HỆ & HỖ TRỢ

Nếu gặp bất kỳ vấn đề nào, vui lòng:

1. Kiểm tra file logs
2. Xem database connection
3. Kiểm tra file permissions
4. Đảm bảo database schema chính xác

---

**Phiên bản**: 1.0.0  
**Cập nhật lần cuối**: Tháng 12, 2025  
**Trạng thái**: ✅ Production Ready
