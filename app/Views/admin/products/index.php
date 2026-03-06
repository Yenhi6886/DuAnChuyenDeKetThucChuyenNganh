<h1 class="page-title">Sản phẩm</h1>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem;">
        <span>Tổng: <strong><?= $pager->getTotal() ?></strong> sản phẩm</span>
        <a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary">Thêm sản phẩm</a>
    </div>

    <?php if (empty($products)): ?>
        <p style="color: #666;">Chưa có sản phẩm. <a href="<?= base_url('admin/categories') ?>">Tạo danh mục</a> trước, sau đó <a href="<?= base_url('admin/products/create') ?>">thêm sản phẩm</a>.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Giảm</th>
                        <th>Tồn kho</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <img src="<?= ! empty($p['image']) ? base_url('uploads/products/' . $p['image']) : product_placeholder_data_uri() ?>" alt="" class="img-thumb" onerror="this.onerror=null; this.src='<?= htmlspecialchars(product_placeholder_data_uri(), ENT_QUOTES, 'UTF-8') ?>';">
                            </td>
                            <td><?= esc($p['name']) ?></td>
                            <td><?= esc($p['category_name'] ?? '') ?></td>
                            <td><?= number_format((float) $p['price'], 0, ',', '.') ?>₫</td>
                            <td><?= $p['sale_price'] ? number_format((float) $p['sale_price'], 0, ',', '.') . '₫' : '—' ?></td>
                            <td><?= (int) $p['stock'] ?></td>
                            <td><span class="badge badge-<?= $p['status'] === 'active' ? 'active' : 'draft' ?>"><?= $p['status'] === 'active' ? 'Đang bán' : 'Nháp' ?></span></td>
                            <td class="actions-cell">
                                <a href="<?= base_url('admin/products/' . $p['id'] . '/edit') ?>" class="btn btn-secondary btn-sm">Sửa</a>
                                <a href="<?= base_url('admin/products/' . $p['id'] . '/delete') ?>" class="btn btn-danger btn-sm" data-confirm="Bạn có chắc muốn xóa sản phẩm này?">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pager->getPageCount() > 1): ?>
            <div style="margin-top: 1rem;"><?= $pager->links() ?></div>
        <?php endif; ?>
    <?php endif; ?>
</div>
