<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cauhoi extends Model
{
    use HasFactory;

    protected $table = 'cauhoi';
    protected $primaryKey = 'MaCauHoi';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaCauHoi',
        'MaLoai',
        'NDCauHoi',
        'TrangThaiCauHoi',
        'ViTriGiao'
    ];

    /**
     * [Quan hệ: Thuộc Loại câu hỏi]
     * Định nghĩa mối quan hệ nhiều-một (Many-to-One), liên kết câu hỏi với phân loại câu hỏi (loaicauhoi).
     */
    public function loaicauhoi()
    {
        return $this->belongsTo(Loaicauhoi::class, 'MaLoai', 'MaLoai');
    }

    /**
     * [Quan hệ: Có các Phương án lựa chọn]
     * Định nghĩa mối quan hệ một-nhiều (One-to-Many), lấy tất cả các đáp án lựa chọn tương ứng của câu hỏi này.
     */
    public function phuongancauhoi()
    {
        return $this->hasMany(Phuongancauhoi::class, 'MaCauHoi', 'MaCauHoi');
    }

    /**
     * [Quan hệ: Thuộc các Phần thi]
     * Định nghĩa mối quan hệ nhiều-nhiều (Many-to-Many) qua bảng trung gian phan_cauhoi, liên kết câu hỏi với các phần thi chứa nó.
     */
    public function phans()
    {
        return $this->belongsToMany(Phan::class, 'phan_cauhoi', 'MaCauHoi', 'MaPhan');
    }
}
