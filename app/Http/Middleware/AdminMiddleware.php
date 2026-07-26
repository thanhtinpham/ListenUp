<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * [Xử lý kiểm tra quyền Admin]
     * Xác thực xem người dùng đã đăng nhập chưa và có phải là Admin hay không. Nếu không hợp lệ, chuyển hướng về trang chủ kèm thông báo lỗi.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return redirect('/')->with('error', 'Bạn không có quyền truy cập trang này.');
        }

        return $next($request);
    }
}