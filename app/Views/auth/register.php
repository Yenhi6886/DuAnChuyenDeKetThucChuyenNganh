<div class="auth-page">
    <div class="auth-card">
        <div class="auth-card-header">
            <h1 class="auth-title">Đăng ký tài khoản</h1>
            <p class="auth-subtitle">Tạo tài khoản để mua sắm tại TechStore</p>
        </div>

        <?php if (! empty($errors)): ?>
            <ul class="auth-errors">
                <?php foreach ($errors as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?= form_open(base_url('auth/attemptRegister'), ['class' => 'auth-form']) ?>
            <div class="auth-field">
                <label for="full_name">Họ và tên</label>
                <input type="text" name="full_name" id="full_name" class="auth-input" value="<?= esc(set_value('full_name')) ?>" placeholder="Nguyễn Văn A" required minlength="2" maxlength="128">
            </div>
            <div class="auth-field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="auth-input" value="<?= esc(set_value('email')) ?>" placeholder="your@email.com" required>
            </div>
            <div class="auth-field">
                <label for="password">Mật khẩu</label>
                <input type="password" name="password" id="password" class="auth-input" placeholder="Ít nhất 6 ký tự" required minlength="6" maxlength="64">
            </div>
            <div class="auth-field">
                <label for="password_confirm">Nhập lại mật khẩu</label>
                <input type="password" name="password_confirm" id="password_confirm" class="auth-input" placeholder="••••••••" required>
            </div>
            <button type="submit" class="auth-btn">Đăng ký</button>
        <?= form_close() ?>

        <p class="auth-footer-text">Đã có tài khoản? <a href="<?= base_url('auth/login') ?>" class="auth-link">Đăng nhập</a></p>
    </div>
</div>

<style>
.auth-page { min-height: 60vh; display: flex; align-items: center; justify-content: center; padding: 2.5rem 1.5rem; background: linear-gradient(160deg, #f0f9ff 0%, #f8f9fc 50%, #e8f5f1 100%); }
.auth-card { width: 100%; max-width: 420px; background: #fff; border-radius: 16px; box-shadow: 0 8px 32px rgba(26,26,46,0.08), 0 2px 8px rgba(0,0,0,0.04); padding: 2.25rem; border: 1px solid rgba(0,212,170,0.12); }
.auth-card-header { text-align: center; margin-bottom: 1.75rem; }
.auth-title { font-size: 1.5rem; font-weight: 700; color: #1a1a2e; margin: 0 0 0.35rem; }
.auth-subtitle { font-size: 0.95rem; color: #666; margin: 0; }
.auth-errors { list-style: none; margin: 0 0 1rem; padding: 0.75rem 1rem; background: #ffebee; color: #c62828; border-radius: 10px; font-size: 0.9rem; }
.auth-errors li + li { margin-top: 0.25rem; }
.auth-form { margin-bottom: 1.25rem; }
.auth-field { margin-bottom: 1.15rem; }
.auth-field label { display: block; font-size: 0.9rem; font-weight: 600; color: #333; margin-bottom: 0.4rem; }
.auth-input { width: 100%; padding: 0.75rem 1rem; font-size: 1rem; border: 1px solid #e0e0e0; border-radius: 10px; background: #fafafa; transition: border-color 0.2s, background 0.2s, box-shadow 0.2s; font-family: inherit; }
.auth-input:focus { outline: none; border-color: #00d4aa; background: #fff; box-shadow: 0 0 0 3px rgba(0,212,170,0.15); }
.auth-input::placeholder { color: #aaa; }
.auth-btn { width: 100%; padding: 0.85rem 1.25rem; font-size: 1rem; font-weight: 600; color: #1a1a2e; background: #00d4aa; border: none; border-radius: 10px; cursor: pointer; transition: background 0.2s, transform 0.1s; font-family: inherit; }
.auth-btn:hover { background: #00b894; }
.auth-btn:active { transform: scale(0.99); }
.auth-footer-text { text-align: center; font-size: 0.95rem; color: #666; margin: 0; }
.auth-link { color: #00d4aa; font-weight: 600; }
.auth-link:hover { text-decoration: underline; }
</style>
