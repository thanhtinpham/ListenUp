<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loaicauhoi extends Model
{
    use HasFactory;

    protected $table = 'LOAICAUHOI';
    protected $primaryKey = 'MaLoai';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaLoai',
        'TenLoai',
        'MoTaLoai'
    ];

    /**
     * [Quan hệ: Có các Câu hỏi]
     * Định nghĩa mối quan hệ một-nhiều (One-to-Many), lấy tất cả các câu hỏi thuộc loại câu hỏi này.
     */
    public function cauhoi()
    {
        return $this->hasMany(Cauhoi::class, 'MaLoai', 'MaLoai');
    }
}
