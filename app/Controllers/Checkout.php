<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Checkout extends BaseController
{
    private const CART_SESSION_KEY = 'cart';

    protected ProductModel $productModel;
    protected CategoryModel $categoryModel;
    protected OrderModel $orderModel;
    protected OrderItemModel $orderItemModel;

    public function __construct()
    {
        $this->productModel   = model(ProductModel::class);
        $this->categoryModel  = model(CategoryModel::class);
        $this->orderModel     = model(OrderModel::class);
        $this->orderItemModel = model(OrderItemModel::class);
    }

    /**
     * Trang thanh toán: form thông tin nhận hàng + danh sách sản phẩm đã chọn.
     * GET checkout?ids=1,2,3
     */
    public function index(): string|RedirectResponse
    {
        $ids = $this->request->getGet('ids');
        $productIds = $this->parseProductIds($ids);
        if (empty($productIds)) {
            return redirect()->to(base_url('cart'))->with('message', 'Vui lòng chọn ít nhất một sản phẩm để thanh toán.');
        }

        [$items, $total] = $this->getCartItemsForIds($productIds);
        if (empty($items)) {
            return redirect()->to(base_url('cart'))->with('message', 'Sản phẩm đã chọn không hợp lệ hoặc hết hàng.');
        }

        $data = [
            'title'       => 'Thanh toán',
            'items'       => $items,
            'total'       => $total,
            'productIds'  => $productIds,
            'categories'  => $this->categoryModel->getAllOrdered(),
            'errors'      => session('errors') ?? [],
        ];
        $data['input'] = [
            'customer_name'    => old('customer_name') ?? session()->get('full_name'),
            'customer_email'   => old('customer_email') ?? session()->get('email'),
            'customer_phone'   => old('customer_phone'),
            'customer_address' => old('customer_address'),
            'note'             => old('note'),
        ];

        $content = view('checkout/index', $data);
        return view('layouts/default', array_merge($data, ['content' => $content]));
    }

    /**
     * Xử lý đặt hàng (POST).
     */
    public function place(): RedirectResponse|ResponseInterface
    {
        $rules = [
            'customer_name'    => 'required|max_length[128]',
            'customer_email'   => 'required|valid_email|max_length[128]',
            'customer_phone'   => 'required|max_length[32]',
            'customer_address' => 'required|max_length[500]',
            'note'             => 'permit_empty|max_length[500]',
            'product_ids'      => 'required',
        ];
        $messages = [
            'customer_name'    => ['required' => 'Vui lòng nhập họ tên.'],
            'customer_email'   => ['required' => 'Vui lòng nhập email.', 'valid_email' => 'Email không hợp lệ.'],
            'customer_phone'   => ['required' => 'Vui lòng nhập số điện thoại.'],
            'customer_address' => ['required' => 'Vui lòng nhập địa chỉ giao hàng.'],
            'product_ids'      => ['required' => 'Không có sản phẩm nào được chọn.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productIds = $this->parseProductIds($this->request->getPost('product_ids'));
        if (empty($productIds)) {
            return redirect()->to(base_url('cart'))->with('message', 'Vui lòng chọn ít nhất một sản phẩm.');
        }

        [$items, $total] = $this->getCartItemsForIds($productIds);
        if (empty($items)) {
            return redirect()->to(base_url('cart'))->with('message', 'Sản phẩm không hợp lệ hoặc đã thay đổi. Vui lòng kiểm tra lại giỏ hàng.');
        }

        $userId = session()->get('logged_in') ? session()->get('user_id') : null;
        if ($userId === null && function_exists('session')) {
            $userId = session()->get('id'); // some apps store user id as 'id'
        }
        $userId = $userId ? (int) $userId : null;

        $orderId = $this->orderModel->insert([
            'user_id'           => $userId,
            'customer_name'    => $this->request->getPost('customer_name'),
            'customer_email'   => $this->request->getPost('customer_email'),
            'customer_phone'   => $this->request->getPost('customer_phone'),
            'customer_address' => $this->request->getPost('customer_address'),
            'total_amount'     => $total,
            'status'           => OrderModel::STATUS_PENDING,
            'note'             => $this->request->getPost('note') ?: null,
        ]);

        if (! $orderId) {
            return redirect()->back()->withInput()->with('errors', ['database' => 'Không thể tạo đơn hàng. Vui lòng thử lại.']);
        }

        $db = \Config\Database::connect();
        foreach ($items as $item) {
            $db->table('order_items')->insert([
                'order_id'     => $orderId,
                'product_id'   => $item['product']['id'],
                'product_name' => $item['product']['name'],
                'price'        => $this->getUnitPrice($item['product']),
                'quantity'     => $item['quantity'],
                'subtotal'     => $item['subtotal'],
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        }

        $this->removeProductIdsFromCart($productIds);

        return redirect()->to(base_url('checkout/success/' . $orderId))->with('message', 'Đặt hàng thành công.');
    }

    /**
     * Trang xác nhận đặt hàng thành công.
     */
    public function success(int $orderId): string|RedirectResponse
    {
        $order = $this->orderModel->getWithItems($orderId);
        if (! $order) {
            return redirect()->to(base_url())->with('message', 'Không tìm thấy đơn hàng.');
        }

        $data = [
            'title'      => 'Đặt hàng thành công',
            'order'      => $order,
            'categories' => $this->categoryModel->getAllOrdered(),
        ];
        $content = view('checkout/success', $data);
        return view('layouts/default', array_merge($data, ['content' => $content]));
    }

    private function parseProductIds($ids): array
    {
        if (is_array($ids)) {
            $ids = array_filter(array_map('intval', $ids));
            return array_values(array_unique($ids));
        }
        if (is_string($ids)) {
            $ids = array_filter(array_map('intval', explode(',', $ids)));
            return array_values(array_unique($ids));
        }
        return [];
    }

    private function getCart(): array
    {
        $cart = session()->get(self::CART_SESSION_KEY);
        if (! is_array($cart)) {
            return [];
        }
        $out = [];
        foreach ($cart as $id => $qty) {
            $id  = (int) $id;
            $qty = (int) $qty;
            if ($id > 0 && $qty > 0) {
                $out[$id] = $qty;
            }
        }
        return $out;
    }

    private function getCartItemsForIds(array $productIds): array
    {
        $cart = $this->getCart();
        $items = [];
        $total = 0.0;

        foreach ($productIds as $productId) {
            $qty = $cart[$productId] ?? 0;
            if ($qty < 1) {
                continue;
            }
            $product = $this->productModel->getWithCategory($productId);
            if (! $product || $product['status'] !== 'active') {
                continue;
            }
            $stock = (int) $product['stock'];
            $qty   = max(1, min($qty, $stock > 0 ? $stock : 1));
            $price = $this->getUnitPrice($product);
            $subtotal = $price * $qty;
            $items[] = [
                'product'  => $product,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
        }

        return [$items, $total];
    }

    private function getUnitPrice(array $product): float
    {
        if (! empty($product['sale_price']) && (float) $product['sale_price'] < (float) $product['price']) {
            return (float) $product['sale_price'];
        }
        return (float) $product['price'];
    }

    private function removeProductIdsFromCart(array $productIds): void
    {
        $cart = $this->getCart();
        foreach ($productIds as $id) {
            unset($cart[$id]);
        }
        session()->set(self::CART_SESSION_KEY, $cart);
    }
}
