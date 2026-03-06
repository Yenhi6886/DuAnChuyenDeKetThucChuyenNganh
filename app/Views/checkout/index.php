<section class="checkout-section">
    <div class="container">
        <h1 class="page-title">Thanh toán</h1>

        <?php if (! empty($errors)): ?>
            <ul class="checkout-errors">
                <?php foreach ($errors as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?= form_open(base_url('checkout/place'), ['class' => 'checkout-form']) ?>
            <input type="hidden" name="product_ids" value="<?= esc(implode(',', $productIds)) ?>">

            <div class="checkout-grid">
                <div class="checkout-info">
                    <h2 class="checkout-heading">Thông tin nhận hàng</h2>
                    <div class="form-group">
                        <label for="customer_name">Họ tên <span class="required">*</span></label>
                        <input type="text" name="customer_name" id="customer_name" class="form-control" value="<?= esc($input['customer_name'] ?? '') ?>" required maxlength="128">
                    </div>
                    <div class="form-group">
                        <label for="customer_email">Email <span class="required">*</span></label>
                        <input type="email" name="customer_email" id="customer_email" class="form-control" value="<?= esc($input['customer_email'] ?? '') ?>" required maxlength="128">
                    </div>
                    <div class="form-group">
                        <label for="customer_phone">Số điện thoại <span class="required">*</span></label>
                        <input type="text" name="customer_phone" id="customer_phone" class="form-control" value="<?= esc($input['customer_phone'] ?? '') ?>" required maxlength="32" placeholder="0912345678">
                    </div>
                    <div class="form-group">
                        <label for="customer_address">Địa chỉ giao hàng <span class="required">*</span></label>
                        <textarea name="customer_address" id="customer_address" class="form-control" rows="3" required maxlength="500" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành"><?= esc($input['customer_address'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="note">Ghi chú</label>
                        <textarea name="note" id="note" class="form-control" rows="2" maxlength="500" placeholder="Ghi chú cho đơn hàng (không bắt buộc)"><?= esc($input['note'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="checkout-summary">
                    <h2 class="checkout-heading">Đơn hàng (<?= count($items) ?> sản phẩm)</h2>
                    <div class="checkout-items">
                        <?php foreach ($items as $item):
                            $p = $item['product'];
                            $imgUrl = ! empty($p['image']) ? base_url('uploads/products/' . $p['image']) : product_placeholder_data_uri();
                        ?>
                            <div class="checkout-item">
                                <img src="<?= $imgUrl ?>" alt="" class="checkout-item-img" onerror="this.onerror=null; this.src='<?= htmlspecialchars(product_placeholder_data_uri(), ENT_QUOTES, 'UTF-8') ?>';">
                                <div class="checkout-item-info">
                                    <span class="checkout-item-name"><?= esc($p['name']) ?></span>
                                    <span class="checkout-item-qty">x<?= (int) $item['quantity'] ?></span>
                                </div>
                                <span class="checkout-item-subtotal"><?= number_format($item['subtotal'], 0, ',', '.') ?>₫</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="checkout-total-row">
                        <span>Tổng cộng:</span>
                        <strong><?= number_format($total, 0, ',', '.') ?>₫</strong>
                    </div>
                    <button type="submit" class="btn-checkout">Xác nhận đặt hàng</button>
                    <a href="<?= base_url('cart') ?>" class="btn-back-cart">Quay lại giỏ hàng</a>
                </div>
            </div>
        <?= form_close() ?>
    </div>
</section>

<style>
.checkout-section { padding: 2rem 0 3rem; }
.checkout-section .page-title { font-size: 1.75rem; font-weight: 700; color: #1a1a2e; margin-bottom: 1.25rem; }
.checkout-errors { list-style: none; margin: 0 0 1rem; padding: 0.75rem 1rem; background: #ffebee; color: #c62828; border-radius: 10px; font-size: 0.9rem; }
.checkout-errors li + li { margin-top: 0.25rem; }
.checkout-form .required { color: #c62828; }
.checkout-grid { display: grid; grid-template-columns: 1fr 380px; gap: 2rem; align-items: start; }
@media (max-width: 900px) { .checkout-grid { grid-template-columns: 1fr; } }
.checkout-info { background: #fff; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(26,26,46,0.06); }
.checkout-heading { font-size: 1.1rem; font-weight: 600; color: #1a1a2e; margin: 0 0 1rem; }
.checkout-info .form-group { margin-bottom: 1rem; }
.checkout-info label { display: block; margin-bottom: 0.35rem; font-weight: 500; font-size: 0.9rem; color: #333; }
.checkout-info .form-control { width: 100%; padding: 0.65rem 0.9rem; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 1rem; font-family: inherit; }
.checkout-info .form-control:focus { outline: none; border-color: #00d4aa; box-shadow: 0 0 0 3px rgba(0,212,170,0.15); }
.checkout-summary { background: #fff; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(26,26,46,0.06); position: sticky; top: 5rem; }
.checkout-items { max-height: 280px; overflow-y: auto; margin-bottom: 1rem; }
.checkout-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 0; border-bottom: 1px solid #f0f0f0; }
.checkout-item:last-child { border-bottom: none; }
.checkout-item-img { width: 56px; height: 56px; object-fit: contain; border-radius: 8px; background: #f8f9fc; flex-shrink: 0; }
.checkout-item-info { flex: 1; min-width: 0; }
.checkout-item-name { font-weight: 500; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.checkout-item-qty { font-size: 0.9rem; color: #666; }
.checkout-item-subtotal { font-weight: 600; color: #1a1a2e; white-space: nowrap; }
.checkout-total-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; font-size: 1.1rem; padding-top: 0.75rem; border-top: 1px solid #eee; }
.checkout-total-row strong { font-size: 1.25rem; color: #1a1a2e; }
.btn-checkout { display: block; width: 100%; padding: 0.85rem 1.25rem; background: #00d4aa; color: #1a1a2e; font-weight: 600; font-size: 1rem; border: none; border-radius: 8px; cursor: pointer; font-family: inherit; margin-bottom: 0.5rem; }
.btn-checkout:hover { background: #00b894; color: #fff; }
.btn-back-cart { display: block; text-align: center; padding: 0.5rem; color: #666; font-size: 0.9rem; }
.btn-back-cart:hover { color: #00d4aa; }
</style>
