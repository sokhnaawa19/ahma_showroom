<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/* ───────── Boutique ───────── */
Route::get('/', HomeController::class)->name('home');

Route::get('/produits', [ProductController::class, 'index'])->name('products.index');
Route::get('/produits/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/budget', BudgetController::class)->name('budget');

Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier', [CartController::class, 'add'])->name('cart.add');
Route::post('/panier/code', [CartController::class, 'coupon'])->middleware('throttle:15,1')->name('cart.coupon');
Route::post('/produits/{product}/alerte', [WishlistController::class, 'alert'])->middleware('throttle:6,1')->name('stock.alert');
Route::patch('/panier/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/panier/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/commande', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/commande', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/commande/{order}/merci', [CheckoutController::class, 'done'])->name('checkout.done');

Route::get('/commande/{order}/facture', InvoiceController::class)->name('invoice');

Route::get('/suivi', [TrackingController::class, 'show'])->name('tracking');
Route::post('/suivi', [TrackingController::class, 'find'])->middleware('throttle:10,1')->name('tracking.find');

Route::get('/epargne-achat', [PageController::class, 'epargne'])->name('epargne');
Route::get('/aide', [PageController::class, 'aide'])->name('aide');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'envoyer'])->middleware('throttle:5,1')->name('contact.send');
Route::get('/verifier-vendeur', [PageController::class, 'vendeur'])->middleware('throttle:30,1')->name('vendeur');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/mentions-legales', [PageController::class, 'mentions'])->name('mentions');
Route::get('/conditions-de-vente', [PageController::class, 'cgv'])->name('cgv');
Route::get('/confidentialite', [PageController::class, 'confidentialite'])->name('confidentialite');

/* ───────── Paiement en ligne ───────── */
Route::post('/paiement/notification/{prestataire}', [PaymentController::class, 'notify'])->name('payment.notify');
Route::post('/paiement/{order}', [PaymentController::class, 'start'])->middleware('throttle:10,1')->name('payment.start');
Route::get('/paiement/retour/{payment}', [PaymentController::class, 'back'])->name('payment.return');

/* ───────── Compte client ───────── */
Route::get('/compte/inscription', [AccountController::class, 'showRegister'])->name('register');
Route::post('/compte/inscription', [AccountController::class, 'register'])->middleware('throttle:6,1')->name('register.submit');
Route::get('/compte/connexion', [AccountController::class, 'showLogin'])->name('login');
Route::post('/compte/connexion', [AccountController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');

Route::middleware('auth')->group(function () {
    Route::get('/compte', [AccountController::class, 'index'])->name('account');
    Route::get('/compte/commandes/{order}', [AccountController::class, 'order'])->name('account.order');
    Route::post('/compte/commandes', [AccountController::class, 'attach'])->middleware('throttle:10,1')->name('account.attach');
    Route::post('/compte/deconnexion', [AccountController::class, 'logout'])->name('logout');
    Route::get('/compte/envies', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/produits/{product}/envie', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/produits/{product}/avis', [ReviewController::class, 'store'])->middleware('throttle:10,1')->name('reviews.store');
});

/* ───────── Référencement ───────── */
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots']);

/* ───────── Administration ───────── */
Route::get('/admin/connexion', [Admin\AuthController::class, 'show'])->name('admin.login');
Route::post('/admin/connexion', [Admin\AuthController::class, 'login'])->middleware('throttle:6,1')->name('admin.login.submit');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/deconnexion', [Admin\AuthController::class, 'logout'])->name('logout');

    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::get('/commandes', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/commandes/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/commandes/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');

    Route::get('/produits', [Admin\ProductController::class, 'index'])->name('products.index');
    Route::get('/produits/nouveau', [Admin\ProductController::class, 'create'])->name('products.create');
    Route::post('/produits', [Admin\ProductController::class, 'store'])->name('products.store');
    Route::get('/produits/{product}/modifier', [Admin\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/produits/{product}', [Admin\ProductController::class, 'update'])->name('products.update');
    Route::delete('/produits/{product}', [Admin\ProductController::class, 'destroy'])->name('products.destroy');
    Route::delete('/produits/{product}/photos/{image}', [Admin\ProductController::class, 'destroyImage'])->name('products.images.destroy');

    Route::get('/affiches', [Admin\BannerController::class, 'index'])->name('banners');
    Route::post('/affiches', [Admin\BannerController::class, 'store'])->name('banners.store');
    Route::patch('/affiches/{banner}', [Admin\BannerController::class, 'toggle'])->name('banners.toggle');
    Route::delete('/affiches/{banner}', [Admin\BannerController::class, 'destroy'])->name('banners.destroy');

    Route::get('/blog', [Admin\PostController::class, 'index'])->name('posts.index');
    Route::get('/blog/nouveau', [Admin\PostController::class, 'create'])->name('posts.create');
    Route::post('/blog', [Admin\PostController::class, 'store'])->name('posts.store');
    Route::get('/blog/{post}/modifier', [Admin\PostController::class, 'edit'])->name('posts.edit');
    Route::put('/blog/{post}', [Admin\PostController::class, 'update'])->name('posts.update');
    Route::delete('/blog/{post}', [Admin\PostController::class, 'destroy'])->name('posts.destroy');

    Route::get('/codes-promo', [Admin\CouponController::class, 'index'])->name('coupons');
    Route::post('/codes-promo', [Admin\CouponController::class, 'store'])->name('coupons.store');
    Route::patch('/codes-promo/{coupon}', [Admin\CouponController::class, 'toggle'])->name('coupons.toggle');
    Route::delete('/codes-promo/{coupon}', [Admin\CouponController::class, 'destroy'])->name('coupons.destroy');

    Route::get('/notes-vocales', [Admin\VoiceNoteController::class, 'index'])->name('voice');
    Route::post('/notes-vocales', [Admin\VoiceNoteController::class, 'store'])->name('voice.store');
    Route::delete('/notes-vocales/{voiceNote}', [Admin\VoiceNoteController::class, 'destroy'])->name('voice.destroy');

    Route::get('/textes', [Admin\SettingController::class, 'edit'])->name('settings');
    Route::put('/textes', [Admin\SettingController::class, 'update'])->name('settings.update');

    Route::get('/avis', [Admin\ReviewController::class, 'index'])->name('reviews');
    Route::patch('/avis/{review}', [Admin\ReviewController::class, 'toggle'])->name('reviews.toggle');
    Route::delete('/avis/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/messages', [Admin\MiscController::class, 'messages'])->name('messages');
    Route::patch('/messages/{message}', [Admin\MiscController::class, 'toggleMessage'])->name('messages.toggle');

    Route::get('/vendeurs', [Admin\MiscController::class, 'sellers'])->name('sellers');
    Route::post('/vendeurs', [Admin\MiscController::class, 'storeSeller'])->name('sellers.store');
    Route::patch('/vendeurs/{seller}', [Admin\MiscController::class, 'toggleSeller'])->name('sellers.toggle');
    Route::delete('/vendeurs/{seller}', [Admin\MiscController::class, 'destroySeller'])->name('sellers.destroy');
});
