<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chitietlambai extends Model
{
    use HasFactory;

    protected $table = 'CHITIETLAMBAI';
    protected $primaryKey = 'MaCTLB';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaCTLB',
        'UserID',
        'SoLanLam',
        'MaBai',
        'ThoiGianLam',
        'SoCauDung',
        'TongSoCau',
        'CreatedAt'
    ];

    /**
     * [Quan hệ: Thuộc Bài test]
     * Định nghĩa mối quan hệ nhiều-một (Many-to-One), liên kết lượt làm bài này với bài test tương ứng.
     */
    public function baitest()
    {
        return $this->belongsTo(Baitest::class, 'MaBai', 'MaBai');
    }

    /**
     * [Quan hệ: Thuộc Học viên]
     * Định nghĩa mối quan hệ nhiều-một (Many-to-One), liên kết lượt làm bài này với tài khoản học viên thực hiện.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    /**
     * [Quan hệ: Thuộc Bản đồ phiêu lưu qua bảng choi]
     * Định nghĩa mối quan hệ nhiều-nhiều (Many-to-Many) qua bảng trung gian choi, liên kết lượt làm bài với bản đồ phiêu lưu tương ứng.
     */
    public function bandophieuluu()
    {
        return $this->belongsToMany(Bandophieuluu::class, 'choi', 'MaCTLB', 'MaBanDo');
    }

    /**
     * [Quan hệ: Các câu hỏi đã trả lời]
     * Định nghĩa mối quan hệ nhiều-nhiều (Many-to-Many) qua bảng trung gian ket qua, lưu chi tiết phương án đã chọn (KetQuaChon) của học viên cho từng câu hỏi trong lượt làm bài này.
     */
    public function cauhoi()
    {
        return $this->belongsToMany(Cauhoi::class, 'ket qua', 'MaCTLB', 'MaCauHoi')->withPivot('KetQuaChon');
    }
}
