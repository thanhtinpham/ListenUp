<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Baitest;

class BaitestController extends Controller
{
    /**
     * [Danh sách Bài test]
     * Hiển thị danh sách tất cả các bài test (bài kiểm tra) trong hệ thống admin,
     * bao gồm thông tin liên kết với bản đồ, chủ đề và cấp độ nghe, sắp xếp giảm dần theo mã bài test.
     */
    public function index()
    {
        $data = Baitest::with(['bandophieuluu', 'chude', 'capdonghe'])->orderBy('MaBai', 'desc')->paginate(10);
        return view('admin.baitest.index', compact('data'));
    }

    /**
     * [Trang Thêm mới Bài test]
     * Hiển thị form cho phép admin tạo bài test mới, cung cấp danh sách chủ đề, bản đồ và cấp độ nghe để lựa chọn liên kết.
     */
    public function create()
    {
        $chudes = \App\Models\Chude::all();
        $bandos = \App\Models\Bandophieuluu::all();
        $capdonghes = \App\Models\Capdonghe::all();
        return view('admin.baitest.create', compact('chudes', 'bandos', 'capdonghes'));
    }

    /**
     * [Xử lý Thêm mới Bài test]
     * Kiểm tra dữ liệu hợp lệ (validate), kiểm tra số mảnh ghép trò chơi ô chữ phải là số chính phương,
     * kiểm tra bài test phải liên kết với ít nhất bản đồ, chủ đề hoặc cấp độ nghe, lưu hình ảnh trò chơi (nếu có),
     * tự động sinh mã bài test và lưu vào cơ sở dữ liệu.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $data['MaBanDo'] = !empty($data['MaBanDo']) ? $data['MaBanDo'] : null;
        $data['MaCD'] = !empty($data['MaCD']) ? $data['MaCD'] : null;
        $data['MaCDN'] = !empty($data['MaCDN']) ? $data['MaCDN'] : null;

        $validator = \Validator::make($data, [
            'TenBai' => 'required|string',
            'TrangThaiBai' => 'required|string|in:Mo,Dong',
            'MaBanDo' => 'nullable|exists:bandophieuluu,MaBanDo',
            'MaCD' => 'nullable|exists:chude,MaCD',
            'MaCDN' => 'nullable|exists:capdonghe,MaCDN',
            'MoTa' => 'nullable|string|max:100',
            'TuKhoaHangDoc' => 'nullable|string|max:50',
            'AnhTroChoi' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'SoManhGhep' => 'nullable|integer|min:4',
        ]);

        $hasErrors = $validator->fails();

        if (!empty($data['SoManhGhep'])) {
            $root = sqrt((int)$data['SoManhGhep']);
            if ($root != floor($root)) {
                $validator->errors()->add('SoManhGhep', 'Số mảnh ghép phải là số chính phương (4, 9, 16, 25, ...) để tạo thành hình vuông.');
                $hasErrors = true;
            }
        }

        if (empty($data['MaBanDo']) && empty($data['MaCD']) && empty($data['MaCDN'])) {
            $validator->errors()->add('relation', 'Bài test phải thuộc ít nhất một trong ba loại: Bản đồ, Chủ đề, hoặc Cấp độ nghe.');
            $hasErrors = true;
        }

        if ($hasErrors) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->hasFile('AnhTroChoi')) {
            $file = $request->file('AnhTroChoi');
            $fileName = 'puzzle_' . time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $fileName);
            $data['AnhTroChoi'] = $fileName;
        }

        if (empty($data['MaBai'])) {
            $data['MaBai'] = 'BT' . substr((string) time(), -8);
        }
        Baitest::create($data);
        return redirect()->route('admin.baitest.index')->with('success', 'Thêm thành công');
    }

    /**
     * [Trang Chỉnh sửa Bài test]
     * Hiển thị form chỉnh sửa bài test hiện tại theo mã bài ($id) cùng danh sách chủ đề, bản đồ, cấp độ nghe để thay đổi.
     */
    public function edit($id)
    {
        $item = Baitest::findOrFail($id);
        $chudes = \App\Models\Chude::all();
        $bandos = \App\Models\Bandophieuluu::all();
        $capdonghes = \App\Models\Capdonghe::all();
        return view('admin.baitest.edit', compact('item', 'chudes', 'bandos', 'capdonghes'));
    }

    /**
     * [Xử lý Cập nhật Bài test]
     * Tìm bài test theo mã ($id), xác thực dữ liệu gửi lên, kiểm tra tính hợp lệ của số mảnh ghép và mối liên kết,
     * xóa ảnh trò chơi cũ nếu tải lên ảnh mới, và thực hiện cập nhật thông tin trong cơ sở dữ liệu.
     */
    public function update(Request $request, $id)
    {
        $item = Baitest::findOrFail($id);
        $data = $request->all();
        $data['MaBanDo'] = !empty($data['MaBanDo']) ? $data['MaBanDo'] : null;
        $data['MaCD'] = !empty($data['MaCD']) ? $data['MaCD'] : null;
        $data['MaCDN'] = !empty($data['MaCDN']) ? $data['MaCDN'] : null;

        $validator = \Validator::make($data, [
            'TenBai' => 'required|string',
            'TrangThaiBai' => 'required|string|in:Mo,Dong',
            'MaBanDo' => 'nullable|exists:bandophieuluu,MaBanDo',
            'MaCD' => 'nullable|exists:chude,MaCD',
            'MaCDN' => 'nullable|exists:capdonghe,MaCDN',
            'MoTa' => 'nullable|string|max:100',
            'TuKhoaHangDoc' => 'nullable|string|max:50',
            'AnhTroChoi' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'SoManhGhep' => 'nullable|integer|min:4',
        ]);

        $hasErrors = $validator->fails();

        if (!empty($data['SoManhGhep'])) {
            $root = sqrt((int)$data['SoManhGhep']);
            if ($root != floor($root)) {
                $validator->errors()->add('SoManhGhep', 'Số mảnh ghép phải là số chính phương (4, 9, 16, 25, ...) để tạo thành hình vuông.');
                $hasErrors = true;
            }
        }

        if (empty($data['MaBanDo']) && empty($data['MaCD']) && empty($data['MaCDN'])) {
            $validator->errors()->add('relation', 'Bài test phải thuộc ít nhất một trong ba loại: Bản đồ, Chủ đề, hoặc Cấp độ nghe.');
            $hasErrors = true;
        }

        if ($hasErrors) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->hasFile('AnhTroChoi')) {
            // Delete old file if it exists
            if (!empty($item->AnhTroChoi)) {
                $oldPath = public_path('images/' . $item->AnhTroChoi);
                if (file_exists($oldPath) && is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('AnhTroChoi');
            $fileName = 'puzzle_' . time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $fileName);
            $data['AnhTroChoi'] = $fileName;
        }

        $item->update($data);
        return redirect()->route('admin.baitest.index')->with('success', 'Cập nhật thành công');
    }

    /**
     * [Xử lý Xóa Bài test]
     * Xóa bài test theo mã ($id). Nếu có dữ liệu ràng buộc liên quan (như phần thi, câu hỏi), trả về lỗi ngoại lệ.
     */
    public function destroy($id)
    {
        try {
            Baitest::destroy($id);
            return redirect()->route('admin.baitest.index')->with('success', 'Xóa thành công');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.baitest.index')->with('error', 'Không thể xóa vì có dữ liệu liên quan (Phần, Câu hỏi...)');
        }
    }

    /**
     * [Trang Chi tiết Nội dung Bài test]
     * Lấy toàn bộ thông tin chi tiết nội dung của một bài test bao gồm các phần thi, câu hỏi, phương án lựa chọn và tệp âm thanh để hiển thị chi tiết cho admin.
     */
    public function content($id)
    {
        $baitest = Baitest::with(['phan.cauhoi.phuongancauhoi', 'phan.tepamthanh'])->findOrFail($id);
        return view('admin.baitest.content', compact('baitest'));
    }

    /**
     * [Xử lý Cập nhật Từ khóa hàng dọc]
     * Cập nhật từ khóa hàng dọc của trò chơi ô chữ trong bài test theo mã ($id), viết hoa toàn bộ và cắt bỏ khoảng trắng thừa.
     */
    public function updateKeyword(Request $request, $id)
    {
        $baitest = Baitest::findOrFail($id);
        $request->validate([
            'TuKhoaHangDoc' => 'nullable|string|max:50',
        ]);
        $baitest->update([
            'TuKhoaHangDoc' => strtoupper(trim($request->TuKhoaHangDoc))
        ]);
        return back()->with('success', 'Cập nhật từ khóa hàng dọc thành công!');
    }
}

