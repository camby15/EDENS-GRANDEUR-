<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes(['register'=>false]);

Route::get('user/login',[\App\Http\Controllers\Store\FrontendController::class, 'login'])->name('login.form');
Route::post('user/login',[\App\Http\Controllers\Store\FrontendController::class, 'loginSubmit'])->name('login.submit');
Route::get('user/logout',[\App\Http\Controllers\Store\FrontendController::class, 'logout'])->name('user.logout');

Route::get('user/register',[\App\Http\Controllers\Store\FrontendController::class, 'register'])->name('register.form');
Route::post('user/register',[\App\Http\Controllers\Store\FrontendController::class, 'registerSubmit'])->name('register.submit');
// Reset password
Route::post('password-reset', [\App\Http\Controllers\Store\FrontendController::class, 'showResetForm'])->name('password.reset.submit'); 
// Socialite 
Route::get('login/{provider}/', [\App\Http\Controllers\Auth\LoginController::class, 'redirect'])->name('login.redirect');
Route::get('login/{provider}/callback/', [\App\Http\Controllers\Auth\LoginController::class, 'Callback'])->name('login.callback');

Route::get('/',[\App\Http\Controllers\Store\FrontendController::class, 'home'])->name('home');

// Frontend Routes
Route::get('/home', [\App\Http\Controllers\Store\FrontendController::class, 'index']);
Route::get('/about-us',[\App\Http\Controllers\Store\FrontendController::class, 'aboutUs'])->name('about-us');
Route::get('/contact',[\App\Http\Controllers\Store\FrontendController::class, 'contact'])->name('contact');
Route::post('/contact/message',[\App\Http\Controllers\Store\MessageController::class, 'store'])->name('contact.store');
Route::get('product-detail/{slug}',[\App\Http\Controllers\Store\FrontendController::class, 'productDetail'])->name('product-detail');
Route::post('/product/search',[\App\Http\Controllers\Store\FrontendController::class, 'productSearch'])->name('product.search');
Route::get('/product-cat/{slug}',[\App\Http\Controllers\Store\FrontendController::class, 'productCat'])->name('product-cat');
Route::get('/product-sub-cat/{slug}/{sub_slug}',[\App\Http\Controllers\Store\FrontendController::class, 'productSubCat'])->name('product-sub-cat');
Route::get('/product-brand/{slug}',[\App\Http\Controllers\Store\FrontendController::class, 'productBrand'])->name('product-brand');
// Cart section
Route::get('/add-to-cart/{slug}',[\App\Http\Controllers\Store\CartController::class, 'addToCart'])->name('add-to-cart')->middleware('user');
Route::post('/add-to-cart',[\App\Http\Controllers\Store\CartController::class, 'singleAddToCart'])->name('single-add-to-cart')->middleware('user');
Route::get('cart-delete/{id}',[\App\Http\Controllers\Store\CartController::class, 'cartDelete'])->name('cart-delete');
Route::post('cart-update',[\App\Http\Controllers\Store\CartController::class, 'cartUpdate'])->name('cart.update');

Route::get('/cart',function(){
    return view('frontend.pages.cart');
})->name('cart');
Route::get('/checkout',[\App\Http\Controllers\Store\CartController::class, 'checkout'])->name('checkout')->middleware('user');
// Wishlist
Route::get('/wishlist',function(){
    return view('frontend.pages.wishlist');
})->name('wishlist');
Route::get('/wishlist/{slug}',[\App\Http\Controllers\Store\WishlistController::class, 'wishlist'])->name('add-to-wishlist')->middleware('user');
Route::get('wishlist-delete/{id}',[\App\Http\Controllers\Store\WishlistController::class, 'wishlistDelete'])->name('wishlist-delete');
Route::post('cart/order',[\App\Http\Controllers\Store\OrderController::class, 'store'])->name('cart.order');
Route::get('order/pdf/{id}',[\App\Http\Controllers\Store\OrderController::class, 'pdf'])->name('order.pdf');
Route::get('/income',[\App\Http\Controllers\Sales\OrderController::class, 'incomeChart'])->name('product.order.income');
// Route::get('/user/chart',[\App\Http\Controllers\Administration\AdminController::class, 'userPieChart'])->name('user.piechart');
Route::get('/product-grids',[\App\Http\Controllers\Store\FrontendController::class, 'productGrids'])->name('product-grids');
Route::get('/product-lists',[\App\Http\Controllers\Store\FrontendController::class, 'productLists'])->name('product-lists');
Route::match(['get','post'],'/filter',[\App\Http\Controllers\Store\FrontendController::class, 'productFilter'])->name('shop.filter');
// Order Track
Route::get('/product/track',[\App\Http\Controllers\Store\OrderController::class, 'orderTrack'])->name('order.track');
Route::post('product/track/order',[\App\Http\Controllers\Store\OrderController::class, 'productTrackOrder'])->name('product.track.order');
// Blog
Route::get('/blog',[\App\Http\Controllers\Store\FrontendController::class, 'blog'])->name('blog');
Route::get('/blog-detail/{slug}',[\App\Http\Controllers\Store\FrontendController::class, 'blogDetail'])->name('blog.detail');
Route::get('/blog/search',[\App\Http\Controllers\Store\FrontendController::class, 'blogSearch'])->name('blog.search');
Route::post('/blog/filter',[\App\Http\Controllers\Store\FrontendController::class, 'blogFilter'])->name('blog.filter');
Route::get('blog-cat/{slug}',[\App\Http\Controllers\Store\FrontendController::class, 'blogByCategory'])->name('blog.category');
Route::get('blog-tag/{slug}',[\App\Http\Controllers\Store\FrontendController::class, 'blogByTag'])->name('blog.tag');

// NewsLetter
Route::post('/subscribe',[\App\Http\Controllers\Store\FrontendController::class, 'subscribe'])->name('subscribe');

// Product Review
Route::resource('/review', \App\Http\Controllers\Administration\ProductReviewController::class)->except(['store']);
Route::post('product/{slug}/review',[\App\Http\Controllers\Store\ProductReviewController::class, 'store'])->name('review.store');

// Post Comment 
Route::post('post/{slug}/comment',[\App\Http\Controllers\Store\PostCommentController::class, 'store'])->name('post-comment.store');
Route::resource('/comment', \App\Http\Controllers\Homepage\PostCommentController::class)->except(['store']);
// Coupon
Route::post('/coupon-store',[\App\Http\Controllers\Store\CouponController::class, 'couponStore'])->name('coupon-store');
// Payment
Route::get('payment', [\App\Http\Controllers\Store\PaypalController::class, 'payment'])->name('payment');
Route::get('cancel', [\App\Http\Controllers\Store\PaypalController::class, 'cancel'])->name('payment.cancel');
Route::get('payment/success', [\App\Http\Controllers\Store\PaypalController::class, 'success'])->name('payment.success');



// Backend section start

Route::group(['prefix'=>'/admin','middleware'=>['auth','admin']],function(){
    Route::get('/',[\App\Http\Controllers\Administration\AdminController::class, 'index'])->name('admin');
    Route::get('/file-manager',function(){
        return view('backend.layouts.file-manager');
    })->name('file-manager');
    // user route
    Route::resource('users', \App\Http\Controllers\Administration\UsersController::class);
    // Banner
    Route::resource('banner', \App\Http\Controllers\Homepage\BannerController::class);
    // Brand
    Route::resource('brand', \App\Http\Controllers\Catalog\BrandController::class);
    // Profile
    Route::get('/profile',[\App\Http\Controllers\Administration\AdminController::class, 'profile'])->name('admin-profile');
    Route::post('/profile/{id}',[\App\Http\Controllers\Administration\AdminController::class, 'profileUpdate'])->name('profile-update');
    // Category
    Route::resource('/category', \App\Http\Controllers\Catalog\CategoryController::class);
    // Product
    Route::resource('/product', \App\Http\Controllers\Catalog\ProductController::class);
    // Ajax for sub category
    Route::post('/category/{id}/child',[\App\Http\Controllers\Catalog\CategoryController::class, 'getChildByParent']);
    // POST category
    Route::resource('/post-category', \App\Http\Controllers\Homepage\PostCategoryController::class);
    // Post tag
    Route::resource('/post-tag', \App\Http\Controllers\Homepage\PostTagController::class);
    // Post
    Route::resource('/post', \App\Http\Controllers\Homepage\PostController::class);
    // Message
    Route::resource('/message', \App\Http\Controllers\Administration\MessageController::class)->except(['store']);
    Route::get('/message/five',[\App\Http\Controllers\Administration\MessageController::class, 'messageFive'])->name('messages.five');

    // Order
    Route::resource('/order', \App\Http\Controllers\Sales\OrderController::class)->except(['store']);
    // Shipping
    Route::resource('/shipping', \App\Http\Controllers\Sales\ShippingController::class);
    // Coupon
    Route::resource('/coupon', \App\Http\Controllers\Sales\CouponController::class);
    // Settings
    Route::get('settings',[\App\Http\Controllers\Administration\AdminController::class, 'settings'])->name('settings');
    Route::post('setting/update',[\App\Http\Controllers\Administration\AdminController::class, 'settingsUpdate'])->name('settings.update');

    // Notification
    Route::get('/notification/{id}',[\App\Http\Controllers\Administration\NotificationController::class, 'show'])->name('admin.notification');
    Route::get('/notifications',[\App\Http\Controllers\Administration\NotificationController::class, 'index'])->name('all.notification');
    Route::delete('/notification/{id}',[\App\Http\Controllers\Administration\NotificationController::class, 'delete'])->name('notification.delete');
    // Password Change
    Route::get('change-password', [\App\Http\Controllers\Administration\AdminController::class, 'changePassword'])->name('change.password.form');
    Route::post('change-password', [\App\Http\Controllers\Administration\AdminController::class, 'changPasswordStore'])->name('change.password');
});





// User section start
Route::group(['prefix'=>'/user','middleware'=>['user']],function(){
    Route::get('/',[\App\Http\Controllers\Store\HomeController::class, 'index'])->name('user');
     // Profile
     Route::get('/profile',[\App\Http\Controllers\Store\HomeController::class, 'profile'])->name('user-profile');
     Route::post('/profile/{id}',[\App\Http\Controllers\Store\HomeController::class, 'profileUpdate'])->name('user-profile-update');
    //  Order
    Route::get('/order',[\App\Http\Controllers\Store\HomeController::class, 'orderIndex'])->name('user.order.index');
    Route::get('/order/show/{id}',[\App\Http\Controllers\Store\HomeController::class, 'orderShow'])->name('user.order.show');
    Route::delete('/order/delete/{id}',[\App\Http\Controllers\Store\HomeController::class, 'userOrderDelete'])->name('user.order.delete');
    // Product Review
    Route::get('/user-review',[\App\Http\Controllers\Store\HomeController::class, 'productReviewIndex'])->name('user.productreview.index');
    Route::delete('/user-review/delete/{id}',[\App\Http\Controllers\Store\HomeController::class, 'productReviewDelete'])->name('user.productreview.delete');
    Route::get('/user-review/edit/{id}',[\App\Http\Controllers\Store\HomeController::class, 'productReviewEdit'])->name('user.productreview.edit');
    Route::patch('/user-review/update/{id}',[\App\Http\Controllers\Store\HomeController::class, 'productReviewUpdate'])->name('user.productreview.update');
    
    // Post comment
    Route::get('user-post/comment',[\App\Http\Controllers\Store\HomeController::class, 'userComment'])->name('user.post-comment.index');
    Route::delete('user-post/comment/delete/{id}',[\App\Http\Controllers\Store\HomeController::class, 'userCommentDelete'])->name('user.post-comment.delete');
    Route::get('user-post/comment/edit/{id}',[\App\Http\Controllers\Store\HomeController::class, 'userCommentEdit'])->name('user.post-comment.edit');
    Route::patch('user-post/comment/udpate/{id}',[\App\Http\Controllers\Store\HomeController::class, 'userCommentUpdate'])->name('user.post-comment.update');
    
    // Password Change
    Route::get('change-password', [\App\Http\Controllers\Store\HomeController::class, 'changePassword'])->name('user.change.password.form');
    Route::post('change-password', [\App\Http\Controllers\Store\HomeController::class, 'changPasswordStore'])->name('change.password');

});

Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
});
