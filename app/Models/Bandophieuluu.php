<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bandophieuluu extends Model
{
    use HasFactory;

    protected $table = 'bandophieuluu';
    protected $primaryKey = 'MaBanDo';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaBanDo',
        'TenBanDo',
        'YeuCauBanDo',
        'TrangThaiBanDo',
        'HinhAnh'
    ];

    /**
     * [Quan hệ: Có các Bài test]
     * Định nghĩa mối quan hệ một-nhiều (One-to-Many), lấy tất cả bài test liên kết với bản đồ phiêu lưu này.
     */
    public function baitests()
    {
        return $this->hasMany(Baitest::class, 'MaBanDo', 'MaBanDo');
    }
}
