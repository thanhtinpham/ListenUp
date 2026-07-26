<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Capdonghe;

class CapdongheController extends Controller
{
    /**
     * [Danh sách Cấp độ nghe]
     * Hiển thị toàn bộ danh sách các cấp độ nghe hiện có (ví dụ: A1, A2, B1, B2) được sắp xếp giảm dần theo mã cấp độ và phân trang (10 bản ghi/trang).
     */
    public function index()
    {
        $data = Capdonghe::orderBy('MaCDN', 'desc')->paginate(10);
        return view('admin.capdonghe.index', compact('data'));
    }

    /**
     * [Trang Thêm mới Cấp độ nghe]
     * Hiển thị giao diện form để thêm một cấp độ nghe mới vào hệ thống.
     */
    public function create()
    {
        return view('admin.capdonghe.create');
    }

    /**
     * [Xử lý Thêm mới Cấp độ nghe]
     * Thực hiện thêm một cấp độ nghe mới, tự sinh mã cấp độ (bắt đầu bằng 'LV') nếu trống và lưu dữ liệu.
     */
    public function store(Request $request)
    {
        $request->validate([
            'TenCDN' => 'required|string|max:100',
            'MoTaCDN' => 'required|string|max:255',
        ], [
            'TenCDN.required' => 'Tên cấp độ không được để trống.',
            'TenCDN.max' => 'Tên cấp độ tối đa 100 ký tự.',
            'MoTaCDN.required' => 'Mô tả không được để trống.',
            'MoTaCDN.max' => 'Mô tả tối đa 255 ký tự.',
        ]);

        $data = $request->all();
        if (empty($data['MaCDN'])) {
            $data['MaCDN'] = 'LV' . substr((string) time(), -8);
        }
        Capdonghe::create($data);
        return redirect()->route('admin.capdonghe.index')->with('success', 'Thêm thành công');
    }

    /**
     * [Trang Chỉnh sửa Cấp độ nghe]
     * Lấy thông tin cấp độ nghe theo mã ($id) để hiển thị trên giao diện form chỉnh sửa.
     */
    public function edit($id)
    {
        $item = Capdonghe::findOrFail($id);
        return view('admin.capdonghe.edit', compact('item'));
    }

    /**
     * [Xử lý Cập nhật Cấp độ nghe]
     * Tìm và cập nhật thông tin chỉnh sửa của cấp độ nghe chỉ định theo mã ($id).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'TenCDN' => 'required|string|max:100',
            'MoTaCDN' => 'required|string|max:255',
        ], [
            'TenCDN.required' => 'Tên cấp độ không được để trống.',
            'TenCDN.max' => 'Tên cấp độ tối đa 100 ký tự.',
            'MoTaCDN.required' => 'Mô tả không được để trống.',
            'MoTaCDN.max' => 'Mô tả tối đa 255 ký tự.',
        ]);

        $item = Capdonghe::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.capdonghe.index')->with('success', 'Cập nhật thành công');
    }

    /**
     * [Xử lý Xóa Cấp độ nghe]
     * Xóa cấp độ nghe theo mã ($id), kiểm tra xem có bài test nào thuộc cấp độ này hay không trước khi thực hiện xóa nhằm tránh lỗi ràng buộc.
     */
    public function destroy($id)
    {
        try {
            Capdonghe::destroy($id);
            return redirect()->route('admin.capdonghe.index')->with('success', 'Xóa thành công');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.capdonghe.index')->with('error', 'Không thể xóa vì có bài test thuộc cấp độ này.');
        }
    }
}

