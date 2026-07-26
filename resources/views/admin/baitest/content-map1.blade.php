{{--
    [Component Form Câu Hỏi Ô Chữ - content-map1.blade.php]
    Mục đích: Biểu mẫu cấu hình câu hỏi game ô chữ (Crossword) cho Map 1, bao gồm ô nhập từ vựng và chọn ký tự giao điểm với hàng dọc.
--}}
@if($mode === 'item')
    @php
        $dapAnOption = $question->phuongancauhoi->firstWhere('DapAn', 'Dung');
        $answerWord = $dapAnOption ? preg_replace('/^[A-D]\.\s*/', '', $dapAnOption->NDPA) : '';
        $intersectChar = ($answerWord && isset($answerWord[$question->ViTriGiao])) ? $answerWord[$question->ViTriGiao] : '';
    @endphp
    <div class="mt-2">
        <span class="badge bg-warning text-dark p-2" style="font-size: 0.9rem;">
            <i class="fas fa-key me-1"></i> Đáp án: <strong>{{ $answerWord }}</strong>
        </span>
        <span class="badge bg-info text-dark p-2 ms-2" style="font-size: 0.9rem;">
            <i class="fas fa-link me-1"></i> Giao nhau: <strong>{{ $intersectChar }}</strong> (Vị trí {{ $question->ViTriGiao + 1 }})
        </span>
    </div>

@elseif($mode === 'add')
    <div class="mb-3">
        <label class="form-label fw-bold">Gợi ý câu hỏi</label>
        <input type="text" name="NDCauHoi" class="form-control" placeholder="Nhập gợi ý câu hỏi..." required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Đáp án hàng ngang (Viết liền không dấu, VD: FLOWER)</label>
        <input type="text" name="DapAnOChu" id="dap_an_ochu_add_{{ $phan->MaPhan }}" class="form-control text-uppercase" placeholder="Nhập đáp án..." required onkeyup="generateCrosswordPreview('add-{{ $phan->MaPhan }}')">
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Chọn chữ cái giao nhau với từ khóa dọc (Chữ: <span class="text-danger fw-bold" id="vertical-char-add-{{ $phan->MaPhan }}">?</span>)</label>
        <div class="d-flex gap-2 flex-wrap" id="crossword-preview-add-{{ $phan->MaPhan }}">
            <!-- Dynamic letter boxes will be rendered here -->
        </div>
        <input type="hidden" name="ViTriGiao" id="vi_tri_giao_add_{{ $phan->MaPhan }}" value="0">
    </div>

@elseif($mode === 'edit')
    @php
        $dapAnOption = $question->phuongancauhoi->firstWhere('DapAn', 'Dung');
        $wordValue = $dapAnOption ? preg_replace('/^[A-D]\.\s*/', '', $dapAnOption->NDPA) : '';
    @endphp
    <div class="mb-3">
        <label class="form-label fw-bold">Gợi ý câu hỏi</label>
        <input type="text" name="NDCauHoi" class="form-control" value="{{ $question->NDCauHoi }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Đáp án hàng ngang (Viết liền không dấu, VD: FLOWER)</label>
        <input type="text" name="DapAnOChu" id="dap_an_ochu_edit_{{ $question->MaCauHoi }}" class="form-control text-uppercase" value="{{ $wordValue }}" placeholder="Nhập đáp án..." required onkeyup="generateCrosswordPreview('edit-{{ $question->MaCauHoi }}')">
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Chọn chữ cái giao nhau với từ khóa dọc (Chữ: <span class="text-danger fw-bold" id="vertical-char-edit-{{ $question->MaCauHoi }}">?</span>)</label>
        <div class="d-flex gap-2 flex-wrap" id="crossword-preview-edit-{{ $question->MaCauHoi }}">
            <!-- Dynamic letter boxes will be rendered here -->
        </div>
        <input type="hidden" name="ViTriGiao" id="vi_tri_giao_edit_{{ $question->MaCauHoi }}" value="{{ $question->ViTriGiao }}">
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(() => {
                generateCrosswordPreview('edit-{{ $question->MaCauHoi }}');
            }, 100);
        });
    </script>
@endif
