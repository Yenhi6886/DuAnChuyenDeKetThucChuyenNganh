<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\OrderModel;
use CodeIgniter\HTTP\RedirectResponse;

class Account extends BaseController
{
    protected OrderModel $orderModel;
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->orderModel   = model(OrderModel::class);
        $this->categoryModel = model(CategoryModel::class);
    }

    private function requireLogin(): ?RedirectResponse
    {
        if (! session()->get('logged_in')) {
            return redirect()->to(base_url('auth/login'))->with('message', 'Vui lòng đăng nhập để xem đơn hàng.');
        }
        return null;
    }

    private function getUserId(): int
    {
        return (int) session()->get('user_id');
    }

    /**
     * Danh sách đơn hàng của tôi.
     */
    public function orders(): string|RedirectResponse
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $perPage = 10;
        $result  = $this->orderModel->getByUserId($this->getUserId(), $perPage);

        $data = [
            'title'      => 'Đơn hàng của tôi',
            'orders'     => $result['orders'],
            'pager'      => $result['pager'],
            'categories' => $this->categoryModel->getAllOrdered(),
        ];
        $content = view('account/orders/index', $data);
        return view('layouts/default', array_merge($data, ['content' => $content]));
    }

    /**
     * Chi tiết đơn hàng (chỉ xem được đơn của mình).
     */
    public function orderDetail(int $id): string|RedirectResponse
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $order = $this->orderModel->getWithItems($id);
        if (! $order) {
            return redirect()->to(base_url('account/orders'))->with('message', 'Không tìm thấy đơn hàng.');
        }

        $userId = $this->getUserId();
        if ((int) ($order['user_id'] ?? 0) !== $userId) {
            return redirect()->to(base_url('account/orders'))->with('message', 'Bạn không có quyền xem đơn hàng này.');
        }

        $data = [
            'title'      => 'Đơn hàng #' . $id,
            'order'      => $order,
            'categories' => $this->categoryModel->getAllOrdered(),
        ];
        $content = view('account/orders/show', $data);
        return view('layouts/default', array_merge($data, ['content' => $content]));
    }
}
