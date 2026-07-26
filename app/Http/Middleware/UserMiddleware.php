<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    /**
     * [Xử lý kiểm tra quyền Học viên/Người dùng]
     * Xác thực xem người dùng đã đăng nhập chưa và có vai trò học viên hoặc admin hợp lệ hay không. Nếu không hợp lệ, chuyển hướng về trang chủ kèm thông báo lỗi.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || (!Auth::user()->isUser() && !Auth::user()->isAdmin())) {
            return redirect('/')->with('error', 'Bạn không có quyền truy cập trang này.');
        }

        return $next($request);
    }
}