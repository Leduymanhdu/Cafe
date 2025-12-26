# 📚 WebShop API & Architecture Documentation

## 🏗️ Architecture Overview

### MVC Pattern (Model-View-Controller)

```
Request (HTTP)
    ↓
Router/Entry Point (index.php, login.php, etc.)
    ↓
Controller (business logic)
    ↓
Model (data access layer)
    ↓
Database (MySQL)
    ↓
View (HTML output)
    ↓
Response (HTML to Browser)
```

---

## 🗂️ Core Classes

### 1. **Database Class** (`core/Database.php`)

**Purpose**: Central database connection and query execution

**Methods**:

```php
// Mở kết nối
__construct() → mysqli

// Query execution
query($sql) → bool
fetchOne($sql) → array|null
fetchAll($sql) → array

// Utilities
escape($str) → string
lastInsertId() → int
numRows($sql) → int
close() → void
```

**Example Usage**:

```php
require_once 'core/Database.php';
$db = new Database();

// Fetch one user
$user = $db->fetchOne("SELECT * FROM taikhoan WHERE id = 1");

// Fetch all products
$products = $db->fetchAll("SELECT * FROM sanpham1");

// Execute insert/update/delete
$db->query("INSERT INTO taikhoan (tendangnhap, matkhau) VALUES ('user1', 'pass123')");
```

### 2. **Session Class** (`core/Session.php`)

**Purpose**: Manage user sessions and authentication

**Static Methods**:

```php
init()                      → void
set($key, $value)          → void
get($key)                  → mixed
has($key)                  → bool
remove($key)               → void
destroy()                  → void
isLoggedIn()               → bool
setUser($user_data)        → void
getUser()                  → string|null
logout()                   → void
```

**Example**:

```php
Session::init();
Session::setUser($username);
if (Session::isLoggedIn()) {
    echo "Welcome " . Session::getUser();
}
```

### 3. **Config Class** (`core/Config.php`)

**Purpose**: Global configuration constants

**Constants**:

```php
APP_NAME = "WebShop"
APP_URL = "http://localhost/web"
DB_HOST = "localhost"
DB_USER = "root"
DB_PASS = ""
DB_NAME = "webbanhang"
UPLOAD_PATH = "/upload/"
UPLOAD_URL = "http://localhost/web/upload/"
CURRENCY = "VND"
ITEMS_PER_PAGE = 12
```

---

## 📦 Models

### **User Model** (`models/User.php`)

```php
class User extends Database {
    // Properties
    protected $table = 'taikhoan';

    // Methods
    login($username, $password) → array|null
    register($data) → bool
    getUserByUsername($username) → array|null
    updateUser($username, $data) → bool
    getAllUsers() → array
    deleteUser($username) → bool
    countAll() → int
}
```

**Data Structure**:

```
Array (
    [id] => int
    [tendangnhap] => string
    [matkhau] => string
    [hoten] => string
    [email] => string
    [loaithanhvien] => int (0=customer, 1=admin)
    [enable] => int
)
```

### **Product Model** (`models/Product.php`)

```php
class Product extends Database {
    protected $table = 'sanpham1';
    protected $categoryTable = 'sanpham_nhom';

    // Methods
    getAllProducts($page, $limit) → array
    getProductById($id) → array|null
    getProductByCategory($categoryId, $limit) → array
    searchProducts($keyword, $limit) → array
    getFeaturedProducts($limit) → array
    getCategories() → array
    addProduct($data) → bool
    updateProduct($id, $data) → bool
    deleteProduct($id) → bool
    countProducts() → int
}
```

**Product Data**:

```
Array (
    [masp] => int (product id)
    [tensp] => string (product name)
    [mota] => string
    [dongiagoc] => decimal (original price)
    [dongiamoi] => decimal (selling price)
    [soluong] => int
    [nhom_id] => int (category)
    [img1] => string (image filename)
    [diem] => int (rating)
)
```

### **Order Model** (`models/Order.php`)

```php
class Order extends Database {
    // Methods
    createOrder($customerId, $items) → int|bool
    getOrdersByCustomer($customerId) → array
    getOrderDetails($orderId) → array
    updateOrderStatus($orderId, $status) → bool
    cancelOrder($orderId) → bool
    getAllOrders() → array
    createCustomer($data) → int|bool
}
```

### **Contact Model** (`models/Contact.php`)

```php
class Contact extends Database {
    // Methods
    create($data) → bool
    getAll() → array
    delete($id) → bool
}
```

---

## 🎮 Controllers

### **AuthController** (`controllers/AuthController.php`)

Handles authentication operations

```php
class AuthController {
    login() → void
    register() → void
    logout() → void
}
```

**Flow**:

- Receives POST data
- Validates input
- Calls User model methods
- Sets session
- Redirects

### **ProductController** (`controllers/ProductController.php`)

Handles product-related operations

```php
class ProductController {
    index($page) → array
    show($id) → array
    getByCategory($categoryId) → array
    search($keyword) → array
    getFeatured() → array
    getCategories() → array
    addProduct($data) → bool
    updateProduct($id, $data) → bool
    deleteProduct($id) → bool
}
```

### **CartController** (`controllers/CartController.php`)

Manages shopping cart (session-based)

```php
class CartController {
    initCart() → void
    addToCart($productId, $quantity) → void
    removeFromCart($productId) → void
    updateQuantity($productId, $quantity) → void
    clearCart() → void
    checkout() → void
    getCart() → array
}
```

### **AdminController** (`controllers/AdminController.php`)

Admin-only operations

```php
class AdminController {
    dashboard() → array
    getUsers() → array
    deleteUser($id) → bool
    getAllOrders() → array
    updateOrderStatus($orderId, $status) → bool
}
```

### **ContactController** (`controllers/ContactController.php`)

Handle contact form submissions

```php
class ContactController {
    submit($data) → array
    getAll() → array
    delete($id) → bool
}
```

---

## 🎨 Views Structure

### **Layouts** (`views/layouts/`)

- `header.php` - Common header with navigation
- `footer.php` - Common footer

### **Pages** (`views/pages/`)

| File                 | Purpose                         |
| -------------------- | ------------------------------- |
| `products.php`       | Product listing with pagination |
| `product-detail.php` | Single product detail view      |
| `cart.php`           | Shopping cart                   |
| `search.php`         | Search results                  |
| `category.php`       | Products by category            |
| `orders.php`         | Customer order history          |
| `contact.php`        | Contact form                    |

### **Admin Pages** (`views/admin/`)

| File               | Purpose                     |
| ------------------ | --------------------------- |
| `dashboard.php`    | Admin overview              |
| `users.php`        | User management             |
| `products.php`     | Product listing             |
| `add-product.php`  | Add new product form        |
| `edit-product.php` | Edit product form           |
| `orders.php`       | Order management            |
| `contacts.php`     | Contact/feedback management |

---

## 🗄️ Database Schema

### Tables

```sql
-- Users
CREATE TABLE taikhoan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tendangnhap VARCHAR(50) UNIQUE,
    matkhau VARCHAR(255),
    hoten VARCHAR(100),
    email VARCHAR(100),
    loaithanhvien INT (0=customer, 1=admin)
);

-- Categories
CREATE TABLE sanpham_nhom (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tennhom VARCHAR(100)
);

-- Products
CREATE TABLE sanpham1 (
    masp INT PRIMARY KEY AUTO_INCREMENT,
    tensp VARCHAR(200),
    dongiamoi DECIMAL(12,2),
    soluong INT,
    nhom_id INT,
    FOREIGN KEY (nhom_id) REFERENCES sanpham_nhom(id)
);

-- Customers
CREATE TABLE khach_hang (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hoten VARCHAR(100),
    taikhoan_id INT,
    FOREIGN KEY (taikhoan_id) REFERENCES taikhoan(id)
);

-- Orders
CREATE TABLE don_hang (
    id INT PRIMARY KEY AUTO_INCREMENT,
    khach_hang_id INT,
    tongtien DECIMAL(12,2),
    trangthaidon VARCHAR(50),
    FOREIGN KEY (khach_hang_id) REFERENCES khach_hang(id)
);

-- Order Items
CREATE TABLE dathang (
    id INT PRIMARY KEY AUTO_INCREMENT,
    don_hang_id INT,
    sanpham_id INT,
    soluong INT,
    dongia DECIMAL(12,2),
    FOREIGN KEY (don_hang_id) REFERENCES don_hang(id),
    FOREIGN KEY (sanpham_id) REFERENCES sanpham1(masp)
);

-- Contact/Feedback
CREATE TABLE lienhe (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hoten VARCHAR(100),
    email VARCHAR(100),
    tieude VARCHAR(200),
    noidung TEXT
);
```

---

## 🔄 Request/Response Flow

### Example: Login Flow

```
1. User clicks login form
2. POST to /login.php with tendangnhap, matkhau

login.php:
├─ Require AuthController
├─ Create instance
└─ Call login() method

AuthController::login():
├─ Get POST data
├─ Validate input
├─ Call User->login($username, $password)
├─ If found:
│  └─ Session::setUser()
│     └─ Redirect to home
├─ Else:
│  └─ Set session['error']
└─ Redirect back to login

User::login():
├─ Escape input
├─ Query database
├─ Return user array or null
```

### Example: Product Listing Flow

```
products.php:
├─ Require ProductController
├─ Get page from URL
├─ Create instance
└─ Call getAllProducts($page)

ProductController::index():
├─ Get limit from config
├─ Call Product->getAllProducts($page, $limit)
└─ Return array of products

views/pages/products.php:
├─ Loop through products
└─ Display each in grid
```

---

## 📋 Helper Functions (`includes/helpers.php`)

```php
formatPrice($price) → string          // Format: 1.500.000 VND
formatDate($date) → string            // Format: d/m/Y
isActive($page) → string              // CSS class for nav
createSlug($str) → string             // URL-safe string
redirect($url) → void                 // Header redirect
getQueryParam($name, $default) → mixed // $_GET[$name]
getPostParam($name, $default) → mixed  // $_POST[$name]
showMessage() → void                  // Display session messages
requireLogin() → void                 // Check authentication
escape($str) → string                 // HTML escape
getCartTotal() → float                // Sum cart items
```

---

## 🔒 Authentication & Authorization

### User Types

- **0**: Customer/User
- **1**: Admin

### Auth Check

```php
// Check if logged in
if (!Session::isLoggedIn()) {
    redirect(APP_URL . '/login.php');
}

// Check if admin
if ($_SESSION['user']['loaithanhvien'] !== 1) {
    redirect(APP_URL);
}
```

---

## ⚡ Performance Considerations

### Optimizations Applied

- Indexed database columns
- Efficient queries with JOINs
- Session-based cart (no DB writes)
- Pagination for product lists
- Static sidebar menu

### Future Improvements

- Database query caching
- Redis for sessions
- CDN for static assets
- Lazy loading for images
- Minified CSS/JS
- Gzip compression

---

## 📡 API Endpoints (Functional Routes)

| Method | Route                                  | Description        |
| ------ | -------------------------------------- | ------------------ |
| GET    | `/`                                    | Home page          |
| GET    | `/login.php`                           | Login form         |
| POST   | `/login.php`                           | Process login      |
| GET    | `/register.php`                        | Register form      |
| POST   | `/register.php`                        | Process register   |
| GET    | `/logout.php`                          | Logout user        |
| GET    | `/views/pages/products.php`            | Product list       |
| GET    | `/views/pages/product-detail.php?id=X` | Product detail     |
| GET    | `/views/pages/search.php?q=keyword`    | Search results     |
| GET    | `/views/pages/category.php?id=X`       | Category products  |
| GET    | `/views/pages/cart.php`                | Shopping cart      |
| POST   | `/views/pages/cart.php`                | Cart actions       |
| GET    | `/views/pages/orders.php`              | Order history      |
| GET    | `/views/pages/contact.php`             | Contact form       |
| POST   | `/views/pages/contact.php`             | Submit contact     |
| GET    | `/views/admin/dashboard.php`           | Admin dashboard    |
| GET    | `/views/admin/users.php`               | User management    |
| GET    | `/views/admin/products.php`            | Product management |
| POST   | `/views/admin/add-product.php`         | Add product        |
| POST   | `/views/admin/edit-product.php`        | Edit product       |
| GET    | `/views/admin/orders.php`              | Order management   |
| GET    | `/views/admin/contacts.php`            | Contact management |

---

**For more details, see README.md and individual file comments**
