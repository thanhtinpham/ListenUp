{{--
    [Component Game Ô Chữ - map1.blade.php]
    Mục đích: Bản vẽ ô chữ trò chơi (Crossword Game). Gồm 3 cột: Cột 1 (Hộp giải mã ô chữ hiện tại), Cột 2 (Bộ phát gợi ý audio/văn bản), Cột 3 (Bảng lưới ô chữ kết quả).
--}}
<!-- CẤU TRÚC 2 CỘT TRÒ CHƠI Ô CHỮ TƯƠNG TÁC -->
<div id="game-workspace" class="flex flex-col lg:flex-row gap-6 w-full items-stretch relative z-10 transition-all duration-500">
    
    <!-- CỘT 1 (BÊN TRÁI): Hộp giải mã hoạt động (Solver Box) -->
    <div id="solver-column" class="bg-white/90 backdrop-blur border border-indigo-100 rounded-3xl p-6 shadow-sm flex flex-col justify-between transition-all duration-500 relative overflow-hidden">
        <!-- Hình chìm trang trí bàn phím -->
        <div class="absolute -right-4 -bottom-6 text-indigo-500/5 pointer-events-none select-none">
            <i class="fas fa-keyboard text-9xl"></i>
        </div>

        <form action="{{ route('user.games.submit', $map->MaBanDo) }}" method="POST" id="crossword-form" class="space-y-6 h-full flex flex-col justify-between relative z-10">
            @csrf
            <input type="hidden" name="test_id" value="{{ $test->MaBai }}">
            <input type="hidden" name="start_time" value="{{ time() }}">

            <!-- Các thẻ input ẩn để submit dữ liệu lên server -->
            @foreach($test->phan as $index => $phan)
                @php $cauhoi = $phan->cauhoi->first(); @endphp
                @if($cauhoi)
                    <input type="hidden" name="answers[{{ $cauhoi->MaCauHoi }}]" id="ans-{{ $cauhoi->MaCauHoi }}" value="">
                @endif
            @endforeach

            <div class="space-y-4 flex-grow flex flex-col justify-start">
                <div class="space-y-6">
                    <div class="flex items-center gap-3 border-b border-indigo-100 pb-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/10">
                            <i class="fas fa-terminal text-xs"></i>
                        </div>
                        <h5 class="font-extrabold text-indigo-900 mb-0 tracking-wide text-sm uppercase">Hộp Giải Mã Hoạt Động</h5>
                    </div>

                    <!-- Bong bóng trợ lý AI Mascot dễ thương -->
                    <div class="flex items-center gap-3 bg-gradient-to-r from-indigo-500/5 to-purple-500/5 border border-indigo-500/10 p-3.5 rounded-2xl relative overflow-hidden select-none">
                        <div class="absolute right-0 top-1/2 -translate-y-1/2 opacity-15 pointer-events-none">
                            <img src="{{ asset('images/cyber_mascot_helper.png') }}" class="w-24 h-24 object-contain rotate-12">
                        </div>
                        <img src="{{ asset('images/cyber_mascot_helper.png') }}" class="w-12 h-12 object-contain animate-bounce shrink-0" style="animation-duration: 4s;">
                        <div>
                            <div class="text-[9px] font-black text-indigo-600 uppercase tracking-widest leading-none mb-1">AI Decryptor assistant</div>
                            <div class="text-xs font-bold text-slate-500 leading-normal">Gõ ký tự vào ô, nhấn "Nghe đáp án" để mở máy phát gợi ý câu đố tương ứng.</div>
                        </div>
                    </div>

                    <div class="middle-solver-deck">
                        @foreach($test->phan as $index => $phan)
                            @php
                                $cauhoi = $phan->cauhoi->first();
                                if (!$cauhoi) continue;
                                $correctOpt = $cauhoi->phuongancauhoi->firstWhere('DapAn', 'Dung');
                                $word = $correctOpt ? preg_replace('/^[A-D]\.\s*/', '', $correctOpt->NDPA) : '';
                                $word = strtoupper(trim($word));
                                $letters = str_split($word);
                            @endphp
                            
                            <div class="row-solver-box space-y-5" id="solver-box-{{ $index }}" style="display: {{ $index === 0 ? 'block' : 'none' }};">
                                <div class="flex items-center justify-between border-b border-indigo-50 pb-2 select-none">
                                    <span class="text-xs font-black text-indigo-600 uppercase tracking-wider">Giải câu: Hàng ngang {{ $index + 1 }}</span>
                                    <span class="text-xs font-black px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-600 border border-indigo-100">{{ count($letters) }} chữ cái</span>
                                </div>

                                <!-- Các ô chữ hàng ngang và nút nghe đặt cạnh nhau -->
                                <div class="flex flex-col items-center gap-3 py-2">
                                    <div class="flex items-center gap-3 py-1 justify-center flex-wrap">
                                        <!-- Lưới ô nhập ký tự -->
                                        <div class="flex items-center gap-1 active-cells-group" data-row-idx="{{ $index }}">
                                            @foreach($letters as $charIdx => $char)
                                                <div class="crossword-cell flex items-center justify-center rounded-xl border-2 border-b-4 border-slate-200 transition-all duration-150"
                                                     style="width: 38px; height: 38px;">
                                                    <input type="text" 
                                                           maxlength="1" 
                                                           autocomplete="off"
                                                           spellcheck="false"
                                                           class="active-char-input w-full h-full border-0 text-center font-black text-lg uppercase focus:ring-0 focus:outline-none" 
                                                           style="background: transparent; color: #1e3a8a; caret-color: #2563eb;"
                                                           data-row="{{ $index }}"
                                                           data-col="{{ $charIdx }}"
                                                           data-question-id="{{ $cauhoi->MaCauHoi }}"
                                                           oninput="handleActiveCharInput(event, {{ $index }}, {{ $charIdx }}, {{ count($letters) }})"
                                                           onkeydown="handleActiveBackspace(event, {{ $index }}, {{ $charIdx }})">
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- Nút bấm nghe kèm văn bản -->
                                        <button type="button" 
                                                class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-black text-xs shadow-md active:scale-95 transition-all cursor-pointer shrink-0 tracking-wider flex items-center gap-1.5 border border-blue-400/20"
                                                onclick="toggleClueTransmitter({{ $index }})">
                                            <i class="fas fa-volume-up animate-pulse"></i> Nghe đáp án
                                        </button>
                                    </div>
                                </div>

                                <!-- Nút bấm kiểm tra đáp án -->
                                <div class="flex justify-center select-none pt-2">
                                    <button type="button" 
                                            onclick="checkActiveRowAnswer({{ $index }}, '{{ $word }}')"
                                            class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 hover:from-indigo-600 hover:to-pink-600 text-white font-extrabold px-6 py-2.5 border-b-4 border-indigo-700 rounded-xl active:translate-y-[2px] active:border-b-2 transition-all shadow-md shadow-indigo-500/10">
                                        Kiểm tra đáp án
                                    </button>
                                </div>

                                <!-- Cảnh báo phản hồi kết quả hàng ngang -->
                                <div id="row-feedback-{{ $index }}" class="hidden p-3.5 rounded-xl text-center font-bold text-sm transition-all duration-300"></div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- BỘ PHÁT GỢI Ý (Được gộp vào dưới hộp giải mã để lấp khoảng trống) -->
                <div id="hint-section" class="pt-4 border-t border-indigo-100 space-y-4 relative z-10">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-pink-500 to-rose-600 text-white flex items-center justify-center shadow-md shadow-pink-500/10">
                            <i class="fas fa-headphones text-xs"></i>
                        </div>
                        <h5 class="font-extrabold text-pink-900 mb-0 tracking-wide text-sm uppercase">Bộ Phát Gợi Ý</h5>
                    </div>
                    
                    <!-- Nội dung văn bản câu hỏi gợi ý -->
                    <div class="text-base text-slate-800 font-semibold bg-gradient-to-r from-pink-500/5 to-rose-500/5 border-l-4 border-pink-400 p-4 rounded-r-2xl shadow-sm leading-relaxed">
                        <div class="text-[9px] font-black text-pink-500 uppercase tracking-widest mb-1">Gợi ý câu hỏi</div>
                        <div id="hint-text-display" class="text-sm">Hãy nhấn nút "Nghe đáp án" để tải gợi ý.</div>
                    </div>
                    
                    <!-- Trình phát âm thanh gợi ý -->
                    <div id="hint-audio-container" class="p-3 rounded-2xl border border-pink-100 bg-white shadow-inner flex flex-col gap-2 hidden">
                        <div class="flex items-center gap-2">
                            <div class="flex items-end gap-0.5 h-4 w-6">
                                <span class="w-1 bg-pink-500 rounded-full animate-sound-bar-1" style="height: 100%"></span>
                                <span class="w-1 bg-pink-400 rounded-full animate-sound-bar-2" style="height: 60%"></span>
                                <span class="w-1 bg-pink-600 rounded-full animate-sound-bar-3" style="height: 80%"></span>
                                <span class="w-1 bg-pink-300 rounded-full animate-sound-bar-4" style="height: 40%"></span>
                            </div>
                            <span class="text-[10px] font-black text-pink-600 uppercase tracking-wider">Hệ thống âm thanh</span>
                        </div>
                        <audio id="hint-audio-element" class="w-full custom-audio" controls></audio>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- CỘT 3 (BÊN PHẢI): Bảng giải mã đáp án (Hiện đáp án đúng khi hoàn thành, trống lúc đầu) -->
    <div id="board-column" class="bg-white/90 backdrop-blur border border-indigo-100 rounded-3xl p-6 shadow-sm flex flex-col justify-between transition-all duration-500 relative overflow-hidden">
        <!-- Hình chìm trang trí bảng chơi -->
        <div class="absolute -right-4 -bottom-6 text-emerald-500/5 pointer-events-none select-none">
            <i class="fas fa-gamepad text-9xl"></i>
        </div>

        <div class="space-y-6 relative z-10">
            <div class="flex items-center gap-3 border-b border-emerald-100 pb-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-md shadow-emerald-500/10">
                    <i class="fas fa-grid-horizontal text-xs"></i>
                </div>
                <h5 class="font-extrabold text-emerald-950 mb-0 tracking-wide text-sm uppercase">Bảng Giải Mã Đáp Án</h5>
            </div>
            
            <!-- Sơ đồ lưới ô chữ -->
            <div class="w-full overflow-x-auto custom-scrollbar py-6 px-3 bg-blue-50/10 border-2 border-indigo-100/30 rounded-2xl shadow-inner relative flex justify-start">
                <div class="flex flex-col gap-4 min-w-[760px] py-2 mx-auto">
                    
                    @php
                        // Compute alignment columns
                        $maxViTriGiao = 0;
                        foreach($test->phan as $phan) {
                            $cauhoi = $phan->cauhoi->first();
                            if ($cauhoi && (int)$cauhoi->ViTriGiao > $maxViTriGiao) {
                                $maxViTriGiao = (int)$cauhoi->ViTriGiao;
                            }
                        }
                        $keyColIndex = $maxViTriGiao + 1;

                        // Rainbow row colors array for beautiful game styling
                        $rowColors = [
                            'from-pink-500 to-rose-500 shadow-rose-500/20 text-white border-rose-300',
                            'from-amber-400 to-orange-500 shadow-orange-500/20 text-white border-orange-300',
                            'from-emerald-400 to-teal-500 shadow-teal-500/20 text-white border-teal-300',
                            'from-cyan-400 to-blue-500 shadow-blue-500/20 text-white border-blue-300',
                            'from-indigo-500 to-purple-600 shadow-purple-500/20 text-white border-purple-300',
                            'from-violet-500 to-fuchsia-600 shadow-fuchsia-500/20 text-white border-fuchsia-300',
                        ];
                    @endphp

                    @foreach($test->phan as $index => $phan)
                        @php
                            $cauhoi = $phan->cauhoi->first();
                            if (!$cauhoi) continue;
                            $correctOpt = $cauhoi->phuongancauhoi->firstWhere('DapAn', 'Dung');
                            $word = $correctOpt ? preg_replace('/^[A-D]\.\s*/', '', $correctOpt->NDPA) : '';
                            $word = strtoupper(trim($word));
                            $letters = str_split($word);
                            $viTriGiao = (int)$cauhoi->ViTriGiao;
                            $startCol = $keyColIndex - $viTriGiao;
                            $colorClass = $rowColors[$index % count($rowColors)];
                        @endphp

                        <div class="crossword-row flex items-center gap-3" data-row-idx="{{ $index }}" id="left-row-{{ $index }}">
                            <!-- Nút số hàng (Kích hoạt thay đổi hàng đang giải) -->
                            <button type="button" 
                                    id="left-pencil-{{ $index }}"
                                    class="pencil-btn flex items-center justify-center font-black shadow-md w-9 h-9 rounded-xl border bg-gradient-to-br {{ $colorClass }} hover:scale-110 active:scale-95 transition-all duration-200 shrink-0 cursor-pointer"
                                    onclick="jumpToRow({{ $index }})">
                                {{ $index + 1 }}
                            </button>

                            <!-- Các ô chữ kết quả (Ban đầu trống) -->
                            <div class="cells-wrapper grid gap-1 shrink-0" style="grid-template-columns: repeat(20, 38px); width: calc(20 * 39px);">
                                @foreach($letters as $charIdx => $char)
                                    @php
                                        $colIndex = $startCol + $charIdx;
                                        $isKey = ($charIdx == $viTriGiao);
                                    @endphp
                                    <div id="left-cell-{{ $index }}-{{ $charIdx }}"
                                         class="crossword-cell flex items-center justify-center rounded-xl border-2 border-b-4 {{ $isKey ? 'key-cell border-amber-400 bg-gradient-to-br from-amber-50 to-yellow-100 shadow-[0_3px_0_#d97706]' : 'border-slate-200 bg-white' }} font-black text-lg uppercase transition-all duration-300 select-none cursor-pointer"
                                         style="grid-column: {{ $colIndex }}; height: 38px; color: #1e3a8a;"
                                         onclick="jumpToRow({{ $index }})">
                                         <!-- Blank placeholder -->
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Nút nộp bài hoàn thành thử thách -->
        <div class="flex justify-center pt-6 border-t border-indigo-50 relative z-10">
            <button type="submit" 
                    form="crossword-form"
                    class="group relative flex items-center gap-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-extrabold text-base tracking-wider px-8 py-4 rounded-2xl shadow-lg shadow-emerald-500/25 hover:scale-105 active:scale-95 transition-all duration-300 border border-emerald-400/20"
                    id="btn-submit-test">
                <i class="fas fa-trophy text-amber-200 group-hover:animate-bounce"></i>
                HOÀN THÀNH THỬ THÁCH
            </button>
        </div>
    </div>

</div>

<style>
    /* Thiết lập chiều rộng 2 cột */
    #solver-column {
        width: 100%;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    #board-column {
        width: 100%;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @media (min-width: 1024px) {
        #solver-column { width: 42%; }
        #board-column { width: 58%; }
    }

    /* Thiết kế ô chữ giống phím bấm cơ học tactile */
    .crossword-cell {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 3px 0 rgba(148, 163, 184, 0.3); /* Slate-400 depth */
        border-color: #e2e8f0;
    }
    .crossword-cell:hover {
        border-color: #818cf8 !important; /* indigo-400 */
        transform: translateY(-1px);
    }
    .crossword-cell:focus-within {
        border-color: #a855f7 !important; /* purple-500 */
        border-bottom-width: 2px !important;
        transform: translateY(2px);
        box-shadow: 0 1px 0 rgba(168, 85, 247, 0.2), 0 0 12px rgba(168, 85, 247, 0.25) !important;
        background-color: #faf5ff !important; /* purple-50 */
    }
    
    /* Các ô của từ khóa hàng dọc màu vàng nổi bật */
    .key-cell {
        background: linear-gradient(135deg, #fef08a, #fde047) !important; /* yellow-200 to yellow-300 */
        box-shadow: 0 3px 0 #ca8a04 !important;
        border-color: #fbbf24 !important;
    }
    .key-cell input {
        color: #ca8a04 !important; /* yellow-700 */
    }

    /* Đánh dấu hàng đang giải */
    .active-row .crossword-cell {
        border-color: #c084fc; /* purple-400 */
        background-color: #faf5ff;
    }
    .active-row .crossword-cell.key-cell {
        border-color: #fbbf24;
        background: linear-gradient(135deg, #fef9c3, #fde047) !important;
    }

    /* Ghi đè màu sắc của ô đã giải đúng thành màu xanh lá */
    .crossword-cell.solved-cell {
        background: linear-gradient(135deg, #10b981, #059669) !important; /* emerald-500 to emerald-600 */
        color: #ffffff !important;
        border-color: #047857 !important; /* emerald-700 */
        box-shadow: 0 3px 0 #065f46 !important;
    }
    
    /* Ghi đè màu sắc của ô từ khóa hàng dọc đã giải đúng thành màu cam/vàng amber */
    .crossword-cell.solved-key-cell {
        background: linear-gradient(135deg, #f59e0b, #ea580c) !important; /* amber-500 to orange-600 */
        color: #ffffff !important;
        border-color: #c2410c !important; /* orange-700 */
        box-shadow: 0 3px 0 #9a3412 !important; /* orange-800 */
    }
    
    /* Nút chỉ mục hàng nhấp nháy khi active */
    .active-row .pencil-btn {
        animation: pulse-active-blue 1.5s infinite alternate;
        background: linear-gradient(135deg, #a855f7, #6366f1) !important; /* purple to indigo */
        box-shadow: 0 0 14px rgba(168, 85, 247, 0.4) !important;
        border-color: #d8b4fe !important;
        color: #ffffff !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Theo dõi hàng đang hoạt động trong vòng lặp game
        window.activeRowIndex = 0;

        // Mảng dữ liệu gợi ý tải từ biến PHP Blade
        const cluesData = [
            @if(!empty($test->TuKhoaHangDoc))
                @foreach($test->phan as $index => $phan)
                    @php
                        $cauhoi = $phan->cauhoi->first();
                    @endphp
                    {
                        index: {{ $index }},
                        question: "{!! addslashes($cauhoi ? $cauhoi->NDCauHoi : '') !!}",
                        audioUrl: "{{ $phan->tepamthanh ? asset('storage/' . $phan->tepamthanh->DuongDan) : '' }}"
                    },
                @endforeach
            @endif
        ];

        window.activeHintIndex = null;

        // Bật/tắt bảng phát âm thanh gợi ý
        /**
         * [Bật/tắt/phát gợi ý]
         * Phát hoặc dừng âm thanh gợi ý của hàng ô chữ chỉ định. Cập nhật câu hỏi và nạp file audio nghe tương ứng.
         */
        window.toggleClueTransmitter = function(index) {
            const audioElement = document.getElementById('hint-audio-element');
            const audioContainer = document.getElementById('hint-audio-container');
            const hintTextDisplay = document.getElementById('hint-text-display');
            
            // Dừng các luồng âm thanh đang phát nếu là hàng khác
            if (window.activeHintIndex !== index) {
                if (audioElement) {
                    audioElement.pause();
                }

                const clue = cluesData[index];
                if (clue) {
                    hintTextDisplay.innerText = clue.question;
                    
                    if (clue.audioUrl) {
                        audioContainer.classList.remove('hidden');
                        audioElement.src = clue.audioUrl;
                        audioElement.load();
                        audioElement.play().catch(err => console.log('Autoplay blocked', err));
                    } else {
                        audioContainer.classList.add('hidden');
                        audioElement.src = '';
                    }
                    
                    window.activeHintIndex = index;
                }
            } else {
                // Nếu cùng hàng, toggle play/pause
                if (audioElement && audioElement.src) {
                    if (audioElement.paused) {
                        audioElement.play().catch(err => console.log('Playback blocked', err));
                    } else {
                        audioElement.pause();
                    }
                }
            }
        };

        // Hàm nhảy hàng (chuyển đổi hộp giải ở cột bên trái)
        /**
         * [Chuyển hàng ô chữ được chọn]
         * Thay đổi hàng đang giải trên giao diện: ẩn các hàng khác, hiển thị hàng mới, tự động lấy nét (focus) vào ô nhập đầu tiên và tự động đồng bộ hóa nội dung gợi ý bên dưới.
         */
        window.jumpToRow = function(index) {
            window.activeRowIndex = index;

            // Dừng tất cả các tệp âm thanh đang phát
            document.querySelectorAll('audio').forEach(audio => {
                audio.pause();
            });

            // Bật/tắt lớp active trên các hàng ô chữ
            document.querySelectorAll('.crossword-row').forEach(row => {
                row.classList.remove('active-row');
            });
            const activeRow = document.getElementById('left-row-' + index);
            if (activeRow) {
                activeRow.classList.add('active-row');
            }

            // Bật/tắt các hộp giải tương ứng ở cột bên trái
            document.querySelectorAll('.row-solver-box').forEach(box => {
                box.style.display = 'none';
            });
            const selectedSolver = document.getElementById('solver-box-' + index);
            if (selectedSolver) {
                selectedSolver.style.display = 'block';
                // Tự động focus vào ô nhập ký tự đầu tiên
                const firstInput = selectedSolver.querySelector('.active-char-input');
                if (firstInput) firstInput.focus();
            }

            // Tự động cập nhật nội dung gợi ý câu hỏi của hàng mới vào bộ phát gợi ý bên dưới
            const clue = cluesData[index];
            if (clue) {
                document.getElementById('hint-text-display').innerText = clue.question;
                const audioContainer = document.getElementById('hint-audio-container');
                const audioElement = document.getElementById('hint-audio-element');
                
                if (clue.audioUrl) {
                    audioContainer.classList.remove('hidden');
                    audioElement.src = clue.audioUrl;
                    audioElement.load();
                } else {
                    audioContainer.classList.add('hidden');
                    audioElement.src = '';
                }
                window.activeHintIndex = index;
            }
        };

        // Xử lý sự kiện gõ phím bên trong hộp giải
        /**
         * [Xử lý nhập ký tự của ô chữ]
         * Chuẩn hóa ký tự tiếng Việt thành chữ không dấu viết hoa và tự động chuyển con trỏ sang ô tiếp theo sau khi gõ.
         */
        window.handleActiveCharInput = function(event, rowIdx, colIdx, wordLength) {
            const input = event.target;
            
            // Normalize Vietnamese letters to uppercase English
            let val = input.value;
            val = val.replace(/à|á|ạ|ả|ã|â|ần|ấn|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g, "a")
                     .replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g, "e")
                     .replace(/ì|í|ị|ỉ|ĩ/g, "i")
                     .replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g, "o")
                     .replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g, "u")
                     .replace(/ỳ|ý|ỵ|ỷ|ỹ/g, "y")
                     .replace(/đ/g, "d")
                     .replace(/À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ/g, "A")
                     .replace(/È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ/g, "E")
                     .replace(/Ì|Í|Ị|Ỉ|Ĩ/g, "I")
                     .replace(/Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ/g, "O")
                     .replace(/Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ/g, "U")
                     .replace(/Ỳ|Ý|Ỵ|Ỷ|Ỹ/g, "Y")
                     .replace(/Đ/g, "D");
            val = val.normalize('NFD').replace(/[\u0300-\u036f]/g, "");
            val = val.toUpperCase().trim().replace(/[^A-Z]/g, '');
            
            if (val.length > 0) {
                val = val.charAt(val.length - 1);
            }
            input.value = val;

            updateRowHiddenAnswer(rowIdx);

            // Di chuyển tiêu điểm sang ô tiếp theo
            if (val.length > 0 && colIdx < wordLength - 1) {
                setTimeout(() => {
                    const solverBox = input.closest('.row-solver-box');
                    if (solverBox) {
                        const inputs = Array.from(solverBox.querySelectorAll('.active-char-input'));
                        const nextInput = inputs[colIdx + 1];
                        if (nextInput) {
                            nextInput.focus();
                        }
                    }
                }, 20);
            }
        };

        // Xử lý các phím điều hướng Backspace và Enter
        /**
         * [Xử lý xóa ký tự bằng phím Backspace / Enter]
         * Tự động quay lại ô nhập phía trước nếu xóa ô trống, hoặc thực hiện kiểm tra đáp án nếu nhấn phím Enter.
         */
        window.handleActiveBackspace = function(event, rowIdx, colIdx) {
            const input = event.target;
            if (event.key === 'Backspace') {
                if (input.value.length === 0 && colIdx > 0) {
                    setTimeout(() => {
                        const solverBox = input.closest('.row-solver-box');
                        if (solverBox) {
                            const inputs = Array.from(solverBox.querySelectorAll('.active-char-input'));
                            const prevInput = inputs[colIdx - 1];
                            if (prevInput) {
                                prevInput.focus();
                                prevInput.value = '';
                                updateRowHiddenAnswer(rowIdx);
                            }
                        }
                    }, 10);
                } else {
                    setTimeout(() => {
                        updateRowHiddenAnswer(rowIdx);
                    }, 10);
                }
            } else if (event.key === 'Enter') {
                event.preventDefault();
                const solverBox = input.closest('.row-solver-box');
                if (solverBox) {
                    const btn = solverBox.querySelector('button[onclick^="checkActiveRowAnswer"]');
                    if (btn) btn.click();
                }
            }
        };

        // Lưu phản hồi đã nhập vào các thẻ ẩn
        /**
         * [Cập nhật đáp án tạm thời vào input ẩn]
         * Ghép tất cả các ký tự đã nhập ở hàng hiện tại và cập nhật vào thẻ input ẩn tương ứng để gửi lên server khi submit form.
         */
        function updateRowHiddenAnswer(rowIdx) {
            const inputs = document.querySelectorAll(`.active-char-input[data-row="${rowIdx}"]`);
            let answer = '';
            let questionId = '';
            inputs.forEach(inp => {
                answer += inp.value;
                questionId = inp.getAttribute('data-question-id');
            });
            
            if (questionId) {
                const hiddenInp = document.getElementById('ans-' + questionId);
                if (hiddenInp) {
                    hiddenInp.value = answer;
                }
            }
        }

        // Xác thực kết quả câu trả lời của hàng hiện tại
        /**
         * [Kiểm tra đáp án của một hàng ô chữ]
         * So sánh kết quả người dùng nhập với đáp án chính xác của câu hỏi. Hiển thị thông báo, vẽ chữ lên bảng kết quả nếu đúng, và tự động chuyển sang hàng tiếp theo.
         */
        window.checkActiveRowAnswer = function(index, correctWord) {
            const inputs = document.querySelectorAll(`.active-char-input[data-row="${index}"]`);
            let userAns = '';
            inputs.forEach(inp => {
                userAns += inp.value;
            });
            userAns = userAns.toUpperCase().trim();
            correctWord = correctWord.toUpperCase().trim();

            const feedbackDiv = document.getElementById('row-feedback-' + index);
            
            if (userAns === correctWord) {
                // Cảnh báo thông báo đáp án đúng
                feedbackDiv.className = "p-3.5 rounded-xl text-center font-bold text-sm bg-emerald-50 text-emerald-800 border border-emerald-200 mt-4 block animate-fade-in";
                feedbackDiv.innerHTML = "🎉 CHÍNH XÁC!";
                
                // Lưu giá trị đúng vào các ô input ẩn để nộp
                const questionId = inputs[0].getAttribute('data-question-id');
                const hiddenInp = document.getElementById('ans-' + questionId);
                if (hiddenInp) {
                    hiddenInp.value = userAns;
                }

                // Hiển thị ký tự lên bảng kết quả ô chữ
                const letters = correctWord.split('');
                letters.forEach((char, charIdx) => {
                    const leftCell = document.getElementById(`left-cell-${index}-${charIdx}`);
                    if (leftCell) {
                        leftCell.innerHTML = char;
                        if (leftCell.classList.contains('key-cell')) {
                            leftCell.classList.add('solved-key-cell');
                            leftCell.classList.remove('bg-white', 'border-slate-200', 'key-cell', 'border-amber-400', 'bg-gradient-to-br', 'from-amber-50', 'to-yellow-100');
                        } else {
                            leftCell.classList.add('solved-cell');
                            leftCell.classList.remove('bg-white', 'border-slate-200');
                        }
                    }
                });

                // Đổi màu nút bút chì chỉ mục thành màu xanh lá khi đúng
                const pencilBtn = document.getElementById(`left-pencil-${index}`);
                if (pencilBtn) {
                    pencilBtn.classList.remove('border-blue-200', 'text-blue-600');
                    pencilBtn.classList.add('border-emerald-500', 'from-emerald-500', 'to-teal-600', 'text-white', 'shadow-emerald-500/20');
                }

                // Tự động chuyển sang hộp giải của hàng ngang tiếp theo
                setTimeout(() => {
                    const nextSolver = document.getElementById('solver-box-' + (index + 1));
                    if (nextSolver) {
                        jumpToRow(index + 1);
                    } else {
                        feedbackDiv.innerHTML = "🎉 CHÍNH XÁC! Bạn đã giải được tất cả hàng ngang!";
                    }
                }, 1200);
            } else {
                // Cảnh báo thông báo đáp án sai
                feedbackDiv.className = "p-3.5 rounded-xl text-center font-bold text-sm bg-red-50 text-red-800 border border-red-200 mt-4 block animate-fade-in";
                feedbackDiv.innerHTML = "❌ SAI RỒI! Hãy thử lại.";
                
                setTimeout(() => {
                    if (inputs[0]) inputs[0].focus();
                }, 800);
            }
        };

        // Khởi tạo bảng bằng cách chọn hàng đầu tiên khi tải xong
        if (document.querySelector('.crossword-row')) {
            jumpToRow(0);
        }
    });
</script>
