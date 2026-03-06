<?php
$p = $product;
$price = (float) $p['price'];
$salePrice = ! empty($p['sale_price']) ? (float) $p['sale_price'] : null;
$displayPrice = $salePrice !== null ? $salePrice : $price;
$hasSale = $salePrice !== null && $salePrice < $price;
$imageUrl = ! empty($p['image']) ? base_url('uploads/products/' . $p['image']) : product_placeholder_data_uri();
$imgFallback = product_placeholder_data_uri();
?>

<section class="section product-detail-section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= base_url() ?>">Trang chủ</a>
            <span>/</span>
            <?php if (! empty($category['slug'])): ?>
                <a href="<?= base_url('danh-muc/' . esc($category['slug'])) ?>"><?= esc($p['category_name'] ?? '') ?></a>
                <span>/</span>
            <?php endif; ?>
            <span><?= esc($p['name']) ?></span>
        </nav>
        <div class="product-detail-grid">
            <div class="product-detail-image-wrap">
                <img src="<?= $imageUrl ?>" alt="<?= esc($p['name']) ?>" class="product-detail-image" onerror="this.onerror=null; this.src='<?= htmlspecialchars($imgFallback, ENT_QUOTES, 'UTF-8') ?>';">
                <?php if ($hasSale): ?>
                    <span class="product-detail-badge">Giảm giá</span>
                <?php endif; ?>
            </div>
            <div class="product-detail-info">
                <span class="product-detail-category"><?= esc($p['category_name'] ?? '') ?></span>
                <h1 class="product-detail-name"><?= esc($p['name']) ?></h1>
                <div class="product-detail-price-wrap">
                    <span class="product-detail-price"><?= number_format($displayPrice, 0, ',', '.') ?>₫</span>
                    <?php if ($hasSale): ?>
                        <span class="product-detail-price-old"><?= number_format($price, 0, ',', '.') ?>₫</span>
                    <?php endif; ?>
                </div>
                <?php if ((int) $p['stock'] > 0): ?>
                    <p class="product-detail-stock">Còn hàng (<?= (int) $p['stock'] ?> sản phẩm)</p>
                    <?php if (session()->get('logged_in')): ?>
                        <?= form_open(base_url('cart/add/' . (int) $p['id']), ['class' => 'product-add-cart']) ?>
                            <div class="product-detail-qty">
                                <label for="qty">Số lượng:</label>
                                <input type="number" name="quantity" id="qty" value="1" min="1" max="<?= (int) $p['stock'] ?>" class="product-detail-qty-input">
                            </div>
                            <button type="submit" class="btn-add-cart">Thêm vào giỏ hàng</button>
                        <?= form_close() ?>
                    <?php else: ?>
                        <a href="<?= base_url('auth/login') ?>" class="btn-add-cart btn-login-to-cart">Đăng nhập để thêm vào giỏ</a>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="product-detail-stock out">Hết hàng</p>
                <?php endif; ?>
                <?php if (! empty($p['description'])): ?>
                    <div class="product-detail-desc">
                        <h3>Mô tả</h3>
                        <div class="product-detail-desc-body"><?= nl2br(esc($p['description'])) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
    .section { padding: 2.5rem 0; }
    .container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; }
    .breadcrumb { font-size: 0.9rem; color: #666; margin-bottom: 1.5rem; }
    .breadcrumb a:hover { color: #00d4aa; }
    .breadcrumb span { margin: 0 0.35rem; color: #999; }
    .product-detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; align-items: start; background: #fff; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 16px rgba(26,26,46,0.06); }
    @media (max-width: 768px) { .product-detail-grid { grid-template-columns: 1fr; } }
    .product-detail-image-wrap { position: relative; background: #f8f9fc; border-radius: 12px; aspect-ratio: 1; overflow: hidden; }
    .product-detail-image { width: 100%; height: 100%; object-fit: contain; padding: 1rem; }
    .product-detail-image-placeholder { display: flex; align-items: center; justify-content: center; color: #999; font-size: 1rem; }
    .product-detail-badge { position: absolute; top: 1rem; right: 1rem; padding: 0.35rem 0.75rem; background: #e74c3c; color: #fff; border-radius: 6px; font-size: 0.85rem; font-weight: 600; }
    .product-detail-category { font-size: 0.9rem; color: #00d4aa; font-weight: 500; margin-bottom: 0.5rem; display: block; }
    .product-detail-name { font-size: 1.5rem; font-weight: 700; color: #1a1a2e; margin-bottom: 1rem; line-height: 1.3; }
    .product-detail-price-wrap { margin-bottom: 0.75rem; }
    .product-detail-price { font-size: 1.5rem; font-weight: 700; color: #1a1a2e; }
    .product-detail-price-old { font-size: 1rem; color: #999; text-decoration: line-through; margin-left: 0.5rem; }
    .product-detail-stock { font-size: 0.95rem; color: #2e7d32; margin-bottom: 1rem; }
    .product-detail-stock.out { color: #c62828; }
    .product-detail-desc h3 { font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; color: #1a1a2e; }
    .product-detail-desc-body { font-size: 0.95rem; color: #555; line-height: 1.6; }
    .product-add-cart { margin-top: 1rem; }
    .product-detail-qty { margin-bottom: 0.75rem; }
    .product-detail-qty label { display: block; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.35rem; }
    .product-detail-qty-input { width: 80px; padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; }
    .btn-add-cart { padding: 0.75rem 1.5rem; background: #00d4aa; color: #1a1a2e; font-weight: 600; border: none; border-radius: 8px; font-size: 1rem; cursor: pointer; font-family: inherit; transition: background 0.2s; }
    .btn-add-cart:hover { background: #00b894; color: #fff; }
    .btn-login-to-cart { display: inline-block; text-decoration: none; }
    .btn-login-to-cart:hover { color: #fff; }
</style>
