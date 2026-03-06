<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['order_id', 'product_id', 'product_name', 'price', 'quantity', 'subtotal', 'created_at'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = null;

    /**
     * Lấy tất cả item của một đơn hàng.
     *
     * @return array<int, array>
     */
    public function getByOrderId(int $orderId): array
    {
        return $this->where('order_id', $orderId)->orderBy('id')->findAll();
    }
}
