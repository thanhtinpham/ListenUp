<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Xephang extends Model
{
    use HasFactory;

    protected $table = 'XEPHANG';
    protected $primaryKey = 'MaXH';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaXH',
        'TenXH'
    ];

    /**
     * [Quan hệ: Có các Tiến trình]
     * Định nghĩa mối quan hệ một-nhiều (One-to-Many), lấy tất cả các bản ghi tiến trình đang thuộc mức xếp hạng này.
     */
    public function tientrinhs()
    {
        return $this->hasMany(Tientrinh::class, 'MaXH', 'MaXH');
    }
}
