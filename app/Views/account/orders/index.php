<section class="account-orders-section">
    <div class="container">
        <h1 class="page-title">Đơn hàng của tôi</h1>

        <?php if (empty($orders)): ?>
            <div class="account-orders-empty">
                <p>Bạn chưa có đơn hàng nào.</p>
                <a href="<?= base_url() ?>" class="btn-orders btn-primary">Mua sắm ngay</a>
            </div>
        <?php else: ?>
            <div class="account-orders-list">
                <?php foreach ($orders as $o): ?>
                    <div class="order-card">
                        <div class="order-card-header">
                            <span class="order-id">Đơn hàng #<?= (int) $o['id'] ?></span>
                            <span class="order-date"><?= $o['created_at'] ? date('d/m/Y H:i', strtotime($o['created_at'])) : '' ?></span>
                            <span class="order-status order-status-<?= esc($o['status']) ?>"><?= esc(\App\Models\OrderModel::statusLabel($o['status'])) ?></span>
                        </div>
                        <div class="order-card-body">
                            <p class="order-address"><?= esc($o['customer_address']) ?></p>
                            <p class="order-total">Tổng tiền: <strong><?= number_format((float) $o['total_amount'], 0, ',', '.') ?>₫</strong></p>
                        </div>
                        <div class="order-card-footer">
                            <a href="<?= base_url('account/orders/' . $o['id']) ?>" class="btn-order-detail">Xem chi tiết</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if ($pager->getPageCount() > 1): ?>
                <div class="orders-pager"><?= $pager->links() ?></div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<style>
.account-orders-section { padding: 2rem 0 3rem; }
.account-orders-section .page-title { font-size: 1.75rem; font-weight: 700; color: #1a1a2e; margin-bottom: 1.25rem; }
.account-orders-empty { background: #fff; border-radius: 12px; padding: 3rem; text-align: center; box-shadow: 0 2px 12px rgba(26,26,46,0.06); }
.account-orders-empty p { color: #666; margin-bottom: 1rem; }
.account-orders-list { display: flex; flex-direction: column; gap: 1rem; }
.order-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(26,26,46,0.06); overflow: hidden; }
.order-card-header { display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; padding: 1rem 1.25rem; background: #f8f9fc; border-bottom: 1px solid #eee; }
.order-id { font-weight: 600; color: #1a1a2e; }
.order-date { font-size: 0.9rem; color: #666; }
.order-status { font-size: 0.85rem; padding: 0.25rem 0.5rem; border-radius: 6px; }
.order-status-pending { background: #fff3e0; color: #e65100; }
.order-status-confirmed { background: #e3f2fd; color: #1565c0; }
.order-status-shipping { background: #e8f5e9; color: #2e7d32; }
.order-status-delivered { background: #e8f5e9; color: #1b5e20; }
.order-status-cancelled { background: #ffebee; color: #c62828; }
.order-card-body { padding: 1rem 1.25rem; }
.order-address { font-size: 0.95rem; color: #555; margin: 0 0 0.5rem; }
.order-total { margin: 0; font-size: 1rem; }
.order-card-footer { padding: 0.75rem 1.25rem; border-top: 1px solid #eee; }
.btn-order-detail { display: inline-block; padding: 0.5rem 1rem; font-size: 0.9rem; font-weight: 500; color: #00d4aa; border: 1px solid #00d4aa; border-radius: 8px; }
.btn-order-detail:hover { background: #00d4aa; color: #fff; }
.btn-orders { display: inline-block; padding: 0.65rem 1.25rem; background: #00d4aa; color: #1a1a2e; font-weight: 600; border-radius: 8px; }
.btn-orders:hover { background: #00b894; color: #fff; }
.orders-pager { margin-top: 1.5rem; }
</style>
