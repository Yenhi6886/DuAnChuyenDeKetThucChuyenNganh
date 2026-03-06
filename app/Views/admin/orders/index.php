<h1 class="page-title">Đơn hàng</h1>

<div class="card">
    <?php if (empty($orders)): ?>
        <p style="color: #666;">Chưa có đơn hàng nào.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Khách hàng</th>
                        <th>Điện thoại</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td>#<?= (int) $o['id'] ?></td>
                            <td>
                                <strong><?= esc($o['customer_name']) ?></strong><br>
                                <span style="font-size: 0.85rem; color: #666;"><?= esc($o['customer_email']) ?></span>
                            </td>
                            <td><?= esc($o['customer_phone']) ?></td>
                            <td><?= number_format((float) $o['total_amount'], 0, ',', '.') ?>₫</td>
                            <td><span class="badge badge-order-<?= esc($o['status']) ?>"><?= esc(\App\Models\OrderModel::statusLabel($o['status'])) ?></span></td>
                            <td><?= $o['created_at'] ? date('d/m/Y H:i', strtotime($o['created_at'])) : '—' ?></td>
                            <td class="actions-cell">
                                <a href="<?= base_url('admin/orders/' . $o['id']) ?>" class="btn btn-secondary btn-sm">Xem</a>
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

<style>
.badge-order-pending { background: #fff3e0; color: #e65100; }
.badge-order-confirmed { background: #e3f2fd; color: #1565c0; }
.badge-order-shipping { background: #e8f5e9; color: #2e7d32; }
.badge-order-delivered { background: #e8f5e9; color: #1b5e20; }
.badge-order-cancelled { background: #ffebee; color: #c62828; }
</style>
