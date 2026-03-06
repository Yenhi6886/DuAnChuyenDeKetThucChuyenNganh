<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use CodeIgniter\HTTP\RedirectResponse;

class Orders extends BaseController
{
    protected OrderModel $orderModel;

    public function __construct()
    {
        $this->orderModel = model(OrderModel::class);
    }

    /**
     * Danh sách đơn hàng.
     */
    public function index(): string
    {
        $perPage = 15;
        $result  = $this->orderModel->getListForAdmin($perPage);

        $data = [
            'title'       => 'Đơn hàng',
            'currentPage' => 'orders',
            'orders'      => $result['orders'],
            'pager'       => $result['pager'],
        ];
        $content = view('admin/orders/index', $data);
        return view('layouts/admin', array_merge($data, ['content' => $content]));
    }

    /**
     * Chi tiết đơn hàng.
     */
    public function show(int $id): string|RedirectResponse
    {
        $order = $this->orderModel->getWithItems($id);
        if (! $order) {
            return redirect()->to(base_url('admin/orders'))->with('message', 'Không tìm thấy đơn hàng.');
        }

        $data = [
            'title'       => 'Đơn hàng #' . $id,
            'currentPage' => 'orders',
            'order'       => $order,
        ];
        $content = view('admin/orders/show', $data);
        return view('layouts/admin', array_merge($data, ['content' => $content]));
    }

    /**
     * Cập nhật trạng thái đơn hàng (POST).
     */
    public function updateStatus(int $id): RedirectResponse
    {
        $order = $this->orderModel->find($id);
        if (! $order) {
            return redirect()->to(base_url('admin/orders'))->with('message', 'Không tìm thấy đơn hàng.');
        }

        $status = $this->request->getPost('status');
        $allowed = [
            OrderModel::STATUS_PENDING,
            OrderModel::STATUS_CONFIRMED,
            OrderModel::STATUS_SHIPPING,
            OrderModel::STATUS_DELIVERED,
            OrderModel::STATUS_CANCELLED,
        ];
        if (! in_array($status, $allowed, true)) {
            return redirect()->back()->with('message', 'Trạng thái không hợp lệ.');
        }

        $this->orderModel->update($id, ['status' => $status]);
        return redirect()->back()->with('message', 'Đã cập nhật trạng thái đơn hàng. Khách hàng xem tại "Đơn hàng của tôi" sẽ thấy trạng thái mới.');
    }
}
