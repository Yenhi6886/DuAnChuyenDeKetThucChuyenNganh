<!-- Hero -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-pattern" aria-hidden="true"></div>
    <div class="hero-inner container">
        <p class="hero-label">Cửa hàng công nghệ uy tín</p>
        <h1 class="hero-title">Công nghệ mới nhất.<br><span>Giá tốt mỗi ngày.</span></h1>
        <p class="hero-desc">Điện thoại, Laptop, Tai nghe & phụ kiện chính hãng – Bảo hành toàn quốc, giao hàng nhanh, thanh toán an toàn.</p>
        <div class="hero-actions">
            <a href="#products" class="btn-hero btn-hero-primary">Xem sản phẩm</a>
            <a href="<?= ! empty($categories) ? base_url('danh-muc/' . esc($categories[0]['slug'])) : base_url() ?>" class="btn-hero btn-hero-outline">Khám phá danh mục</a>
        </div>
    </div>
</section>

<!-- Trust strip -->
<section class="trust-strip">
    <div class="container">
        <ul class="trust-list">
            <li class="trust-item">
                <span class="trust-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </span>
                <span class="trust-text">Giao hàng nhanh toàn quốc</span>
            </li>
            <li class="trust-item">
                <span class="trust-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </span>
                <span class="trust-text">Bảo hành chính hãng</span>
            </li>
            <li class="trust-item">
                <span class="trust-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                </span>
                <span class="trust-text">Thanh toán an toàn</span>
            </li>
            <li class="trust-item">
                <span class="trust-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </span>
                <span class="trust-text">Hỗ trợ 24/7</span>
            </li>
        </ul>
    </div>
</section>

<!-- Danh mục -->
<?php if (! empty($categories)): ?>
<?php
$categoryIcons = [
    'dien-thoai' => 'phone',
    'laptop' => 'laptop',
    'tai-nghe-loa' => 'headphone',
    'phu-kien' => 'accessories',
    'dong-ho-thong-minh' => 'watch',
];
?>
<section class="section categories-section" aria-labelledby="categories-heading">
    <div class="container">
        <header class="section-header">
            <h2 id="categories-heading" class="section-title">Mua theo danh mục</h2>
            <p class="section-subtitle">Chọn danh mục để xem sản phẩm phù hợp với bạn</p>
        </header>
        <div class="category-grid">
            <?php foreach ($categories as $cat):
                $iconType = $categoryIcons[$cat['slug']] ?? 'default';
            ?>
                <a href="<?= base_url('danh-muc/' . esc($cat['slug'])) ?>" class="category-card" data-icon="<?= $iconType ?>">
                    <div class="category-card-bg"></div>
                    <div class="category-icon-wrap">
                        <?php if ($iconType === 'phone'): ?>
                            <svg class="cat-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                        <?php elseif ($iconType === 'laptop'): ?>
                            <svg class="cat-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="14" rx="2" ry="2"/><line x1="2" y1="20" x2="22" y2="20"/></svg>
                        <?php elseif ($iconType === 'headphone'): ?>
                            <svg class="cat-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
                        <?php elseif ($iconType === 'accessories'): ?>
                            <svg class="cat-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                        <?php elseif ($iconType === 'watch'): ?>
                            <svg class="cat-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="7"/><polyline points="12 9 12 12 14.5 14.5"/></svg>
                        <?php else: ?>
                            <svg class="cat-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        <?php endif; ?>
                    </div>
                    <span class="category-name"><?= esc($cat['name']) ?></span>
                    <span class="category-arrow">Xem thêm →</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Sản phẩm nổi bật -->
<section class="section products-section" id="products" aria-labelledby="products-heading">
    <div class="container">
        <header class="section-header section-header-flex">
            <div>
                <h2 id="products-heading" class="section-title">Sản phẩm nổi bật</h2>
                <p class="section-subtitle">Những sản phẩm được quan tâm nhất</p>
            </div>
            <?php if (! empty($categories)): ?>
                <a href="<?= base_url('danh-muc/' . esc($categories[0]['slug'])) ?>" class="link-view-all">Xem tất cả →</a>
            <?php endif; ?>
        </header>
        <?php if (empty($products)): ?>
            <div class="empty-state">
                <p>Chưa có sản phẩm. Quay lại sau nhé!</p>
                <a href="<?= base_url() ?>" class="btn-outline">Về trang chủ</a>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $p): ?>
                    <?php
                    $price = (float) $p['price'];
                    $salePrice = ! empty($p['sale_price']) ? (float) $p['sale_price'] : null;
                    $displayPrice = $salePrice !== null ? $salePrice : $price;
                    $hasSale = $salePrice !== null && $salePrice < $price;
                    $imageUrl = ! empty($p['image']) ? base_url('uploads/products/' . $p['image']) : product_placeholder_data_uri();
                    $imgFallback = product_placeholder_data_uri();
                    ?>
                    <article class="product-card">
                        <a href="<?= base_url('san-pham/' . esc($p['slug'])) ?>" class="product-card-main">
                            <div class="product-image-wrap">
                                <img src="<?= $imageUrl ?>" alt="<?= esc($p['name']) ?>" class="product-image" loading="lazy" onerror="this.onerror=null; this.src='<?= htmlspecialchars($imgFallback, ENT_QUOTES, 'UTF-8') ?>';">
                                <?php if ($hasSale): ?>
                                    <span class="product-badge sale">Giảm</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <span class="product-category"><?= esc($p['category_name'] ?? '') ?></span>
                                <h3 class="product-name"><?= esc($p['name']) ?></h3>
                                <div class="product-price-wrap">
                                    <span class="product-price"><?= number_format($displayPrice, 0, ',', '.') ?>₫</span>
                                    <?php if ($hasSale): ?>
                                        <span class="product-price-old"><?= number_format($price, 0, ',', '.') ?>₫</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                        <?php if ((int) $p['stock'] > 0): ?>
                            <?php if (session()->get('logged_in')): ?>
                                <a href="<?= base_url('cart/add/' . (int) $p['id'] . '?qty=1') ?>" class="product-card-add">Thêm vào giỏ</a>
                            <?php else: ?>
                                <a href="<?= base_url('auth/login') ?>" class="product-card-add product-card-login">Đăng nhập để thêm vào giỏ</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Vì sao chọn chúng tôi -->
<section class="section why-section" aria-labelledby="why-heading">
    <div class="container">
        <header class="section-header">
            <h2 id="why-heading" class="section-title">Vì sao chọn TechStore?</h2>
            <p class="section-subtitle">Cam kết mang đến trải nghiệm mua sắm tốt nhất</p>
        </header>
        <div class="why-grid">
            <div class="why-card">
                <div class="why-icon-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h3 class="why-title">Giao hàng nhanh</h3>
                <p class="why-desc">Giao trong 24–48h nội thành, 2–5 ngày toàn quốc. Đảm bảo đóng gói cẩn thận.</p>
            </div>
            <div class="why-card">
                <div class="why-icon-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3 class="why-title">Bảo hành chính hãng</h3>
                <p class="why-desc">Sản phẩm 100% chính hãng, bảo hành tại các trung tâm uy tín trên toàn quốc.</p>
            </div>
            <div class="why-card">
                <div class="why-icon-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </div>
                <h3 class="why-title">Đổi trả dễ dàng</h3>
                <p class="why-desc">Đổi trả trong 7 ngày nếu lỗi nhà sản xuất. Hỗ trợ kiểm tra tại cửa hàng.</p>
            </div>
            <div class="why-card">
                <div class="why-icon-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <h3 class="why-title">Hỗ trợ tận tâm</h3>
                <p class="why-desc">Đội ngũ tư vấn chuyên nghiệp, sẵn sàng hỗ trợ trước và sau khi mua hàng.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-box">
            <h2 class="cta-title">Sẵn sàng mua sắm?</h2>
            <p class="cta-desc">Khám phá hàng ngàn sản phẩm công nghệ với giá tốt nhất.</p>
            <div class="cta-actions">
                <a href="#products" class="btn-cta btn-cta-primary">Xem sản phẩm</a>
                <a href="<?= base_url('cart') ?>" class="btn-cta btn-cta-outline">Xem giỏ hàng</a>
            </div>
        </div>
    </div>
</section>

<style>
/* Hero */
.hero { position: relative; min-height: 420px; display: flex; align-items: center; overflow: hidden; }
.hero-bg { position: absolute; inset: 0; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #1a1a2e 100%); }
.hero-pattern { position: absolute; inset: 0; background-image: radial-gradient(circle at 20% 50%, rgba(0,212,170,0.08) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(0,212,170,0.05) 0%, transparent 40%); pointer-events: none; }
.hero-inner { position: relative; z-index: 1; padding: 3.5rem 1.5rem; max-width: 640px; }
.hero-label { font-size: 0.85rem; font-weight: 600; color: #00d4aa; text-transform: uppercase; letter-spacing: 0.12em; margin-bottom: 0.75rem; }
.hero-title { font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; color: #fff; line-height: 1.2; margin-bottom: 1rem; letter-spacing: -0.03em; }
.hero-title span { color: #00d4aa; }
.hero-desc { color: rgba(255,255,255,0.88); font-size: 1.08rem; line-height: 1.6; max-width: 480px; margin-bottom: 1.75rem; }
.hero-actions { display: flex; flex-wrap: wrap; gap: 0.75rem; }
.btn-hero { display: inline-block; padding: 0.85rem 1.75rem; border-radius: 10px; font-size: 1rem; font-weight: 600; transition: background 0.2s, transform 0.15s, color 0.2s; }
.btn-hero-primary { background: #00d4aa; color: #1a1a2e; }
.btn-hero-primary:hover { background: #00b894; color: #fff; transform: translateY(-2px); }
.btn-hero-outline { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,0.4); }
.btn-hero-outline:hover { border-color: #00d4aa; color: #00d4aa; background: rgba(0,212,170,0.1); }

/* Trust strip */
.trust-strip { background: #fff; border-bottom: 1px solid #eee; padding: 1rem 0; }
.trust-list { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem; }
.trust-item { display: flex; align-items: center; gap: 0.65rem; font-size: 0.9rem; color: #555; }
.trust-icon { width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; color: #00d4aa; flex-shrink: 0; }
.trust-icon svg { width: 100%; height: 100%; }
@media (max-width: 640px) { .trust-list { gap: 1.25rem; } .trust-item { font-size: 0.85rem; } }

/* Section common */
.section { padding: 3rem 0; }
.section-header { text-align: center; margin-bottom: 2rem; }
.section-header-flex { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; text-align: left; }
.section-header-flex .section-subtitle { margin: 0; }
.section-title { font-size: 1.75rem; font-weight: 700; color: #1a1a2e; margin-bottom: 0.35rem; letter-spacing: -0.02em; }
.section-subtitle { font-size: 1rem; color: #666; margin: 0; }
.link-view-all { font-size: 0.95rem; font-weight: 600; color: #00d4aa; white-space: nowrap; }
.link-view-all:hover { text-decoration: underline; }

/* Categories */
.categories-section { background: linear-gradient(180deg, #fafbfd 0%, #fff 100%); padding: 3.5rem 0; }
.categories-section .section-header { margin-bottom: 2.25rem; }
.category-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 1.25rem; }
.category-card { position: relative; width: 168px; min-width: 168px; display: flex; flex-direction: column; align-items: center; padding: 1.75rem 1rem; background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(26,26,46,0.06); border: 1px solid #eee; overflow: hidden; transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.2s; text-align: center; text-decoration: none; color: inherit; }
.category-card:hover { transform: translateY(-6px); box-shadow: 0 12px 32px rgba(26,26,46,0.1); border-color: rgba(0,212,170,0.25); }
.category-card-bg { position: absolute; top: 0; left: 0; right: 0; height: 100px; border-radius: 16px 16px 0 0; opacity: 0.08; transition: opacity 0.25s; }
.category-card:hover .category-card-bg { opacity: 0.14; }
.category-card[data-icon="phone"] .category-card-bg { background: linear-gradient(135deg, #00d4aa, #00b894); }
.category-card[data-icon="laptop"] .category-card-bg { background: linear-gradient(135deg, #6c5ce7, #a29bfe); }
.category-card[data-icon="headphone"] .category-card-bg { background: linear-gradient(135deg, #fd79a8, #e84393); }
.category-card[data-icon="accessories"] .category-card-bg { background: linear-gradient(135deg, #fdcb6e, #e17055); }
.category-card[data-icon="watch"] .category-card-bg { background: linear-gradient(135deg, #00cec9, #0984e3); }
.category-card[data-icon="default"] .category-card-bg { background: linear-gradient(135deg, #1a1a2e, #2d2d44); }
.category-icon-wrap { position: relative; width: 56px; height: 56px; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; border-radius: 14px; background: linear-gradient(135deg, #1a1a2e 0%, #2d2d44 100%); color: #00d4aa; transition: transform 0.25s ease, color 0.2s, background 0.25s; }
.category-card:hover .category-icon-wrap { transform: scale(1.08); color: #fff; background: linear-gradient(135deg, #00d4aa, #00b894); }
.category-card[data-icon="laptop"]:hover .category-icon-wrap { background: linear-gradient(135deg, #6c5ce7, #a29bfe); }
.category-card[data-icon="headphone"]:hover .category-icon-wrap { background: linear-gradient(135deg, #fd79a8, #e84393); }
.category-card[data-icon="accessories"]:hover .category-icon-wrap { background: linear-gradient(135deg, #fdcb6e, #e17055); }
.category-card[data-icon="watch"]:hover .category-icon-wrap { background: linear-gradient(135deg, #00cec9, #0984e3); }
.cat-svg { width: 28px; height: 28px; }
.category-name { font-size: 0.98rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.35rem; line-height: 1.3; }
.category-arrow { font-size: 0.85rem; color: #00d4aa; font-weight: 500; opacity: 0; transform: translateY(4px); transition: opacity 0.2s, transform 0.2s; }
.category-card:hover .category-arrow { opacity: 1; transform: translateY(0); }

/* Products */
.products-section { padding: 3.5rem 0 3rem; background: #fff; }
.product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.5rem; }
.product-card { background: #fff; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 14px rgba(26,26,46,0.06); transition: box-shadow 0.25s, transform 0.25s; border: 1px solid #f0f0f0; display: flex; flex-direction: column; }
.product-card:hover { box-shadow: 0 10px 28px rgba(26,26,46,0.1); transform: translateY(-4px); border-color: #e8e8e8; }
.product-card-main { display: block; flex: 1; text-decoration: none; color: inherit; }
.product-card-add { display: block; padding: 0.6rem 1rem; text-align: center; font-size: 0.9rem; font-weight: 600; background: #00d4aa; color: #1a1a2e; margin: 0 1rem 1rem; border-radius: 8px; transition: background 0.2s, color 0.2s; }
.product-card-add:hover { background: #00b894; color: #fff; }
.product-image-wrap { position: relative; aspect-ratio: 1; background: #f8f9fc; }
.product-image { width: 100%; height: 100%; object-fit: contain; padding: 0.75rem; }
.product-badge { position: absolute; top: 0.5rem; right: 0.5rem; padding: 0.3rem 0.55rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
.product-badge.sale { background: #e74c3c; color: #fff; }
.product-info { padding: 1rem; }
.product-category { font-size: 0.8rem; color: #00d4aa; font-weight: 500; margin-bottom: 0.25rem; display: block; }
.product-name { font-size: 1rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.5rem; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.product-price-wrap { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
.product-price { font-size: 1.1rem; font-weight: 700; color: #1a1a2e; }
.product-price-old { font-size: 0.85rem; color: #999; text-decoration: line-through; }
.empty-state { text-align: center; padding: 3rem; color: #666; }
.empty-state p { margin-bottom: 1rem; }
.btn-outline { display: inline-block; padding: 0.6rem 1.25rem; border: 2px solid #00d4aa; color: #00d4aa; font-weight: 600; border-radius: 8px; }
.btn-outline:hover { background: #00d4aa; color: #fff; }

/* Why section */
.why-section { background: linear-gradient(180deg, #f8f9fc 0%, #fafbfd 100%); padding: 3.5rem 0; }
.why-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; }
.why-card { background: #fff; border-radius: 14px; padding: 1.75rem; box-shadow: 0 2px 14px rgba(26,26,46,0.05); border: 1px solid #eee; transition: box-shadow 0.25s, transform 0.2s; }
.why-card:hover { box-shadow: 0 8px 24px rgba(26,26,46,0.08); transform: translateY(-2px); }
.why-icon-wrap { width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, rgba(0,212,170,0.15), rgba(0,212,170,0.08)); color: #00d4aa; border-radius: 12px; margin-bottom: 1rem; }
.why-icon-wrap svg { width: 26px; height: 26px; }
.why-title { font-size: 1.05rem; font-weight: 700; color: #1a1a2e; margin-bottom: 0.5rem; }
.why-desc { font-size: 0.9rem; color: #555; line-height: 1.55; margin: 0; }

/* CTA */
.cta-section { padding: 3rem 0; }
.cta-box { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); border-radius: 20px; padding: 2.5rem 2rem; text-align: center; position: relative; overflow: hidden; }
.cta-box::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at 70% 50%, rgba(0,212,170,0.12) 0%, transparent 50%); pointer-events: none; }
.cta-title { font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: 0.5rem; position: relative; }
.cta-desc { color: rgba(255,255,255,0.85); font-size: 1rem; margin-bottom: 1.5rem; position: relative; }
.cta-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 0.75rem; position: relative; }
.btn-cta { display: inline-block; padding: 0.75rem 1.5rem; border-radius: 10px; font-size: 0.98rem; font-weight: 600; transition: background 0.2s, color 0.2s, transform 0.15s; }
.btn-cta-primary { background: #00d4aa; color: #1a1a2e; }
.btn-cta-primary:hover { background: #00b894; color: #fff; transform: translateY(-1px); }
.btn-cta-outline { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,0.5); }
.btn-cta-outline:hover { border-color: #00d4aa; color: #00d4aa; }
</style>
