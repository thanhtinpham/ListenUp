<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    /**
     * [Khởi tạo các dịch vụ Xác thực / Phân quyền]
     * Đăng ký bất kỳ dịch vụ xác thực, phân quyền hoặc cổng bảo mật (Gate) nào của ứng dụng.
     */
    public function boot(): void
    {
        //
    }
}