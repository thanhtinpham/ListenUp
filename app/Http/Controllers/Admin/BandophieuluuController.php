<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bandophieuluu;

class BandophieuluuController extends Controller
{
    /**
     * [Danh sách Bản đồ phiêu lưu]
     * Hiển thị danh sách các bản đồ phiêu lưu phân trang (10 bản ghi/trang), sắp xếp theo thứ tự mã bản đồ giảm dần.
     */
    public function index()
    {
        $data = Bandophieuluu::orderBy('MaBanDo', 'desc')->paginate(10);
        return view('admin.bandophieuluu.index', compact('data'));
    }

    /**
     * [Trang Thêm mới Bản đồ]
     * Hiển thị form để admin tạo thêm bản đồ phiêu lưu mới cho trò chơi.
     */
    public function create()
    {
        return view('admin.bandophieuluu.create');
    }

    /**
     * [Xử lý Thêm mới Bản đồ]
     * Nhận dữ liệu gửi từ form, tự động sinh mã bản đồ bắt đầu bằng 'MP' nếu chưa có, và lưu thông tin vào cơ sở dữ liệu.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        if (empty($data['MaBanDo'])) {
            $data['MaBanDo'] = 'MP' . substr((string) time(), -8);
        }
        Bandophieuluu::create($data);
        return redirect()->route('admin.bandophieuluu.index')->with('success', 'Thêm thành công');
    }

    /**
     * [Trang Chỉnh sửa Bản đồ]
     * Lấy thông tin bản đồ phiêu lưu theo mã ($id) và hiển thị form chỉnh sửa.
     */
    public function edit($id)
    {
        $item = Bandophieuluu::findOrFail($id);
        return view('admin.bandophieuluu.edit', compact('item'));
    }

    /**
     * [Xử lý Cập nhật Bản đồ]
     * Tìm bản đồ theo mã ($id) và thực hiện cập nhật toàn bộ các thông tin thay đổi từ form.
     */
    public function update(Request $request, $id)
    {
        $item = Bandophieuluu::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('admin.bandophieuluu.index')->with('success', 'Cập nhật thành công');
    }

    /**
     * [Xử lý Xóa Bản đồ]
     * Xóa bản đồ phiêu lưu theo mã ($id), kiểm tra ràng buộc khóa ngoại để tránh lỗi khi có dữ liệu liên quan.
     */
    public function destroy($id)
    {
        try {
            Bandophieuluu::destroy($id);
            return redirect()->route('admin.bandophieuluu.index')->with('success', 'Xóa thành công');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.bandophieuluu.index')->with('error', 'Không thể xóa vì có dữ liệu liên quan (Bài test, Tiến trình...)');
        }
    }
    /**
     * [Xem nội dung Bản đồ / Quản lý bài test]
     * Hiển thị chi tiết bản đồ kèm theo danh sách các bài test hiện đang được gán vào bản đồ đó và tất cả bài test trong hệ thống.
     */
    public function content($id)
    {
        $map = Bandophieuluu::with('baitests')->findOrFail($id);
        $allTests = \App\Models\Baitest::all();
        return view('admin.bandophieuluu.content', compact('map', 'allTests'));
    }

    /**
     * [Thêm bài test vào Bản đồ]
     * Gán liên kết bài test chỉ định vào bản đồ phiêu lưu theo mã bản đồ ($id).
     */
    public function assignTest(Request $request, $id)
    {
        $request->validate([
            'MaBai' => 'required|exists:baitest,MaBai'
        ]);

        $test = \App\Models\Baitest::findOrFail($request->MaBai);
        $test->MaBanDo = $id;
        $test->save();

        return back()->with('success', 'Đã thêm bài test vào bản đồ này!');
    }

    /**
     * [Gỡ bài test khỏi Bản đồ]
     * Xóa liên kết của bài test chỉ định khỏi bản đồ phiêu lưu hiện tại.
     */
    public function unassignTest($id, $test_id)
    {
        $test = \App\Models\Baitest::findOrFail($test_id);
        if ($test->MaBanDo == $id) {
            $test->MaBanDo = null;
            $test->save();
        }

        return back()->with('success', 'Đã gỡ bài test khỏi bản đồ này!');
    }
}

