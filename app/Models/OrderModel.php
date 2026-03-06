<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'user_id', 'customer_name', 'customer_email', 'customer_phone',
        'customer_address', 'total_amount', 'status', 'note',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /** Trạng thái đơn hàng */
    public const STATUS_PENDING    = 'pending';
    public const STATUS_CONFIRMED  = 'confirmed';
    public const STATUS_SHIPPING   = 'shipping';
    public const STATUS_DELIVERED  = 'delivered';
    public const STATUS_CANCELLED  = 'cancelled';

    public static function statusLabel(string $status): string
    {
        $labels = [
            self::STATUS_PENDING   => 'Chờ xử lý',
            self::STATUS_CONFIRMED => 'Đã xác nhận',
            self::STATUS_SHIPPING  => 'Đang giao',
            self::STATUS_DELIVERED => 'Đã giao',
            self::STATUS_CANCELLED => 'Đã hủy',
        ];
        return $labels[$status] ?? $status;
    }

    /**
     * Danh sách đơn hàng (admin) có phân trang.
     */
    public function getListForAdmin(int $perPage = 15): array
    {
        $this->orderBy('created_at', 'DESC');
        return [
            'orders' => $this->paginate($perPage),
            'pager'  => $this->pager,
        ];
    }

    /**
     * Danh sách đơn hàng theo user_id (khách hàng xem đơn của mình).
     */
    public function getByUserId(int $userId, int $perPage = 10): array
    {
        $this->where('user_id', $userId)->orderBy('created_at', 'DESC');
        return [
            'orders' => $this->paginate($perPage),
            'pager'  => $this->pager,
        ];
    }

    /**
     * Lấy đơn hàng kèm chi tiết sản phẩm.
     */
    public function getWithItems(int $id): ?array
    {
        $order = $this->find($id);
        if (! $order) {
            return null;
        }
        $order['items'] = model(OrderItemModel::class)->getByOrderId($id);
        return $order;
    }
}
