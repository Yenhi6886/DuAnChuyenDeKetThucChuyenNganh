<h1 class="page-title"><?= isset($product) ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h1>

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
    <?= form_open_multipart(isset($product) ? base_url('admin/products/' . $product['id'] . '/update') : base_url('admin/products/store'), ['method' => 'post']) ?>
        <div class="form-group">
            <label for="category_id">Danh mục <span style="color: #c62828;">*</span></label>
            <select name="category_id" id="category_id" class="form-control" required style="max-width: 320px;">
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (isset($product) && (int) $product['category_id'] === (int) $cat['id']) || (int) set_value('category_id') === (int) $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="name">Tên sản phẩm <span style="color: #c62828;">*</span></label>
            <input type="text" name="name" id="name" class="form-control" value="<?= esc(set_value('name', $product['name'] ?? '')) ?>" required maxlength="255">
        </div>
        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea name="description" id="description" class="form-control" maxlength="5000" style="min-height: 120px;"><?= esc(set_value('description', $product['description'] ?? '')) ?></textarea>
        </div>
        <div class="form-group">
            <label for="price">Giá bán (₫) <span style="color: #c62828;">*</span></label>
            <input type="text" name="price" id="price" class="form-control" value="<?= esc(set_value('price', isset($product['price']) ? number_format((float) $product['price'], 0, '', '') : '')) ?>" required placeholder="VD: 5990000" style="max-width: 200px;">
        </div>
        <div class="form-group">
            <label for="sale_price">Giá khuyến mãi (₫)</label>
            <input type="text" name="sale_price" id="sale_price" class="form-control" value="<?= esc(set_value('sale_price', isset($product['sale_price']) && $product['sale_price'] ? number_format((float) $product['sale_price'], 0, '', '') : '')) ?>" placeholder="Để trống nếu không giảm giá" style="max-width: 200px;">
        </div>
        <div class="form-group">
            <label for="stock">Số lượng tồn kho</label>
            <input type="number" name="stock" id="stock" class="form-control" value="<?= esc(set_value('stock', $product['stock'] ?? 0)) ?>" min="0" style="max-width: 120px;">
        </div>
        <div class="form-group">
            <label for="status">Trạng thái</label>
            <select name="status" id="status" class="form-control" style="max-width: 160px;">
                <option value="active" <?= (isset($product) && $product['status'] === 'active') || set_value('status') === 'active' ? 'selected' : '' ?>>Đang bán</option>
                <option value="draft" <?= (isset($product) && $product['status'] === 'draft') || set_value('status') === 'draft' ? 'selected' : '' ?>>Nháp</option>
            </select>
        </div>
        <div class="form-group">
            <label for="image">Ảnh sản phẩm</label>
            <?php if (isset($product)): ?>
                <div style="margin-bottom: 0.5rem;">
                    <img src="<?= ! empty($product['image']) ? base_url('uploads/products/' . $product['image']) : product_placeholder_data_uri() ?>" alt="" class="img-thumb" style="width: 80px; height: 80px;" onerror="this.onerror=null; this.src='<?= htmlspecialchars(product_placeholder_data_uri(), ENT_QUOTES, 'UTF-8') ?>';">
                    <span style="font-size: 0.85rem; color: #666;"><?= ! empty($product['image']) ? 'Ảnh hiện tại. Chọn ảnh mới để thay thế.' : 'Chưa có ảnh. Chọn ảnh để thêm.' ?></span>
                </div>
            <?php endif; ?>
            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control" style="max-width: 320px; padding: 0.35rem;">
        </div>
        <div>
            <button type="submit" class="btn btn-primary"><?= isset($product) ? 'Cập nhật' : 'Thêm sản phẩm' ?></button>
            <a href="<?= base_url('admin/products') ?>" class="btn btn-secondary">Hủy</a>
        </div>
    <?= form_close() ?>
</div>
