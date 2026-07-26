<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phan extends Model
{
    use HasFactory;

    protected $table = 'phan';
    protected $primaryKey = 'MaPhan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaPhan',
        'MaBai',
        'MaTep',
        'TenPhan',
        'ThuTuPhan',
        'SoCauHoi',
        'ThoiLuong',
        'GioiHanPhat',
        'MoTaPhan',
        'TrangThaiPhan'
    ];

    /**
     * [Quan hệ: Thuộc Bài test]
     * Định nghĩa mối quan hệ nhiều-một (Many-to-One), liên kết phần thi với bài test cha chứa nó.
     */
    public function baitest()
    {
        return $this->belongsTo(Baitest::class, 'MaBai', 'MaBai');
    }

    /**
     * [Quan hệ: Thuộc Tệp âm thanh]
     * Định nghĩa mối quan hệ nhiều-một (Many-to-One), liên kết phần thi với tệp ghi âm hướng dẫn/nghe tương ứng.
     */
    public function tepamthanh()
    {
        return $this->belongsTo(Tepamthanh::class, 'MaTep', 'MaTep');
    }

    /**
     * [Quan hệ: Có các Câu hỏi]
     * Định nghĩa mối quan hệ nhiều-nhiều (Many-to-Many) qua bảng trung gian phan_cauhoi, lấy tất cả câu hỏi thuộc phần thi này.
     */
    public function cauhoi()
    {
        return $this->belongsToMany(Cauhoi::class, 'phan_cauhoi', 'MaPhan', 'MaCauHoi');
    }
}
