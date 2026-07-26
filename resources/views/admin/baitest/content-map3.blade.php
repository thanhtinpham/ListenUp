{{--
    [Component Form Câu Hỏi Sắp Xếp Từ - content-map3.blade.php]
    Mục đích: Biểu mẫu cấu hình câu hỏi game sắp xếp từ tạo câu (Word Order) cho Map 3, gồm gợi ý tiếng Việt và danh sách các ô nhập từ theo thứ tự đúng của câu.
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
        <label class="form-label fw-bold">Nội dung dịch Tiếng Việt (Gợi ý)</label>
        <input type="text" name="NDCauHoi" class="form-control" placeholder="VD: Tôi đi học mỗi ngày" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Số lượng từ trong câu</label>
        <input type="number" id="word_count_add_{{ $phan->MaPhan }}" class="form-control" min="1" max="30" placeholder="Nhập số từ (VD: 6)" required oninput="generateWordInputs('add-{{ $phan->MaPhan }}')">
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Nhập thứ tự các từ trong câu đúng</label>
        <div id="word_inputs_container_add_{{ $phan->MaPhan }}" class="d-flex flex-column gap-2">
            <!-- Dynamic word inputs will be generated here -->
        </div>
    </div>

@elseif($mode === 'edit')
    @php
        $correctOpt = $question->phuongancauhoi->firstWhere('DapAn', 'Dung') ?? $question->phuongancauhoi->first();
        $sentence = $correctOpt ? preg_replace('/^[A-D]\.\s*/', '', $correctOpt->NDPA) : '';
        $words = $sentence !== '' ? explode(' ', $sentence) : [];
        $wordCount = count($words);
    @endphp
    <div class="mb-3">
        <label class="form-label fw-bold">Nội dung dịch Tiếng Việt (Gợi ý)</label>
        <input type="text" name="NDCauHoi" class="form-control" value="{{ $question->NDCauHoi }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Số lượng từ trong câu</label>
        <input type="number" id="word_count_edit_{{ $question->MaCauHoi }}" class="form-control" min="1" max="30" value="{{ $wordCount }}" placeholder="Nhập số từ (VD: 6)" required oninput="generateWordInputs('edit-{{ $question->MaCauHoi }}')">
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Nhập thứ tự các từ trong câu đúng</label>
        <div id="word_inputs_container_edit_{{ $question->MaCauHoi }}" class="d-flex flex-column gap-2">
            @foreach($words as $index => $wVal)
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary font-monospace" style="width: 80px;">Từ {{ $index + 1 }}</span>
                    <input type="text" name="words[]" class="form-control" value="{{ $wVal }}" placeholder="Nhập từ..." required>
                </div>
            @endforeach
        </div>
    </div>
@endif
