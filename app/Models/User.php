<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'UserID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = null; // No UpdatedAt in SQL, or we can add it later

    protected $fillable = [
        'UserID',
        'UserName',
        'Email',
        'google_id',
        'Password',
        'Role',
        'Status',
        'CreatedAt',
        'LastLoginAt',
        'AnhDaiDien',
        'SDT',
        'GioiTinh',
        'NgaySinh',
        'TongDiem',
        'DiemMan',
        'Vien',
        'preferred_accent',
        'preferred_speed',
        'learning_goal',
        'current_level',
        'favorite_topic',
        'daily_target_time'
    ];

    protected $hidden = [
        'Password',
        'remember_token',
    ];

    protected $casts = [
        'NgaySinh' => 'datetime',
        'CreatedAt' => 'datetime',
        'LastLoginAt' => 'datetime',
    ];

    /**
     * Override password field for authentication
     */
    /**
     * [Lấy trường mật khẩu xác thực]
     * Ghi đè phương thức mặc định của Laravel để sử dụng cột Password (chữ P hoa) làm mật khẩu xác thực.
     */
    public function getAuthPassword()
    {
        return $this->Password;
    }

    // Kiểm tra role
    /**
     * [Kiểm tra quyền Quản trị viên]
     * Trả về true nếu người dùng hiện tại có vai trò (Role) là admin.
     */
    public function isAdmin()
    {
        return strtolower($this->Role) === 'admin';
    }

    /**
     * [Kiểm tra quyền Học viên]
     * Trả về true nếu người dùng hiện tại có vai trò (Role) là user.
     */
    public function isUser()
    {
        return strtolower($this->Role) === 'user';
    }

    // Quan hệ với kết quả luyện tập
    /**
     * [Quan hệ: Lịch sử làm bài]
     * Định nghĩa mối quan hệ một-nhiều (One-to-Many), lấy tất cả các lượt làm bài kiểm tra của người dùng này.
     */
    public function results()
    {
        return $this->hasMany(Chitietlambai::class, 'UserID', 'UserID');
    }

    // Quan hệ với tiến độ học tập
    /**
     * [Quan hệ: Tiến trình phiêu lưu]
     * Định nghĩa mối quan hệ một-nhiều (One-to-Many), lấy tất cả các bản ghi tiến trình mở khóa bản đồ phiêu lưu của người dùng này.
     */
    public function progress()
    {
        return $this->hasMany(Tientrinh::class, 'UserID', 'UserID');
    }

    /**
     * [Quan hệ: Trình độ hiện tại]
     * Định nghĩa mối quan hệ belongsTo để lấy thông tin cấp độ nghe hiện tại của người dùng.
     */
    public function level()
    {
        return $this->belongsTo(Capdonghe::class, 'current_level', 'MaCDN');
    }

}