# Chương 3: THIẾT KẾ HỆ THỐNG

## 3.1. Công nghệ sử dụng

Hệ thống website bán hàng TechStore được xây dựng dựa trên các công nghệ phổ biến, ổn định và phù hợp với môi trường hosting PHP phổ biến tại Việt Nam. Các công nghệ chính được lựa chọn bao gồm ngôn ngữ lập trình PHP, framework CodeIgniter 4, hệ quản trị cơ sở dữ liệu MySQL và bộ ba HTML, CSS, JavaScript cho phần giao diện người dùng.

### 3.1.1. Ngôn ngữ lập trình PHP

PHP (Hypertext Preprocessor) là ngôn ngữ lập trình kịch bản phía máy chủ (server-side), được sử dụng rộng rãi để phát triển ứng dụng web động. Trong dự án này, phiên bản PHP 8.1 trở lên được yêu cầu nhằm tận dụng các tính năng hiện đại như typed properties, enums, readonly và hiệu năng được cải thiện so với các phiên bản cũ.

**Lý do chọn PHP:**
- Khả năng tương thích cao với mọi máy chủ web (Apache, Nginx) và dịch vụ hosting giá rẻ.
- Tài liệu và cộng đồng lớn, dễ tìm kiếm tài liệu và hỗ trợ.
- Thích hợp cho các ứng dụng web từ quy mô nhỏ đến trung bình như cửa hàng bán hàng trực tuyến.
- Hệ thống sử dụng các extension PHP chuẩn: **intl** (quốc tế hóa), **mbstring** (chuỗi đa byte, tiếng Việt), **json**, **mysqlnd** (kết nối MySQL), **libcurl** (nếu cần gọi API ngoài).

---

## 3.2. Framework CodeIgniter 4

CodeIgniter 4 (CI4) là framework PHP theo kiến trúc MVC (Model – View – Controller), phiên bản kế thừa CodeIgniter 3, được viết lại để hỗ trợ PHP 7.4+ và 8.x, cung cấp routing, xử lý request/response, làm việc với cơ sở dữ liệu và bảo mật (CSRF, XSS, validation) một cách thống nhất.

**Vai trò trong dự án:**
- **Routing:** Định nghĩa URL thân thiện (ví dụ: `/danh-muc/{slug}`, `/san-pham/{slug}`, `/cart`, `/checkout`) và ánh xạ tới controller tương ứng.
- **Controller:** Xử lý logic nghiệp vụ (trang chủ, danh mục, sản phẩm, giỏ hàng, thanh toán, đăng nhập, quản trị).
- **Model:** Tương tác với cơ sở dữ liệu (Users, Categories, Products, Orders, OrderItems, UserCart) thông qua Query Builder và Entity.
- **View:** Giao diện được tách trong thư mục `app/Views`, sử dụng layout chung (`layouts/default.php` cho trang khách, `layouts/admin.php` cho quản trị), đảm bảo giao diện thống nhất và dễ bảo trì.
- **Helper & Library:** Hàm trợ giúp (ví dụ: format giá, ảnh placeholder) và thư viện tích hợp (session, form validation, upload file).

Việc sử dụng framework giúp code có cấu trúc rõ ràng, dễ mở rộng và bảo trì, đồng thời tuân thủ các chuẩn bảo mật cơ bản (escape output, CSRF token, validation dữ liệu đầu vào).

---

## 3.3. Hệ quản trị cơ sở dữ liệu MySQL

MySQL là hệ quản trị cơ sở dữ liệu quan hệ (RDBMS) mã nguồn mở, được cấu hình qua file `.env` của dự án (host, tên database, user, password). Ứng dụng kết nối tới MySQL thông qua driver **MySQLi** (hoặc PDO MySQL) thông qua lớp Database của CodeIgniter 4.

**Các bảng chính trong hệ thống:**
- **users:** Tài khoản người dùng (thành viên, quản trị viên): email, mật khẩu (hash), họ tên, vai trò.
- **categories:** Danh mục sản phẩm (tên, slug, mô tả, thứ tự sắp xếp).
- **products:** Sản phẩm (tên, slug, mô tả, giá, giá khuyến mãi, ảnh, tồn kho, trạng thái, liên kết danh mục).
- **orders:** Đơn hàng (thông tin khách hàng, tổng tiền, trạng thái đơn, ghi chú, user_id nếu đăng nhập).
- **order_items:** Chi tiết đơn hàng (sản phẩm, số lượng, đơn giá tại thời điểm đặt, thành tiền).
- **user_cart:** Giỏ hàng lưu theo user (user_id, product_id, số lượng) với khóa chính ghép.

Migration của CodeIgniter 4 được sử dụng để tạo và cập nhật cấu trúc bảng, đảm bảo môi trường phát triển và triển khai đồng nhất.

---

## 3.4. Công nghệ giao diện: HTML, CSS, JavaScript

Giao diện phía người dùng được xây dựng bằng bộ ba công nghệ chuẩn của web.

- **HTML5:** Cấu trúc nội dung trang (header, navigation, main, section, form, bảng giỏ hàng, footer). Các view được sinh ra từ PHP (CodeIgniter View) với cú pháp escape (`esc()`) để chống XSS.
- **CSS3:** Toàn bộ giao diện sử dụng CSS thuần (không dùng framework CSS bên ngoài trong báo cáo này), được nhúng trong layout và một số file view. Các thành phần chính: layout linh hoạt (flexbox), header cố định, hero trang chủ, danh sách danh mục và sản phẩm dạng lưới, bảng giỏ hàng, form thanh toán, nút bấm, toast thông báo, modal xác nhận. Font chữ sử dụng **Be Vietnam Pro** (Google Fonts) để hiển thị tiếng Việt rõ ràng. Màu chủ đạo: nền tối (#1a1a2e), điểm nhấn (#00d4aa), nền sáng (#f8f9fc).
- **JavaScript:** Dùng cho tương tác phía client: chọn/bỏ chọn tất cả sản phẩm trong giỏ hàng, nút “Thanh toán các mục đã chọn”, xác nhận xóa sản phẩm khỏi giỏ (confirm/modal), đóng toast, dropdown menu tài khoản. Không sử dụng thư viện JS ngoài trong phạm vi mô tả báo cáo; có thể mở rộng sau bằng jQuery hoặc framework JS nếu cần.

Giao diện được thiết kế responsive cơ bản (viewport, max-width container) để hiển thị phù hợp trên màn hình desktop và tablet.

---

## 3.5. Giao diện chương trình

Dưới đây là mô tả các màn hình chính của hệ thống TechStore, tương ứng với các view trong thư mục `app/Views`.

### 3.5.1. Giao diện trang chủ

Trang chủ (`home.php`) là điểm vào đầu tiên của người dùng. Gồm các phần:
- **Header:** Logo, menu điều hướng (Trang chủ, Danh mục), giỏ hàng (icon + số lượng), đăng nhập/đăng ký hoặc tên user với dropdown (Tài khoản, Đơn hàng của tôi, Đăng xuất; nút Quản trị nếu là admin).
- **Hero:** Banner giới thiệu với tiêu đề, mô tả ngắn và hai nút: “Xem sản phẩm”, “Khám phá danh mục”.
- **Trust strip:** Dải tin cậy với các icon và text (Giao hàng nhanh, Bảo hành chính hãng, Thanh toán an toàn, Hỗ trợ 24/7).
- **Danh mục:** Hiển thị danh sách danh mục dạng thẻ, mỗi thẻ có ảnh/tên, link tới trang danh mục tương ứng.
- **Sản phẩm nổi bật:** Một số sản phẩm hiển thị dạng lưới (ảnh, tên, giá/giá khuyến mãi, nút “Thêm vào giỏ”).
- **Footer:** Thông tin bản quyền, link (nếu có).

Layout dùng chung từ `layouts/default.php`, đảm bảo header và footer thống nhất trên mọi trang khách.

### 3.5.2. Giao diện danh mục sản phẩm

Trang danh mục (`category.php`) hiển thị sản phẩm thuộc một danh mục (truy cập qua URL dạng `/danh-muc/{slug}`).
- Tiêu đề trang: tên danh mục.
- Danh sách sản phẩm dạng lưới: ảnh, tên, giá (và giá khuyến mãi nếu có), nút “Thêm vào giỏ”. Mỗi sản phẩm có link tới trang chi tiết.
- Trường hợp không có sản phẩm: thông báo “Chưa có sản phẩm trong danh mục này”.
- Header và footer giống trang chủ.

### 3.5.3. Giao diện chi tiết sản phẩm

Trang chi tiết sản phẩm (`product_detail.php`) hiển thị thông tin một sản phẩm (URL dạng `/san-pham/{slug}`).
- Ảnh sản phẩm (hoặc ảnh mặc định nếu không có).
- Tên, mô tả, giá gốc và giá khuyến mãi (nếu có), tồn kho.
- Ô chọn số lượng và nút “Thêm vào giỏ”. Khi thêm thành công, có thông báo (toast) và có thể chuyển tới giỏ hàng hoặc tiếp tục mua.
- Link quay lại danh mục hoặc trang chủ.

### 3.5.4. Giao diện giỏ hàng

Trang giỏ hàng (`cart/index.php`) hiển thị các sản phẩm đã thêm vào giỏ (lấy từ session và/hoặc bảng `user_cart` nếu đã đăng nhập).
- Bảng gồm: checkbox chọn, ảnh + tên sản phẩm (link tới chi tiết), đơn giá, số lượng (input chỉnh được và nút cập nhật), thành tiền, nút xóa (có xác nhận).
- Checkbox “Chọn tất cả” để chọn/bỏ chọn toàn bộ.
- Khu vực tổng cộng và hai nút: “Thanh toán các mục đã chọn” (chỉ thanh toán các dòng được chọn) và “Tiếp tục mua sắm”.
- Trường hợp giỏ trống: thông báo “Giỏ hàng trống” và nút “Tiếp tục mua sắm”.

### 3.5.5. Giao diện thanh toán

Trang thanh toán (`checkout/index.php`) dùng để nhập thông tin nhận hàng và xác nhận đặt hàng. Chỉ hiển thị khi đã chọn ít nhất một sản phẩm từ giỏ và nhấn “Thanh toán các mục đã chọn”.
- **Form thông tin:** Họ tên, email, số điện thoại, địa chỉ giao hàng (bắt buộc); ghi chú (tùy chọn). Có validate phía server và hiển thị lỗi nếu nhập thiếu/sai.
- **Tóm tắt đơn:** Danh sách sản phẩm được thanh toán (ảnh, tên, số lượng, thành tiền từng dòng) và tổng cộng.
- Nút “Đặt hàng”: gửi form tới `checkout/place`, tạo đơn trong bảng `orders` và `order_items`, xóa các sản phẩm tương ứng khỏi giỏ, sau đó chuyển hướng tới trang thành công (`checkout/success/{id}`) hiển thị mã đơn và thông báo đặt hàng thành công.

### 3.5.6. Giao diện quản trị admin

Khu vực quản trị sử dụng layout riêng (`layouts/admin.php`) và chỉ dành cho tài khoản có vai trò admin (kiểm tra sau đăng nhập).
- **Sidebar:** Menu gồm Tổng quan (dashboard), Danh mục, Sản phẩm, Đơn hàng, và thoát (đăng xuất hoặc về trang chủ).
- **Tổng quan:** Trang `admin/dashboard.php` hiển thị thống kê cơ bản (số đơn, số sản phẩm, v.v. tùy hiện thực).
- **Quản lý danh mục:** Danh sách danh mục (`admin/categories/index.php`) với thao tác thêm, sửa, xóa; form thêm/sửa (`admin/categories/form.php`) gồm tên, slug, mô tả, thứ tự.
- **Quản lý sản phẩm:** Danh sách sản phẩm (`admin/products/index.php`) với thêm, sửa, xóa; form (`admin/products/form.php`) gồm danh mục, tên, slug, mô tả, giá, giá khuyến mãi, ảnh (upload), tồn kho, trạng thái.
- **Quản lý đơn hàng:** Danh sách đơn (`admin/orders/index.php`) với trạng thái, ngày tạo, khách hàng; xem chi tiết đơn (`admin/orders/show.php`) với thông tin khách và danh sách sản phẩm trong đơn, có thể cập nhật trạng thái đơn (pending, confirmed, shipped, delivered, cancelled).

Toàn bộ giao diện quản trị dùng chung header/sidebar từ `layouts/admin.php`, tạo trải nghiệm thống nhất và dễ mở rộng thêm chức năng sau này.
