<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

// ---------- Frontend ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/hot-deals', [ShopController::class, 'hotDeals'])->name('hot-deals');
Route::get('/search', [ShopController::class, 'search'])->name('search');
Route::get('/category/{slug}', [ShopController::class, 'category'])->name('category');
Route::get('/categories', [ShopController::class, 'categories'])->name('categories');
Route::get('/collection/{slug}', [ShopController::class, 'collection'])->name('collection');
Route::get('/wishlist', [ShopController::class, 'wishlist'])->name('wishlist');
Route::post('/wishlist/{product}', [ShopController::class, 'toggleWishlist'])->name('wishlist.toggle');
Route::get('/product/{slug}', [ShopController::class, 'product'])->name('product');
Route::get('/compare', [ShopController::class, 'compare'])->name('compare');
Route::get('/dealers', [App\Http\Controllers\DealerController::class, 'index'])->name('dealers');
Route::get('/dealership', [App\Http\Controllers\DealershipController::class, 'create'])->name('dealership.apply');
Route::post('/dealership', [App\Http\Controllers\DealershipController::class, 'store'])->middleware('throttle:6,10')->name('dealership.store');
Route::get('/gallery', [App\Http\Controllers\GalleryController::class, 'index'])->name('gallery');
Route::get('/notices', [App\Http\Controllers\NoticeController::class, 'index'])->name('notices');
Route::get('/notices/{notice}', [App\Http\Controllers\NoticeController::class, 'show'])->name('notices.show');
Route::get('/careers', [App\Http\Controllers\CareerController::class, 'index'])->name('careers');
Route::get('/careers/{job}', [App\Http\Controllers\CareerController::class, 'show'])->name('careers.show');
// Applications carry a CV upload: a few per visitor per 10 minutes is plenty.
Route::middleware('throttle:6,10')->group(function () {
    Route::post('/careers/cv-drop', [App\Http\Controllers\CareerController::class, 'dropCv'])->name('careers.cv-drop');
    Route::post('/careers/{job}/apply', [App\Http\Controllers\CareerController::class, 'apply'])->name('careers.apply');
});
Route::post('/product/{product}/review', [ShopController::class, 'storeReview'])->name('product.review');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/cart/mini', [CartController::class, 'mini'])->name('cart.mini');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->middleware('prices.shown')->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/acid/{key}', [CartController::class, 'acid'])->name('cart.acid');

Route::middleware(['block.guard', 'prices.shown'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'place'])->name('checkout.place');
    Route::post('/checkout/coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.coupon');
    Route::post('/checkout/capture', [CheckoutController::class, 'capture'])->name('checkout.capture');
    Route::post('/lp/{slug}/order', [App\Http\Controllers\LandingController::class, 'order'])->name('landing.order');
    Route::post('/lp/{slug}/donate', [App\Http\Controllers\LandingController::class, 'donate'])->name('landing.donate');
});
Route::post('/checkout/coupon/remove', [CheckoutController::class, 'removeCoupon'])->name('checkout.coupon.remove');
Route::get('/order/success/{invoice}', [CheckoutController::class, 'success'])->name('order.success');
Route::get('/track-order', [TrackController::class, 'index'])->name('track');
Route::get('/lp/{slug}', [App\Http\Controllers\LandingController::class, 'show'])->name('landing');
Route::get('/page/{slug}', [App\Http\Controllers\PageController::class, 'show'])->name('page');
Route::get('/leadership', [App\Http\Controllers\PageController::class, 'leadership'])->name('leadership');

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\LoginController::class, 'show'])->name('login');
    Route::post('login', [Admin\LoginController::class, 'login'])->name('login.post');
    Route::post('logout', [Admin\LoginController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::post('orders/bulk-status', [Admin\OrderController::class, 'bulkStatus'])->name('orders.bulk-status');
        Route::post('orders/bulk-assign', [Admin\OrderController::class, 'bulkAssign'])->name('orders.bulk-assign');
        Route::get('orders/fraud-check', [Admin\CourierController::class, 'fraudCheck'])->name('orders.fraud-check');
        Route::get('orders/{order}/comments', [Admin\OrderCommentController::class, 'index'])->name('orders.comments.index');
        Route::post('orders/{order}/comments', [Admin\OrderCommentController::class, 'store'])->name('orders.comments.store');
        Route::post('orders/send-courier', [Admin\CourierController::class, 'sendCourier'])->name('orders.send-courier');
        Route::post('orders/bulk-block', [Admin\BlockController::class, 'bulkBlock'])->name('orders.bulk-block');
        Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::get('orders/{order}/invoice', [Admin\OrderController::class, 'invoice'])->name('orders.invoice');
        Route::post('orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::delete('orders/{order}', [Admin\OrderController::class, 'destroy'])->name('orders.destroy');

        Route::get('incomplete-orders', [Admin\IncompleteOrderController::class, 'index'])->name('incomplete.index');
        Route::post('incomplete-orders/bulk-destroy', [Admin\IncompleteOrderController::class, 'bulkDestroy'])->name('incomplete.bulk-destroy');
        Route::post('incomplete-orders/bulk-make-order', [Admin\IncompleteOrderController::class, 'bulkMakeOrder'])->name('incomplete.bulk-make-order');
        Route::post('incomplete-orders/{incomplete}/make-order', [Admin\IncompleteOrderController::class, 'makeOrder'])->name('incomplete.make-order');
        Route::delete('incomplete-orders/{incomplete}', [Admin\IncompleteOrderController::class, 'destroy'])->name('incomplete.destroy');

        Route::get('landing-pages', [Admin\LandingPageController::class, 'index'])->name('landing.index');
        Route::get('landing-pages/create', [Admin\LandingPageController::class, 'create'])->name('landing.create');
        Route::post('landing-pages', [Admin\LandingPageController::class, 'store'])->name('landing.store');
        Route::get('landing-pages/{landing}/edit', [Admin\LandingPageController::class, 'edit'])->name('landing.edit');
        Route::put('landing-pages/{landing}', [Admin\LandingPageController::class, 'update'])->name('landing.update');
        Route::post('landing-pages/{landing}/toggle', [Admin\LandingPageController::class, 'toggle'])->name('landing.toggle');
        Route::delete('landing-pages/{landing}', [Admin\LandingPageController::class, 'destroy'])->name('landing.destroy');

        Route::post('editor/upload', [Admin\EditorController::class, 'upload'])->name('editor.upload');

        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::delete('products/{product}/images/{image}', [Admin\ProductController::class, 'destroyImage'])->name('products.images.destroy');
        Route::post('products/{product}/images/{image}/cover', [Admin\ProductController::class, 'makeCover'])->name('products.images.cover');
        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::resource('sliders', Admin\SliderController::class)->except('show');
        Route::resource('coupons', Admin\CouponController::class)->except('show');
        Route::post('dealers/system', [Admin\DealerController::class, 'toggleSystem'])->name('dealers.system');
        Route::get('dealer-applications/{dealerApplication}/file/{document}', [Admin\DealerApplicationController::class, 'file'])->name('dealer-applications.file');
        Route::resource('dealer-applications', Admin\DealerApplicationController::class)->only(['index', 'show', 'update', 'destroy'])->parameters(['dealer-applications' => 'dealerApplication']);
        Route::resource('dealers', Admin\DealerController::class)->except('show');
        Route::resource('gallery', Admin\GalleryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('notices', Admin\NoticeController::class)->except('show');
        Route::resource('jobs', Admin\JobPostController::class)->except('show');
        Route::get('applications/{application}/cv', [Admin\JobApplicationController::class, 'cv'])->name('applications.cv');
        Route::post('applications/{application}/resend', [Admin\JobApplicationController::class, 'resend'])->name('applications.resend');
        Route::resource('applications', Admin\JobApplicationController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::post('settings/mail/test', [Admin\SettingController::class, 'testMail'])->name('settings.mail-test');
        Route::post('settings/prices/toggle', [Admin\SettingController::class, 'togglePrices'])->name('settings.prices');
        Route::resource('users', Admin\UserController::class)->except('show');

        Route::get('product-customers', [Admin\ProductCustomerController::class, 'index'])->name('product-customers.index');
        Route::get('product-customers/export', [Admin\ProductCustomerController::class, 'export'])->name('product-customers.export');

        Route::get('customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/{customer}', [Admin\CustomerController::class, 'show'])->name('customers.show');
        Route::post('customers/{customer}/toggle', [Admin\CustomerController::class, 'toggle'])->name('customers.toggle');

        Route::get('reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
        Route::post('reviews/{review}/toggle', [Admin\ReviewController::class, 'toggle'])->name('reviews.toggle');
        Route::delete('reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('roles', [Admin\RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/create', [Admin\RoleController::class, 'create'])->name('roles.create');
        Route::post('roles', [Admin\RoleController::class, 'store'])->name('roles.store');
        Route::get('roles/{role}/edit', [Admin\RoleController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{role}', [Admin\RoleController::class, 'update'])->name('roles.update');
        Route::delete('roles/{role}', [Admin\RoleController::class, 'destroy'])->name('roles.destroy');

        Route::get('permissions', [Admin\PermissionController::class, 'index'])->name('permissions.index');
        Route::post('permissions', [Admin\PermissionController::class, 'store'])->name('permissions.store');
        Route::put('permissions/{permission}', [Admin\PermissionController::class, 'update'])->name('permissions.update');
        Route::delete('permissions/{permission}', [Admin\PermissionController::class, 'destroy'])->name('permissions.destroy');

        Route::get('ip-block', [Admin\BlockController::class, 'index'])->name('blocks.index');
        Route::post('ip-block', [Admin\BlockController::class, 'store'])->name('blocks.store');
        Route::delete('ip-block/{block}', [Admin\BlockController::class, 'destroy'])->name('blocks.destroy');

        Route::get('pages', [Admin\PageAdminController::class, 'index'])->name('pages.index');
        Route::get('pages/create', [Admin\PageAdminController::class, 'create'])->name('pages.create');
        Route::post('pages', [Admin\PageAdminController::class, 'store'])->name('pages.store');
        Route::get('pages/{page}/edit', [Admin\PageAdminController::class, 'edit'])->name('pages.edit');
        Route::put('pages/{page}', [Admin\PageAdminController::class, 'update'])->name('pages.update');
        Route::delete('pages/{page}', [Admin\PageAdminController::class, 'destroy'])->name('pages.destroy');

        Route::get('settings/{section?}', [Admin\SettingController::class, 'section'])->name('settings');
        Route::post('settings/{section}', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('call-center', [Admin\CallCenterController::class, 'index'])->name('call-center.index');
        Route::post('call-center/assign', [Admin\CallCenterController::class, 'assign'])->name('call-center.assign');
        Route::post('call-center/unassign', [Admin\CallCenterController::class, 'unassign'])->name('call-center.unassign');
        Route::post('call-center/orders/{order}/assign', [Admin\CallCenterController::class, 'assignSingle'])->name('call-center.assign-single');

        Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports');
    });
});
