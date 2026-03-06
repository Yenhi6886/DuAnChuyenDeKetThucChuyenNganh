<h1 class="page-title">Danh mục sản phẩm</h1>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem;">
        <span>Tổng: <strong><?= count($categories) ?></strong> danh mục</span>
        <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-primary">Thêm danh mục</a>
    </div>

    <?php if (empty($categories)): ?>
        <p style="color: #666;">Chưa có danh mục. <a href="<?= base_url('admin/categories/create') ?>">Thêm danh mục đầu tiên</a></p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên</th>
                        <th>Slug</th>
                        <th>Thứ tự</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $i => $cat): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($cat['name']) ?></td>
                            <td><code style="font-size: 0.85rem;"><?= esc($cat['slug']) ?></code></td>
                            <td><?= (int) $cat['sort_order'] ?></td>
                            <td class="actions-cell">
                                <a href="<?= base_url('admin/categories/' . $cat['id'] . '/edit') ?>" class="btn btn-secondary btn-sm">Sửa</a>
                                <a href="<?= base_url('admin/categories/' . $cat['id'] . '/delete') ?>" class="btn btn-danger btn-sm" data-confirm="Bạn có chắc muốn xóa danh mục này?">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
