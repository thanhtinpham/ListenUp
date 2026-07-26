<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cauhoi;
use App\Models\Baitest;
use App\Models\Capdonghe;
use App\Models\Chude;
use App\Models\Phan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PlacementTestController extends Controller
{
    // Cấp độ đi từ Dễ -> Khó: A1 -> A2 -> B1 -> B2
    private $levelMap = [
        1 => 'LV923tRM', // A1
        2 => 'CDN10',    // A2
        3 => 'CDN09',    // B1
        4 => 'CDN08',    // B2
    ];

    /**
     * [Trang chủ Kiểm tra đầu vào]
     * Hiển thị giao diện bắt đầu kiểm tra trình độ đầu vào hoặc tự chọn nhanh cấp độ học tập và chủ đề yêu thích.
     */
    public function index()
    {
        $testsCount = Baitest::where('is_placement', true)->count();
        $levels = Capdonghe::all();
        $topics = Chude::all();
        return view('user.placement.index', compact('testsCount', 'levels', 'topics'));
    }

    /**
     * [Tự chọn cấp độ & chủ đề yêu thích]
     * Lưu thông tin cấp độ hiện tại và chủ đề yêu thích được người học tự lựa chọn trực tiếp vào cơ sở dữ liệu.
     */
    public function selectLevel(Request $request)
    {
        $request->validate([
            'current_level' => 'required|string',
            'favorite_topic' => 'nullable|string'
        ]);

        $user = Auth::user();
        if ($user) {
            $user->current_level = $request->current_level;
            $user->favorite_topic = $request->favorite_topic;
            $user->save();
        }

        return redirect()->route('user.dashboard')->with('success', 'Đã thiết lập trình độ và chủ đề yêu thích!');
    }

    /**
     * [Bắt đầu làm bài kiểm tra đầu vào]
     * Khởi tạo phiên làm việc (Session) chứa danh sách các mã bài kiểm tra đầu vào được sắp xếp theo cấu hình, lưu chủ đề yêu thích (nếu có) và chuyển hướng tới trang làm bài.
     */
    public function start(Request $request)
    {
        $request->validate([
            'favorite_topic' => 'nullable|string'
        ]);

        $user = Auth::user();
        if ($user && $request->filled('favorite_topic')) {
            $user->favorite_topic = $request->favorite_topic;
            $user->save();
        }

        $tests = Baitest::where('is_placement', true)->orderBy('placement_order', 'asc')->pluck('MaBai')->toArray();
        
        if (empty($tests)) {
            return redirect()->route('user.placement.index')->with('error', 'Chưa có bài test đầu vào nào được cấu hình.');
        }

        Session::put('placement_test', [
            'test_ids' => $tests,
            'current_index' => 0,
            'results' => []
        ]);

        return redirect()->route('user.placement.test');
    }

    /**
     * [Giao diện câu hỏi bài kiểm tra đầu vào]
     * Hiển thị nội dung bài kiểm tra đầu vào hiện tại theo thứ tự, bao gồm các phần thi, câu hỏi và file âm thanh tương ứng. Chuyển hướng tới trang kết quả nếu đã hoàn thành toàn bộ bài test.
     */
    public function test(Request $request)
    {
        $state = Session::get('placement_test');
        if (!$state || !isset($state['test_ids'])) {
            return redirect()->route('user.placement.index');
        }

        if ($state['current_index'] >= count($state['test_ids'])) {
            return redirect()->route('user.placement.result');
        }

        $currentTestId = $state['test_ids'][$state['current_index']];
        $lesson = Baitest::with(['phan.cauhoi.phuongancauhoi', 'phan.tepamthanh', 'chude'])
            ->where('MaBai', $currentTestId)
            ->first();
            
        if (!$lesson) {
            $state['current_index']++;
            Session::put('placement_test', $state);
            return redirect()->route('user.placement.test');
        }

        return view('user.placement.test', compact('lesson', 'state'));
    }

    /**
     * [Nộp bài kiểm tra đầu vào hiện tại]
     * Thực hiện chấm điểm bài kiểm tra hiện tại (hỗ trợ câu hỏi trắc nghiệm và câu hỏi điền từ), lưu kết quả vào session và chuyển sang bài kiểm tra tiếp theo.
     */
    public function submit(Request $request)
    {
        $state = Session::get('placement_test');
        if (!$state) {
            return redirect()->route('user.placement.index');
        }

        $currentTestId = $state['test_ids'][$state['current_index']];
        $lesson = Baitest::with(['phan.cauhoi.phuongancauhoi'])->find($currentTestId);
        
        $correctCount = 0;
        $totalQuestions = 0;

        if ($lesson) {
            foreach ($lesson->phan as $phan) {
                foreach ($phan->cauhoi as $cauhoi) {
                    $totalQuestions++;
                    $questionKey = 'question_' . trim($cauhoi->MaCauHoi);
                    $userAnswer = trim($request->input($questionKey));
                    
                    if ($userAnswer !== null && $userAnswer !== '') {
                        if (($cauhoi->MaLoai ?? 'L01') === 'L02') {
                            $correctOption = $cauhoi->phuongancauhoi->first();
                            if ($correctOption && Baitest::compareAnswers($userAnswer, $correctOption->NDPA)) {
                                $correctCount++;
                            }
                        } else {
                            $selectedOption = $cauhoi->phuongancauhoi->first(function($opt) use ($userAnswer) {
                                return trim($opt->MaPA) == $userAnswer;
                            });
                            if ($selectedOption && (mb_strtolower(trim($selectedOption->DapAn), 'UTF-8') === 'dung' || mb_strtolower(trim($selectedOption->DapAn), 'UTF-8') === 'đúng' || $selectedOption->DapAn == '1')) {
                                $correctCount++;
                            }
                        }
                    }
                }
            }
        }

        $state['results'][] = [
            'test_id' => $currentTestId,
            'level_code' => $lesson ? $lesson->MaCDN : null,
            'correct' => $correctCount,
            'total' => $totalQuestions
        ];

        $state['current_index']++;
        Session::put('placement_test', $state);

        return redirect()->route('user.placement.test');
    }

    /**
     * [Tổng hợp kết quả & Đánh giá trình độ]
     * Đánh giá tỉ lệ chính xác của từng bài kiểm tra đầu vào (với điều kiện đạt trên 50% câu đúng), tự động xếp lớp phù hợp nhất (A1-B2) cho học viên, lưu vào thông tin tài khoản người dùng và xóa session bài test.
     */
    public function result()
    {
        $state = Session::get('placement_test');
        if (!$state) {
            return redirect()->route('user.placement.index');
        }

        $results = $state['results'];
        $finalLevelName = 'A1 - Beginner'; // Default fallback
        $bestLevelNumeric = 1;
        $bestCode = 'LV923tRM';
        
        $levelNames = [
            'LV923tRM' => ['numeric' => 1, 'name' => 'A1 - Beginner'],
            'CDN10' => ['numeric' => 2, 'name' => 'A2 - Elementary'],
            'CDN09' => ['numeric' => 3, 'name' => 'B1 - Intermediate'],
            'CDN08' => ['numeric' => 4, 'name' => 'B2 - Upper Int.'],
        ];

        foreach ($results as $res) {
            if ($res['total'] > 0) {
                $accuracy = $res['correct'] / $res['total'];
                if ($accuracy >= 0.8) { // Pass criteria 80%
                    $code = $res['level_code'];
                    if (isset($levelNames[$code]) && $levelNames[$code]['numeric'] > $bestLevelNumeric) {
                        $bestLevelNumeric = $levelNames[$code]['numeric'];
                        $bestCode = $code;
                        $finalLevelName = $levelNames[$code]['name'];
                    }
                }
            }
        }

        $user = Auth::user();
        if ($user) {
            $user->current_level = $bestCode;
            $user->save();
        }

        Session::forget('placement_test');

        return view('user.placement.result', compact('finalLevelName', 'results'));
    }
}
