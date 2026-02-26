<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BrandsController;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\CartsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ReviewsController;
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

Route::get('/', function () {
    return redirect()->route('home.index');
});

Route::prefix('')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home.index');

    Route::get('/cars', [CarsController::class, 'index'])->name('car.index');
    Route::get('/cars/search/', [CarsController::class, 'search'])->name('car.search');

    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/services', [HomeController::class, 'services'])->name('services');
    Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
    Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::get('/car-detail/{car_id}', [HomeController::class, 'car_detail'])->name('car-detail');
    Route::post('/cars/{car_id}/reviews', [ReviewsController::class, 'store'])->name('reviews.store')->middleware('my_auth');

    Route::prefix('/account')->group(function () {
        Route::get('/login', [AccountController::class, 'login'])->name('account.login');
        Route::post('/login', [AccountController::class, 'post_login']);
        Route::get('/logout', [AccountController::class, 'logout'])->name('account.logout');

        Route::get('/signup', [AccountController::class, 'signup'])->name('account.signup');
        Route::post('/signup', [AccountController::class, 'post_signup']);

        Route::get('/profile', [CustomersController::class, 'index'])->name('profile.index')->middleware('my_auth');
        Route::post('/profile/update', [CustomersController::class, 'update'])->name('profile.update')->middleware('my_auth');

        Route::get('/change-password', [CustomersController::class, 'change_password'])->name('account.change_password');
        Route::post('/change-password', [CustomersController::class, 'post_change_password']);

        Route::get('/forgot-password', [CustomersController::class, 'forgot_password'])->name('account.forgot_password');
        Route::post('/forgot-password', [CustomersController::class, 'post_forgot_password']);

        Route::get('/reset-password/{token}', [CustomersController::class, 'reset_password'])->name('account.reset_password');
        Route::post('/reset-password/{token}', [CustomersController::class, 'post_reset_password']);
    });

    Route::prefix('/cart')->group(function () {
        Route::get('', [CartsController::class, 'index'])->name('cart.index')->middleware('my_auth');
        Route::get('/add/{car}', [CartsController::class, 'add'])->name('cart.add')->middleware('my_auth');
        Route::get('/add09/{car}', [CartsController::class, 'add09'])->name('cart.add09')->middleware('my_auth');
        Route::get('/update/{car}', [CartsController::class, 'update'])->name('cart.update')->middleware('my_auth');
        Route::get('/delete/{car}', [CartsController::class, 'delete'])->name('cart.delete')->middleware('my_auth');
        Route::get('/clear', [CartsController::class, 'clear'])->name('cart.clear')->middleware('my_auth');
    });

    Route::group(['prefix' => 'order', 'middleware' => 'my_auth'], function () {
        Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('order.checkout');
        Route::get('/terms', [CheckoutController::class, 'terms'])->name('order.terms');
        Route::get('/history', [CheckoutController::class, 'history'])->name('order.history');
        Route::get('/detail/{order}', [CheckoutController::class, 'detail'])->name('order.detail');
        Route::post('/checkout', [CheckoutController::class, 'post_checkout']);

        Route::get('/verify/{token}', [CheckoutController::class, 'verify'])->name('order.verify');
    });
});
// ----------------------------------Admin---------------------------------------------
Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'check_login']);

Route::get('/admin/register', [AdminController::class, 'register'])->name('admin.register');
Route::post('/admin/register', [AdminController::class, 'check_register']);

Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/api/get-chart-data', [AdminController::class, 'getChartData']);
    Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::get('/car', [CarsController::class, 'car'])->name('admin.car.index');
    Route::get('/car/create/{id?}', [CarsController::class, 'create'])->name('admin.car.create');
    Route::post('/car/store/{id?}', [CarsController::class, 'store'])->name('admin.car.store');
    Route::get('/car/destroy/{id}', [CarsController::class, 'destroy'])->name('admin.car.destroy');
    Route::get('/car/search', [CarsController::class, 'search_car'])->name('admin.car.search');

    Route::get('/brand', [BrandsController::class, 'index'])->name('admin.brandcar.index');
    Route::get('/brand/create/{id?}', [BrandsController::class, 'create'])->name('admin.brandcar.create');
    Route::post('/brand/store/{id?}', [BrandsController::class, 'store'])->name('admin.brandcar.store');
    Route::get('/brand/destroy/{id}', [BrandsController::class, 'destroy'])->name('admin.brandcar.destroy');
    Route::get('/brand/search', [BrandsController::class, 'search_brand'])->name('admin.brandcar.search');

    Route::get('/category', [CategoriesController::class, 'index'])->name('admin.category.index');
    Route::get('/category/create/{id?}', [CategoriesController::class, 'create'])->name('admin.category.create');
    Route::post('/category/store/{id?}', [CategoriesController::class, 'store'])->name('admin.category.store');
    Route::get('/category/destroy/{id}', [CategoriesController::class, 'destroy'])->name('admin.category.destroy');
    Route::get('/category/search', [CategoriesController::class, 'search_category'])->name('admin.category.search');

    Route::get('/color', [ColorController::class, 'index'])->name('admin.color.index');
    Route::get('/color/create/{id?}', [ColorController::class, 'create'])->name('admin.color.create');
    Route::post('/color/store/{id?}', [ColorController::class, 'store'])->name('admin.color.store');
    Route::get('/color/destroy/{id}', [ColorController::class, 'destroy'])->name('admin.color.destroy');
    Route::get('/color/search', [ColorController::class, 'search_color'])->name('admin.color.search');

    Route::get('/customer', [CustomersController::class, 'customer'])->name('admin.customer.index');
    Route::get('/customer/create/{id?}', [CustomersController::class, 'create'])->name('admin.customer.create');
    Route::post('/customer/store/{id?}', [CustomersController::class, 'store'])->name('admin.customer.store');
    Route::get('/customer/destroy/{id}', [CustomersController::class, 'destroy'])->name('admin.customer.destroy');
    Route::get('/customer/search', [CustomersController::class, 'search_customer'])->name('admin.customer.search');

    Route::get('/order', [OrdersController::class, 'index'])->name('admin.order.index');
    Route::get('/order/create/{id?}', [OrdersController::class, 'create'])->name('admin.order.create');
    Route::post('/order/store/{id?}', [OrdersController::class, 'store'])->name('admin.order.store');
    Route::get('/order/destroy/{id}', [OrdersController::class, 'destroy'])->name('admin.order.destroy');
    Route::get('/order/search', [OrdersController::class, 'search_order'])->name('admin.order.search');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('admin.inventory.index');
    Route::get('/inventory/create/{id?}', [InventoryController::class, 'create'])->name('admin.inventory.create');
    Route::post('/inventory/store/{id?}', [InventoryController::class, 'store'])->name('admin.inventory.store');
    Route::get('/inventory/destroy/{id}', [InventoryController::class, 'destroy'])->name('admin.inventory.destroy');
    Route::get('/inventory/search', [InventoryController::class, 'search_inventory'])->name('admin.inventory.search');
    Route::get('/api/check-stock', [InventoryController::class, 'checkStockAjax']);
});
