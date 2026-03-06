<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Danh mục mẫu cho cửa hàng công nghệ.
     * Chạy sau migration: php spark db:seed CategorySeeder
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Điện thoại', 'slug' => 'dien-thoai', 'description' => 'Smartphone, điện thoại di động', 'sort_order' => 1],
            ['name' => 'Laptop', 'slug' => 'laptop', 'description' => 'Máy tính xách tay', 'sort_order' => 2],
            ['name' => 'Tai nghe & Loa', 'slug' => 'tai-nghe-loa', 'description' => 'Tai nghe, loa bluetooth, gaming', 'sort_order' => 3],
            ['name' => 'Phụ kiện', 'slug' => 'phu-kien', 'description' => 'Sạc, cáp, ốp lưng, giá đỡ', 'sort_order' => 4],
            ['name' => 'Đồng hồ thông minh', 'slug' => 'dong-ho-thong-minh', 'description' => 'Smartwatch, vòng đeo tay thông minh', 'sort_order' => 5],
        ];

        foreach ($categories as $cat) {
            $this->db->table('categories')->insert(array_merge($cat, [
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]));
        }
    }
}
