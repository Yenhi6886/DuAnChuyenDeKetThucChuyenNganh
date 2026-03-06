<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $categoryModel = model(CategoryModel::class);
        $productModel  = model(ProductModel::class);

        $categories = [];
        $products   = [];
        try {
            $categories = $categoryModel->getAllOrdered();
            $products   = $productModel->getActiveForHome(12);
        } catch (\Throwable $e) {
            // Bảng chưa có hoặc lỗi DB
        }

        $data = [
            'title'      => 'Trang chủ',
            'categories' => $categories,
            'products'   => $products,
        ];
        $content = view('home', $data);
        return view('layouts/default', array_merge($data, ['content' => $content]));
    }
}
