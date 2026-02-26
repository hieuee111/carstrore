<?php

namespace App\Providers;

use App\Models\Cars;
use App\Models\Carts;
use App\Models\Inventory;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        view()->composer('*', function ($view) {

            $carts = Carts::where('customer_id', auth('account')->id())->get();
            $totalAmount = $carts->sum(function ($cart) {
                return $cart->quantity * $cart->price;
            });
            $lowStockProducts = Inventory::where('quantity', '<', 5)->get();

            // Nếu có sản phẩm cần cảnh báo
            $notification = null;
            if ($lowStockProducts->isNotEmpty()) {
                $notification = 'Cảnh báo: Một số sản phẩm có số lượng tồn kho thấp!';
            }
            $view->with(compact('carts', 'totalAmount', 'lowStockProducts', 'notification'));
        });
        // Paginator::useBootstrap();
        Paginator::defaultView('vendor.pagination.custom');
    }
}
