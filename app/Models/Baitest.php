<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Baitest extends Model
{
    use HasFactory;

    protected $table = 'baitest';
    protected $primaryKey = 'MaBai';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaBai',
        'MaBanDo',
        'MaCD',
        'MaCDN',
        'TenBai',
        'TongSoPhan',
        'TongThoiLuong',
        'TrangThaiBai',
        'MoTa',
        'TuKhoaHangDoc',
        'AnhTroChoi',
        'SoManhGhep',
        'is_placement',
        'placement_order'
    ];

    /**
     * [Quan hệ: Thuộc Bản đồ phiêu lưu]
     * Định nghĩa mối quan hệ nhiều-một (Many-to-One), liên kết bài test với bản đồ phiêu lưu tương ứng.
     */
    public function bandophieuluu()
    {
        return $this->belongsTo(Bandophieuluu::class, 'MaBanDo', 'MaBanDo');
    }

    /**
     * [Quan hệ: Thuộc Chủ đề]
     * Định nghĩa mối quan hệ nhiều-một (Many-to-One), liên kết bài test với chủ đề tương ứng.
     */
    public function chude()
    {
        return $this->belongsTo(Chude::class, 'MaCD', 'MaCD');
    }

    /**
     * [Quan hệ: Thuộc Cấp độ nghe]
     * Định nghĩa mối quan hệ nhiều-một (Many-to-One), liên kết bài test với cấp độ nghe tương ứng.
     */
    public function capdonghe()
    {
        return $this->belongsTo(Capdonghe::class, 'MaCDN', 'MaCDN');
    }

    /**
     * [Quan hệ: Có các Phần thi]
     * Định nghĩa mối quan hệ một-nhiều (One-to-Many), lấy tất cả các phần thi thuộc bài test này, sắp xếp theo thứ tự phần tăng dần.
     */
    public function phan()
    {
        return $this->hasMany(Phan::class, 'MaBai', 'MaBai')->orderBy('ThuTuPhan', 'asc');
    }

    /**
     * [Thuộc tính: Tổng số câu hỏi của bài test]
     * Thuộc tính ảo (Accessor) tính tổng số lượng câu hỏi từ tất cả các phần thi.
     */
    public function getSoCauHoiAttribute()
    {
        return $this->phan->sum('SoCauHoi');
    }

    /**
     * [Thuộc tính: Danh sách câu hỏi của bài test]
     * Thuộc tính ảo (Accessor) lấy gộp toàn bộ câu hỏi của tất cả các phần thi trong bài test.
     */
    public function getCauhoiAttribute()
    {
        return $this->phan->flatMap->cauhoi;
    }

    /**
     * [Hàm so sánh đáp án của người dùng]
     * Thực hiện đối chiếu câu trả lời của học viên và đáp án đúng sau khi đã chuẩn hóa chuỗi (chuyển chữ thường, xóa khoảng trắng thừa, chấp nhận sai lệch dấu câu nhỏ).
     */
    public static function compareAnswers($userAnswer, $correctAnswer)
    {
        $cleanUser = self::normalizeAnswer($userAnswer);
        $cleanCorrect = self::normalizeAnswer($correctAnswer);
        
        if ($cleanUser === $cleanCorrect) {
            return true;
        }

        // Try comparing without punctuation
        $noopUser = self::normalizeAnswerWithoutPunctuation($userAnswer);
        $noopCorrect = self::normalizeAnswerWithoutPunctuation($correctAnswer);

        return $noopUser === $noopCorrect && $noopUser !== '';
    }

    /**
     * [Chuẩn hóa câu trả lời cơ bản]
     * Hàm nội bộ chuyển câu trả lời thành chữ thường, đồng bộ dấu nháy đơn, chuẩn hóa khoảng trắng quanh dấu câu.
     */
    private static function normalizeAnswer($str)
    {
        if ($str === null) return '';
        $str = mb_strtolower(trim($str), 'UTF-8');
        $str = str_replace(['’', '`', '‘'], "'", $str);
        $str = preg_replace('/\s+([.,?!;:])/u', '$1', $str);
        $str = preg_replace('/\s+/u', ' ', $str);
        return trim($str);
    }

    /**
     * [Chuẩn hóa loại bỏ dấu câu]
     * Hàm nội bộ chuyển câu trả lời thành chữ thường, loại bỏ hoàn toàn các ký tự đặc biệt và dấu câu, chỉ giữ lại chữ cái và chữ số.
     */
    private static function normalizeAnswerWithoutPunctuation($str)
    {
        if ($str === null) return '';
        $str = mb_strtolower($str, 'UTF-8');
        $str = str_replace(['’', '`', '‘'], "'", $str);
        $str = preg_replace('/[^\p{L}\p{N}\s]/u', '', $str);
        $str = preg_replace('/\s+/u', ' ', $str);
        return trim($str);
    }
}
