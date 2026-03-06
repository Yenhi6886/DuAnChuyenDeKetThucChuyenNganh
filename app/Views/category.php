<section class="section page-head">
    <div class="container">
        <h1 class="page-title"><?= esc($category['name']) ?></h1>
        <?php if (! empty($category['description'])): ?>
            <p class="page-desc"><?= esc($category['description']) ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="section products-section">
    <div class="container">
        <?php if (empty($products)): ?>
            <p class="empty-state">Chưa có sản phẩm trong danh mục này.</p>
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
                    <div class="product-card">
                        <a href="<?= base_url('san-pham/' . esc($p['slug'])) ?>" class="product-card-main">
                            <div class="product-image-wrap">
                                <img src="<?= $imageUrl ?>" alt="<?= esc($p['name']) ?>" class="product-image" onerror="this.onerror=null; this.src='<?= htmlspecialchars($imgFallback, ENT_QUOTES, 'UTF-8') ?>';">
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
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
    .page-head { padding-top: 2rem; padding-bottom: 0.5rem; }
    .page-title { font-size: 1.75rem; font-weight: 700; color: #1a1a2e; margin-bottom: 0.5rem; }
    .page-desc { color: #666; font-size: 1rem; }
    .section { padding: 2.5rem 0; }
    .container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; }
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.5rem; }
    .product-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(26,26,46,0.06); transition: box-shadow 0.25s, transform 0.25s; border: 1px solid #eee; display: flex; flex-direction: column; }
    .product-card:hover { box-shadow: 0 8px 24px rgba(26,26,46,0.12); transform: translateY(-4px); }
    .product-card-main { display: block; flex: 1; text-decoration: none; color: inherit; }
    .product-card-add { display: block; padding: 0.5rem 1rem; text-align: center; font-size: 0.9rem; font-weight: 600; background: #00d4aa; color: #1a1a2e; margin: 0 1rem 1rem; border-radius: 8px; transition: background 0.2s; }
    .product-card-add:hover { background: #00b894; color: #fff; }
    .product-image-wrap { position: relative; aspect-ratio: 1; background: #f8f9fc; }
    .product-image { width: 100%; height: 100%; object-fit: contain; padding: 0.75rem; }
    .product-badge.sale { position: absolute; top: 0.5rem; right: 0.5rem; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e74c3c; color: #fff; }
    .product-info { padding: 1rem; }
    .product-category { font-size: 0.8rem; color: #00d4aa; font-weight: 500; margin-bottom: 0.25rem; display: block; }
    .product-name { font-size: 1rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.5rem; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .product-price-wrap { display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
    .product-price { font-size: 1.1rem; font-weight: 700; color: #1a1a2e; }
    .product-price-old { font-size: 0.85rem; color: #999; text-decoration: line-through; }
    .empty-state { text-align: center; color: #666; padding: 3rem; }
</style>
