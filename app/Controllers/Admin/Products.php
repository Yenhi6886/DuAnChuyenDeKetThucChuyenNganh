<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Products extends BaseController
{
    protected ProductModel $productModel;
    protected CategoryModel $categoryModel;

    private string $uploadPath;

    public function __construct()
    {
        $this->productModel  = model(ProductModel::class);
        $this->categoryModel = model(CategoryModel::class);
        helper('slug');
        $this->uploadPath = FCPATH . 'uploads/products/';
    }

    public function index(): string
    {
        $perPage = 15;
        $result  = $this->productModel->getListWithCategory($perPage);

        $data = [
            'title'     => 'Sản phẩm',
            'currentPage' => 'products',
            'products'  => $result['products'],
            'pager'     => $result['pager'],
        ];
        $content = view('admin/products/index', $data);
        return view('layouts/admin', array_merge($data, ['content' => $content]));
    }

    public function create(): string
    {
        $data = [
            'title'      => 'Thêm sản phẩm',
            'currentPage' => 'products',
            'categories' => $this->categoryModel->getAllOrdered(),
            'errors'     => session('errors') ?? [],
        ];
        $content = view('admin/products/form', $data);
        return view('layouts/admin', array_merge($data, ['content' => $content]));
    }

    public function store(): RedirectResponse|ResponseInterface
    {
        $rules = $this->getValidationRules();
        if (! $this->validate($rules, $this->getValidationMessages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $this->handleUpload();
        $slug      = $this->makeUniqueSlug($this->request->getPost('name'));

        $this->productModel->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'slug'        => $slug,
            'description'=> $this->request->getPost('description'),
            'price'       => (float) str_replace([',', ' '], ['', ''], $this->request->getPost('price')),
            'sale_price'  => $this->request->getPost('sale_price') ? (float) str_replace([',', ' '], ['', ''], $this->request->getPost('sale_price')) : null,
            'image'       => $imageName,
            'stock'       => (int) $this->request->getPost('stock') ?: 0,
            'status'      => $this->request->getPost('status') ?: 'active',
        ]);

        return redirect()->to('admin/products')->with('message', 'Đã thêm sản phẩm.');
    }

    public function edit(int $id): string|RedirectResponse
    {
        $product = $this->productModel->getWithCategory($id);
        if (! $product) {
            return redirect()->to('admin/products')->with('message', 'Không tìm thấy sản phẩm.');
        }

        $data = [
            'title'      => 'Sửa sản phẩm',
            'currentPage' => 'products',
            'product'    => $product,
            'categories' => $this->categoryModel->getAllOrdered(),
            'errors'     => session('errors') ?? [],
        ];
        $content = view('admin/products/form', $data);
        return view('layouts/admin', array_merge($data, ['content' => $content]));
    }

    public function update(int $id): RedirectResponse|ResponseInterface
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->to('admin/products')->with('message', 'Không tìm thấy sản phẩm.');
        }

        $rules = $this->getValidationRules($id);
        if (! $this->validate($rules, $this->getValidationMessages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $this->handleUpload();
        $slug     = $this->makeUniqueSlug($this->request->getPost('name'), $id);

        $data = [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'slug'        => $slug,
            'description'=> $this->request->getPost('description'),
            'price'       => (float) str_replace([',', ' '], ['', ''], $this->request->getPost('price')),
            'sale_price'  => $this->request->getPost('sale_price') ? (float) str_replace([',', ' '], ['', ''], $this->request->getPost('sale_price')) : null,
            'stock'       => (int) $this->request->getPost('stock') ?: 0,
            'status'      => $this->request->getPost('status') ?: 'active',
        ];
        if ($imageName !== '') {
            $data['image'] = $imageName;
        }

        $this->productModel->update($id, $data);

        return redirect()->to('admin/products')->with('message', 'Đã cập nhật sản phẩm.');
    }

    public function delete(int $id): RedirectResponse
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->to('admin/products')->with('message', 'Không tìm thấy sản phẩm.');
        }

        $this->productModel->delete($id);
        return redirect()->to('admin/products')->with('message', 'Đã xóa sản phẩm.');
    }

    private function getValidationRules(?int $productId = null): array
    {
        return [
            'category_id' => 'required|integer',
            'name'        => 'required|min_length[2]|max_length[255]',
            'description' => 'max_length[5000]',
            'price'       => 'required|decimal',
            'sale_price'  => 'permit_empty|decimal',
            'stock'       => 'permit_empty|integer',
            'status'      => 'permit_empty|in_list[active,draft]',
        ];
    }

    private function getValidationMessages(): array
    {
        return [
            'category_id' => ['required' => 'Vui lòng chọn danh mục.'],
            'name'        => [
                'required'   => 'Vui lòng nhập tên sản phẩm.',
                'min_length' => 'Tên sản phẩm ít nhất 2 ký tự.',
                'max_length' => 'Tên sản phẩm tối đa 255 ký tự.',
            ],
            'price' => ['required' => 'Vui lòng nhập giá bán.'],
        ];
    }

    /**
     * Upload ảnh, trả về tên file hoặc rỗng.
     */
    private function handleUpload(): string
    {
        $file = $this->request->getFile('image');
        if (! $file || ! $file->isValid() || $file->getError() !== UPLOAD_ERR_OK) {
            return '';
        }

        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (! in_array($file->getMimeType(), $allowed, true)) {
            return '';
        }

        if (! is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($this->uploadPath, $newName);
        return $newName;
    }

    private function makeUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $base = slugify($name);
        $slug = $base;
        $i    = 0;
        while ($this->productModel->slugExists($slug, $excludeId)) {
            $i++;
            $slug = $base . '-' . $i;
        }
        return $slug;
    }
}
