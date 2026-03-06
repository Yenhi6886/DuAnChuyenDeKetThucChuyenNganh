<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\UserCartModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Cart extends BaseController
{
    private const SESSION_KEY = 'cart';

    protected ProductModel $productModel;
    protected CategoryModel $categoryModel;
    protected UserCartModel $userCartModel;

    public function __construct()
    {
        $this->productModel   = model(ProductModel::class);
        $this->categoryModel = model(CategoryModel::class);
        $this->userCartModel = model(UserCartModel::class);
    }

    /**
     * Trang giỏ hàng.
     */
    public function index(): string
    {
        $cart = $this->getCart();
        $items = [];
        $total = 0;

        $updatedCart = [];
        foreach ($cart as $productId => $qty) {
            $product = $this->productModel->getWithCategory((int) $productId);
            if (! $product || $product['status'] !== 'active') {
                continue;
            }
            $stock = (int) $product['stock'];
            $qty = max(1, min($qty, $stock > 0 ? $stock : 1));
            $updatedCart[(int) $productId] = $qty;
            $price = $this->getProductPrice($product);
            $subtotal = $price * $qty;
            $items[] = [
                'product'  => $product,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
        }
        $this->setCart($updatedCart);

        $data = [
            'title'      => 'Giỏ hàng',
            'items'      => $items,
            'total'      => $total,
            'categories' => $this->categoryModel->getAllOrdered(),
        ];
        $content = view('cart/index', $data);
        return view('layouts/default', array_merge($data, ['content' => $content]));
    }

    /**
     * Thêm sản phẩm vào giỏ (GET hoặc POST). Chỉ thành viên đã đăng nhập mới thêm được.
     */
    public function add(int $productId): RedirectResponse|ResponseInterface
    {
        if (! session()->get('logged_in')) {
            return redirect()->to(base_url('auth/login'))->with('message', 'Vui lòng đăng nhập hoặc đăng ký tài khoản để thêm sản phẩm vào giỏ hàng.');
        }

        $product = $this->productModel->find($productId);
        if (! $product || $product['status'] !== 'active') {
            return redirect()->back()->with('message', 'Sản phẩm không tồn tại hoặc đã ngừng bán.');
        }

        $quantity = (int) ($this->request->getPost('quantity') ?? $this->request->getGet('qty') ?? 1);
        $quantity = max(1, min($quantity, 99));
        $stock = (int) $product['stock'];
        if ($stock > 0 && $quantity > $stock) {
            $quantity = $stock;
        }

        $cart = $this->getCart();
        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;
        if ($stock > 0 && $cart[$productId] > $stock) {
            $cart[$productId] = $stock;
        }
        $this->setCart($cart);

        $redirect = $this->request->getGet('redirect') ?? $this->request->getPost('redirect');
        if ($redirect === 'cart') {
            return redirect()->to(base_url('cart'))->with('message', 'Đã thêm vào giỏ hàng.');
        }
        return redirect()->back()->with('message', 'Đã thêm vào giỏ hàng.');
    }

    /**
     * Cập nhật số lượng (POST).
     */
    public function update(): RedirectResponse
    {
        $productId = (int) $this->request->getPost('product_id');
        $quantity = (int) $this->request->getPost('quantity');

        $product = $this->productModel->find($productId);
        if (! $product || $product['status'] !== 'active') {
            return redirect()->to(base_url('cart'))->with('message', 'Sản phẩm không hợp lệ.');
        }

        $stock = (int) $product['stock'];
        $quantity = max(0, min($quantity, 99));
        if ($stock > 0 && $quantity > $stock) {
            $quantity = $stock;
        }

        $cart = $this->getCart();
        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $quantity;
        }
        $this->setCart($cart);

        return redirect()->to(base_url('cart'))->with('message', 'Đã cập nhật giỏ hàng.');
    }

    /**
     * Xóa một sản phẩm khỏi giỏ.
     */
    public function remove(int $productId): RedirectResponse
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        $this->setCart($cart);
        return redirect()->to(base_url('cart'))->with('message', 'Đã xóa sản phẩm khỏi giỏ.');
    }

    private function getCart(): array
    {
        $cart = session()->get(self::SESSION_KEY);
        if (! is_array($cart)) {
            $cart = [];
        }
        $userId = session()->get('logged_in') ? (int) session()->get('user_id') : 0;
        if ($userId > 0 && empty($cart)) {
            $cart = $this->userCartModel->getByUserId($userId);
            if (! empty($cart)) {
                session()->set(self::SESSION_KEY, $cart);
            }
        }
        $out = [];
        foreach ($cart as $id => $qty) {
            $id = (int) $id;
            $qty = (int) $qty;
            if ($id > 0 && $qty > 0) {
                $out[$id] = $qty;
            }
        }
        return $out;
    }

    private function setCart(array $cart): void
    {
        session()->set(self::SESSION_KEY, $cart);

        $userId = session()->get('logged_in') ? (int) session()->get('user_id') : 0;
        if ($userId > 0) {
            $this->userCartModel->saveForUser($userId, $cart);
        }
    }

    private function removeFromCart(int $productId): void
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        $this->setCart($cart);
    }

    private function getProductPrice(array $product): float
    {
        if (! empty($product['sale_price']) && (float) $product['sale_price'] < (float) $product['price']) {
            return (float) $product['sale_price'];
        }
        return (float) $product['price'];
    }
}
