<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Include admin routes
require __DIR__.'/admin.php';

// Home Page
Route::get('/', function () {
    return view('home');
})->name('home');

// Products Routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Category Routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// Special Routes (Sale & New Arrivals)
Route::get('/sale', [ProductController::class, 'index'])->name('products.sale');
Route::get('/new-arrivals', [ProductController::class, 'index'])->name('products.new');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('/cart/items', [CartController::class, 'items'])->name('cart.items');

// Checkout Routes
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::get('/checkout/{step}', [CheckoutController::class, 'index'])->name('checkout.step');
Route::post('/checkout/shipping', [CheckoutController::class, 'shipping'])->name('checkout.shipping');
Route::post('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::post('/checkout/summary', [CheckoutController::class, 'summary'])->name('checkout.summary');
Route::post('/checkout/apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.apply-coupon');
Route::post('/checkout/remove-coupon', [CheckoutController::class, 'removeCoupon'])->name('checkout.remove-coupon');
Route::post('/checkout/back', [CheckoutController::class, 'back'])->name('checkout.back');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

// Static Pages
Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/faq', function () {
    return view('pages.faq');
})->name('faq');

Route::get('/blog', function () {
    return view('pages.blog');
})->name('blog');

Route::get('/blog/{slug}', function ($slug) {
    return view('pages.blog-show');
})->name('blog.show');

Route::get('/privacy', function () {
    return view('pages.privacy');
})->name('privacy');

Route::get('/terms', function () {
    return view('pages.terms');
})->name('terms');

Route::get('/shipping', function () {
    return view('pages.shipping');
})->name('shipping');

Route::get('/returns', function () {
    return view('pages.returns');
})->name('returns');

Route::get('/size-guide', function () {
    return view('pages.size-guide');
})->name('size-guide');

Route::get('/cookies', function () {
    return view('pages.cookies');
})->name('cookies');

// User Account Routes
Route::get('/account', function () {
    return view('account.index');
})->name('account');

// Dashboard - requires authentication (redirects to account)
Route::get('/dashboard', function () {
    return redirect()->route('account');
})->middleware(['auth', 'verified'])->name('dashboard');

// Wishlist Routes (require authentication)
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist')->middleware('auth');
Route::get('/wishlist/count', [WishlistController::class, 'count'])->name('wishlist.count')->middleware('auth');

// Product Reviews Routes
Route::get('/products/{productId}/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/products/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::get('/my-reviews', [ReviewController::class, 'userReviews'])->name('reviews.user')->middleware('auth');

// Order Tracking Routes
Route::get('/track-order', [OrderTrackingController::class, 'show'])->name('orders.track');
Route::post('/track-order', [OrderTrackingController::class, 'track'])->name('orders.track.post');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Order History Routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('/orders/{order}/payment', [OrderController::class, 'updatePaymentStatus'])->name('orders.update-payment');
    
    // Stripe Payment Routes
    Route::post('/payment/initialize', [PaymentController::class, 'initialize'])->name('payment.initialize');
    Route::post('/payment/complete', [PaymentController::class, 'complete'])->name('payment.complete');
    Route::post('/payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');
    Route::post('/payment/retry/{order}', [PaymentController::class, 'retry'])->name('payment.retry');
    Route::get('/payment/page/{order}', [PaymentController::class, 'page'])->name('payment.page');
    Route::get('/payment/return', [PaymentController::class, 'return'])->name('payment.return');
});

// Stripe Webhook (no auth required)
Route::post('/webhook/stripe', [PaymentController::class, 'webhook'])->name('webhook.stripe');

// Authenticated routes for wishlist and reviews
Route::middleware('auth')->group(function () {
    // Wishlist Actions
    Route::post('/wishlist/add', [WishlistController::class, 'store'])->name('wishlist.add');
    Route::post('/wishlist/remove/{productId}', [WishlistController::class, 'destroy'])->name('wishlist.remove');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/wishlist/check', [WishlistController::class, 'check'])->name('wishlist.check');
    Route::post('/wishlist/clear', [WishlistController::class, 'clear'])->name('wishlist.clear');
    
    // Review Actions
    Route::patch('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/reviews/{review}/helpful', [ReviewController::class, 'helpful'])->name('reviews.helpful');
    Route::post('/reviews/{review}/report', [ReviewController::class, 'report'])->name('reviews.report');
});

require __DIR__.'/auth.php';
