<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Baitest;

class PlacementTestConfigController extends Controller
{
    /**
     * [Xem danh sách cấu hình bài test đầu vào]
     * Lấy danh sách các bài test tự do (không thuộc bản đồ phiêu lưu nào) để hiển thị trong form cấu hình bài test đầu vào (placement test).
     */
    public function index()
    {
        // Lấy danh sách các bài test KHÔNG thuộc về map (MaBanDo is null or empty)
        $availableTests = Baitest::with('capdonghe', 'chude')
            ->where(function($q) {
                $q->whereNull('MaBanDo')
                  ->orWhere('MaBanDo', '');
            })
            ->orderBy('MaCDN', 'asc')
            ->get();
            
        return view('admin.placement.index', compact('availableTests'));
    }

    /**
     * [Cập nhật danh sách bài test đầu vào]
     * Thiết lập lại trạng thái placement của toàn bộ bài test về false, sau đó cập nhật thuộc tính is_placement và thứ tự xuất hiện (placement_order) cho các bài test được chọn từ form.
     */
    public function update(Request $request)
    {
        // Đặt lại tất cả về false và order = null trước
        Baitest::where('is_placement', true)->update(['is_placement' => false, 'placement_order' => null]);
        
        $selectedTests = $request->input('placement_tests', []);
        $orders = $request->input('placement_order', []);
        
        if (!empty($selectedTests)) {
            foreach ($selectedTests as $testId) {
                Baitest::where('MaBai', $testId)->update([
                    'is_placement' => true,
                    'placement_order' => isset($orders[$testId]) ? (int)$orders[$testId] : null
                ]);
            }
        }
        
        return redirect()->route('admin.placement.index')->with('success', 'Đã cập nhật danh sách bài test đầu vào thành công!');
    }
}
