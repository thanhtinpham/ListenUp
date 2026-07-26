<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * [Danh sách toàn bộ Người dùng]
     * Hiển thị danh sách tất cả tài khoản người dùng trong hệ thống và phân trang (10 bản ghi/trang).
     */
    public function index()
    {
        $data = User::paginate(10);
        return view('admin.user.index', compact('data'));
    }

    /**
     * [Xem chi tiết Người dùng]
     * Xem thông tin chi tiết của một người dùng theo mã ($id), bao gồm cả danh sách các bài test đã làm và kết quả tương ứng.
     */
    public function show($id)
    {
        $item = User::with(['results.baitest.chude', 'results.baitest.capdonghe', 'level'])->findOrFail($id);
        
        // Calculate weak points (accuracy < 80%)
        $weakStats = \App\Models\Chitietlambai::where('UserID', $id)
            ->join('baitest', 'CHITIETLAMBAI.MaBai', '=', 'baitest.MaBai')
            ->leftJoin('chude', 'baitest.MaCD', '=', 'chude.MaCD')
            ->leftJoin('capdonghe', 'baitest.MaCDN', '=', 'capdonghe.MaCDN')
            ->selectRaw('chude.TenCD as TenChuDe, capdonghe.TenCDN as TenCapDo, SUM(CHITIETLAMBAI.SoCauDung) as total_correct, SUM(CHITIETLAMBAI.TongSoCau) as total_questions')
            ->groupBy('chude.TenCD', 'capdonghe.TenCDN')
            ->get();

        $weakPoints = [];
        foreach ($weakStats as $stat) {
            $accuracy = $stat->total_questions > 0 ? ($stat->total_correct / $stat->total_questions) * 100 : 100;
            if ($accuracy < 80 && ($stat->TenChuDe || $stat->TenCapDo)) {
                $weakPoints[] = [
                    'topic' => $stat->TenChuDe ?? 'Chung',
                    'level' => $stat->TenCapDo ?? 'Tổng quát',
                    'accuracy' => round($accuracy, 1)
                ];
            }
        }
        
        // Calculate favorite topic
        $favoriteTopicId = \App\Models\Chitietlambai::where('UserID', $id)
            ->join('baitest', 'CHITIETLAMBAI.MaBai', '=', 'baitest.MaBai')
            ->whereNotNull('baitest.MaCD')
            ->where('baitest.MaCD', '!=', '')
            ->select('baitest.MaCD')
            ->groupBy('baitest.MaCD')
            ->orderByRaw('COUNT(*) DESC')
            ->first();

        $favoriteTopic = null;
        if ($favoriteTopicId) {
            $favoriteTopic = \App\Models\Chude::where('MaCD', $favoriteTopicId->MaCD)->first();
        } elseif ($item->favorite_topic) {
            $favoriteTopic = \App\Models\Chude::where('MaCD', $item->favorite_topic)->first();
        }
        
        return view('admin.user.show', compact('item', 'weakPoints', 'favoriteTopic'));
    }

    /**
     * [Trang Thêm mới Người dùng]
     * Hiển thị giao diện form cho phép admin tự tạo tài khoản người dùng mới.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * [Xử lý Thêm mới Người dùng]
     * Nhận thông tin người dùng từ form và tiến hành tạo tài khoản mới trong cơ sở dữ liệu.
     */
    public function store(Request $request)
    {
        User::create($request->all());
        return redirect()->route('admin.user.index')->with('success', 'Thêm thành công');
    }

    /**
     * [Trang Chỉnh sửa thông tin Người dùng]
     * Lấy thông tin tài khoản người dùng theo mã ($id) để hiển thị form chỉnh sửa.
     */
    public function edit($id)
    {
        $item = User::findOrFail($id);
        return view('admin.user.edit', compact('item'));
    }

    /**
     * [Xử lý Cập nhật thông tin Người dùng]
     * Cập nhật các thông tin thay đổi của tài khoản người dùng chỉ định theo mã ($id).
     */
    public function update(Request $request, $id)
    {
        $item = User::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.user.index')->with('success', 'Cập nhật thành công');
    }

    /**
     * [Khóa / Mở khóa Người dùng]
     * Thực hiện thay đổi trạng thái hoạt động của tài khoản người dùng (chuyển đổi giữa 'Chặn' và 'Hoạt động').
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            if ($user->Status == 'Chặn') {
                $user->Status = 'Hoạt động';
                $user->save();
                return redirect()->route('admin.user.index')->with('success', 'Đã bỏ chặn người dùng.');
            } else {
                $user->Status = 'Chặn';
                $user->save();
                return redirect()->route('admin.user.index')->with('success', 'Đã chặn người dùng.');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.user.index')->with('error', 'Có lỗi xảy ra.');
        }
    }
}

