<?php
$order = $order ?? null;
if (! $order) {
    return;
}
?>
<h1 class="page-title">Đơn hàng #<?= (int) $order['id'] ?></h1>

<div class="card" style="margin-bottom: 1.25rem;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
        <div>
            <span class="badge badge-order-<?= esc($order['status']) ?>"><?= esc(\App\Models\OrderModel::statusLabel($order['status'])) ?></span>
            <span style="color: #666; margin-left: 0.5rem;">Đặt lúc: <?= $order['created_at'] ? date('d/m/Y H:i', strtotime($order['created_at'])) : '—' ?></span>
        </div>
        <a href="<?= base_url('admin/orders') ?>" class="btn btn-secondary btn-sm">← Danh sách đơn hàng</a>
    </div>
    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee;">
        <?= form_open(base_url('admin/orders/' . $order['id'] . '/status'), ['style' => 'display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;']) ?>
            <label for="order-status" style="font-weight: 500; font-size: 0.9rem;">Cập nhật trạng thái (khách hàng xem tại Đơn hàng của tôi):</label>
            <select name="status" id="order-status" class="form-control" style="width: auto; max-width: 200px;">
                <?php
                $statuses = ['pending' => 'Chờ xử lý', 'confirmed' => 'Đã xác nhận', 'shipping' => 'Đang giao', 'delivered' => 'Đã giao', 'cancelled' => 'Đã hủy'];
                foreach ($statuses as $val => $label):
                ?>
                    <option value="<?= esc($val) ?>" <?= ($order['status'] ?? '') === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Cập nhật</button>
        <?= form_close() ?>
    </div>
</div>

<div class="card" style="margin-bottom: 1.25rem;">
    <h2 style="margin: 0 0 1rem; font-size: 1.1rem;">Thông tin nhận hàng</h2>
    <table style="max-width: 560px;">
        <tr><td style="padding: 0.35rem 0.5rem 0.35rem 0; color: #666;">Họ tên</td><td><?= esc($order['customer_name']) ?></td></tr>
        <tr><td style="padding: 0.35rem 0.5rem 0.35rem 0; color: #666;">Email</td><td><?= esc($order['customer_email']) ?></td></tr>
        <tr><td style="padding: 0.35rem 0.5rem 0.35rem 0; color: #666;">Điện thoại</td><td><?= esc($order['customer_phone']) ?></td></tr>
        <tr><td style="padding: 0.35rem 0.5rem 0.35rem 0; color: #666;">Địa chỉ</td><td><?= esc($order['customer_address']) ?></td></tr>
        <?php if (! empty($order['note'])): ?>
            <tr><td style="padding: 0.35rem 0.5rem 0.35rem 0; color: #666;">Ghi chú</td><td><?= esc($order['note']) ?></td></tr>
        <?php endif; ?>
    </table>
</div>

<div class="card">
    <h2 style="margin: 0 0 1rem; font-size: 1.1rem;">Chi tiết sản phẩm</h2>
    <?php $items = $order['items'] ?? []; ?>
    <?php if (empty($items)): ?>
        <p style="color: #666;">Không có sản phẩm.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row): ?>
                        <tr>
                            <td><?= esc($row['product_name']) ?></td>
                            <td><?= number_format((float) $row['price'], 0, ',', '.') ?>₫</td>
                            <td><?= (int) $row['quantity'] ?></td>
                            <td><?= number_format((float) $row['subtotal'], 0, ',', '.') ?>₫</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p style="margin-top: 1rem; font-size: 1.1rem;"><strong>Tổng cộng: <?= number_format((float) $order['total_amount'], 0, ',', '.') ?>₫</strong></p>
    <?php endif; ?>
</div>

<style>
.badge-order-pending { background: #fff3e0; color: #e65100; }
.badge-order-confirmed { background: #e3f2fd; color: #1565c0; }
.badge-order-shipping { background: #e8f5e9; color: #2e7d32; }
.badge-order-delivered { background: #e8f5e9; color: #1b5e20; }
.badge-order-cancelled { background: #ffebee; color: #c62828; }
</style>
