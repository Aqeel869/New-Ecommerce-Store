<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CmsController;

// USER / FRONTEND CONTROLLERS
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\AboutController;
use App\Http\Controllers\User\FaqController;
use App\Http\Controllers\User\ContactController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\User\CartController;

use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\WishlistController;

use Illuminate\Support\Facades\Route;


// Admin Routes


Route::get('/admin/login',  [AdminAuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');

Route::middleware(['admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Categories
    Route::get('/admin/categories',                [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/admin/categories/create',         [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/admin/categories/store',         [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories/view/{slug}',    [CategoryController::class, 'show'])->name('admin.categories.view');
    Route::get('/admin/categories/edit/{slug}',    [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::post('/admin/categories/update/{slug}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::get('/admin/categories/delete/{slug}',  [CategoryController::class, 'destroy'])->name('admin.categories.delete');

    // Subcategories
    Route::get('/admin/subcategories',                [SubcategoryController::class, 'index'])->name('admin.subcategories.index');
    Route::get('/admin/subcategories/create',         [SubcategoryController::class, 'create'])->name('admin.subcategories.create');
    Route::post('/admin/subcategories/store',         [SubcategoryController::class, 'store'])->name('admin.subcategories.store');
    Route::get('/admin/subcategories/view/{slug}',    [SubcategoryController::class, 'show'])->name('admin.subcategories.view');
    Route::get('/admin/subcategories/edit/{slug}',    [SubcategoryController::class, 'edit'])->name('admin.subcategories.edit');
    Route::post('/admin/subcategories/update/{slug}', [SubcategoryController::class, 'update'])->name('admin.subcategories.update');
    Route::get('/admin/subcategories/delete/{slug}',  [SubcategoryController::class, 'destroy'])->name('admin.subcategories.delete');

    // Brands
    Route::get('/admin/brands',                [BrandController::class, 'index'])->name('admin.brands.index');
    Route::get('/admin/brands/create',         [BrandController::class, 'create'])->name('admin.brands.create');
    Route::post('/admin/brands/store',         [BrandController::class, 'store'])->name('admin.brands.store');
    Route::get('/admin/brands/view/{slug}',    [BrandController::class, 'show'])->name('admin.brands.view');
    Route::get('/admin/brands/edit/{slug}',    [BrandController::class, 'edit'])->name('admin.brands.edit');
    Route::post('/admin/brands/update/{slug}', [BrandController::class, 'update'])->name('admin.brands.update');
    Route::get('/admin/brands/delete/{slug}',  [BrandController::class, 'destroy'])->name('admin.brands.delete');

    // Products
    Route::get('/admin/products',        [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products/store', [ProductController::class, 'store'])->name('admin.products.store');
    Route::post('/admin/products/upload-image-temp', [ProductController::class, 'uploadImage'])->name('admin.products.upload-image-temp');
    Route::post('/admin/products/delete-image',      [ProductController::class, 'deleteImage'])->name('admin.products.delete-image');
    Route::get('/admin/products/show/{slug}',        [ProductController::class, 'show'])->name('admin.products.show');
    Route::get('/admin/products/edit/{slug}',        [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::post('/admin/products/update/{slug}',     [ProductController::class, 'update'])->name('admin.products.update');
    Route::get('/admin/products/delete/{slug}',      [ProductController::class, 'destroy'])->name('admin.products.delete');

        // Orders
    Route::get('/admin/orders',            [OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/create',     [OrderController::class, 'create'])->name('admin.orders.create');
    Route::post('/admin/orders/store',     [OrderController::class, 'store'])->name('admin.orders.store');
    Route::get('/admin/orders/show/{id}',  [OrderController::class, 'show'])->name('admin.orders.show');
    Route::get('/admin/orders/edit/{id}',  [OrderController::class, 'edit'])->name('admin.orders.edit');
    Route::post('/admin/orders/update/{id}', [OrderController::class, 'update'])->name('admin.orders.update');
    Route::get('/admin/orders/delete/{id}', [OrderController::class, 'destroy'])->name('admin.orders.delete');
    Route::post('/admin/orders/checkout', [OrderController::class, 'checkout'])->name('admin.orders.checkout');

    Route::post('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.status.update');
        Route::get('/admin/cms', [CmsController::class, 'index'])->name('admin.cms.index');
});


//User / Frontend Routes (Using Controllers)


// Home Page - BOTH / and /home work
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home.alternate');

// About Page
Route::get('/about', [AboutController::class, 'index'])->name('about');

// FAQ Page
Route::get('/faq', [FaqController::class, 'index'])->name('faq');

// Contact Pages
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Product Pages
Route::get('/products', [UserProductController::class, 'index'])->name('products.index');
// ✅ AJAX route BEFORE the wildcard show route
Route::get('/products/search-ajax', [UserProductController::class, 'searchAjax'])->name('products.search.ajax');
Route::get('/product/{slug}', [UserProductController::class, 'show'])->name('products.show');

// Cart Pages
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::post('/cart/update-ajax', [CartController::class, 'updateAjax'])->name('cart.update.ajax');
Route::post('/cart/remove-ajax', [CartController::class, 'removeAjax'])->name('cart.remove.ajax');

// Checkout routes (auth required)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order/success/{order}', [CheckoutController::class, 'success'])->name('order.success');
Route::get('/order/{order}', [CheckoutController::class, 'show'])->name('order.show');

// Wishlist Pages
// Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
// Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
// Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');