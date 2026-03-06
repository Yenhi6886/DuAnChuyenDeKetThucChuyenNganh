<?php
$order = $order ?? null;
if (! $order) {
    return;
}
?>
<section class="account-order-detail-section">
    <div class="container">
        <h1 class="page-title">Đơn hàng #<?= (int) $order['id'] ?></h1>

        <div class="order-detail-card">
            <div class="order-detail-meta">
                <span class="order-status-badge order-status-<?= esc($order['status']) ?>"><?= esc(\App\Models\OrderModel::statusLabel($order['status'])) ?></span>
                <span class="order-date-text">Đặt lúc: <?= $order['created_at'] ? date('d/m/Y H:i', strtotime($order['created_at'])) : '—' ?></span>
            </div>

            <div class="order-detail-block">
                <h2 class="order-detail-heading">Thông tin nhận hàng</h2>
                <dl class="order-detail-dl">
                    <dt>Người nhận</dt>
                    <dd><?= esc($order['customer_name']) ?></dd>
                    <dt>Email</dt>
                    <dd><?= esc($order['customer_email']) ?></dd>
                    <dt>Điện thoại</dt>
                    <dd><?= esc($order['customer_phone']) ?></dd>
                    <dt>Địa chỉ</dt>
                    <dd><?= esc($order['customer_address']) ?></dd>
                    <?php if (! empty($order['note'])): ?>
                        <dt>Ghi chú</dt>
                        <dd><?= esc($order['note']) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>

            <div class="order-detail-block">
                <h2 class="order-detail-heading">Sản phẩm</h2>
                <table class="order-detail-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>SL</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] ?? [] as $row): ?>
                            <tr>
                                <td><?= esc($row['product_name']) ?></td>
                                <td><?= number_format((float) $row['price'], 0, ',', '.') ?>₫</td>
                                <td><?= (int) $row['quantity'] ?></td>
                                <td><?= number_format((float) $row['subtotal'], 0, ',', '.') ?>₫</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="order-detail-total">Tổng cộng: <strong><?= number_format((float) $order['total_amount'], 0, ',', '.') ?>₫</strong></p>
            </div>

            <a href="<?= base_url('account/orders') ?>" class="btn-back-orders">← Quay lại đơn hàng</a>
        </div>
    </div>
</section>

<style>
.account-order-detail-section { padding: 2rem 0 3rem; }
.account-order-detail-section .page-title { font-size: 1.75rem; font-weight: 700; color: #1a1a2e; margin-bottom: 1.25rem; }
.order-detail-card { max-width: 720px; background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(26,26,46,0.06); padding: 1.5rem; }
.order-detail-meta { margin-bottom: 1.25rem; }
.order-status-badge { font-size: 0.9rem; padding: 0.35rem 0.65rem; border-radius: 6px; }
.order-status-pending { background: #fff3e0; color: #e65100; }
.order-status-confirmed { background: #e3f2fd; color: #1565c0; }
.order-status-shipping { background: #e8f5e9; color: #2e7d32; }
.order-status-delivered { background: #e8f5e9; color: #1b5e20; }
.order-status-cancelled { background: #ffebee; color: #c62828; }
.order-date-text { margin-left: 0.75rem; font-size: 0.9rem; color: #666; }
.order-detail-block { margin-bottom: 1.5rem; }
.order-detail-heading { font-size: 1rem; font-weight: 600; color: #1a1a2e; margin: 0 0 0.75rem; }
.order-detail-dl { margin: 0; font-size: 0.95rem; }
.order-detail-dl dt { color: #666; margin-top: 0.4rem; }
.order-detail-dl dt:first-of-type { margin-top: 0; }
.order-detail-dl dd { margin: 0.15rem 0 0; }
.order-detail-table { width: 100%; border-collapse: collapse; font-size: 0.95rem; }
.order-detail-table th, .order-detail-table td { padding: 0.6rem 0.5rem; text-align: left; border-bottom: 1px solid #eee; }
.order-detail-table th { color: #666; font-weight: 600; }
.order-detail-total { margin-top: 0.75rem; font-size: 1.1rem; }
.btn-back-orders { display: inline-block; margin-top: 1rem; color: #00d4aa; font-weight: 500; }
.btn-back-orders:hover { text-decoration: underline; }
</style>
