{{--
    [Component Form Thẻ Lật Ghi Nhớ - content-map6.blade.php]
    Mục đích: Biểu mẫu cấu hình câu hỏi lật thẻ bài ghi nhớ từ (Flashcard Matching) cho Map 6, gồm nghĩa Tiếng Việt (thẻ chữ) và từ Tiếng Anh (thẻ âm thanh).
--}}
@if($mode === 'item')
    @php
        $correctOpt = $question->phuongancauhoi->firstWhere('DapAn', 'Dung') ?? $question->phuongancauhoi->first();
        $englishVal = $correctOpt ? preg_replace('/^[A-D]\.\s*/', '', $correctOpt->NDPA) : '';
    @endphp
    <div class="mt-2">
        <span class="badge bg-success p-2" style="font-size: 0.9rem;">
            <i class="fas fa-check-circle me-1"></i> Tiếng Anh: <strong>{{ $englishVal }}</strong>
        </span>
    </div>

@elseif($mode === 'add')
    <div class="mb-3">
        <label class="form-label fw-bold">Nghĩa Tiếng Việt (Thẻ Tiếng Việt)</label>
        <input type="text" name="NDCauHoi" class="form-control" placeholder="VD: con cừu" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Từ Tiếng Anh (Thẻ Audio phát âm)</label>
        <input type="text" name="OptionA" class="form-control" placeholder="VD: sheep" required>
    </div>

@elseif($mode === 'edit')
    @php
        $correctOpt = $question->phuongancauhoi->firstWhere('DapAn', 'Dung') ?? $question->phuongancauhoi->first();
        $word = $correctOpt ? preg_replace('/^[A-D]\.\s*/', '', $correctOpt->NDPA) : '';
    @endphp
    <div class="mb-3">
        <label class="form-label fw-bold">Nghĩa Tiếng Việt (Thẻ Tiếng Việt)</label>
        <input type="text" name="NDCauHoi" class="form-control" value="{{ $question->NDCauHoi }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Từ Tiếng Anh (Thẻ Audio phát âm)</label>
        <input type="text" name="OptionA" class="form-control" value="{{ $word }}" required>
    </div>
@endif
