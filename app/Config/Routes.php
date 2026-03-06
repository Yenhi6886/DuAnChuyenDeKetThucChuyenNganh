<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('danh-muc/(:segment)', 'Category::index/$1');
$routes->get('san-pham/(:segment)', 'Product::detail/$1');

// Giỏ hàng
$routes->get('cart', 'Cart::index');
$routes->get('cart/add/(:num)', 'Cart::add/$1');
$routes->post('cart/add/(:num)', 'Cart::add/$1');
$routes->post('cart/update', 'Cart::update');
$routes->get('cart/remove/(:num)', 'Cart::remove/$1');

// Thanh toán
$routes->get('checkout', 'Checkout::index');
$routes->post('checkout/place', 'Checkout::place');
$routes->get('checkout/success/(:num)', 'Checkout::success/$1');

// Tài khoản: đơn hàng của tôi (cần đăng nhập)
$routes->get('account/orders', 'Account::orders');
$routes->get('account/orders/(:num)', 'Account::orderDetail/$1');

// Đăng nhập / Đăng ký
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/attemptLogin', 'Auth::attemptLogin');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/attemptRegister', 'Auth::attemptRegister');
$routes->get('auth/logout', 'Auth::logout');

// Trang admin (có AdminFilter)
$routes->get('admin', 'Admin::index');

// Admin: Danh mục
$routes->get('admin/categories', 'Admin\Categories::index');
$routes->get('admin/categories/create', 'Admin\Categories::create');
$routes->post('admin/categories/store', 'Admin\Categories::store');
$routes->get('admin/categories/(:num)/edit', 'Admin\Categories::edit/$1');
$routes->post('admin/categories/(:num)/update', 'Admin\Categories::update/$1');
$routes->get('admin/categories/(:num)/delete', 'Admin\Categories::delete/$1');

// Admin: Đơn hàng
$routes->get('admin/orders', 'Admin\Orders::index');
$routes->get('admin/orders/(:num)', 'Admin\Orders::show/$1');
$routes->post('admin/orders/(:num)/status', 'Admin\Orders::updateStatus/$1');

// Admin: Sản phẩm
$routes->get('admin/products', 'Admin\Products::index');
$routes->get('admin/products/create', 'Admin\Products::create');
$routes->post('admin/products/store', 'Admin\Products::store');
$routes->get('admin/products/(:num)/edit', 'Admin\Products::edit/$1');
$routes->post('admin/products/(:num)/update', 'Admin\Products::update/$1');
$routes->get('admin/products/(:num)/delete', 'Admin\Products::delete/$1');
