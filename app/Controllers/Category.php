<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Category extends BaseController
{
    /**
     * Trang danh mục: liệt kê sản phẩm theo slug danh mục.
     */
    public function index(string $slug): string
    {
        $categoryModel = model(CategoryModel::class);
        $productModel  = model(ProductModel::class);

        $category = $categoryModel->findBySlug($slug);
        if (! $category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $products = $productModel->getActiveByCategoryId((int) $category['id'], 24);
        $categories = $categoryModel->getAllOrdered();

        $data = [
            'title'      => $category['name'],
            'category'   => $category,
            'products'   => $products,
            'categories' => $categories,
        ];
        $content = view('category', $data);
        return view('layouts/default', array_merge($data, ['content' => $content]));
    }
}
