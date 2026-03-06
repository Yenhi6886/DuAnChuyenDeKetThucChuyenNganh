# CodeIgniter 4 Application Starter

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 8.1 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - If you are still using PHP 7.4 or 8.0, you should upgrade immediately.
> - The end of life date for PHP 8.1 will be December 31, 2025.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library

---

## Sơ đồ phân tích hệ thống (TechStore)

Các sơ đồ dưới đây dùng [Mermaid](https://mermaid.js.org/). Bạn có thể xem trực tiếp trên GitHub/GitLab hoặc copy vào [Mermaid Live Editor](https://mermaid.live).

### 1️⃣ Sơ đồ phân cấp chức năng (FDD – Functional Decomposition Diagram)

```mermaid
flowchart TB
    subgraph Hệ thống TechStore
        A[Trang chủ]
        B[Danh mục sản phẩm]
        C[Chi tiết sản phẩm]
        D[Giỏ hàng]
        E[Thanh toán]
        F[Tài khoản]
        G[Xác thực]
        H[Quản trị]
    end
    A --> B
    A --> C
    B --> C
    C --> D
    D --> E
    E --> F
    G --> A
    G --> D
    G --> E
    G --> F
    H --> I[Quản lý danh mục]
    H --> J[Quản lý sản phẩm]
    H --> K[Quản lý đơn hàng]
    H --> L[Tổng quan]
```

### 2️⃣ Biểu đồ Use Case

```mermaid
flowchart LR
    subgraph Ngoài hệ thống
        Khách((Khách vãng lai))
        TV((Thành viên))
        Admin((Admin))
    end
    subgraph Hệ thống TechStore
        UC1([Xem trang chủ])
        UC2([Xem danh mục])
        UC3([Xem chi tiết SP])
        UC4([Thêm vào giỏ])
        UC5([Cập nhật / Xóa giỏ])
        UC6([Đặt hàng])
        UC7([Xem đơn hàng của tôi])
        UC8([Đăng nhập / Đăng ký])
        UC9([Đăng xuất])
        UC10([Quản lý danh mục])
        UC11([Quản lý sản phẩm])
        UC12([Quản lý đơn hàng])
        UC13([Cập nhật trạng thái đơn])
    end
    Khách --> UC1
    Khách --> UC2
    Khách --> UC3
    Khách --> UC8
    TV --> UC1
    TV --> UC2
    TV --> UC3
    TV --> UC4
    TV --> UC5
    TV --> UC6
    TV --> UC7
    TV --> UC8
    TV --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
```

### 3️⃣ Biểu đồ Activity – Luồng đặt hàng

```mermaid
flowchart TD
    Start([Bắt đầu]) --> DangNhap{Đã đăng nhập?}
    DangNhap -->|Không| Login[Đăng nhập]
    Login --> ChonSP[Chọn sản phẩm]
    DangNhap -->|Có| ChonSP
    ChonSP --> ThemGio[Thêm vào giỏ]
    ThemGio --> VaoGio[Xem giỏ hàng]
    VaoGio --> ChonThanhToan[Chọn SP cần thanh toán]
    ChonThanhToan --> NhapTT[Nhập thông tin nhận hàng]
    NhapTT --> XacNhan[Xác nhận đặt hàng]
    XacNhan --> TaoDon[Tạo đơn hàng + chi tiết]
    TaoDon --> XoaGio[Xóa SP đã đặt khỏi giỏ]
    XoaGio --> ThanhCong([Hiển thị trang thành công])
```

### 4️⃣ Biểu đồ Sequence – Đặt hàng

```mermaid
sequenceDiagram
    actor U as Khách hàng
    participant W as Trình duyệt
    participant C as CheckoutController
    participant OM as OrderModel
    participant OI as OrderItemModel
    participant DB as Database
    participant Cart as Session Cart

    U->>W: Submit form đặt hàng
    W->>C: POST checkout/place
    C->>C: Validate (thông tin, SP chọn)
    alt Lỗi
        C-->>W: Redirect back + errors
    else Hợp lệ
        C->>OM: insert(order)
        OM->>DB: INSERT orders
        DB-->>OM: order_id
        loop Mỗi sản phẩm trong giỏ chọn
            C->>OI: insert(order_item)
            OI->>DB: INSERT order_items
        end
        C->>Cart: removeProductIdsFromCart(ids)
        C-->>W: Redirect checkout/success/id
        W-->>U: Hiển thị trang thành công
    end
```

### 5️⃣ Sơ đồ DFD – Context (mức 0)

```mermaid
flowchart LR
    subgraph External
        Khách((Khách hàng))
        Admin((Quản trị viên))
    end
    subgraph System["Hệ thống bán hàng TechStore"]
        P0((P0))
    end
    Khách -->|Yêu cầu xem SP, thêm giỏ, đặt hàng| P0
    P0 -->|Trang web, thông báo| Khách
    Admin -->|Quản lý DM, SP, đơn hàng| P0
    P0 -->|Giao diện quản trị, báo cáo| Admin
```

### 5️⃣ Sơ đồ DFD – Level 1

```mermaid
flowchart TB
    subgraph External
        Khách((Khách hàng))
        Admin((Quản trị viên))
    end
    subgraph Processes
        P1((1.0<br/>Xem catalog))
        P2((2.0<br/>Quản lý giỏ hàng))
        P3((3.0<br/>Đặt hàng))
        P4((4.0<br/>Quản lý đơn hàng))
        P5((5.0<br/>Quản lý SP & DM))
    end
    subgraph DataStores
        D1[(Danh mục)]
        D2[(Sản phẩm)]
        D3[(Đơn hàng)]
        D4[(Chi tiết đơn)]
        D5[(Giỏ lưu DB)]
    end

    Khách -->|Xem trang, danh mục, SP| P1
    P1 --> D1
    P1 --> D2
    D1 --> P1
    D2 --> P1
    P1 -->|Trang hiển thị| Khách

    Khách -->|Thêm / sửa / xóa giỏ| P2
    P2 --> D5
    D5 --> P2
    P2 -->|Cập nhật session & DB| D5

    Khách -->|Thông tin giao hàng, SP chọn| P3
    P3 --> D3
    P3 --> D4
    P3 --> D5
    D3 --> P3
    D4 --> P3
    P3 -->|Xác nhận đơn| Khách

    Admin -->|Xem, cập nhật trạng thái đơn| P4
    P4 --> D3
    D3 --> P4
    P4 -->|Danh sách đơn| Admin

    Admin -->|CRUD danh mục, sản phẩm| P5
    P5 --> D1
    P5 --> D2
    D1 --> P5
    D2 --> P5
    P5 -->|Giao diện quản trị| Admin
```

### 6️⃣ Mô hình ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    users ||--o{ orders : "đặt"
    users ||--o{ user_cart : "có giỏ"
    categories ||--o{ products : "chứa"
    products ||--o{ order_items : "trong đơn"
    orders ||--o{ order_items : "gồm"

    users {
        int id PK
        varchar email UK
        varchar password
        varchar full_name
        enum role
        datetime created_at
        datetime updated_at
    }

    categories {
        int id PK
        varchar name
        varchar slug UK
        text description
        int sort_order
        datetime created_at
        datetime updated_at
    }

    products {
        int id PK
        int category_id FK
        varchar name
        varchar slug UK
        text description
        decimal price
        decimal sale_price
        varchar image
        int stock
        enum status
        datetime created_at
        datetime updated_at
    }

    orders {
        int id PK
        int user_id FK "nullable"
        varchar customer_name
        varchar customer_email
        varchar customer_phone
        text customer_address
        decimal total_amount
        enum status
        text note
        datetime created_at
        datetime updated_at
    }

    order_items {
        int id PK
        int order_id FK
        int product_id FK
        varchar product_name
        decimal price
        int quantity
        decimal subtotal
        datetime created_at
    }

    user_cart {
        int user_id PK,FK
        int product_id PK,FK
        int quantity
        datetime updated_at
    }
```

**Ghi chú ERD:**
- `users`: thành viên và admin.
- `categories` – `products`: 1-N (một danh mục có nhiều sản phẩm).
- `orders` – `order_items`: 1-N (một đơn nhiều dòng); `order_items` lưu snapshot tên/giá tại thời điểm đặt.
- `users` – `orders`: 1-N, `user_id` nullable (khách không đăng nhập vẫn đặt được).
- `user_cart`: bảng lưu giỏ theo user (PK composite `user_id`, `product_id`).

---

## 2.2. Phân tích và thiết kế dữ liệu

### 2.2.1. Mô hình thực thể liên kết (ER – Conceptual)

Mô hình ở mức khái niệm: các thực thể và mối quan hệ giữa chúng, với bội số (1-1, 1-N, N-N). Không mô tả chi tiết thuộc tính.

```mermaid
erDiagram
    USER ||--o{ ORDER : "đặt"
    USER ||--o{ CART_ITEM : "có"
    CATEGORY ||--o{ PRODUCT : "chứa"
    PRODUCT ||--o{ ORDER_ITEM : "xuất hiện trong"
    ORDER ||--o{ ORDER_ITEM : "gồm"

    USER {
        id
        email
        full_name
        role
    }

    CATEGORY {
        id
        name
        slug
    }

    PRODUCT {
        id
        name
        slug
        price
        category_id
    }

    ORDER {
        id
        user_id
        customer_name
        total_amount
        status
    }

    ORDER_ITEM {
        id
        order_id
        product_id
        quantity
        subtotal
    }

    CART_ITEM {
        user_id
        product_id
        quantity
    }
```

| Quan hệ | Bội số | Mô tả |
|--------|--------|--------|
| USER – ORDER | 1-N | Một user có nhiều đơn hàng; mỗi đơn thuộc tối đa một user (user_id nullable cho khách vãng lai). |
| USER – CART_ITEM | 1-N | Một user có nhiều dòng giỏ. |
| CATEGORY – PRODUCT | 1-N | Một danh mục có nhiều sản phẩm. |
| ORDER – ORDER_ITEM | 1-N | Một đơn hàng gồm nhiều dòng chi tiết. |
| PRODUCT – ORDER_ITEM | 1-N | Một sản phẩm có thể nằm trong nhiều đơn (nhiều dòng). |

---

### 2.2.2. Mô hình thực thể logic (Logical Data Model)

Mô hình logic: thực thể với đầy đủ thuộc tính, khóa chính (PK), khóa ngoại (FK) và ràng buộc quan trọng.

```mermaid
erDiagram
    users ||--o{ orders : "user_id"
    users ||--o{ user_cart : "user_id"
    categories ||--o{ products : "category_id"
    products ||--o{ order_items : "product_id"
    orders ||--o{ order_items : "order_id"

    users {
        int id PK "Auto increment"
        varchar email UK "Not null"
        varchar password "Not null"
        varchar full_name
        enum role "member, admin"
        datetime created_at
        datetime updated_at
    }

    categories {
        int id PK
        varchar name "Not null"
        varchar slug UK
        text description
        int sort_order "Default 0"
        datetime created_at
        datetime updated_at
    }

    products {
        int id PK
        int category_id FK "Not null"
        varchar name "Not null"
        varchar slug UK
        text description
        decimal price
        decimal sale_price "Nullable"
        varchar image
        int stock "Default 0"
        enum status "active, inactive"
        datetime created_at
        datetime updated_at
    }

    orders {
        int id PK
        int user_id FK "Nullable"
        varchar customer_name "Not null"
        varchar customer_email
        varchar customer_phone
        text customer_address
        decimal total_amount
        enum status "pending, confirmed, shipped, delivered, cancelled"
        text note
        datetime created_at
        datetime updated_at
    }

    order_items {
        int id PK
        int order_id FK "Not null"
        int product_id FK "Not null"
        varchar product_name "Snapshot"
        decimal price "Snapshot"
        int quantity
        decimal subtotal
        datetime created_at
    }

    user_cart {
        int user_id PK_FK
        int product_id PK_FK
        int quantity "Default 1"
        datetime updated_at
    }
```

- **Khóa chính (PK):** mỗi bảng có `id` (trừ `user_cart` dùng khóa ghép `user_id`, `product_id`).
- **Khóa ngoại (FK):** `products.category_id` → `categories.id`; `orders.user_id` → `users.id`; `order_items.order_id`, `order_items.product_id`; `user_cart.user_id`, `user_cart.product_id`.
- **Snapshot:** `order_items` lưu `product_name`, `price` tại thời điểm đặt để không phụ thuộc thay đổi sau này của `products`.

---

### 2.2.3. Mô hình quan hệ (Relational Schema)

Mô hình quan hệ tương ứng với các bảng vật lý trong CSDL: quan hệ (relation) = bảng, thuộc tính = cột, khóa chính và khóa ngoại được ghi rõ.

```mermaid
erDiagram
    users {
        int id PK
        varchar email UK
        varchar password
        varchar full_name
        enum role
        datetime created_at
        datetime updated_at
    }

    categories {
        int id PK
        varchar name
        varchar slug UK
        text description
        int sort_order
        datetime created_at
        datetime updated_at
    }

    products {
        int id PK
        int category_id FK
        varchar name
        varchar slug UK
        text description
        decimal price
        decimal sale_price
        varchar image
        int stock
        enum status
        datetime created_at
        datetime updated_at
    }

    orders {
        int id PK
        int user_id FK
        varchar customer_name
        varchar customer_email
        varchar customer_phone
        text customer_address
        decimal total_amount
        enum status
        text note
        datetime created_at
        datetime updated_at
    }

    order_items {
        int id PK
        int order_id FK
        int product_id FK
        varchar product_name
        decimal price
        int quantity
        decimal subtotal
        datetime created_at
    }

    user_cart {
        int user_id PK_FK
        int product_id PK_FK
        int quantity
        datetime updated_at
    }

    users ||--o{ orders : "user_id"
    users ||--o{ user_cart : "user_id"
    categories ||--o{ products : "category_id"
    orders ||--o{ order_items : "order_id"
    products ||--o{ order_items : "product_id"
```

**Tóm tắt quan hệ (relational):**

| Quan hệ (bảng) | Khóa chính | Khóa ngoại | Ghi chú |
|----------------|------------|------------|--------|
| **users** | id | – | Bảng người dùng (thành viên, admin). |
| **categories** | id | – | Danh mục sản phẩm. |
| **products** | id | category_id → categories(id) | Sản phẩm thuộc một danh mục. |
| **orders** | id | user_id → users(id) | Đơn hàng; user_id có thể NULL. |
| **order_items** | id | order_id → orders(id), product_id → products(id) | Chi tiết đơn; lưu snapshot tên/giá. |
| **user_cart** | (user_id, product_id) | user_id → users(id), product_id → products(id) | Giỏ hàng theo user. |
