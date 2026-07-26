{{--
    [Component Form Câu Hỏi Nối Từ Nâng Cao - content-map4.blade.php]
    Mục đích: Biểu mẫu cấu hình câu hỏi game nối từ định nghĩa nâng cao (Vocabulary Match Advanced) cho Map 4, gồm gợi ý nghĩa từ tiếng Việt và từ tiếng Anh đúng.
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
        <label class="form-label fw-bold">Gợi ý nghĩa từ / Định nghĩa</label>
        <input type="text" name="NDCauHoi" class="form-control" placeholder="VD: Lời chào thân thiện khi gặp mặt" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Từ/Cụm từ Tiếng Anh</label>
        <input type="text" name="OptionA" class="form-control" placeholder="VD: hello" required>
    </div>

@elseif($mode === 'edit')
    @php
        $correctOpt = $question->phuongancauhoi->firstWhere('DapAn', 'Dung') ?? $question->phuongancauhoi->first();
        $word = $correctOpt ? preg_replace('/^[A-D]\.\s*/', '', $correctOpt->NDPA) : '';
    @endphp
    <div class="mb-3">
        <label class="form-label fw-bold">Gợi ý nghĩa từ / Định nghĩa</label>
        <input type="text" name="NDCauHoi" class="form-control" value="{{ $question->NDCauHoi }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Từ/Cụm từ Tiếng Anh</label>
        <input type="text" name="OptionA" class="form-control" value="{{ $word }}" required>
    </div>
@endif
