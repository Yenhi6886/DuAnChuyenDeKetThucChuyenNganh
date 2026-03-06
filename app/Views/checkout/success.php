<section class="success-section">
    <div class="container">
        <div class="success-card">
            <div class="success-icon">✓</div>
            <h1 class="success-title">Đặt hàng thành công</h1>
            <p class="success-message">Cảm ơn bạn đã đặt hàng. Mã đơn hàng của bạn: <strong>#<?= (int) $order['id'] ?></strong></p>
            <p class="success-note">Chúng tôi sẽ liên hệ qua số điện thoại <strong><?= esc($order['customer_phone']) ?></strong> để xác nhận và giao hàng.</p>

            <div class="order-detail-box">
                <h2 class="order-detail-heading">Thông tin đơn hàng</h2>
                <dl class="order-detail-list">
                    <dt>Người nhận:</dt>
                    <dd><?= esc($order['customer_name']) ?></dd>
                    <dt>Email:</dt>
                    <dd><?= esc($order['customer_email']) ?></dd>
                    <dt>Điện thoại:</dt>
                    <dd><?= esc($order['customer_phone']) ?></dd>
                    <dt>Địa chỉ:</dt>
                    <dd><?= esc($order['customer_address']) ?></dd>
                    <?php if (! empty($order['note'])): ?>
                        <dt>Ghi chú:</dt>
                        <dd><?= esc($order['note']) ?></dd>
                    <?php endif; ?>
                </dl>
                <table class="order-items-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>SL</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $row): ?>
                            <tr>
                                <td><?= esc($row['product_name']) ?></td>
                                <td><?= number_format((float) $row['price'], 0, ',', '.') ?>₫</td>
                                <td><?= (int) $row['quantity'] ?></td>
                                <td><?= number_format((float) $row['subtotal'], 0, ',', '.') ?>₫</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="order-total">Tổng cộng: <strong><?= number_format((float) $order['total_amount'], 0, ',', '.') ?>₫</strong></p>
            </div>

            <a href="<?= base_url() ?>" class="btn-continue">Tiếp tục mua sắm</a>
        </div>
    </div>
</section>

<style>
.success-section { padding: 2rem 0 3rem; }
.success-card { max-width: 560px; margin: 0 auto; background: #fff; border-radius: 16px; padding: 2rem; box-shadow: 0 4px 20px rgba(26,26,46,0.08); text-align: center; }
.success-icon { width: 64px; height: 64px; margin: 0 auto 1rem; background: #00d4aa; color: #1a1a2e; font-size: 2rem; font-weight: 700; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.success-title { font-size: 1.5rem; font-weight: 700; color: #1a1a2e; margin: 0 0 0.5rem; }
.success-message, .success-note { color: #555; margin: 0 0 0.5rem; font-size: 0.95rem; }
.order-detail-box { text-align: left; margin: 1.5rem 0; padding: 1.25rem; background: #f8f9fc; border-radius: 12px; }
.order-detail-heading { font-size: 1rem; font-weight: 600; margin: 0 0 0.75rem; color: #1a1a2e; }
.order-detail-list { margin: 0; font-size: 0.9rem; }
.order-detail-list dt { color: #666; margin-top: 0.35rem; }
.order-detail-list dt:first-child { margin-top: 0; }
.order-detail-list dd { margin: 0.15rem 0 0; color: #1a1a2e; }
.order-items-table { width: 100%; border-collapse: collapse; margin-top: 0.75rem; font-size: 0.9rem; }
.order-items-table th, .order-items-table td { padding: 0.5rem 0.25rem; text-align: left; border-bottom: 1px solid #eee; }
.order-items-table th { color: #666; font-weight: 600; }
.order-total { margin: 0.75rem 0 0; font-size: 1rem; }
.btn-continue { display: inline-block; margin-top: 1rem; padding: 0.75rem 1.5rem; background: #00d4aa; color: #1a1a2e; font-weight: 600; border-radius: 8px; }
.btn-continue:hover { background: #00b894; color: #fff; }
</style>
