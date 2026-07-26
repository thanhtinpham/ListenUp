{{--
    [Component Form Cặp Từ Dễ Lầm Lẫn - content-map5.blade.php]
    Mục đích: Biểu mẫu cấu hình câu hỏi phân biệt cặp từ phát âm gần giống nhau (Minimal Pairs) cho Map 5, gồm gợi ý, từ đúng và các từ gây nhiễu.
--}}
@if($mode === 'item')
    @php
        $correctOpt = $question->phuongancauhoi->firstWhere('DapAn', 'Dung') ?? $question->phuongancauhoi->first();
        $correctWord = $correctOpt ? preg_replace('/^[A-D]\.\s*/', '', $correctOpt->NDPA) : '';
        $incorrectOpts = $question->phuongancauhoi->where('DapAn', '!=', 'Dung')->values();
    @endphp
    <div class="mt-2">
        <span class="badge bg-success p-2" style="font-size: 0.9rem;">
            <i class="fas fa-check-circle me-1"></i> Từ đúng: <strong>{{ $correctWord }}</strong>
        </span>
        @foreach($incorrectOpts as $idx => $incorrectOpt)
            <span class="badge bg-danger p-2 ms-1" style="font-size: 0.9rem;">
                <i class="fas fa-times-circle me-1"></i> Gây nhiễu {{ $idx+1 }}: <strong>{{ preg_replace('/^[A-D]\.\s*/', '', $incorrectOpt->NDPA) }}</strong>
            </span>
        @endforeach
    </div>

@elseif($mode === 'add')
    <div class="mb-3">
        <label class="form-label fw-bold">Gợi ý / Mô tả cặp từ</label>
        <input type="text" name="NDCauHoi" class="form-control" placeholder="VD: Cặp nguyên âm dài/ngắn" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold text-success">Từ phát âm đúng (Đáp án đúng)</label>
        <input type="text" name="OptionA" class="form-control" placeholder="VD: sheep" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold text-danger">Từ gây nhiễu 1 (Đáp án sai)</label>
        <input type="text" name="OptionB" class="form-control" placeholder="VD: ship" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold text-danger">Từ gây nhiễu 2 (Đáp án sai - Tùy chọn)</label>
        <input type="text" name="OptionC" class="form-control" placeholder="VD: shape">
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold text-danger">Từ gây nhiễu 3 (Đáp án sai - Tùy chọn)</label>
        <input type="text" name="OptionD" class="form-control" placeholder="VD: shop">
    </div>

@elseif($mode === 'edit')
    @php
        $correctOpt = $question->phuongancauhoi->firstWhere('DapAn', 'Dung') ?? $question->phuongancauhoi->first();
        $correctWord = $correctOpt ? preg_replace('/^[A-D]\.\s*/', '', $correctOpt->NDPA) : '';
        
        $incorrectOpts = $question->phuongancauhoi->where('DapAn', '!=', 'Dung')->values();
        $wrongWord1 = isset($incorrectOpts[0]) ? preg_replace('/^[A-D]\.\s*/', '', $incorrectOpts[0]->NDPA) : '';
        $wrongWord2 = isset($incorrectOpts[1]) ? preg_replace('/^[A-D]\.\s*/', '', $incorrectOpts[1]->NDPA) : '';
        $wrongWord3 = isset($incorrectOpts[2]) ? preg_replace('/^[A-D]\.\s*/', '', $incorrectOpts[2]->NDPA) : '';
    @endphp
    <div class="mb-3">
        <label class="form-label fw-bold">Gợi ý / Mô tả cặp từ</label>
        <input type="text" name="NDCauHoi" class="form-control" value="{{ $question->NDCauHoi }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold text-success">Từ phát âm đúng (Đáp án đúng)</label>
        <input type="text" name="OptionA" class="form-control" value="{{ $correctWord }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold text-danger">Từ gây nhiễu 1 (Đáp án sai)</label>
        <input type="text" name="OptionB" class="form-control" value="{{ $wrongWord1 }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold text-danger">Từ gây nhiễu 2 (Đáp án sai - Tùy chọn)</label>
        <input type="text" name="OptionC" class="form-control" value="{{ $wrongWord2 }}">
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold text-danger">Từ gây nhiễu 3 (Đáp án sai - Tùy chọn)</label>
        <input type="text" name="OptionD" class="form-control" value="{{ $wrongWord3 }}">
    </div>
@endif
