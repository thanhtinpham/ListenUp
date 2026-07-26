<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capdonghe extends Model
{
    use HasFactory;

    protected $table = 'capdonghe';
    protected $primaryKey = 'MaCDN';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaCDN',
        'TenCDN',
        'MoTaCDN'
    ];

    /**
     * [Quan hệ: Có các Bài test]
     * Định nghĩa mối quan hệ một-nhiều (One-to-Many), lấy tất cả bài test liên kết với cấp độ nghe này.
     */
    public function baitests()
    {
        return $this->hasMany(Baitest::class, 'MaCDN', 'MaCDN');
    }
}
