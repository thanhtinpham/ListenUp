<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    /**
     * [Đăng ký các dịch vụ hệ thống]
     * Đăng ký bất kỳ dịch vụ ứng dụng nào vào Container dịch vụ của Laravel.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    /**
     * [Khởi tạo các dịch vụ hệ thống]
     * Khởi chạy bất kỳ dịch vụ ứng dụng nào. Cụ thể: cấu hình chia sẻ biến toàn cục (danh sách cấp độ và chủ đề) cho tất cả các view render.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            static $levels = null;
            static $topics = null;
            
            if ($levels === null) {
                if (app()->runningInConsole()) {
                    $levels = collect();
                    $topics = collect();
                } else {
                    $levels = \App\Models\Capdonghe::all();
                    $topics = \App\Models\Chude::all();
                }
            }
            
            $view->with('all_levels', $levels);
            $view->with('all_topics', $topics);
        });
    }

}