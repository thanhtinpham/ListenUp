<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Chude;

class ChudeController extends Controller
{
    /**
     * [Danh sách Chủ đề]
     * Hiển thị danh sách tất cả các chủ đề bài học phân trang (10 bản ghi/trang) và sắp xếp giảm dần theo mã chủ đề.
     */
    public function index()
    {
        $data = Chude::orderBy('MaCD', 'desc')->paginate(10);
        return view('admin.chude.index', compact('data'));
    }

    /**
     * [Trang Thêm mới Chủ đề]
     * Hiển thị giao diện form cho phép tạo một chủ đề bài học mới.
     */
    public function create()
    {
        return view('admin.chude.create');
    }

    /**
     * [Xử lý Thêm mới Chủ đề]
     * Thực hiện thêm một chủ đề bài học mới vào cơ sở dữ liệu, tự động sinh mã chủ đề (bắt đầu bằng 'CD') nếu trống.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        if (empty($data['MaCD'])) {
            $data['MaCD'] = 'CD' . substr((string) time(), -8);
        }
        Chude::create($data);
        return redirect()->route('admin.chude.index')->with('success', 'Thêm thành công');
    }

    /**
     * [Trang Chỉnh sửa Chủ đề]
     * Lấy thông tin chi tiết của chủ đề theo mã ($id) để hiển thị form chỉnh sửa.
     */
    public function edit($id)
    {
        $item = Chude::findOrFail($id);
        return view('admin.chude.edit', compact('item'));
    }

    /**
     * [Xử lý Cập nhật Chủ đề]
     * Tìm chủ đề bài học theo mã ($id) và thực hiện lưu các thông tin cập nhật mới từ form.
     */
    public function update(Request $request, $id)
    {
        $item = Chude::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.chude.index')->with('success', 'Cập nhật thành công');
    }

    /**
     * [Xử lý Xóa Chủ đề]
     * Xóa chủ đề bài học theo mã ($id), kiểm tra ràng buộc khóa ngoại (ví dụ bài test thuộc chủ đề này) trước khi thực hiện xóa.
     */
    public function destroy($id)
    {
        try {
            Chude::destroy($id);
            return redirect()->route('admin.chude.index')->with('success', 'Xóa thành công');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.chude.index')->with('error', 'Không thể xóa vì có bài test thuộc chủ đề này.');
        }
    }
}

