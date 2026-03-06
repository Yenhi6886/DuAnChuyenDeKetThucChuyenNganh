<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Categories extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = model(CategoryModel::class);
        helper('slug');
    }

    public function index(): string
    {
        $data = [
            'title'        => 'Danh mục',
            'currentPage'  => 'categories',
            'categories'   => $this->categoryModel->getAllOrdered(),
        ];
        $content = view('admin/categories/index', $data);
        return view('layouts/admin', array_merge($data, ['content' => $content]));
    }

    public function create(): string
    {
        $data = [
            'title'       => 'Thêm danh mục',
            'currentPage' => 'categories',
            'errors'      => session('errors') ?? [],
        ];
        $content = view('admin/categories/form', $data);
        return view('layouts/admin', array_merge($data, ['content' => $content]));
    }

    public function store(): RedirectResponse|ResponseInterface
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[128]',
            'description' => 'max_length[2000]',
            'sort_order'  => 'permit_empty|integer',
        ];
        $messages = [
            'name' => [
                'required'   => 'Vui lòng nhập tên danh mục.',
                'min_length' => 'Tên danh mục ít nhất 2 ký tự.',
                'max_length' => 'Tên danh mục tối đa 128 ký tự.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $slug = $this->makeUniqueSlug($name);

        $this->categoryModel->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
            'sort_order'  => (int) $this->request->getPost('sort_order') ?: 0,
        ]);

        return redirect()->to('admin/categories')->with('message', 'Đã thêm danh mục.');
    }

    public function edit(int $id): string|RedirectResponse
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to('admin/categories')->with('message', 'Không tìm thấy danh mục.');
        }

        $data = [
            'title'     => 'Sửa danh mục',
            'currentPage' => 'categories',
            'category'  => $category,
            'errors'    => session('errors') ?? [],
        ];
        $content = view('admin/categories/form', $data);
        return view('layouts/admin', array_merge($data, ['content' => $content]));
    }

    public function update(int $id): RedirectResponse|ResponseInterface
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to('admin/categories')->with('message', 'Không tìm thấy danh mục.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[128]',
            'description' => 'max_length[2000]',
            'sort_order'  => 'permit_empty|integer',
        ];
        $messages = [
            'name' => [
                'required'   => 'Vui lòng nhập tên danh mục.',
                'min_length' => 'Tên danh mục ít nhất 2 ký tự.',
                'max_length' => 'Tên danh mục tối đa 128 ký tự.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $slug = $this->makeUniqueSlug($name, $id);

        $this->categoryModel->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
            'sort_order'  => (int) $this->request->getPost('sort_order') ?: 0,
        ]);

        return redirect()->to('admin/categories')->with('message', 'Đã cập nhật danh mục.');
    }

    public function delete(int $id): RedirectResponse
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to('admin/categories')->with('message', 'Không tìm thấy danh mục.');
        }

        $this->categoryModel->delete($id);
        return redirect()->to('admin/categories')->with('message', 'Đã xóa danh mục.');
    }

    private function makeUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $base = slugify($name);
        $slug = $base;
        $i    = 0;
        while ($this->categoryModel->slugExists($slug, $excludeId)) {
            $i++;
            $slug = $base . '-' . $i;
        }
        return $slug;
    }
}
