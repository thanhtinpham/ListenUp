{{--
    [Component Form Sắp Xếp Từ Nâng Cao - content-map7.blade.php]
    Mục đích: Biểu mẫu cấu hình câu hỏi sắp xếp các từ thành câu hoàn chỉnh nâng cao (Word Order Advanced) cho Map 7, các từ trong câu được phân tách bằng dấu gạch đứng (|).
--}}
@if($mode === 'item')
    @php
        $correctOpt = $question->phuongancauhoi->firstWhere('DapAn', 'Dung') ?? $question->phuongancauhoi->first();
        $englishVal = $correctOpt ? preg_replace('/^[A-D]\.\s*/', '', $correctOpt->NDPA) : '';
        $words = $englishVal !== '' ? explode('|', $englishVal) : [];
    @endphp
    <div class="mt-2 flex-wrap gap-1">
        <span class="badge bg-primary p-2 mb-1" style="font-size: 0.9rem;">
            <i class="fas fa-list-ol me-1"></i> Thứ tự từ đúng:
        </span>
        @foreach($words as $index => $wVal)
            <span class="badge text-white p-2 mb-1" style="font-size: 0.9rem; background-color: #6366f1;">
                {{ $index + 1 }}. {{ $wVal }}
            </span>
        @endforeach
    </div>

@elseif($mode === 'add')
    <div class="mb-3">
        <label class="form-label fw-bold">Nội dung dịch Tiếng Việt (Gợi ý)</label>
        <input type="text" name="NDCauHoi" class="form-control" placeholder="VD: Tôi thích học Tiếng Anh" required>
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
        $words = $sentence !== '' ? explode('|', $sentence) : [];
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
