<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'category_id', 'name', 'slug', 'description',
        'price', 'sale_price', 'image', 'stock', 'status',
    ];
    protected $useTimestamps   = true;
    protected $createdField    = 'created_at';
    protected $updatedField    = 'updated_at';

    /**
     * Lấy danh sách sản phẩm kèm tên danh mục (phân trang).
     *
     * @return array{products: array, pager: \CodeIgniter\Pager\Pager}
     */
    public function getListWithCategory(int $perPage = 10)
    {
        $this->select('products.*, categories.name as category_name');
        $this->join('categories', 'categories.id = products.category_id');
        $this->orderBy('products.created_at', 'DESC');
        return [
            'products' => $this->paginate($perPage),
            'pager'    => $this->pager,
        ];
    }

    /**
     * Lấy sản phẩm theo slug (đang bán) kèm tên danh mục.
     */
    public function getBySlugWithCategory(string $slug): ?array
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.slug', $slug)
            ->where('products.status', 'active')
            ->first();
    }

    /**
     * Lấy sản phẩm đang bán theo category_id.
     *
     * @return array<int, array>
     */
    public function getActiveByCategoryId(int $categoryId, int $limit = 24): array
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.category_id', $categoryId)
            ->where('products.status', 'active')
            ->orderBy('products.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Lấy một sản phẩm theo ID kèm tên danh mục.
     */
    public function getWithCategory(int $id): ?array
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.id', $id)
            ->first();
    }

    /**
     * Lấy sản phẩm đang bán cho trang chủ (có tên danh mục).
     *
     * @return array<int, array>
     */
    public function getActiveForHome(int $limit = 12): array
    {
        return $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->orderBy('products.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Kiểm tra slug đã tồn tại (bỏ qua id khi cập nhật).
     */
    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $builder = $this->where('slug', $slug);
        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }
}
