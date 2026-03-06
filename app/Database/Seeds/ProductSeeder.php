<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Sản phẩm mẫu (đồ công nghệ). Mặc định không ảnh – dùng placeholder.
     * Chạy sau CategorySeeder: php spark db:seed ProductSeeder
     */
    public function run(): void
    {
        $rows = $this->db->table('categories')->select('id, slug')->get()->getResultArray();
        $catBySlug = [];
        foreach ($rows as $r) {
            $catBySlug[$r['slug']] = (int) $r['id'];
        }
        if (empty($catBySlug)) {
            return;
        }

        $products = [
            // Điện thoại (1)
            ['category_id' => $catBySlug['dien-thoai'] ?? 1, 'name' => 'iPhone 15 Pro Max 256GB', 'slug' => 'iphone-15-pro-max-256gb', 'description' => 'Chip A17 Pro, camera 48MP, màn hình Super Retina XDR 6.7 inch.', 'price' => 34990000, 'sale_price' => 32990000, 'stock' => 25],
            ['category_id' => $catBySlug['dien-thoai'] ?? 1, 'name' => 'Samsung Galaxy S24 Ultra', 'slug' => 'samsung-galaxy-s24-ultra', 'description' => 'Bút S Pen, camera 200MP, Snapdragon 8 Gen 3.', 'price' => 32990000, 'sale_price' => null, 'stock' => 18],
            ['category_id' => $catBySlug['dien-thoai'] ?? 1, 'name' => 'Xiaomi 14 Pro', 'slug' => 'xiaomi-14-pro', 'description' => 'Snapdragon 8 Gen 3, màn hình AMOLED 120Hz, sạc 120W.', 'price' => 24990000, 'sale_price' => 22990000, 'stock' => 30],
            ['category_id' => $catBySlug['dien-thoai'] ?? 1, 'name' => 'OPPO Find X7 Ultra', 'slug' => 'oppo-find-x7-ultra', 'description' => 'Hai camera periscope, Dimensity 9300, pin 5000mAh.', 'price' => 27990000, 'sale_price' => null, 'stock' => 12],
            ['category_id' => $catBySlug['dien-thoai'] ?? 1, 'name' => 'Vivo X100 Pro', 'slug' => 'vivo-x100-pro', 'description' => 'Camera Zeiss, chip Dimensity 9300, sạc 120W.', 'price' => 26990000, 'sale_price' => 24990000, 'stock' => 15],
            ['category_id' => $catBySlug['dien-thoai'] ?? 1, 'name' => 'Google Pixel 8 Pro', 'slug' => 'google-pixel-8-pro', 'description' => 'Tensor G3, camera AI, Android thuần.', 'price' => 25990000, 'sale_price' => null, 'stock' => 8],
            ['category_id' => $catBySlug['dien-thoai'] ?? 1, 'name' => 'OnePlus 12', 'slug' => 'oneplus-12', 'description' => 'Snapdragon 8 Gen 3, sạc 100W, màn hình 2K 120Hz.', 'price' => 22990000, 'sale_price' => 20990000, 'stock' => 20],
            ['category_id' => $catBySlug['dien-thoai'] ?? 1, 'name' => 'Realme GT5 Pro', 'slug' => 'realme-gt5-pro', 'description' => 'Snapdragon 8 Gen 3, camera 50MP OIS, pin 5400mAh.', 'price' => 15990000, 'sale_price' => null, 'stock' => 22],
            ['category_id' => $catBySlug['dien-thoai'] ?? 1, 'name' => 'Nothing Phone (2)', 'slug' => 'nothing-phone-2', 'description' => 'Glyph Interface, Snapdragon 8+ Gen 1.', 'price' => 16990000, 'sale_price' => 14990000, 'stock' => 10],
            ['category_id' => $catBySlug['dien-thoai'] ?? 1, 'name' => 'iPhone 14 128GB', 'slug' => 'iphone-14-128gb', 'description' => 'Chip A15 Bionic, camera kép 12MP, màn hình 6.1 inch.', 'price' => 21990000, 'sale_price' => 19990000, 'stock' => 35],
            // Laptop (2)
            ['category_id' => $catBySlug['laptop'] ?? 2, 'name' => 'MacBook Pro 14 M3 Pro', 'slug' => 'macbook-pro-14-m3-pro', 'description' => 'Chip M3 Pro, 18GB RAM, SSD 512GB, màn hình Liquid Retina XDR.', 'price' => 52990000, 'sale_price' => 49990000, 'stock' => 14],
            ['category_id' => $catBySlug['laptop'] ?? 2, 'name' => 'Dell XPS 15', 'slug' => 'dell-xps-15', 'description' => 'Intel Core i7 gen 13, 16GB RAM, RTX 4050, màn hình OLED 3.5K.', 'price' => 45990000, 'sale_price' => null, 'stock' => 9],
            ['category_id' => $catBySlug['laptop'] ?? 2, 'name' => 'ASUS ROG Zephyrus G16', 'slug' => 'asus-rog-zephyrus-g16', 'description' => 'Intel Core i9, RTX 4070, 16GB RAM, 1TB SSD.', 'price' => 52990000, 'sale_price' => 48990000, 'stock' => 6],
            ['category_id' => $catBySlug['laptop'] ?? 2, 'name' => 'Lenovo ThinkPad X1 Carbon', 'slug' => 'lenovo-thinkpad-x1-carbon', 'description' => 'Intel Core i7, 16GB RAM, 512GB SSD, vỏ carbon siêu nhẹ.', 'price' => 42990000, 'sale_price' => null, 'stock' => 11],
            ['category_id' => $catBySlug['laptop'] ?? 2, 'name' => 'HP Pavilion 15', 'slug' => 'hp-pavilion-15', 'description' => 'Ryzen 5 7530U, 8GB RAM, 256GB SSD, màn hình Full HD.', 'price' => 14990000, 'sale_price' => 13490000, 'stock' => 25],
            ['category_id' => $catBySlug['laptop'] ?? 2, 'name' => 'Acer Swift X', 'slug' => 'acer-swift-x', 'description' => 'Ryzen 7, RTX 3050, 16GB RAM, 512GB SSD.', 'price' => 24990000, 'sale_price' => null, 'stock' => 8],
            ['category_id' => $catBySlug['laptop'] ?? 2, 'name' => 'MSI Creator Z16', 'slug' => 'msi-creator-z16', 'description' => 'Intel i7, RTX 4060, màn hình 2K 120Hz, thiết kế creator.', 'price' => 47990000, 'sale_price' => 44990000, 'stock' => 5],
            ['category_id' => $catBySlug['laptop'] ?? 2, 'name' => 'LG Gram 17', 'slug' => 'lg-gram-17', 'description' => 'Màn hình 17 inch siêu nhẹ, pin lâu, Intel i7.', 'price' => 39990000, 'sale_price' => null, 'stock' => 7],
            ['category_id' => $catBySlug['laptop'] ?? 2, 'name' => 'Surface Laptop 5', 'slug' => 'surface-laptop-5', 'description' => 'Intel i5, 8GB RAM, 256GB, màn hình PixelSense 13.5 inch.', 'price' => 32990000, 'sale_price' => 29990000, 'stock' => 12],
            ['category_id' => $catBySlug['laptop'] ?? 2, 'name' => 'MacBook Air M2', 'slug' => 'macbook-air-m2', 'description' => 'Chip M2, 8GB RAM, 256GB SSD, thiết kế mỏng nhẹ.', 'price' => 29990000, 'sale_price' => null, 'stock' => 20],
            // Tai nghe & Loa (3)
            ['category_id' => $catBySlug['tai-nghe-loa'] ?? 3, 'name' => 'Sony WH-1000XM5', 'slug' => 'sony-wh-1000xm5', 'description' => 'Tai nghe chống ồn chuẩn, pin 30 giờ, âm thanh LDAC.', 'price' => 8990000, 'sale_price' => 7990000, 'stock' => 18],
            ['category_id' => $catBySlug['tai-nghe-loa'] ?? 3, 'name' => 'Apple AirPods Pro 2', 'slug' => 'apple-airpods-pro-2', 'description' => 'Chống ồn chủ động, chip H2, MagSafe sạc.', 'price' => 5990000, 'sale_price' => null, 'stock' => 40],
            ['category_id' => $catBySlug['tai-nghe-loa'] ?? 3, 'name' => 'Bose QuietComfort Ultra', 'slug' => 'bose-quietcomfort-ultra', 'description' => 'Chống ồn hàng đầu, Immersive Audio.', 'price' => 9990000, 'sale_price' => 8990000, 'stock' => 10],
            ['category_id' => $catBySlug['tai-nghe-loa'] ?? 3, 'name' => 'JBL Flip 6', 'slug' => 'jbl-flip-6', 'description' => 'Loa Bluetooth chống nước IP67, bass mạnh.', 'price' => 3290000, 'sale_price' => 2990000, 'stock' => 30],
            ['category_id' => $catBySlug['tai-nghe-loa'] ?? 3, 'name' => 'Samsung Galaxy Buds2 Pro', 'slug' => 'samsung-galaxy-buds2-pro', 'description' => 'Hi-Fi 24bit, chống ồn ANC, tích hợp Bixby.', 'price' => 3990000, 'sale_price' => null, 'stock' => 22],
            ['category_id' => $catBySlug['tai-nghe-loa'] ?? 3, 'name' => 'Sennheiser Momentum 4', 'slug' => 'sennheiser-momentum-4', 'description' => 'Tai nghe over-ear, pin 60 giờ, âm thanh cao cấp.', 'price' => 7990000, 'sale_price' => 7290000, 'stock' => 8],
            ['category_id' => $catBySlug['tai-nghe-loa'] ?? 3, 'name' => 'Marshall Emberton II', 'slug' => 'marshall-emberton-ii', 'description' => 'Loa portable Marshall, thiết kế cổ điển.', 'price' => 3490000, 'sale_price' => null, 'stock' => 15],
            ['category_id' => $catBySlug['tai-nghe-loa'] ?? 3, 'name' => 'Razer Barracuda X', 'slug' => 'razer-barracuda-x', 'description' => 'Tai nghe gaming đa nền tảng, mic khử ồn.', 'price' => 2490000, 'sale_price' => 2190000, 'stock' => 28],
            ['category_id' => $catBySlug['tai-nghe-loa'] ?? 3, 'name' => 'JBL Charge 5', 'slug' => 'jbl-charge-5', 'description' => 'Loa Bluetooth công suất lớn, sạc dự phòng.', 'price' => 3990000, 'sale_price' => null, 'stock' => 19],
            ['category_id' => $catBySlug['tai-nghe-loa'] ?? 3, 'name' => 'Sony LinkBuds S', 'slug' => 'sony-linkbuds-s', 'description' => 'Tai nghe in-ear chống ồn, nhỏ gọn.', 'price' => 3990000, 'sale_price' => 3490000, 'stock' => 14],
            // Phụ kiện (4)
            ['category_id' => $catBySlug['phu-kien'] ?? 4, 'name' => 'Sạc nhanh GaN 65W 3 cổng', 'slug' => 'sac-nhanh-gan-65w-3-cong', 'description' => 'Sạc GaN nhỏ gọn, 2 USB-C + 1 USB-A, PD 3.0.', 'price' => 590000, 'sale_price' => 499000, 'stock' => 50],
            ['category_id' => $catBySlug['phu-kien'] ?? 4, 'name' => 'Cáp USB-C to Lightning 2m', 'slug' => 'cap-usb-c-to-lightning-2m', 'description' => 'Cáp MFi chính hãng, sạc nhanh, bền.', 'price' => 390000, 'sale_price' => null, 'stock' => 80],
            ['category_id' => $catBySlug['phu-kien'] ?? 4, 'name' => 'Ốp lưng iPhone 15 Pro silicone', 'slug' => 'op-lung-iphone-15-pro-silicone', 'description' => 'Ốp silicone chính hãng Apple, nhiều màu.', 'price' => 1190000, 'sale_price' => 990000, 'stock' => 45],
            ['category_id' => $catBySlug['phu-kien'] ?? 4, 'name' => 'Giá đỡ laptop inox', 'slug' => 'gia-do-laptop-inox', 'description' => 'Giá nâng laptop, tản nhiệt, góc điều chỉnh.', 'price' => 299000, 'sale_price' => null, 'stock' => 60],
            ['category_id' => $catBySlug['phu-kien'] ?? 4, 'name' => 'Bàn phím cơ Keychron K2', 'slug' => 'ban-phim-co-keychron-k2', 'description' => 'Bluetooth 5.1, switch Gateron, layout 75%.', 'price' => 1590000, 'sale_price' => 1390000, 'stock' => 20],
            ['category_id' => $catBySlug['phu-kien'] ?? 4, 'name' => 'Chuột Logitech MX Master 3S', 'slug' => 'chuot-logitech-mx-master-3s', 'description' => 'Không dây, nhiều thiết bị, cuộn siêu mượt.', 'price' => 2490000, 'sale_price' => null, 'stock' => 25],
            ['category_id' => $catBySlug['phu-kien'] ?? 4, 'name' => 'Webcam Logitech C920', 'slug' => 'webcam-logitech-c920', 'description' => 'Full HD 1080p 30fps, mic tích hợp.', 'price' => 1490000, 'sale_price' => 1290000, 'stock' => 18],
            ['category_id' => $catBySlug['phu-kien'] ?? 4, 'name' => 'Thẻ nhớ SanDisk 128GB', 'slug' => 'the-nho-sandisk-128gb', 'description' => 'Tốc độ cao A2, dùng cho điện thoại/tablet.', 'price' => 450000, 'sale_price' => null, 'stock' => 100],
            ['category_id' => $catBySlug['phu-kien'] ?? 4, 'name' => 'Adapter USB-C Hub 7 trong 1', 'slug' => 'adapter-usb-c-hub-7-trong-1', 'description' => 'HDMI 4K, USB 3.0, SD, PD sạc.', 'price' => 690000, 'sale_price' => 590000, 'stock' => 35],
            ['category_id' => $catBySlug['phu-kien'] ?? 4, 'name' => 'Túi đựng laptop 15.6 inch', 'slug' => 'tui-dung-laptop-15-6-inch', 'description' => 'Chống nước nhẹ, nhiều ngăn, đệm sống lưng.', 'price' => 490000, 'sale_price' => null, 'stock' => 42],
            // Đồng hồ thông minh (5)
            ['category_id' => $catBySlug['dong-ho-thong-minh'] ?? 5, 'name' => 'Apple Watch Ultra 2', 'slug' => 'apple-watch-ultra-2', 'description' => 'Màn hình 49mm, GPS chính xác, pin 36 giờ.', 'price' => 19990000, 'sale_price' => 17990000, 'stock' => 12],
            ['category_id' => $catBySlug['dong-ho-thong-minh'] ?? 5, 'name' => 'Samsung Galaxy Watch 6 Classic', 'slug' => 'samsung-galaxy-watch-6-classic', 'description' => 'Vòng bezel xoay, Wear OS, đo sức khỏe.', 'price' => 7990000, 'sale_price' => null, 'stock' => 16],
            ['category_id' => $catBySlug['dong-ho-thong-minh'] ?? 5, 'name' => 'Garmin Fenix 7', 'slug' => 'garmin-fenix-7', 'description' => 'Định vị đa tần, đo SpO2, pin 18 ngày.', 'price' => 14990000, 'sale_price' => 13490000, 'stock' => 7],
            ['category_id' => $catBySlug['dong-ho-thong-minh'] ?? 5, 'name' => 'Xiaomi Watch S3', 'slug' => 'xiaomi-watch-s3', 'description' => 'Màn hình 1.43 inch AMOLED, hơn 150 chế độ thể thao.', 'price' => 2990000, 'sale_price' => 2490000, 'stock' => 30],
            ['category_id' => $catBySlug['dong-ho-thong-minh'] ?? 5, 'name' => 'Huawei Watch GT 4', 'slug' => 'huawei-watch-gt-4', 'description' => 'Pin 14 ngày, đo nhịp tim, GPS.', 'price' => 4990000, 'sale_price' => null, 'stock' => 14],
            ['category_id' => $catBySlug['dong-ho-thong-minh'] ?? 5, 'name' => 'Amazfit GTR 4', 'slug' => 'amazfit-gtr-4', 'description' => 'Pin 14 ngày, dual-band GPS, hơn 150 sport modes.', 'price' => 3990000, 'sale_price' => 3490000, 'stock' => 21],
            ['category_id' => $catBySlug['dong-ho-thong-minh'] ?? 5, 'name' => 'Fitbit Charge 6', 'slug' => 'fitbit-charge-6', 'description' => 'Vòng đeo tay fitness, Google apps, 7 ngày pin.', 'price' => 3990000, 'sale_price' => null, 'stock' => 19],
            ['category_id' => $catBySlug['dong-ho-thong-minh'] ?? 5, 'name' => 'OnePlus Watch 2', 'slug' => 'oneplus-watch-2', 'description' => 'Wear OS, Snapdragon W5, pin 100 giờ.', 'price' => 5990000, 'sale_price' => 5490000, 'stock' => 11],
            ['category_id' => $catBySlug['dong-ho-thong-minh'] ?? 5, 'name' => 'Garmin Venu 3', 'slug' => 'garmin-venu-3', 'description' => 'AMOLED, đo giấc ngủ, thể thao, pin 14 ngày.', 'price' => 8990000, 'sale_price' => null, 'stock' => 9],
            ['category_id' => $catBySlug['dong-ho-thong-minh'] ?? 5, 'name' => 'Samsung Galaxy Fit3', 'slug' => 'samsung-galaxy-fit3', 'description' => 'Vòng đeo tay mỏng, màn hình AMOLED, 13 ngày pin.', 'price' => 1990000, 'sale_price' => 1690000, 'stock' => 26],
        ];

        $now = date('Y-m-d H:i:s');
        foreach ($products as $p) {
            $this->db->table('products')->insert([
                'category_id' => $p['category_id'],
                'name'        => $p['name'],
                'slug'        => $p['slug'],
                'description'=> $p['description'],
                'price'       => $p['price'],
                'sale_price'  => $p['sale_price'],
                'image'       => null,
                'stock'       => $p['stock'],
                'status'      => 'active',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }
    }
}
