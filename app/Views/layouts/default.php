<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Cửa hàng công nghệ') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Be Vietnam Pro', system-ui, sans-serif; color: #1a1a2e; background: #f8f9fc; line-height: 1.5; }
        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; height: auto; display: block; }

        /* Header */
        .site-header { background: #1a1a2e; color: #fff; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 12px rgba(0,0,0,0.15); }
        .header-inner { max-width: 1280px; margin: 0 auto; padding: 0.75rem 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem; }
        .logo { font-size: 1.35rem; font-weight: 700; letter-spacing: -0.02em; }
        .logo span { color: #00d4aa; }
        .nav-main { display: flex; align-items: center; gap: 0.25rem; }
        .nav-main a { padding: 0.5rem 0.85rem; border-radius: 6px; font-size: 0.95rem; font-weight: 500; transition: background 0.2s, color 0.2s; }
        .nav-main a:hover { background: rgba(255,255,255,0.12); color: #00d4aa; }
        .nav-auth { display: flex; align-items: center; gap: 0.5rem; }
        .nav-auth a, .nav-auth span { padding: 0.45rem 0.9rem; font-size: 0.9rem; border-radius: 6px; transition: background 0.2s; }
        .nav-auth .btn-login { color: #e0e0e0; }
        .nav-auth .btn-login:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .nav-auth .btn-register { background: #00d4aa; color: #1a1a2e; font-weight: 600; }
        .nav-auth .btn-register:hover { background: #00b894; color: #fff; }
        .nav-auth .user-name { color: #aaa; font-size: 0.9rem; }
        .nav-auth .btn-logout { color: #e0e0e0; }
        .nav-auth .btn-logout:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .nav-auth .btn-admin { background: rgba(0,212,170,0.2); color: #00d4aa; font-weight: 500; }
        .nav-auth .btn-admin:hover { background: #00d4aa; color: #1a1a2e; }
        /* Dropdown tên user */
        .user-dropdown { position: relative; }
        .user-dropdown-trigger { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.45rem 0.9rem; border-radius: 6px; color: #e0e0e0; font-size: 0.9rem; cursor: pointer; border: none; background: none; font-family: inherit; }
        .user-dropdown-trigger:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .user-dropdown-trigger::after { content: ''; width: 0; height: 0; border-left: 4px solid transparent; border-right: 4px solid transparent; border-top: 5px solid currentColor; opacity: 0.8; }
        .user-dropdown.open .user-dropdown-trigger::after { transform: rotate(180deg); }
        .user-dropdown-menu { position: absolute; top: 100%; right: 0; margin-top: 0.25rem; min-width: 180px; background: #fff; color: #1a1a2e; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); padding: 0.35rem 0; display: none; z-index: 200; }
        .user-dropdown.open .user-dropdown-menu { display: block; }
        .user-dropdown-menu a { display: block; padding: 0.6rem 1rem; font-size: 0.9rem; color: #333; }
        .user-dropdown-menu a:hover { background: #f0f9fc; color: #00d4aa; }
        .user-dropdown-menu .dropdown-divider { height: 1px; background: #eee; margin: 0.35rem 0; }
        .nav-cart { display: inline-flex; align-items: center; padding: 0.4rem 0.6rem; border-radius: 6px; color: #e0e0e0; position: relative; }
        .nav-cart:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .nav-cart-icon { display: inline-block; width: 22px; height: 22px; background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23e0e0e0' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='9' cy='21' r='1'/%3E%3Ccircle cx='20' cy='21' r='1'/%3E%3Cpath d='M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6'/%3E%3C/svg%3E") no-repeat center; background-size: contain; vertical-align: middle; }
        .nav-cart:hover .nav-cart-icon { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='9' cy='21' r='1'/%3E%3Ccircle cx='20' cy='21' r='1'/%3E%3Cpath d='M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6'/%3E%3C/svg%3E"); }
        .nav-cart-count { position: absolute; top: -4px; right: -2px; background: #00d4aa; color: #1a1a2e; font-size: 0.65rem; font-weight: 700; min-width: 14px; height: 14px; line-height: 14px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; padding: 0 3px; }

        /* Toast thông báo - cố định bên dưới header, không chèn vào header, không đẩy layout */
        .toast-wrap { position: fixed; top: 5rem; right: 1rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.5rem; pointer-events: none; }
        .toast { pointer-events: auto; padding: 0.75rem 1rem 0.75rem 2.5rem; background: #1a1a2e; color: #fff; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); font-size: 0.9rem; position: relative; animation: toastIn 0.3s ease; max-width: 320px; }
        .toast.toast-success { border-left: 4px solid #00d4aa; }
        .toast.toast-error { border-left: 4px solid #e74c3c; }
        .toast-close { position: absolute; top: 0.5rem; right: 0.5rem; width: 22px; height: 22px; border: none; background: rgba(255,255,255,0.15); color: #fff; border-radius: 4px; cursor: pointer; font-size: 1rem; line-height: 1; display: flex; align-items: center; justify-content: center; padding: 0; }
        .toast-close:hover { background: rgba(255,255,255,0.25); }
        @keyframes toastIn { from { opacity: 0; transform: translateX(1rem); } to { opacity: 1; transform: translateX(0); } }

        /* Modal xác nhận - đồng bộ, đẹp */
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 10000; display: flex; align-items: center; justify-content: center; padding: 1rem; opacity: 0; visibility: hidden; transition: opacity 0.2s, visibility 0.2s; }
        .modal-overlay.is-open { opacity: 1; visibility: visible; }
        .modal-box { background: #fff; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.2); max-width: 400px; width: 100%; padding: 1.5rem; transform: scale(0.95); transition: transform 0.2s; }
        .modal-overlay.is-open .modal-box { transform: scale(1); }
        .modal-message { margin: 0 0 1.25rem; font-size: 1rem; color: #333; line-height: 1.5; }
        .modal-actions { display: flex; justify-content: flex-end; gap: 0.75rem; }
        .modal-btn { padding: 0.5rem 1.25rem; border-radius: 8px; font-size: 0.95rem; font-weight: 500; cursor: pointer; border: none; font-family: inherit; transition: background 0.2s, color 0.2s; }
        .modal-btn-cancel { background: #e0e0e0; color: #333; }
        .modal-btn-cancel:hover { background: #d0d0d0; }
        .modal-btn-ok { background: #00d4aa; color: #1a1a2e; }
        .modal-btn-ok:hover { background: #00b894; color: #fff; }
        .modal-btn-danger { background: #c62828; color: #fff; }
        .modal-btn-danger:hover { background: #b71c1c; }
        #js-toast-wrap { position: fixed; top: 5rem; right: 1rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.5rem; pointer-events: none; }
        #js-toast-wrap .toast { pointer-events: auto; }

        /* Main - full width for home hero, then container */
        main { min-height: 60vh; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; }

        /* Footer */
        .site-footer { background: #1a1a2e; color: #b0b0b0; margin-top: 3rem; }
        .footer-inner { max-width: 1280px; margin: 0 auto; padding: 2rem 1.5rem; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 2rem; }
        @media (max-width: 768px) { .footer-inner { grid-template-columns: 1fr; } }
        .footer-inner h4 { color: #fff; font-size: 1rem; margin-bottom: 0.75rem; font-weight: 600; }
        .footer-inner ul { list-style: none; }
        .footer-inner a { color: #b0b0b0; transition: color 0.2s; }
        .footer-inner a:hover { color: #00d4aa; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); padding: 1rem 1.5rem; text-align: center; font-size: 0.875rem; color: #888; }
    </style>
    <?= $extraHead ?? '' ?>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="<?= base_url() ?>" class="logo">Tech<span>Store</span></a>
            <nav class="nav-main">
                <a href="<?= base_url() ?>">Trang chủ</a>
                <?php
                $navCategories = $categories ?? [];
                foreach (array_slice($navCategories, 0, 6) as $cat):
                ?>
                    <a href="<?= base_url('danh-muc/' . esc($cat['slug'])) ?>"><?= esc($cat['name']) ?></a>
                <?php endforeach; ?>
            </nav>
            <div class="nav-auth">
                <?php
                $cartItems = session('cart');
                $cartCount = is_array($cartItems) ? array_sum($cartItems) : 0;
                ?>
                <a href="<?= base_url('cart') ?>" class="nav-cart" title="Giỏ hàng">
                    <span class="nav-cart-icon" aria-hidden="true"></span>
                    <?php if ($cartCount > 0): ?>
                        <span class="nav-cart-count"><?= $cartCount > 99 ? '99+' : $cartCount ?></span>
                    <?php endif; ?>
                </a>
                <?php if (session()->get('logged_in')): ?>
                    <div class="user-dropdown" id="user-dropdown">
                        <button type="button" class="user-dropdown-trigger nav-auth" id="user-dropdown-trigger" aria-expanded="false" aria-haspopup="true">
                            <?= esc(session()->get('full_name')) ?>
                        </button>
                        <div class="user-dropdown-menu" role="menu" aria-labelledby="user-dropdown-trigger">
                            <a href="<?= base_url('account/orders') ?>" role="menuitem">Đơn hàng</a>
                            <?php if (session()->get('role') === 'admin'): ?>
                                <span class="dropdown-divider"></span>
                                <a href="<?= base_url('admin') ?>" role="menuitem">Quản trị</a>
                            <?php endif; ?>
                            <a href="<?= base_url('auth/logout') ?>" role="menuitem">Đăng xuất</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= base_url('auth/login') ?>" class="btn-login">Đăng nhập</a>
                    <a href="<?= base_url('auth/register') ?>" class="btn-register">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <?php
    $flashMessage = session('message');
    $flashErrors = session('errors');
    $hasToast = ! empty($flashMessage) || ! empty($flashErrors);
    if ($hasToast):
        $toastClass = ! empty($flashErrors) ? 'toast-error' : 'toast-success';
        $toastText = ! empty($flashErrors)
            ? esc(implode(' ', is_array($flashErrors) ? array_values($flashErrors) : [$flashErrors]))
            : esc($flashMessage);
    ?>
    <div class="toast-wrap" id="site-toast" role="alert" aria-live="polite">
        <div class="toast <?= $toastClass ?>">
            <?= $toastText ?>
            <button type="button" class="toast-close" onclick="this.closest('.toast-wrap').remove()" aria-label="Đóng">&times;</button>
        </div>
    </div>
    <script>
    (function(){
        var w = document.getElementById('site-toast');
        if (w) {
            setTimeout(function(){ w.remove(); }, 4000);
            var y = sessionStorage.getItem('scrollBeforeToast');
            if (y !== null) { window.scrollTo(0, parseInt(y, 10)); sessionStorage.removeItem('scrollBeforeToast'); }
        }
    })();
    </script>
    <?php endif; ?>
    <div id="js-toast-wrap" aria-live="polite"></div>
    <div id="confirm-modal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-message">
        <div class="modal-box">
            <p id="confirm-modal-message" class="modal-message"></p>
            <div class="modal-actions">
                <button type="button" class="modal-btn modal-btn-cancel" id="confirm-modal-cancel">Hủy</button>
                <button type="button" class="modal-btn modal-btn-ok" id="confirm-modal-ok">Xác nhận</button>
            </div>
        </div>
    </div>
    <main>
        <?= $content ?? '' ?>
    </main>
    <footer class="site-footer">
        <div class="footer-inner">
            <div>
                <h4>TechStore</h4>
                <p>Cửa hàng công nghệ uy tín – Điện thoại, Laptop, Tai nghe, Phụ kiện chính hãng.</p>
            </div>
            <div>
                <h4>Liên kết</h4>
                <ul>
                    <li><a href="<?= base_url() ?>">Trang chủ</a></li>
                    <li><a href="<?= base_url('cart') ?>">Giỏ hàng</a></li>
                    <li><a href="<?= base_url('auth/login') ?>">Đăng nhập</a></li>
                    <li><a href="<?= base_url('auth/register') ?>">Đăng ký</a></li>
                </ul>
            </div>
            <div>
                <h4>Hỗ trợ</h4>
                <p>Hotline: 1900 xxxx<br>Email: support@techstore.vn</p>
            </div>
        </div>
        <div class="footer-bottom">&copy; <?= date('Y') ?> TechStore. Bảo lưu mọi quyền.</div>
    </footer>
    <script>
    (function(){
        var dd = document.getElementById('user-dropdown');
        var trigger = document.getElementById('user-dropdown-trigger');
        if (dd && trigger) {
            trigger.addEventListener('click', function(e) {
                e.stopPropagation();
                dd.classList.toggle('open');
                trigger.setAttribute('aria-expanded', dd.classList.contains('open'));
            });
            document.addEventListener('click', function() {
                dd.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            });
        }
        // Lưu vị trí cuộn trước khi thêm giỏ để sau redirect không nhảy lên đầu trang
        document.querySelectorAll('form[action*="cart/add"]').forEach(function(f){ f.addEventListener('submit', function(){ sessionStorage.setItem('scrollBeforeToast', window.scrollY); }); });
        document.querySelectorAll('a[href*="cart/add"]').forEach(function(a){ a.addEventListener('click', function(){ sessionStorage.setItem('scrollBeforeToast', window.scrollY); }); });

        // Alert đẹp thay cho alert()
        window.showAlert = function(msg) {
            var wrap = document.getElementById('js-toast-wrap');
            if (!wrap) return;
            var el = document.createElement('div');
            el.className = 'toast toast-error';
            el.setAttribute('role', 'alert');
            el.innerHTML = msg + ' <button type="button" class="toast-close" onclick="this.parentElement.remove()" aria-label="Đóng">&times;</button>';
            wrap.appendChild(el);
            setTimeout(function(){ if (el.parentElement) el.remove(); }, 4000);
        };

        // Modal xác nhận thay cho confirm()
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
