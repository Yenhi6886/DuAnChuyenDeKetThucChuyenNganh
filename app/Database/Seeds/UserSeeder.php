<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Tạo tài khoản admin mẫu.
     * Chạy: php spark db:seed UserSeeder
     * Đăng nhập: email admin@example.com / mật khẩu 123456
     */
    public function run(): void
    {
        $this->db->table('users')->insert([
            'email'     => 'admin@example.com',
            'password'  => password_hash('123456', PASSWORD_DEFAULT),
            'full_name' => 'Administrator',
            'role'      => 'admin',
        ]);
    }
}
