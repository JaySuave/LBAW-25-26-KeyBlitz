<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KeyController;
use App\Http\Controllers\KeyReportController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ReviewController;

use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;

use App\Http\Controllers\SellerProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\BackController;
use App\Http\Controllers\SellerSalesController;
use App\Http\Controllers\ReportController;






use App\Models\SellerProfile;
use Illuminate\Support\Facades\Route;


// Rotas Públicas
Route::get('/back', [BackController::class, 'back'])->name('back');

Route::get('/', [HomeController::class, 'index'])->name('home');

// Static pages
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/faq', 'pages.faq')->name('faq');
Route::view('/about', 'pages.aboutus')->name('about');

// Autenticação - Guest (Só quem não está logado pode ver)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Password reset (allow access even when authenticated)
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->name('password.request');

Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->name('password.email');

Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->name('password.reset');

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->name('password.update');

// Autenticação - Auth (Só quem está logado pode ver)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{listing}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{listing}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Access keys (owned game keys)
    Route::get('/my/keys', [KeyController::class, 'index'])->name('buyer.keys');
    Route::post('/my/keys/report', [KeyReportController::class, 'store'])->name('buyer.keys.report');

    // Purchase History
    Route::get('/my/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/my/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::post('/wishlist/remove/{game}', [WishlistController::class, 'remove'])->name('wishlist.remove');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read.one');
    Route::post('/notifications/read', [NotificationController::class, 'markAllRead'])->name('notifications.read');
    Route::get('/notifications/unread', [NotificationController::class, 'unreadSummary'])->name('notifications.unread');

    // Report
    Route::get('/report/create', [ReportController::class, 'create'])->name('report.create');
    Route::post('/report', [ReportController::class, 'store'])->name('report.store');

    // Seller
    Route::post('/profile/become-seller', [SellerProfileController::class, 'store'])->name('seller.create');

});

//games 

Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');

//cart


//listing 

Route::middleware(['auth'])->group(function () {


    // Create listing form
    Route::get('/listing/create', [ListingController::class, 'create'])
        ->name('listings.create');


    // Store new listing
    Route::post('/listing', [ListingController::class, 'store'])
        ->name('listings.store');


    // View seller listings
    Route::get('/seller/listings', [ListingController::class, 'myListings'])
        ->name('listing.mine');

    // Edit form
    Route::get('/listing/{id}/edit', [ListingController::class, 'edit'])
        ->name('listing.edit');

    // Update listing
    Route::post('/listing/{id}/update', [ListingController::class, 'update'])
        ->name('listing.update');

    // Delete listing
    Route::delete('/listing/{id}', [ListingController::class, 'destroy'])
        ->name('listing.destroy');
});
//Admin middleware
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {

    //managing users

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/approve-seller', [UserController::class, 'approveSeller'])->name('users.approveSeller');
    Route::post('/users/{user}/reject-seller', [UserController::class, 'rejectSeller'])->name('users.rejectSeller');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    //managing categories

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    //managing orders

    Route::get('/orders/search', [AdminOrderController::class, 'search'])->name('orders.search');
    Route::get('/orders/statistics', [AdminOrderController::class, 'statistics'])->name('orders.statistics');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/edit', [AdminOrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

    // reports
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [\App\Http\Controllers\Admin\ReportController::class, 'show'])->name('reports.show');
    Route::put('/reports/{report}', [\App\Http\Controllers\Admin\ReportController::class, 'update'])->name('reports.update');
    Route::post('/reports/{report}/close-listing', [\App\Http\Controllers\Admin\ReportController::class, 'closeListing'])->name('reports.closeListing');

    // reviews moderation
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');


});

//Seller profile 
Route::middleware(['auth'])->group(function () {

    Route::get('/seller/sales', [SellerSalesController::class, 'index'])->name('seller.sales');
    Route::get('/seller/{id}', [SellerProfileController::class, 'show'])->name('seller.profile');

    // Create listing routes
});
//reviews
Route::middleware('auth')->group(function () {
    Route::get('reviews/create/{gameId}', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('reviews/{gameId}/store', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

});
