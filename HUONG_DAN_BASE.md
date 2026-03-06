# Hướng dẫn thiết lập Base – Dự án CodeIgniter 4 + PHP + MySQL

Dự án đã được tạo với **CodeIgniter 4.6.5**, PHP và sẵn sàng kết nối MySQL. Làm lần lượt các bước dưới đây để có "base" chạy ổn định, sau đó bạn có thể yêu cầu thêm từng chức năng.

---

## Bước 1: Yêu cầu hệ thống

- **PHP** >= 8.1 (bạn đang dùng phiên bản thấp hơn 8.2 nên CI đã cài 4.6.5)
- **Composer** (đã dùng để tạo dự án)
- **MySQL** hoặc MariaDB (đang chạy trên máy)

Kiểm tra PHP:

```bash
php -v
```

---

## Bước 2: Cấu hình môi trường (.env)

File **`.env`** đã được tạo và đã bật:

- **CI_ENVIRONMENT = development** (chế độ dev, hiện lỗi chi tiết)
- **Database**: host `localhost`, database `du_an_php_nhi`, user `root`, password để trống, port `3306`

**Bạn cần:**

1. Mở file **`.env`** trong thư mục gốc dự án.
2. Sửa cho đúng MySQL của bạn (nếu khác):
   - `database.default.database` = tên database bạn tạo
   - `database.default.username` = user MySQL
   - `database.default.password` = mật khẩu MySQL

---

## Bước 3: Tạo database MySQL

1. Mở **phpMyAdmin**, **MySQL Workbench** hoặc chạy lệnh MySQL.
2. Tạo database (ví dụ tên `du_an_php_nhi`):

```sql
CREATE DATABASE du_an_php_nhi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Đảm bảo trong **`.env`** đúng tên database vừa tạo.

---

## Bước 4: Base URL (nếu cần)

- Khi chạy bằng `php spark serve`, mặc định base URL là `http://localhost:8080/`.
- File **`app/Config/App.php`** có `$baseURL = 'http://localhost:8080/'`.
- Nếu bạn dùng domain/port khác (ví dụ XAMPP, Laragon), sửa trong **`App.php`** hoặc thêm trong **`.env`**:

```env
# Bỏ comment và sửa nếu cần
app.baseURL = 'http://localhost/du-an-php-nhi/public/'
```

---

## Bước 5: Chạy server development

Trong terminal, tại **thư mục gốc dự án**:

```bash
cd "/Users/ngogiakhanh/Documents/CODER - ZAKYN/DỰ ÁN OUTSOURCE/Dự án PHP Nhi"
php spark serve
```

Mở trình duyệt: **http://localhost:8080**

Nếu thấy trang "Welcome to CodeIgniter" là base đã chạy ổn.

---

## Bước 6: Cấu trúc thư mục quan trọng (Base)

| Thư mục / File | Mô tả |
|----------------|--------|
| **app/Controllers/** | Các controller xử lý request |
| **app/Models/** | Model làm việc với database |
| **app/Views/** | Giao diện (view), có sẵn **layouts/default.php** làm layout chung |
| **app/Config/** | Cấu hình (Database, App, ...) |
| **app/Database/Migrations/** | Migration tạo/sửa bảng |
| **.env** | Biến môi trường (database, base URL, ...) – không commit lên git |
| **public/** | Thư mục gốc web (index.php, css, js, upload) |

---

## Bước 7: Layout base (đã tạo sẵn)

Đã có **layout chung** tại:

- **`app/Views/layouts/default.php`**

Các trang sau có thể dùng layout này với:

- Header chung
- Vùng nội dung chính (`$content`)
- Footer chung

Khi bạn yêu cầu từng chức năng (đăng nhập, CRUD, báo cáo, ...), tôi sẽ dựa trên base này để làm từng bước.

---

## Tóm tắt checklist Base

- [ ] Đã cài PHP, Composer, MySQL
- [ ] Đã tạo database và sửa **`.env`** cho đúng
- [ ] Chạy `php spark serve` và mở http://localhost:8080 thành công
- [ ] Đã đọc qua cấu trúc **app/Controllers**, **app/Models**, **app/Views**

---

## Trang chủ + Đăng nhập / Đăng ký (đã làm)

Đã có sẵn:

- **Trang chủ** (`/`): hiển thị khác nhau khi khách vs khi đã đăng nhập.
- **Đăng ký** (`/auth/register`): form Họ tên, Email, Mật khẩu, Nhập lại mật khẩu; validate và lưu user (role mặc định: `user`).
- **Đăng nhập** (`/auth/login`): form Email + Mật khẩu; sau khi đăng nhập, admin chuyển tới `/admin`, user về trang chủ.
- **Đăng xuất** (`/auth/logout`).
- **Trang admin** (`/admin`): chỉ user có `role = admin` mới vào được (filter `AdminFilter`).

### Chạy migration và seed (bắt buộc cho đăng nhập/đăng ký)

1. Đảm bảo MySQL đang chạy và đã tạo database `du_an_php_nhi` (hoặc tên trong `.env`).
2. Trong thư mục gốc dự án:

```bash
php spark migrate
```

3. (Tùy chọn) Tạo tài khoản admin mẫu để test:

```bash
php spark db:seed UserSeeder
```

- **Email đăng nhập admin:** `admin@example.com`  
- **Mật khẩu:** `123456`  
(Sau khi test nên đổi mật khẩu hoặc xóa user này trên production.)

---

## Quản lý sản phẩm (Admin)

Đã có đầy đủ CRUD cho **danh mục** và **sản phẩm** trong khu vực admin.

### Chạy migration (bảng categories, products)

```bash
php spark migrate
```

### (Tùy chọn) Seed danh mục mẫu cho cửa hàng công nghệ

```bash
php spark db:seed CategorySeeder
```

Sẽ tạo các danh mục: Điện thoại, Laptop, Tai nghe & Loa, Phụ kiện, Đồng hồ thông minh.

### (Tùy chọn) Seed sản phẩm mẫu

Chạy **sau** CategorySeeder:

```bash
php spark db:seed ProductSeeder
```

Sẽ tạo **50 sản phẩm mẫu** (điện thoại, laptop, tai nghe, phụ kiện, đồng hồ) – tất cả không có ảnh, trang web sẽ hiển thị **placeholder** “Chưa có ảnh”.

### Ảnh sản phẩm không có (placeholder)

- File **`public/uploads/products/placeholder.svg`**: ảnh mặc định khi sản phẩm không có ảnh.
- Mọi nơi hiển thị ảnh sản phẩm (trang chủ, danh mục, chi tiết, admin) đều dùng placeholder khi `image` rỗng và có `onerror` fallback để tránh lỗi gọi ảnh.

### Trong admin

- **Tổng quan** (`/admin`): thống kê nhanh, sản phẩm mới nhất.
- **Danh mục** (`/admin/categories`): thêm, sửa, xóa danh mục (tên, mô tả, thứ tự).
- **Sản phẩm** (`/admin/products`): thêm, sửa, xóa sản phẩm; chọn danh mục, giá, giá khuyến mãi, tồn kho, ảnh, trạng thái (Đang bán / Nháp).

Ảnh sản phẩm lưu tại `public/uploads/products/`.

---

Khi bạn đã xong các bước trên, hãy nói rõ **chức năng tiếp theo** bạn muốn (ví dụ: trang bán hàng cho user, giỏ hàng, đơn hàng, ...), tôi sẽ hướng dẫn hoặc viết code từng bước.
