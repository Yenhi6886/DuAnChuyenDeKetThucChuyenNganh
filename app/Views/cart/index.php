<section class="section cart-section">
    <div class="container">
        <h1 class="page-title">Giỏ hàng</h1>

        <?php if (empty($items)): ?>
            <div class="cart-empty">
                <p>Giỏ hàng trống.</p>
                <a href="<?= base_url() ?>" class="btn-cart btn-primary">Tiếp tục mua sắm</a>
            </div>
        <?php else: ?>
            <div class="cart-wrap">
                <div class="cart-table-wrap">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th class="cart-th-check"><input type="checkbox" id="cart-select-all" title="Chọn tất cả"></th>
                                <th>Sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item):
                                $p = $item['product'];
                                $imageUrl = ! empty($p['image']) ? base_url('uploads/products/' . $p['image']) : product_placeholder_data_uri();
                            ?>
                                <tr>
                                    <td class="cart-check"><input type="checkbox" name="checkout_ids[]" class="cart-item-check" value="<?= (int) $p['id'] ?>"></td>
                                    <td class="cart-product">
                                        <a href="<?= base_url('san-pham/' . esc($p['slug'])) ?>" class="cart-product-link">
                                            <img src="<?= $imageUrl ?>" alt="" class="cart-product-img" onerror="this.onerror=null; this.src='<?= htmlspecialchars(product_placeholder_data_uri(), ENT_QUOTES, 'UTF-8') ?>';">
                                            <span class="cart-product-name"><?= esc($p['name']) ?></span>
                                        </a>
                                    </td>
                                    <td class="cart-price"><?= number_format($item['product']['sale_price'] && (float)$item['product']['sale_price'] < (float)$item['product']['price'] ? (float)$item['product']['sale_price'] : (float)$item['product']['price'], 0, ',', '.') ?>₫</td>
                                    <td class="cart-qty">
                                        <?= form_open(base_url('cart/update'), ['class' => 'cart-qty-form']) ?>
                                            <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                            <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= max(1, (int) $p['stock']) ?>" class="cart-qty-input" onchange="this.form.submit()">
                                            <button type="submit" class="cart-qty-btn">Cập nhật</button>
                                        <?= form_close() ?>
                                    </td>
                                    <td class="cart-subtotal"><?= number_format($item['subtotal'], 0, ',', '.') ?>₫</td>
                                    <td class="cart-remove">
                                        <a href="<?= base_url('cart/remove/' . (int) $p['id']) ?>" class="cart-remove-link" data-confirm="Xóa sản phẩm này khỏi giỏ?">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="cart-summary">
                    <div class="cart-total-row">
                        <span>Tổng cộng:</span>
                        <strong><?= number_format($total, 0, ',', '.') ?>₫</strong>
                    </div>
                    <button type="button" id="cart-checkout-selected" class="btn-cart btn-primary">Thanh toán các mục đã chọn</button>
                    <a href="<?= base_url() ?>" class="btn-cart btn-secondary">Tiếp tục mua sắm</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.cart-section { padding: 2rem 0 3rem; }
.page-title { font-size: 1.75rem; font-weight: 700; color: #1a1a2e; margin-bottom: 1rem; }
.cart-empty { background: #fff; border-radius: 12px; padding: 3rem; text-align: center; box-shadow: 0 2px 12px rgba(26,26,46,0.06); }
.cart-empty p { color: #666; margin-bottom: 1rem; }
.cart-wrap { display: grid; grid-template-columns: 1fr 320px; gap: 2rem; align-items: start; }
@media (max-width: 900px) { .cart-wrap { grid-template-columns: 1fr; } }
.cart-table-wrap { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(26,26,46,0.06); overflow: hidden; }
.cart-table { width: 100%; border-collapse: collapse; }
.cart-table th { background: #f8f9fc; padding: 0.75rem 1rem; text-align: left; font-size: 0.85rem; color: #555; font-weight: 600; }
.cart-th-check, .cart-check { width: 44px; text-align: center; vertical-align: middle; }
.cart-check input, .cart-th-check input { cursor: pointer; }
.cart-table td { padding: 1rem; border-top: 1px solid #eee; vertical-align: middle; }
.cart-product-link { display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: inherit; }
.cart-product-img { width: 64px; height: 64px; object-fit: contain; border-radius: 8px; background: #f8f9fc; }
.cart-product-name { font-weight: 500; }
.cart-product-name:hover { color: #00d4aa; }
.cart-price, .cart-subtotal { font-weight: 600; color: #1a1a2e; white-space: nowrap; }
.cart-qty-form { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
.cart-qty-input { width: 70px; padding: 0.4rem 0.5rem; border: 1px solid #ddd; border-radius: 6px; font-size: 0.95rem; text-align: center; }
.cart-qty-btn { padding: 0.4rem 0.65rem; font-size: 0.85rem; background: #f0f0f0; border: none; border-radius: 6px; cursor: pointer; font-family: inherit; }
.cart-qty-btn:hover { background: #00d4aa; color: #fff; }
.cart-remove-link { font-size: 0.9rem; color: #c62828; }
.cart-remove-link:hover { text-decoration: underline; }
.cart-summary { background: #fff; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(26,26,46,0.06); position: sticky; top: 5rem; }
.cart-total-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; font-size: 1.1rem; }
.cart-total-row strong { font-size: 1.25rem; color: #1a1a2e; }
.btn-cart { display: inline-block; padding: 0.65rem 1.25rem; border-radius: 8px; font-weight: 600; font-size: 0.95rem; text-align: center; margin-top: 0.5rem; width: 100%; }
.btn-cart.btn-primary { background: #00d4aa; color: #1a1a2e; }
.btn-cart.btn-primary:hover { background: #00b894; color: #fff; }
.btn-cart.btn-secondary { background: #f0f0f0; color: #333; }
.btn-cart.btn-secondary:hover { background: #e0e0e0; }
</style>
<script>
(function(){
    var selectAll = document.getElementById('cart-select-all');
    var checks = document.querySelectorAll('.cart-item-check');
    var btn = document.getElementById('cart-checkout-selected');
    if (selectAll) {
        selectAll.addEventListener('change', function(){ checks.forEach(function(c){ c.checked = selectAll.checked; }); });
    }
    if (btn) {
        btn.addEventListener('click', function(){
            var ids = [];
            checks.forEach(function(c){ if (c.checked) ids.push(c.value); });
            if (ids.length === 0) { window.showAlert('Vui lòng chọn ít nhất một sản phẩm để thanh toán.'); return; }
            window.location.href = '<?= base_url('checkout') ?>?ids=' + ids.join(',');
        });
    }
})();
</script>
