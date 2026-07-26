<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    /**
     * [Hiển thị giao diện Đăng ký]
     * Trả về view chứa form đăng ký tài khoản mới cho học viên.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * [Xử lý Đăng ký tài khoản]
     * Xác thực thông tin đầu vào (tên, email duy nhất, độ dài mật khẩu và mật khẩu xác nhận), tạo một người dùng mới với mã người dùng tự sinh ngẫu nhiên, tự động đăng nhập người dùng vừa tạo và chuyển hướng tới trang cá nhân (dashboard).
     */
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:user,Email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.unique' => 'Email này đã được sử dụng. Vui lòng đăng nhập hoặc dùng email khác.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.'
        ]);

        do {
            $userID = 'US' . strtoupper(Str::random(8));
        } while (User::where('UserID', $userID)->exists());

        $user = User::create([
            'UserID' => $userID,
            'UserName' => $request->username,
            'Email' => $request->email,
            'Password' => Hash::make($request->password),
            'Role' => 'user',
            'Status' => 'active',
            'CreatedAt' => now()
        ]);

        Auth::login($user);

        return redirect()->route('user.dashboard');
    }
}
