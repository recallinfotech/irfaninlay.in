<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Storefront Routes
$routes->set404Override('App\Controllers\SiteController::notFound');
$routes->get('/', 'SiteController::home');
$routes->get('about', 'SiteController::about');
$routes->get('services', 'SiteController::services');
$routes->get('products', 'SiteController::products');
$routes->get('products/(:segment)', 'SiteController::productDetail/$1');
$routes->get('gallery', 'SiteController::gallery');
$routes->get('contact', 'SiteController::contact');
$routes->post('contact', 'SiteController::submitEnquiry');
$routes->get('privacy-policy', 'SiteController::privacyPolicy');
$routes->get('terms-and-conditions', 'SiteController::terms');
$routes->get('sitemap.xml', 'SiteController::sitemap');
$routes->get('robots.txt', 'SiteController::robots');

// Admin Authentication Routes
$routes->get('admin/login', 'Admin\AuthController::login');
$routes->post('admin/login', 'Admin\AuthController::attempt');
$routes->get('admin/logout', 'Admin\AuthController::logout');

// Protected Admin Panel Routes
$routes->group('admin', ['filter' => 'adminAuth', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('dashboard', 'DashboardController::index');

    // Banners CRUD
    $routes->get('banners', 'BannerController::index');
    $routes->get('banners/create', 'BannerController::create');
    $routes->post('banners/store', 'BannerController::store');
    $routes->get('banners/edit/(:num)', 'BannerController::edit/$1');
    $routes->post('banners/update/(:num)', 'BannerController::update/$1');
    $routes->post('banners/delete/(:num)', 'BannerController::delete/$1');

    // Categories CRUD
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    // Services CRUD
    $routes->get('services', 'ServiceController::index');
    $routes->get('services/create', 'ServiceController::create');
    $routes->post('services/store', 'ServiceController::store');
    $routes->get('services/edit/(:num)', 'ServiceController::edit/$1');
    $routes->post('services/update/(:num)', 'ServiceController::update/$1');
    $routes->post('services/delete/(:num)', 'ServiceController::delete/$1');

    // Products CRUD
    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1');
    $routes->post('products/delete-image/(:num)', 'ProductController::deleteImage/$1');

    // Gallery (Photo & Video) CRUD
    $routes->get('gallery', 'GalleryController::index');
    $routes->get('gallery/create', 'GalleryController::create');
    $routes->post('gallery/store', 'GalleryController::store');
    $routes->get('gallery/edit/(:num)', 'GalleryController::edit/$1');
    $routes->post('gallery/update/(:num)', 'GalleryController::update/$1');
    $routes->post('gallery/delete/(:num)', 'GalleryController::delete/$1');

    // Site Settings CRUD
    $routes->get('settings', 'SettingController::index');
    $routes->get('settings/create', 'SettingController::create');
    $routes->post('settings/store', 'SettingController::store');
    $routes->get('settings/edit/(:num)', 'SettingController::edit/$1');
    $routes->post('settings/update/(:num)', 'SettingController::update/$1');
    $routes->post('settings/delete/(:num)', 'SettingController::delete/$1');

    // Enquiries CRUD
    $routes->get('enquiries', 'EnquiryController::index');
    $routes->get('enquiries/create', 'EnquiryController::create');
    $routes->post('enquiries/store', 'EnquiryController::store');
    $routes->get('enquiries/edit/(:num)', 'EnquiryController::edit/$1');
    $routes->post('enquiries/update/(:num)', 'EnquiryController::update/$1');
    $routes->post('enquiries/delete/(:num)', 'EnquiryController::delete/$1');
});
