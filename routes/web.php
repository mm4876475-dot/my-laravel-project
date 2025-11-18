<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirstController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Section;
use Illuminate\Http\Request;
Auth::routes();
Route::get('/hom',[HomeController::class, 'index'])->name('hom');
Route::get('/about', function () {
    return view('about');
});


Route::post('/subscribe/store', [SubscriberController::class, 'store'])->name('subscribe.store');



Route::get('/', [FirstController::class , 'mainPage']);
// Route::get('/section', [FirstController::class , 'sectionpro']);
Route::get('/product/{secid?}', [FirstController::class, 'getproduct']);
Route::get('/section', [FirstController:: class , 'getsection']);
// Route::get('/reviews', [FirstController:: class , 'Reviews']);
// Route::get('/', [FirstController::class, 'Home']);
// Route::post('/storereviews', [FirstController:: class , 'storeReviews']);
Route::get('/reviews', [FirstController::class, 'Reviews'])->name('reviews');
Route::post('/store-reviews', [FirstController::class, 'storeReviews'])->name('store.reviews');



Route::get('/addproduct', [ProductController::class,'addproduct'])->middleware('auth');
Route::post('/storproduct', [ProductController::class , 'StoreProduct']);
Route::get('/editproduct/{productid?}', [ProductController::class,'EditProduct']);
Route::get('/removeproduct/{productid?}', [ProductController:: class , 'removeProduct']);
Route::post('/search', [ProductController::class, 'search']);
Route::get('/productstable', [ProductController::class, 'ProductsTable'])->middleware(['auth','admin'])
->name('admin.productstable');
Route::get('/addproductimages/{productid}', [ProductController::class, 'AddproductImages']);
Route::get('/removeproductphoto/{imageid?}', [ProductController:: class , 'RemoveProductImage']);
Route::post('/StorProductImages', [ProductController:: class , 'StorProductImages']);
Route::get('/singleproduct/{productid}', [ProductController:: class , 'ShowProduct']);
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/newproducts', [ProductController::class, 'NewProducts']);
Route::get('/topselling', [ProductController::class, 'TopSelling']);










Route::get('/previousorder', [CartController::class, 'PreviousOrder']) ->middleware('auth');
Route::post('/StoreOrder', [CartController::class, 'StoreOrder'])->name('StoreOrder')->middleware('auth');
Route::get('/CompleteOrder', [CartController::class, 'CompleteOrder'])->middleware('auth');
Route::get('/cart', [CartController::class, 'Cart'])->middleware('auth');
Route::post('/addproducttocart/{productid}', [CartController::class , 'AddProductToCart']);
Route::delete('/cart/remove-one/{id}', [CartController::class ,'RemoveOne']);
Route::delete('/cart/remove-all/{id}', [CartController::class ,'RemoveAll']);






Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });
});




// admin
// Route::get('/admin/subscribers', [AdminController::class, 'subscribers'])
//     ->name('admin.subscribers');   // ← ده الراوت اللي بيفتح الصفحة

// Route::post('/admin/subscribers', [AdminController::class, 'storeSubscriber'])
//     ->name('admin.subscribers.store'); // ← ده للحفظ في قاعدة البيانات

// Route::delete('/admin/subscribers/{id}', [AdminController::class, 'deleteSubscriber'])
//     ->name('admin.subscribers.delete');


// عرض المستخدمين
Route::get('/admin/users', [AdminController::class, 'Users'])->name('admin.users');

// إضافة مستخدم
Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');

// حذف مستخدم
Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

//orders
//  عرض الاوردرات
Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
// حذف الاوردر 
Route::delete('/admin/orders/{id}', [AdminController::class, 'deleteOrder'])->name('admin.orders.delete');



//order_details
//  عرض الاوردرات

Route::get('/admin/order-details', [AdminController::class, 'orderDetails'])->name('admin.order.details');
// حذف عنصر من order_details
Route::delete('/admin/order-details/{id}', [AdminController::class, 'deleteOrderDetail'])->name('admin.order.details.delete');



// عرض الأقسام
Route::get('/admin/sections', [AdminController::class, 'sections'])->name('admin.sections');

// حذف قسم
Route::delete('/admin/sections/{id}', [AdminController::class, 'deleteSection'])->name('admin.sections.delete');

// إضافة قسم جديد (صفحة الفورم)
Route::get('/admin/sections/create', [AdminController::class, 'createSection'])->name('admin.sections.create');

// حفظ قسم جديد
Route::post('/admin/sections', [AdminController::class, 'storeSection'])->name('admin.sections.store');     

