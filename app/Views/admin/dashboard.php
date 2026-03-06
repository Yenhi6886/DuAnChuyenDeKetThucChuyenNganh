<h1 class="page-title">Tổng quan</h1>

<div class="card" style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
    <div>
        <div style="font-size: 0.85rem; color: #666;">Tổng danh mục</div>
        <div style="font-size: 1.75rem; font-weight: 600;"><?= (int) $totalCategories ?></div>
    </div>
    <div>
        <div style="font-size: 0.85rem; color: #666;">Tổng sản phẩm</div>
        <div style="font-size: 1.75rem; font-weight: 600;"><?= (int) $totalProducts ?></div>
    </div>
</div>

<div class="card">
    <h2 style="margin: 0 0 1rem; font-size: 1.1rem;">Sản phẩm mới nhất</h2>
    <?php if (empty($recentProducts)): ?>
        <p style="color: #666;">Chưa có sản phẩm. <a href="<?= base_url('admin/products/create') ?>">Thêm sản phẩm</a></p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên</th>
                        <th>Giá</th>
                        <th>Tồn kho</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentProducts as $p): ?>
                        <tr>
                            <td>
                                <img src="<?= ! empty($p['image']) ? base_url('uploads/products/' . $p['image']) : product_placeholder_data_uri() ?>" alt="" class="img-thumb" onerror="this.onerror=null; this.src='<?= htmlspecialchars(product_placeholder_data_uri(), ENT_QUOTES, 'UTF-8') ?>';">
                            </td>
                            <td><?= esc($p['name']) ?></td>
                            <td><?= number_format((float) $p['price'], 0, ',', '.') ?>₫</td>
                            <td><?= (int) $p['stock'] ?></td>
                            <td><span class="badge badge-<?= $p['status'] === 'active' ? 'active' : 'draft' ?>"><?= $p['status'] === 'active' ? 'Đang bán' : 'Nháp' ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p style="margin-top: 1rem;"><a href="<?= base_url('admin/products') ?>" class="btn btn-secondary btn-sm">Xem tất cả sản phẩm</a></p>
    <?php endif; ?>
</div>
