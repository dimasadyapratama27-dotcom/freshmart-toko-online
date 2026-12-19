<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Fungsi bantu global (rp(), setting(), icon_svg(), dll.)
        require_once app_path('Support/helpers.php');
    }

    public function boot(): void
    {
        date_default_timezone_set(config('kmp.timezone', 'Asia/Jakarta'));
        Carbon::setLocale('id');

        // Jumlah isi keranjang untuk badge di header/tabbar.
        View::composer('*', function ($view) {
            $view->with('cartCount', array_sum((array) session('cart', [])));
        });
    }
}
