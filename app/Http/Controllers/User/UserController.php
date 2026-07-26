<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Baitest;
use App\Models\Chude;
use App\Models\Chitietlambai;
use App\Models\Tientrinh;
use App\Models\Bandophieuluu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * [Trang tổng quan cá nhân Học viên]
     * Phân tích lịch sử làm bài để tìm chủ đề yếu, xác định bản đồ phiêu lưu hiện tại, đưa ra các gợi ý bài học phù hợp, thống kê kết quả làm bài gần nhất và thống kê điểm yếu/sở thích của học viên.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // 1. Phân tích các bài test đã làm để tìm các chủ đề yếu (chính xác trung bình < 80%)
        $topicStats = Chitietlambai::where('UserID', $user->UserID)
            ->join('baitest', 'CHITIETLAMBAI.MaBai', '=', 'baitest.MaBai')
            ->selectRaw('baitest.MaCD, SUM(CHITIETLAMBAI.SoCauDung) as total_correct, SUM(CHITIETLAMBAI.TongSoCau) as total_questions')
            ->groupBy('baitest.MaCD')
            ->get();

        $weakTopicIds = [];
        foreach ($topicStats as $stat) {
            $accuracy = $stat->total_questions > 0 ? ($stat->total_correct / $stat->total_questions) * 100 : 100;
            if ($accuracy < 80) {
                $weakTopicIds[] = $stat->MaCD;
            }
        }

        // 2. Xác định bản đồ phiêu lưu hiện tại của người dùng (bản đồ chưa hoàn thành nhưng đủ điều kiện điểm phiêu lưu)
        $completedMapIds = Tientrinh::where('UserID', $user->UserID)
            ->where('KetQuaMan', 100)
            ->pluck('MaBanDo')
            ->toArray();

        $currentMap = Bandophieuluu::orderBy('MaBanDo', 'asc')
            ->get()
            ->first(function ($map) use ($user, $completedMapIds) {
                if (in_array($map->MaBanDo, $completedMapIds)) {
                    return false;
                }
                $reqScore = (int) ($map->YeuCauBanDo ?? 0);
                return $user->DiemMan >= $reqScore;
            });

        // 3. Tìm bài học gợi ý (Tối đa 3 bài) theo cơ chế nhiều tầng: chủ đề yếu, tiến trình bản đồ, chủ đề yêu thích, và các bài học fallback.
        $recommendedTests = collect();
        $recommendedIds = [];

        $levelOrder = [
            'LV923tRM' => 1, // A1
            'CDN01'    => 1, // Nghe Cơ Bản (A1)
            'CDN02'    => 1, // Nghe Đơn Giản (A1)
            
            'CDN10'    => 2, // A2
            'CDN03'    => 2, // Nghe Trung Bình (A2)
            'CDN04'    => 2, // Nghe Hội Thoại (A2)
            
            'CDN09'    => 3, // B1
            'CDN05'    => 3, // Nghe Nâng Cao (B1)
            'CDN06'    => 3, // Nghe Học Thuật (B1)
            
            'CDN08'    => 4, // B2
            'CDN07'    => 4, // Nghe Chuyên Sâu (B2)
        ];

        // Xác định danh sách cấp độ được phép (cấp độ hiện tại trở lên)
        $allowedLevels = array_keys($levelOrder);
        if ($user->current_level && isset($levelOrder[$user->current_level])) {
            $userRank = $levelOrder[$user->current_level];
            $allowedLevels = [];
            foreach ($levelOrder as $lvlCode => $rank) {
                if ($rank >= $userRank) {
                    $allowedLevels[] = $lvlCode;
                }
            }
        }

        // Tầng 3.1: Các bài thuộc chủ đề yếu (chính xác trung bình < 75%) và chưa làm ở cấp độ phù hợp
        if (!empty($weakTopicIds)) {
            $weakTopicTests = Baitest::with(['chude', 'capdonghe'])
                ->where('TrangThaiBai', 'Mo')
                ->whereIn('MaCDN', $allowedLevels)
                ->whereIn('MaCD', $weakTopicIds)
                ->where(function($q) { $q->whereNull('MaBanDo')->orWhere('MaBanDo', ''); })
                ->whereNotExists(function ($q) use ($user) {
                    $q->select(\DB::raw(1))
                        ->from('CHITIETLAMBAI')
                        ->whereRaw('CHITIETLAMBAI.MaBai = baitest.MaBai')
                        ->where('CHITIETLAMBAI.UserID', $user->UserID);
                })
                ->take(3)
                ->get();

            foreach ($weakTopicTests as $rec) {
                if ($recommendedTests->count() >= 3) break;
                $topicName = $rec->chude ? $rec->chude->TenCD : 'chủ đề này';
                $rec->recommendation_reason = "Cải thiện điểm yếu: {$topicName}";
                $rec->recommendation_type = 'weak_topic';
                $recommendedTests->push($rec);
                $recommendedIds[] = $rec->MaBai;
            }
        }

        // Tầng 3.2: Khám phá chủ đề yêu thích (chưa làm, cấp độ phù hợp)
        if ($recommendedTests->count() < 3) {
            $discoveryQuery = Baitest::with(['chude', 'capdonghe'])
                ->where('TrangThaiBai', 'Mo')
                ->whereIn('MaCDN', $allowedLevels)
                ->whereNotIn('MaBai', $recommendedIds)
                ->where(function($q) { $q->whereNull('MaBanDo')->orWhere('MaBanDo', ''); })
                ->whereNotExists(function ($q) use ($user) {
                    $q->select(\DB::raw(1))
                        ->from('CHITIETLAMBAI')
                        ->whereRaw('CHITIETLAMBAI.MaBai = baitest.MaBai')
                        ->where('CHITIETLAMBAI.UserID', $user->UserID);
                });

            if ($user->favorite_topic) {
                $discoveryQuery->where('MaCD', $user->favorite_topic);
            }

            $discoveryTests = $discoveryQuery->take(3 - $recommendedTests->count())->get();
            foreach ($discoveryTests as $rec) {
                $rec->recommendation_reason = 'Khám phá chủ đề yêu thích';
                $rec->recommendation_type = 'new_discovery';
                $recommendedTests->push($rec);
                $recommendedIds[] = $rec->MaBai;
            }
        }

        // Tầng 3.3: Bất kỳ bài học nào chưa làm ở cấp độ phù hợp (Fallback)
        if ($recommendedTests->count() < 3) {
            $fallbackTests = Baitest::with(['chude', 'capdonghe'])
                ->where('TrangThaiBai', 'Mo')
                ->whereIn('MaCDN', $allowedLevels)
                ->whereNotIn('MaBai', $recommendedIds)
                ->where(function($q) { $q->whereNull('MaBanDo')->orWhere('MaBanDo', ''); })
                ->whereNotExists(function ($q) use ($user) {
                    $q->select(\DB::raw(1))
                        ->from('CHITIETLAMBAI')
                        ->whereRaw('CHITIETLAMBAI.MaBai = baitest.MaBai')
                        ->where('CHITIETLAMBAI.UserID', $user->UserID);
                })
                ->take(3 - $recommendedTests->count())
                ->get();

            foreach ($fallbackTests as $rec) {
                $rec->recommendation_reason = 'Gợi ý bài học mới phù hợp';
                $rec->recommendation_type = 'fallback';
                $recommendedTests->push($rec);
                $recommendedIds[] = $rec->MaBai;
            }
        }

        // Tầng 3.4: Bất kỳ bài học nào chưa làm ở cấp độ bất kỳ (Absolute Fallback)
        if ($recommendedTests->count() < 3) {
            $fallbackAnyTests = Baitest::with(['chude', 'capdonghe'])
                ->where('TrangThaiBai', 'Mo')
                ->whereNotIn('MaBai', $recommendedIds)
                ->where(function($q) { $q->whereNull('MaBanDo')->orWhere('MaBanDo', ''); })
                ->whereNotExists(function ($q) use ($user) {
                    $q->select(\DB::raw(1))
                        ->from('CHITIETLAMBAI')
                        ->whereRaw('CHITIETLAMBAI.MaBai = baitest.MaBai')
                        ->where('CHITIETLAMBAI.UserID', $user->UserID);
                })
                ->take(3 - $recommendedTests->count())
                ->get();

            foreach ($fallbackAnyTests as $rec) {
                $rec->recommendation_reason = 'Khám phá bài học mới';
                $rec->recommendation_type = 'fallback';
                $recommendedTests->push($rec);
                $recommendedIds[] = $rec->MaBai;
            }
        }

        // Tầng 3.5: Kể cả bài đã làm (Last Resort)
        if ($recommendedTests->count() < 3) {
            $lastResortTests = Baitest::with(['chude', 'capdonghe'])
                ->where('TrangThaiBai', 'Mo')
                ->whereNotIn('MaBai', $recommendedIds)
                ->where(function($q) { $q->whereNull('MaBanDo')->orWhere('MaBanDo', ''); })
                ->take(3 - $recommendedTests->count())
                ->get();

            foreach ($lastResortTests as $rec) {
                $rec->recommendation_reason = 'Luyện tập lại bài cũ';
                $rec->recommendation_type = 'fallback';
                $recommendedTests->push($rec);
                $recommendedIds[] = $rec->MaBai;
            }
        }

        $myResultsCount = Chitietlambai::where('UserID', $user->UserID)->count();
        $recentResults = Chitietlambai::where('UserID', $user->UserID)
            ->with(['baitest'])
            ->orderBy('CreatedAt', 'desc')
            ->take(5)
            ->get();
            
        $favoriteTopicId = Chitietlambai::where('UserID', $user->UserID)
            ->join('baitest', 'CHITIETLAMBAI.MaBai', '=', 'baitest.MaBai')
            ->whereNotNull('baitest.MaCD')
            ->where('baitest.MaCD', '!=', '')
            ->select('baitest.MaCD')
            ->groupBy('baitest.MaCD')
            ->orderByRaw('COUNT(*) DESC')
            ->first();

        $favoriteTopic = null;
        if ($favoriteTopicId) {
            $favoriteTopic = Chude::where('MaCD', $favoriteTopicId->MaCD)->first();
        } elseif ($user->favorite_topic) {
            $favoriteTopic = Chude::where('MaCD', $user->favorite_topic)->first();
        }
        
        $weakStats = Chitietlambai::where('UserID', $user->UserID)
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
        
        return view('user.dashboard', compact('user', 'myResultsCount', 'recentResults', 'recommendedTests', 'favoriteTopic', 'weakPoints'));
    }

    /**
     * [Trang chỉnh sửa Hồ sơ học viên]
     * Hiển thị giao diện cho phép học viên thay đổi thông tin cá nhân, cấu hình phát âm yêu thích (giọng đọc, tốc độ) và lựa chọn các viền avatar đã mở khóa thành công từ bản đồ phiêu lưu.
     */
    public function editProfile()
    {
        $user = Auth::user();
        
        $completedMaps = \App\Models\Tientrinh::where('UserID', $user->UserID)
            ->where('KetQuaMan', '>', 0)
            ->pluck('MaBanDo')
            ->toArray();
            
        $frames = [];
        for ($i = 1; $i <= 10; $i++) {
            $mapId = 'BD' . str_pad($i, 2, '0', STR_PAD_LEFT);
            $filename = ($i === 5) ? 'vein5.jpg' : 'vien' . $i . '.jpg';
            $frames[] = [
                'filename' => $filename,
                'name' => 'Viền Map ' . $i,
                'unlocked' => in_array($mapId, $completedMaps)
            ];
        }
        
        return view('user.profile.edit', compact('user', 'frames'));
    }

    /**
     * [Xử lý cập nhật thông tin Hồ sơ]
     * Thực hiện kiểm tra tính hợp lệ của dữ liệu đầu vào, lưu ảnh đại diện, kiểm tra điều kiện sở hữu viền avatar đối với học viên thường, cập nhật các thay đổi cấu hình học tập và mật khẩu.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'UserName' => 'required|string|max:255',
            'SDT' => 'nullable|string|max:20',
            'GioiTinh' => 'nullable|string',
            'NgaySinh' => 'nullable|date',
            'AnhDaiDien' => 'nullable|image|max:2048',
            'Vien' => 'nullable|string',
            'preferred_accent' => 'nullable|string|in:en-US,en-GB,en-AU',
            'preferred_speed' => 'nullable|numeric|in:0.75,1.0,1.25,1.5',
        ]);

        $user->UserName = $request->UserName;
        $user->SDT = $request->SDT;
        $user->GioiTinh = $request->GioiTinh;
        $user->NgaySinh = $request->NgaySinh;
        $user->preferred_accent = $request->input('preferred_accent', 'en-US');
        $user->preferred_speed = (float) $request->input('preferred_speed', 1.0);

        if ($request->hasFile('AnhDaiDien')) {
            $file = $request->file('AnhDaiDien');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/avatars'), $filename);
            $user->AnhDaiDien = 'avatars/' . $filename;
        }

        if ($request->filled('Vien')) {
            $chosenFrame = $request->Vien;
            $validFrames = [];
            for ($i = 1; $i <= 10; $i++) {
                $validFrames[] = ($i === 5) ? 'vein5.jpg' : 'vien' . $i . '.jpg';
            }
            
            if (in_array($chosenFrame, $validFrames)) {
                if (!$user->isAdmin()) {
                    $mapNumber = (int) filter_var($chosenFrame, FILTER_SANITIZE_NUMBER_INT);
                    if (str_contains($chosenFrame, 'vein5')) {
                        $mapNumber = 5;
                    }
                    $mapId = 'BD' . str_pad($mapNumber, 2, '0', STR_PAD_LEFT);
                    
                    $unlocked = \App\Models\Tientrinh::where('UserID', $user->UserID)
                        ->where('MaBanDo', $mapId)
                        ->where('KetQuaMan', '>', 0)
                        ->exists();
                        
                    if (!$unlocked) {
                        return redirect()->back()->withErrors(['Vien' => 'Bạn chưa mở khóa viền này!']);
                    }
                }
                $user->Vien = $chosenFrame;
            } else {
                $user->Vien = null;
            }
        } else {
            $user->Vien = null;
        }

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed'
            ]);
            $user->Password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('user.profile.edit')->with('success', 'Cập nhật thông tin thành công!');
    }

    /**
     * [Danh sách Bài học có sẵn]
     * Hiển thị toàn bộ danh sách các bài test đang ở trạng thái 'Mo' (mở) trong hệ thống với cấu trúc phân trang 12 bài/trang.
     */
    public function lessons()
    {
        $lessons = Baitest::with(['chude'])->where('TrangThaiBai', 'Mo')->paginate(12);
        return view('user.lessons.index', compact('lessons'));
    }

    /**
     * [Xem chi tiết thông tin Bài học]
     * Lấy thông tin bài học theo mã ($id) bao gồm các phần thi và câu hỏi tương ứng để hiển thị thông tin giới thiệu.
     */
    public function showLesson($id)
    {
        $lesson = Baitest::with(['phan.cauhoi', 'chude'])->where('MaBai', $id)->firstOrFail();
        return view('user.lessons.show', compact('lesson'));
    }

    /**
     * [Danh sách kết quả làm bài]
     * Hiển thị lịch sử làm bài test (kết quả điểm, số câu đúng/sai, ngày làm) của học viên đang đăng nhập và phân trang (10 bản ghi/trang).
     */
    public function results()
    {
        $user = Auth::user();
        $results = Chitietlambai::with('baitest')->where('UserID', $user->UserID)
            ->orderBy('CreatedAt', 'desc')
            ->paginate(10);
        
        return view('user.results.index', compact('results'));
    }

    /**
     * [Giao diện Làm bài kiểm tra]
     * Lấy chi tiết thông tin bài kiểm tra theo mã ($id) bao gồm các phần thi, câu hỏi trắc nghiệm/điền từ, tệp âm thanh và danh sách các bài học khác cùng chủ đề để người học tiến hành làm bài trực tuyến.
     */
    public function showTest($id)
    {
        $lesson = Baitest::with(['phan.cauhoi.phuongancauhoi', 'phan.tepamthanh', 'chude'])
            ->where('MaBai', $id)
            ->firstOrFail();
            
        $topics = null;
        $levels = null;
        
        if (request()->query('from') === 'level') {
            $levels = \App\Models\Capdonghe::with(['baitests' => function($q) {
                $q->where('TrangThaiBai', 'Mo');
            }])->get();
        } else {
            $topics = Chude::with(['baitests' => function($q) {
                $q->where('TrangThaiBai', 'Mo');
            }])->get();
        }
            
        return view('user.test.show', compact('lesson', 'topics', 'levels'));
    }

    /**
     * [Xử lý Nộp bài kiểm tra & Tính điểm]
     * Chấm điểm bài kiểm tra người học vừa nộp, tính toán số câu đúng, lưu kết quả chi tiết từng câu trả lời vào bảng 'ket qua' và cập nhật điểm tích lũy học tập (TongDiem) nếu làm bài lần đầu.
     */
    public function submitTest(Request $request, $id)
    {
        $lesson = Baitest::with(['phan.cauhoi.phuongancauhoi'])->findOrFail($id);
        
        $startTime = $request->input('start_time');
        $duration = time() - $startTime; // in seconds
        
        $correctCount = 0;
        $totalQuestions = 0;
        
        // Cần lưu vào bảng ket qua nếu cần chi tiết
        $ketQuaData = [];

        foreach ($lesson->phan as $phan) {
            foreach ($phan->cauhoi as $cauhoi) {
                $totalQuestions++;
                $questionKey = 'question_' . trim($cauhoi->MaCauHoi);
                $userAnswer = trim($request->input($questionKey));
                
                // Determine if correct based on DapAn column
                // Wait, if DapAn is 1 or something
                $isCorrect = false;
                if ($userAnswer !== null && $userAnswer !== '') {
                    if (($cauhoi->MaLoai ?? 'L01') === 'L02') {
                        $correctOption = $cauhoi->phuongancauhoi->first();
                        if ($correctOption && \App\Models\Baitest::compareAnswers($userAnswer, $correctOption->NDPA)) {
                            $isCorrect = true;
                            $correctCount++;
                        }
                    } else {
                        $selectedOption = $cauhoi->phuongancauhoi->first(function($opt) use ($userAnswer) {
                            return trim($opt->MaPA) == $userAnswer;
                        });
                        if ($selectedOption && (mb_strtolower(trim($selectedOption->DapAn), 'UTF-8') === 'dung' || mb_strtolower(trim($selectedOption->DapAn), 'UTF-8') === 'đúng' || $selectedOption->DapAn == '1')) {
                            $isCorrect = true;
                            $correctCount++;
                        }
                    }
                }
                
                $ketQuaData[] = [
                    'MaCauHoi' => $cauhoi->MaCauHoi,
                    'KetQuaChon' => $userAnswer
                ];
            }
        }
        
        $user = Auth::user();
        
        // Kiểm tra xem người dùng đã từng làm bài test này chưa
        $alreadyDone = Chitietlambai::where('UserID', $user->UserID)
            ->where('MaBai', $id)
            ->exists();

        $pointsMsg = '';
        if (!$alreadyDone) {
            $pointsEarned = $correctCount * 10;
            if ($pointsEarned > 0) {
                $user->TongDiem = ($user->TongDiem ?? 0) + $pointsEarned;
                $user->save();
                $pointsMsg = ' Bạn được cộng ' . $pointsEarned . ' điểm tích lũy.';
            }
        } else {
            $pointsMsg = ' (Bài test này đã làm trước đó, không cộng thêm điểm).';
        }

        // Generate a unique random ID for MaCTLB (length 10)
        do {
            $maCTLB = 'CT' . strtoupper(\Illuminate\Support\Str::random(8));
        } while (Chitietlambai::where('MaCTLB', $maCTLB)->exists());

        $chitiet = Chitietlambai::create([
            'MaCTLB' => $maCTLB,
            'UserID' => $user->UserID,
            'SoLanLam' => 1,
            'MaBai' => $id,
            'ThoiGianLam' => $duration > 0 ? $duration : 0,
            'SoCauDung' => $correctCount,
            'TongSoCau' => $totalQuestions,
            // CreatedAt is auto set by DB
        ]);
        
        // Lưu bảng `ket qua` (many-to-many with pivot)
        foreach($ketQuaData as $kq) {
            $chitiet->cauhoi()->attach($kq['MaCauHoi'], ['KetQuaChon' => $kq['KetQuaChon']]);
        }

        // Tự động nâng trình độ học viên (Phương án B: Hoàn thành ít nhất 5 bài ở trình độ hiện tại với kết quả >= 80%)
        $levelHierarchy = [
            'LV923tRM' => ['rank' => 1, 'name' => 'A1', 'next' => 'CDN10', 'codes' => ['LV923tRM', 'CDN01', 'CDN02']],
            'CDN01'    => ['rank' => 1, 'name' => 'A1', 'next' => 'CDN10', 'codes' => ['LV923tRM', 'CDN01', 'CDN02']],
            'CDN02'    => ['rank' => 1, 'name' => 'A1', 'next' => 'CDN10', 'codes' => ['LV923tRM', 'CDN01', 'CDN02']],
            
            'CDN10'    => ['rank' => 2, 'name' => 'A2', 'next' => 'CDN09', 'codes' => ['CDN10', 'CDN03', 'CDN04']],
            'CDN03'    => ['rank' => 2, 'name' => 'A2', 'next' => 'CDN09', 'codes' => ['CDN10', 'CDN03', 'CDN04']],
            'CDN04'    => ['rank' => 2, 'name' => 'A2', 'next' => 'CDN09', 'codes' => ['CDN10', 'CDN03', 'CDN04']],
            
            'CDN09'    => ['rank' => 3, 'name' => 'B1', 'next' => 'CDN08', 'codes' => ['CDN09', 'CDN05', 'CDN06']],
            'CDN05'    => ['rank' => 3, 'name' => 'B1', 'next' => 'CDN08', 'codes' => ['CDN09', 'CDN05', 'CDN06']],
            'CDN06'    => ['rank' => 3, 'name' => 'B1', 'next' => 'CDN08', 'codes' => ['CDN09', 'CDN05', 'CDN06']],
            
            'CDN08'    => ['rank' => 4, 'name' => 'B2', 'next' => null, 'codes' => ['CDN08', 'CDN07']],
            'CDN07'    => ['rank' => 4, 'name' => 'B2', 'next' => null, 'codes' => ['CDN08', 'CDN07']],
        ];

        $currentLvl = $user->current_level ?? 'LV923tRM';
        if (isset($levelHierarchy[$currentLvl])) {
            $lvlInfo = $levelHierarchy[$currentLvl];
            $currentCodes = $lvlInfo['codes'];
            
            // Đếm số lượng bài học duy nhất thuộc cấp độ hiện tại mà học viên đạt >= 80% câu đúng
            $highQualityCount = Chitietlambai::where('CHITIETLAMBAI.UserID', $user->UserID)
                ->join('baitest', 'CHITIETLAMBAI.MaBai', '=', 'baitest.MaBai')
                ->whereIn('baitest.MaCDN', $currentCodes)
                ->whereRaw('CHITIETLAMBAI.TongSoCau > 0')
                ->whereRaw('CHITIETLAMBAI.SoCauDung >= (CHITIETLAMBAI.TongSoCau * 0.8)')
                ->distinct('CHITIETLAMBAI.MaBai')
                ->count('CHITIETLAMBAI.MaBai');
                
            if ($highQualityCount >= 5 && $lvlInfo['next']) {
                $nextLvl = $lvlInfo['next'];
                $nextName = $levelHierarchy[$nextLvl]['name'];
                $user->current_level = $nextLvl;
                $user->save();
                
                $pointsMsg .= " Chúc mừng! Bạn đã hoàn thành xuất sắc {$highQualityCount} bài học ở trình độ hiện tại và được nâng lên trình độ mới: {$nextName}!";
            }
        }

        return redirect()->route('user.results.show', $maCTLB)->with('success', 'Nộp bài thành công! Bạn đúng ' . $correctCount . '/' . $totalQuestions . ' câu.' . $pointsMsg);
    }

    /**
     * [Xem kết quả làm bài chi tiết]
     * Hiển thị báo cáo kết quả chi tiết của một lượt làm bài đã hoàn thành ($id), đối chiếu giữa đáp án của học viên và đáp án chính xác của hệ thống.
     */
    public function showResult($id)
    {
        $user = Auth::user();
        $result = Chitietlambai::with(['baitest.phan.cauhoi.phuongancauhoi', 'cauhoi'])->where('UserID', $user->UserID)->findOrFail($id);
        
        // Mảng chứa các câu hỏi user đã chọn để so sánh
        $userAnswers = [];
        foreach($result->cauhoi as $c) {
            $userAnswers[$c->MaCauHoi] = $c->pivot->KetQuaChon;
        }

        return view('user.results.show', compact('result', 'userAnswers'));
    }

    /**
     * [Cập nhật/Thiết lập lại Khảo sát mục tiêu]
     * Xử lý thiết lập lộ trình học cá nhân (bao gồm mục tiêu học tập, trình độ hiện tại, thời lượng học mục tiêu mỗi ngày) hoặc xóa bỏ thiết lập khảo sát để làm lại từ đầu.
     */
    public function updateSurvey(Request $request)
    {
        $user = Auth::user();
        
        // If it's a reset request
        if ($request->input('daily_target_time') == 0 || $request->input('daily_target_time') === '0') {
            $user->learning_goal = null;
            $user->current_level = null;
            $user->daily_target_time = null;
            $user->save();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Đã đặt lại khảo sát thành công!'
                ]);
            }
            return redirect()->back()->with('success', 'Đã đặt lại khảo sát thành công!');
        }
        
        $request->validate([
            'learning_goal' => 'required|string|max:50',
            'current_level' => 'required|string|max:20',
            'daily_target_time' => 'required|integer|min:5|max:120',
        ]);
        
        $user->learning_goal = $request->learning_goal;
        $user->current_level = $request->current_level;
        $user->daily_target_time = (int) $request->daily_target_time;
        $user->save();
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Lộ trình cá nhân đã được thiết lập thành công!'
            ]);
        }
        
        return redirect()->back()->with('success', 'Thiết lập lộ trình học tập thành công!');
    }
}
