<?php

namespace App\Models;

use CodeIgniter\Model;

class UserCartModel extends Model
{
    protected $table            = 'user_cart';
    protected $primaryKey       = ['user_id', 'product_id'];
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'product_id', 'quantity', 'updated_at'];
    protected $useTimestamps    = true;
    protected $updatedField     = 'updated_at';
    protected $createdField     = null;

    /**
     * Lấy giỏ hàng của user dạng [product_id => quantity].
     *
     * @return array<int, int>
     */
    public function getByUserId(int $userId): array
    {
        $rows = $this->where('user_id', $userId)->findAll();
        $cart = [];
        foreach ($rows as $row) {
            $id = (int) $row['product_id'];
            $qty = (int) $row['quantity'];
            if ($id > 0 && $qty > 0) {
                $cart[$id] = $qty;
            }
        }
        return $cart;
    }

    /**
     * Lưu giỏ hàng của user (ghi đè toàn bộ).
     *
     * @param array<int, int> $cart [product_id => quantity]
     */
    public function saveForUser(int $userId, array $cart): void
    {
        $db = $this->db;
        $db->table($this->table)->where('user_id', $userId)->delete();

        $now = date('Y-m-d H:i:s');
        foreach ($cart as $productId => $qty) {
            $productId = (int) $productId;
            $qty = (int) $qty;
            if ($productId > 0 && $qty > 0) {
                $db->table($this->table)->insert([
                    'user_id'    => $userId,
                    'product_id' => $productId,
                    'quantity'   => $qty,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
