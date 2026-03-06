<h1 class="page-title"><?= isset($category) ? 'Sửa danh mục' : 'Thêm danh mục' ?></h1>

<?php if (! empty($errors)): ?>
    <div class="alert alert-danger">
        <ul style="margin: 0; padding-left: 1.25rem;">
            <?php foreach ($errors as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <?= form_open(isset($category) ? base_url('admin/categories/' . $category['id'] . '/update') : base_url('admin/categories/store'), ['method' => 'post']) ?>
        <div class="form-group">
            <label for="name">Tên danh mục <span style="color: #c62828;">*</span></label>
            <input type="text" name="name" id="name" class="form-control" value="<?= esc(set_value('name', $category['name'] ?? '')) ?>" required maxlength="128">
        </div>
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea name="description" id="description" class="form-control" maxlength="2000"><?= esc(set_value('description', $category['description'] ?? '')) ?></textarea>
        </div>
        <div class="form-group">
            <label for="sort_order">Thứ tự hiển thị</label>
            <input type="number" name="sort_order" id="sort_order" class="form-control" value="<?= esc(set_value('sort_order', $category['sort_order'] ?? 0)) ?>" min="0" style="max-width: 120px;">
        </div>
        <div>
            <button type="submit" class="btn btn-primary"><?= isset($category) ? 'Cập nhật' : 'Thêm danh mục' ?></button>
            <a href="<?= base_url('admin/categories') ?>" class="btn btn-secondary">Hủy</a>
        </div>
    <?= form_close() ?>
</div>
