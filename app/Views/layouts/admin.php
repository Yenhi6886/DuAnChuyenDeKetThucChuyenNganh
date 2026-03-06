<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Quản trị') ?> - Cửa hàng công nghệ</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; padding: 0; color: #333; background: #f4f5f7; }
        .admin-header { background: #1a1a2e; color: #eee; padding: 0.75rem 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; }
        .admin-header a { color: #eee; text-decoration: none; }
        .admin-header a:hover { text-decoration: underline; }
        .admin-body { display: flex; min-height: calc(100vh - 52px); }
        .admin-sidebar { width: 220px; background: #2d2d44; color: #e0e0e0; padding: 1rem 0; flex-shrink: 0; }
        .admin-sidebar a { display: block; padding: 0.6rem 1.25rem; color: #e0e0e0; text-decoration: none; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: rgba(255,255,255,0.08); color: #fff; }
        .admin-sidebar .nav-label { padding: 0.5rem 1.25rem; font-size: 0.75rem; text-transform: uppercase; color: #888; }
        .admin-main { flex: 1; padding: 1.5rem 2rem; overflow-x: auto; }
        .page-title { margin: 0 0 1.25rem; font-size: 1.5rem; font-weight: 600; color: #1a1a2e; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); padding: 1.25rem; margin-bottom: 1.25rem; }
        .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 6px; font-size: 0.9rem; text-decoration: none; cursor: pointer; border: none; font-family: inherit; }
        .btn-primary { background: #1a1a2e; color: #fff; }
        .btn-primary:hover { background: #2d2d44; }
        .btn-secondary { background: #e0e0e0; color: #333; }
        .btn-secondary:hover { background: #d0d0d0; }
        .btn-danger { background: #c62828; color: #fff; }
        .btn-danger:hover { background: #b71c1c; }
        .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.85rem; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.65rem 0.9rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; font-size: 0.85rem; color: #555; }
        tr:hover { background: #fafafa; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.35rem; font-weight: 500; font-size: 0.9rem; }
        .form-control { width: 100%; max-width: 400px; padding: 0.5rem 0.65rem; border: 1px solid #ccc; border-radius: 6px; font-size: 0.9rem; }
        .form-control:focus { outline: none; border-color: #1a1a2e; box-shadow: 0 0 0 2px rgba(26,26,46,0.15); }
        textarea.form-control { min-height: 100px; resize: vertical; }
        .text-error { color: #c62828; font-size: 0.85rem; margin-top: 0.25rem; }
        .toast-wrap { position: fixed; top: 1rem; right: 1rem; z-index: 9999; pointer-events: none; }
        .toast { pointer-events: auto; padding: 0.75rem 1rem 0.75rem 2.5rem; background: #1a1a2e; color: #fff; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); font-size: 0.9rem; position: relative; animation: toastIn 0.3s ease; max-width: 320px; }
        .toast.toast-success { border-left: 4px solid #00d4aa; }
        .toast.toast-error { border-left: 4px solid #e74c3c; }
        .toast-close { position: absolute; top: 0.5rem; right: 0.5rem; width: 22px; height: 22px; border: none; background: rgba(255,255,255,0.15); color: #fff; border-radius: 4px; cursor: pointer; font-size: 1rem; line-height: 1; display: flex; align-items: center; justify-content: center; padding: 0; }
        .toast-close:hover { background: rgba(255,255,255,0.25); }
        @keyframes toastIn { from { opacity: 0; transform: translateX(1rem); } to { opacity: 1; transform: translateX(0); } }
        .actions-cell .btn { margin-right: 0.35rem; }
        .badge { display: inline-block; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.8rem; }
        .badge-active { background: #e8f5e9; color: #2e7d32; }
        .badge-draft { background: #fff3e0; color: #e65100; }
        .img-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 4px; }
        /* Modal xác nhận */
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 10000; display: flex; align-items: center; justify-content: center; padding: 1rem; opacity: 0; visibility: hidden; transition: opacity 0.2s, visibility 0.2s; }
        .modal-overlay.is-open { opacity: 1; visibility: visible; }
        .modal-box { background: #fff; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.2); max-width: 400px; width: 100%; padding: 1.5rem; transform: scale(0.95); transition: transform 0.2s; }
        .modal-overlay.is-open .modal-box { transform: scale(1); }
        .modal-message { margin: 0 0 1.25rem; font-size: 1rem; color: #333; line-height: 1.5; }
        .modal-actions { display: flex; justify-content: flex-end; gap: 0.75rem; }
        .modal-btn { padding: 0.5rem 1.25rem; border-radius: 8px; font-size: 0.95rem; font-weight: 500; cursor: pointer; border: none; font-family: inherit; transition: background 0.2s, color 0.2s; }
        .modal-btn-cancel { background: #e0e0e0; color: #333; }
        .modal-btn-cancel:hover { background: #d0d0d0; }
        .modal-btn-ok { background: #c62828; color: #fff; }
        .modal-btn-ok:hover { background: #b71c1c; }
    </style>
    <?= $extraHead ?? '' ?>
</head>
<body>
    <header class="admin-header">
        <a href="<?= base_url('admin') ?>">Quản trị</a>
        <div>
            <a href="<?= base_url() ?>">Về trang chủ</a>
            <span style="margin: 0 0.5rem; color: #888;">|</span>
            <span style="color: #aaa;"><?= esc(session()->get('full_name')) ?></span>
            <a href="<?= base_url('auth/logout') ?>">Đăng xuất</a>
        </div>
    </header>
    <div class="admin-body">
        <nav class="admin-sidebar">
            <div class="nav-label">Menu</div>
            <a href="<?= base_url('admin') ?>" class="<?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">Tổng quan</a>
            <a href="<?= base_url('admin/categories') ?>" class="<?= ($currentPage ?? '') === 'categories' ? 'active' : '' ?>">Danh mục</a>
            <a href="<?= base_url('admin/products') ?>" class="<?= ($currentPage ?? '') === 'products' ? 'active' : '' ?>">Sản phẩm</a>
            <a href="<?= base_url('admin/orders') ?>" class="<?= ($currentPage ?? '') === 'orders' ? 'active' : '' ?>">Đơn hàng</a>
        </nav>
        <?php if (session('message')): ?>
        <div class="toast-wrap" role="alert">
            <div class="toast toast-success">
                <?= esc(session('message')) ?>
                <button type="button" class="toast-close" onclick="this.closest('.toast-wrap').remove()" aria-label="Đóng">&times;</button>
            </div>
        </div>
        <script>setTimeout(function(){ var w = document.querySelector('.toast-wrap'); if(w) w.remove(); }, 4000);</script>
        <?php endif; ?>
        <div id="confirm-modal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-message">
            <div class="modal-box">
                <p id="confirm-modal-message" class="modal-message"></p>
                <div class="modal-actions">
                    <button type="button" class="modal-btn modal-btn-cancel" id="confirm-modal-cancel">Hủy</button>
                    <button type="button" class="modal-btn modal-btn-ok" id="confirm-modal-ok">Xác nhận</button>
                </div>
            </div>
        </div>
        <main class="admin-main">
            <?= $content ?? '' ?>
        </main>
    </div>
    <script>
    (function(){
        var confirmModal = document.getElementById('confirm-modal');
        var confirmMsg = document.getElementById('confirm-modal-message');
        var confirmOk = document.getElementById('confirm-modal-ok');
        var confirmCancel = document.getElementById('confirm-modal-cancel');
        var confirmCallback = null;
        if (confirmModal && confirmMsg) {
            function closeConfirm() { confirmModal.classList.remove('is-open'); confirmCallback = null; }
            confirmCancel.addEventListener('click', closeConfirm);
            confirmOk.addEventListener('click', function() {
                if (typeof confirmCallback === 'function') confirmCallback();
                closeConfirm();
            });
            confirmModal.addEventListener('click', function(e) { if (e.target === confirmModal) closeConfirm(); });
            window.showConfirm = function(msg, onConfirm) {
                confirmMsg.textContent = msg;
                confirmCallback = onConfirm;
                confirmModal.classList.add('is-open');
            };
        }
        document.body.addEventListener('click', function(e) {
            var a = e.target.closest('a[data-confirm]');
            if (!a) return;
            e.preventDefault();
            window.showConfirm(a.getAttribute('data-confirm'), function() { window.location.href = a.href; });
        });
    })();
    </script>
</body>
</html>
