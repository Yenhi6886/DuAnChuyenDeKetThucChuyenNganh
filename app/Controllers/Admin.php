<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Admin extends BaseController
{
    public function index(): string
    {
        $categoryModel = model(CategoryModel::class);
        $productModel  = model(ProductModel::class);

        try {
            $totalCategories = $categoryModel->countAll();
        } catch (\Throwable $e) {
            $totalCategories = 0;
        }
        try {
            $totalProducts   = $productModel->countAll();
            $recentProducts  = $productModel->orderBy('created_at', 'DESC')->limit(5)->findAll();
        } catch (\Throwable $e) {
            $totalProducts   = 0;
            $recentProducts  = [];
        }

        $data = [
            'title'            => 'Tổng quan',
            'currentPage'      => 'dashboard',
            'totalCategories'  => $totalCategories,
            'totalProducts'    => $totalProducts,
            'recentProducts'   => $recentProducts,
        ];

        $content = view('admin/dashboard', $data);
        return view('layouts/admin', array_merge($data, ['content' => $content]));
    }
}
