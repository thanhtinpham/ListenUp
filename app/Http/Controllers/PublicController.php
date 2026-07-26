<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Capdonghe;
use App\Models\Chude;
use App\Models\Baitest;

class PublicController extends Controller
{
    /**
     * [Trang chủ / Gợi ý bài học cá nhân hóa]
     * Hiển thị trang chủ, lấy tất cả các cấp độ nghe, bảng xếp hạng 10 người dùng có tổng điểm cao nhất,
     * và đưa ra danh sách 3 bài kiểm tra (baitest) được gợi ý dựa trên tiến trình, sở thích (cấp độ/chủ đề yêu thích)
     * hoặc các chủ đề yếu (độ chính xác < 80%) của người dùng hiện tại.
     */
    public function index()
    {
        $levels = Capdonghe::all();
        $topUsers = \App\Models\User::orderBy('TongDiem', 'desc')->take(10)->get();
        
        $recommendedTests = collect();
        if (auth()->check()) {
            $user = auth()->user();
            
            // 1. Phân tích các bài test đã làm để tìm các chủ đề yếu (chính xác trung bình < 80%)
            $topicStats = \App\Models\Chitietlambai::where('UserID', $user->UserID)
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

            // 2. Tìm bài học gợi ý (Tối đa 3 bài) theo cơ chế nhiều tầng: chủ đề yếu, chủ đề yêu thích, và các bài học fallback.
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
        }
        
        return view('welcome', compact('levels', 'topUsers', 'recommendedTests'));
    }

    /**
     * [Danh sách Cấp độ nghe]
     * Trả về danh sách tất cả các cấp độ nghe hiện có (ví dụ: A1, A2, B1, B2) để hiển thị cho người dùng lựa chọn.
     */
    public function levels()
    {
        $levels = Capdonghe::all();
        return view('public.levels.index', compact('levels'));
    }

    /**
     * [Chi tiết Cấp độ nghe]
     * Hiển thị thông tin chi tiết của một cấp độ nghe cụ thể theo mã cấp độ ($id), bao gồm danh sách các chủ đề
     * thuộc cấp độ đó và các bài học chưa được phân loại vào chủ đề nào.
     */
    public function levelDetail($id)
    {
        $level = Capdonghe::with('baitests.chude')->where('MaCDN', $id)->firstOrFail();
        
        // Lấy danh sách các chủ đề có trong cấp độ này
        $topicIds = $level->baitests->whereNotNull('MaCD')->where('MaCD', '!=', '')->pluck('MaCD')->unique();
        $topics = Chude::whereIn('MaCD', $topicIds)->get();

        // Lấy các bài test chỉ có cấp độ mà không có chủ đề (MaCD là null hoặc rỗng)
        $uncategorizedLessons = Baitest::where('MaCDN', $id)
            ->where(function($query) {
                $query->whereNull('MaCD')
                      ->orWhere('MaCD', '');
            })
            ->where('TrangThaiBai', 'Mo')
            ->get();

        return view('public.levels.show', compact('level', 'topics', 'uncategorizedLessons'));
    }

    /**
     * [Chi tiết Chủ đề theo Cấp độ]
     * Hiển thị danh sách các bài học thuộc một chủ đề cụ thể ($topic_id) trong một cấp độ nghe cụ thể ($level_id),
     * cùng các phần bài học và câu hỏi đi kèm.
     */
    public function topicDetail($level_id, $topic_id)
    {
        $level = Capdonghe::where('MaCDN', $level_id)->firstOrFail();
        $topic = Chude::where('MaCD', $topic_id)->firstOrFail();
        
        $lessons = Baitest::where('MaCDN', $level_id)
            ->where('MaCD', $topic_id)
            ->with(['phan.cauhoi'])
            ->get();

        return view('public.topics.show', compact('level', 'topic', 'lessons'));
    }

    /**
     * [Danh sách tất cả Chủ đề]
     * Lấy và hiển thị toàn bộ các chủ đề học tập có trong hệ thống.
     */
    public function topics()
    {
        $topics = \App\Models\Chude::all();
        return view('public.topics.index', compact('topics'));
    }

    /**
     * [Chi tiết Chủ đề theo Mã chủ đề]
     * Hiển thị chi tiết của một chủ đề cụ thể theo mã ($id) cùng tất cả bài học, cấp độ nghe và câu hỏi tương ứng.
     */
    public function topicDetailById($id)
    {
        $topic = \App\Models\Chude::findOrFail($id);
        $lessons = \App\Models\Baitest::where('MaCD', $id)->with(['capdonghe', 'phan.cauhoi'])->get();
        return view('public.topics.detail', compact('topic', 'lessons'));
    }

    /**
     * [Danh sách Bản đồ phiêu lưu / Trò chơi]
     * Hiển thị danh sách các bản đồ phiêu lưu sắp xếp theo thứ tự mã bản đồ, thông tin người dùng hiện tại,
     * và bảng xếp hạng 10 người chơi có điểm mạo hiểm (DiemMan) cao nhất.
     */
    public function games()
    {
        $games = \App\Models\Bandophieuluu::orderBy('MaBanDo')->get();
        $user = auth()->user();
        $gameRankings = \App\Models\User::where('DiemMan', '>', 0)
            ->orderBy('DiemMan', 'desc')
            ->take(10)
            ->get();
        return view('public.games.index', compact('games', 'user', 'gameRankings'));
    }

    /**
     * [Bảng xếp hạng chung]
     * Lấy và hiển thị bảng xếp hạng gồm:
     * - Top 10 người chơi có Điểm Mạo hiểm (DiemMan) cao nhất.
     * - Top 10 người học có Tổng Điểm học tập (TongDiem) cao nhất.
     */
    public function rankings()
    {
        // Get game rankings using DiemMan
        $gameRankings = \App\Models\User::where('DiemMan', '>', 0)
            ->orderBy('DiemMan', 'desc')
            ->take(10)
            ->get();
            
        // Get student rankings using TongDiem
        $studentRankings = \App\Models\User::where('TongDiem', '>', 0)
            ->orderBy('TongDiem', 'desc')
            ->take(10)
            ->get();
            
        return view('public.rankings.index', compact('gameRankings', 'studentRankings'));
    }
}
