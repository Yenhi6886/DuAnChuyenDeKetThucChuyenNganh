<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Product extends BaseController
{
    /**
     * Trang chi tiết sản phẩm theo slug.
     */
    public function detail(string $slug): string
    {
        $productModel  = model(ProductModel::class);
        $categoryModel = model(CategoryModel::class);

        $product = $productModel->getBySlugWithCategory($slug);
        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $categories = $categoryModel->getAllOrdered();
        $category   = $categoryModel->find((int) $product['category_id']);

        $data = [
            'title'      => $product['name'],
            'product'    => $product,
            'category'   => $category,
            'categories' => $categories,
        ];
        $content = view('product_detail', $data);
        return view('layouts/default', array_merge($data, ['content' => $content]));
    }
}
