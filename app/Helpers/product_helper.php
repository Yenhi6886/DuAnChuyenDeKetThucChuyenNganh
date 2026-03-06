<?php

/**
 * URL ảnh sản phẩm. Không có ảnh thì trả về placeholder.
 */
if (! function_exists('product_image_url')) {
    function product_image_url(?string $imageFilename): string
    {
        if ($imageFilename !== null && $imageFilename !== '') {
            return base_url('uploads/products/' . $imageFilename);
        }
        return product_placeholder_data_uri();
    }
}

/**
 * Data URI của ảnh placeholder (SVG). Không gọi server, luôn hiển thị được.
 */
if (! function_exists('product_placeholder_data_uri')) {
    function product_placeholder_data_uri(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400">'
            . '<rect fill="#f0f0f0" width="400" height="400"/>'
            . '<g fill="#bbb" stroke="#999" stroke-width="1.5">'
            . '<rect x="140" y="120" width="120" height="100" rx="8"/>'
            . '<circle cx="170" cy="155" r="18"/>'
            . '<path d="M140 220 L180 180 L220 200 L260 160 L260 220 Z"/>'
            . '</g>'
            . '<text x="200" y="280" fill="#888" text-anchor="middle" font-size="18" font-family="sans-serif">Chua co anh</text>'
            . '</svg>';
        return 'data:image/svg+xml,' . rawurlencode($svg);
    }
}
