{{--
    [Component Form Câu Hỏi Chung - content-map0.blade.php]
    Mục đích: Biểu mẫu hiển thị/thêm/sửa câu hỏi cho các loại bài tập chuẩn (Trắc nghiệm ABCD, Điền từ vào ô trống, True/False).
--}}
@if($mode === 'item')
    @if(($question->MaLoai ?? 'L01') === 'L02')
        @php
            $opt = $question->phuongancauhoi->first();
        @endphp
        @if($opt)
            <div class="mt-2">
                <span class="badge bg-success p-2" style="font-size: 0.9rem;">
                    <i class="fas fa-check-circle me-1"></i> Đáp án đúng: <strong>{{ $opt->NDPA }}</strong>
                </span>
                <span class="badge bg-info text-dark p-2 ms-2" style="font-size: 0.9rem;">
                    Điểm: <strong>{{ $opt->Diem }}</strong>
                </span>
            </div>
        @endif
    @elseif(($question->MaLoai ?? 'L01') === 'L05')
        <div class="d-flex flex-wrap gap-3 mt-2 text-muted">
            @foreach($question->phuongancauhoi as $opt)
                <div class="border rounded p-2 bg-light" style="flex: 1 1 calc(50% - 1rem); min-width: 150px;">
                    <span class="{{ $opt->DapAn == 'Dung' ? 'text-success fw-bold' : '' }}">
                        {{ $opt->NDPA }} ({{ $opt->DapAn == 'Dung' ? 'Đúng' : 'Sai' }})
                    </span>
                    @if($opt->DapAn == 'Dung')
                        <span class="badge bg-info text-dark ms-2">
                            {{ $opt->Diem }} điểm
                        </span>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="d-flex flex-wrap gap-3 mt-2 text-muted">
            @foreach($question->phuongancauhoi as $opt)
                <div class="border rounded p-2 bg-light" style="flex: 1 1 calc(50% - 1rem); min-width: 150px;">
                    <span class="{{ $opt->DapAn == 'Dung' ? 'text-success fw-bold' : '' }}">
                        {{ $opt->NDPA }}
                    </span>
                    @if($opt->DapAn == 'Dung')
                        <span class="badge bg-info text-dark ms-2">
                            {{ $opt->Diem }} điểm
                        </span>
                    @endif
                    @if($opt->HinhAnh)
                        <br><img src="{{ asset('storage/' . $opt->HinhAnh) }}" alt="Hình ảnh đáp án" style="max-height: 80px; object-fit: contain;" class="mt-2 border rounded shadow-sm">
                    @endif
                </div>
            @endforeach
        </div>
    @endif

@elseif($mode === 'add')
    <div class="mb-3">
        <label class="form-label fw-bold">Nội dung câu hỏi / Gợi ý</label>
        <input type="text" name="NDCauHoi" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Kiểu câu hỏi</label>
        <select name="MaLoai" class="form-select" onchange="toggleQuestionTypeForm(this, 'add-{{ $phan->MaPhan }}')">
            <option value="L01" selected>Trắc nghiệm ABCD</option>
            <option value="L02">Điền đáp án</option>
            <option value="L05">True / False</option>
        </select>
    </div>

    <!-- Form L01 (Multiple Choice) -->
    <div id="form-L01-add-{{ $phan->MaPhan }}">
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0">Phương án A</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswer" value="A" required onchange="toggleScoreInput(this, 'add-{{$phan->MaPhan}}')">
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreA" id="score-A-add-{{$phan->MaPhan}}" class="form-control mb-1 score-input-add-{{$phan->MaPhan}}" style="display:none;" placeholder="Nhập điểm...">
                <input type="text" name="OptionA" class="form-control mb-1">
                <input type="file" name="ImageA" class="form-control form-control-sm" accept="image/*">
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0">Phương án B</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswer" value="B" required onchange="toggleScoreInput(this, 'add-{{$phan->MaPhan}}')">
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreB" id="score-B-add-{{$phan->MaPhan}}" class="form-control mb-1 score-input-add-{{$phan->MaPhan}}" style="display:none;" placeholder="Nhập điểm...">
                <input type="text" name="OptionB" class="form-control mb-1">
                <input type="file" name="ImageB" class="form-control form-control-sm" accept="image/*">
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0">Phương án C</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswer" value="C" required onchange="toggleScoreInput(this, 'add-{{$phan->MaPhan}}')">
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreC" id="score-C-add-{{$phan->MaPhan}}" class="form-control mb-1 score-input-add-{{$phan->MaPhan}}" style="display:none;" placeholder="Nhập điểm...">
                <input type="text" name="OptionC" class="form-control mb-1">
                <input type="file" name="ImageC" class="form-control form-control-sm" accept="image/*">
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0">Phương án D</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswer" value="D" required onchange="toggleScoreInput(this, 'add-{{$phan->MaPhan}}')">
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreD" id="score-D-add-{{$phan->MaPhan}}" class="form-control mb-1 score-input-add-{{$phan->MaPhan}}" style="display:none;" placeholder="Nhập điểm...">
                <input type="text" name="OptionD" class="form-control mb-1">
                <input type="file" name="ImageD" class="form-control form-control-sm" accept="image/*">
            </div>
        </div>
    </div>

    <!-- Form L02 (Fill-in) -->
    <div id="form-L02-add-{{ $phan->MaPhan }}" style="display:none;">
        <div class="mb-3">
            <label class="form-label fw-bold text-success">Đáp án đúng</label>
            <input type="text" name="DapAnDien" class="form-control" placeholder="Nhập đáp án đúng..." disabled required>
            <small class="text-muted">Hệ thống sẽ so sánh không phân biệt chữ hoa/thường khi người dùng làm bài.</small>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Điểm số</label>
            <input type="number" name="DiemDien" class="form-control" value="10" min="0" disabled required>
        </div>
    </div>

    <!-- Form L05 (True/False) -->
    <div id="form-L05-add-{{ $phan->MaPhan }}" style="display:none;">
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0 fw-bold">Phương án A</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswerTF" value="A" disabled required onchange="toggleScoreInputTF(this, 'add-{{$phan->MaPhan}}')">
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreA_TF" id="score-TF-A-add-{{$phan->MaPhan}}" class="form-control mb-1 score-input-TF-add-{{$phan->MaPhan}}" style="display:none;" placeholder="Nhập điểm..." disabled>
                <input type="text" name="OptionA_TF" class="form-control mb-1" value="True" disabled required>
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0 fw-bold">Phương án B</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswerTF" value="B" disabled required onchange="toggleScoreInputTF(this, 'add-{{$phan->MaPhan}}')">
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreB_TF" id="score-TF-B-add-{{$phan->MaPhan}}" class="form-control mb-1 score-input-TF-add-{{$phan->MaPhan}}" style="display:none;" placeholder="Nhập điểm..." disabled>
                <input type="text" name="OptionB_TF" class="form-control mb-1" value="False" disabled required>
            </div>
        </div>
    </div>

@elseif($mode === 'edit')
    @php
        $maLoai = $question->MaLoai ?? 'L01';
        $opts = $question->phuongancauhoi;
        $optData = ['A' => null, 'B' => null, 'C' => null, 'D' => null];
        foreach($opts as $opt) {
            $prefix = strtoupper(substr($opt->NDPA, 0, 2));
            if ($prefix === 'A.' || $prefix === 'B.' || $prefix === 'C.' || $prefix === 'D.') {
                $prefixChar = substr($prefix, 0, 1);
                $optData[$prefixChar] = $opt;
            }
        }

        // For L02 (Fill-in)
        $dapAnDien = '';
        $diemDien = 10;
        if ($maLoai === 'L02' && $opts->count() > 0) {
            $dapAnDien = $opts->first()->NDPA;
            $diemDien = $opts->first()->Diem;
        }

        // For L05 (True/False)
        $textTF_A = $optData['A'] ? preg_replace('/^[A-D]\.\s*/', '', $optData['A']->NDPA) : 'True';
        $textTF_B = $optData['B'] ? preg_replace('/^[A-D]\.\s*/', '', $optData['B']->NDPA) : 'False';
        $isCorrectTF_A = $optData['A'] && $optData['A']->DapAn == 'Dung';
        $isCorrectTF_B = $optData['B'] && $optData['B']->DapAn == 'Dung';
        $diemTF_A = $optData['A'] ? $optData['A']->Diem : 0;
        $diemTF_B = $optData['B'] ? $optData['B']->Diem : 0;

        // For L01 (Multiple Choice)
        $textA = $optData['A'] ? preg_replace('/^[A-D]\.\s*/', '', $optData['A']->NDPA) : '';
        $textB = $optData['B'] ? preg_replace('/^[A-D]\.\s*/', '', $optData['B']->NDPA) : '';
        $textC = $optData['C'] ? preg_replace('/^[A-D]\.\s*/', '', $optData['C']->NDPA) : '';
        $textD = $optData['D'] ? preg_replace('/^[A-D]\.\s*/', '', $optData['D']->NDPA) : '';
        
        $isCorrectA = $optData['A'] && $optData['A']->DapAn == 'Dung';
        $isCorrectB = $optData['B'] && $optData['B']->DapAn == 'Dung';
        $isCorrectC = $optData['C'] && $optData['C']->DapAn == 'Dung';
        $isCorrectD = $optData['D'] && $optData['D']->DapAn == 'Dung';
    @endphp

    <div class="mb-3">
        <label class="form-label fw-bold">Nội dung câu hỏi / Gợi ý</label>
        <input type="text" name="NDCauHoi" class="form-control" value="{{ $question->NDCauHoi }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Kiểu câu hỏi</label>
        <select name="MaLoai" class="form-select" onchange="toggleQuestionTypeForm(this, 'edit-{{ $question->MaCauHoi }}')">
            <option value="L01" {{ $maLoai === 'L01' ? 'selected' : '' }}>Trắc nghiệm ABCD</option>
            <option value="L02" {{ $maLoai === 'L02' ? 'selected' : '' }}>Điền đáp án</option>
            <option value="L05" {{ $maLoai === 'L05' ? 'selected' : '' }}>True / False</option>
        </select>
    </div>

    <!-- Form L01 (Multiple Choice) -->
    <div id="form-L01-edit-{{ $question->MaCauHoi }}" style="display: {{ $maLoai === 'L01' ? 'block' : 'none' }};">
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0">Phương án A</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswer" value="A" {{ $maLoai === 'L01' ? 'required' : '' }} onchange="toggleScoreInput(this, 'edit-{{$question->MaCauHoi}}')" {{ $isCorrectA ? 'checked' : '' }}>
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreA" id="score-A-edit-{{$question->MaCauHoi}}" class="form-control mb-1 score-input-edit-{{$question->MaCauHoi}}" style="display:{{ $isCorrectA ? 'block' : 'none' }};" placeholder="Nhập điểm..." value="{{ $optData['A'] ? $optData['A']->Diem : 0 }}">
                <input type="text" name="OptionA" class="form-control mb-1" value="{{ $textA }}">
                @if($optData['A'] && $optData['A']->HinhAnh)
                    <div class="mb-1"><img src="{{ asset('storage/' . $optData['A']->HinhAnh) }}" alt="A" style="max-height:50px;" class="border rounded"></div>
                @endif
                <input type="file" name="ImageA" class="form-control form-control-sm" accept="image/*">
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0">Phương án B</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswer" value="B" {{ $maLoai === 'L01' ? 'required' : '' }} onchange="toggleScoreInput(this, 'edit-{{$question->MaCauHoi}}')" {{ $isCorrectB ? 'checked' : '' }}>
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreB" id="score-B-edit-{{$question->MaCauHoi}}" class="form-control mb-1 score-input-edit-{{$question->MaCauHoi}}" style="display:{{ $isCorrectB ? 'block' : 'none' }};" placeholder="Nhập điểm..." value="{{ $optData['B'] ? $optData['B']->Diem : 0 }}">
                <input type="text" name="OptionB" class="form-control mb-1" value="{{ $textB }}">
                @if($optData['B'] && $optData['B']->HinhAnh)
                    <div class="mb-1"><img src="{{ asset('storage/' . $optData['B']->HinhAnh) }}" alt="B" style="max-height:50px;" class="border rounded"></div>
                @endif
                <input type="file" name="ImageB" class="form-control form-control-sm" accept="image/*">
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0">Phương án C</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswer" value="C" {{ $maLoai === 'L01' ? 'required' : '' }} onchange="toggleScoreInput(this, 'edit-{{$question->MaCauHoi}}')" {{ $isCorrectC ? 'checked' : '' }}>
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreC" id="score-C-edit-{{$question->MaCauHoi}}" class="form-control mb-1 score-input-edit-{{$question->MaCauHoi}}" style="display:{{ $isCorrectC ? 'block' : 'none' }};" placeholder="Nhập điểm..." value="{{ $optData['C'] ? $optData['C']->Diem : 0 }}">
                <input type="text" name="OptionC" class="form-control mb-1" value="{{ $textC }}">
                @if($optData['C'] && $optData['C']->HinhAnh)
                    <div class="mb-1"><img src="{{ asset('storage/' . $optData['C']->HinhAnh) }}" alt="C" style="max-height:50px;" class="border rounded"></div>
                @endif
                <input type="file" name="ImageC" class="form-control form-control-sm" accept="image/*">
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0">Phương án D</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswer" value="D" {{ $maLoai === 'L01' ? 'required' : '' }} onchange="toggleScoreInput(this, 'edit-{{$question->MaCauHoi}}')" {{ $isCorrectD ? 'checked' : '' }}>
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreD" id="score-D-edit-{{$question->MaCauHoi}}" class="form-control mb-1 score-input-edit-{{$question->MaCauHoi}}" style="display:{{ $isCorrectD ? 'block' : 'none' }};" placeholder="Nhập điểm..." value="{{ $optData['D'] ? $optData['D']->Diem : 0 }}">
                <input type="text" name="OptionD" class="form-control mb-1" value="{{ $textD }}">
                @if($optData['D'] && $optData['D']->HinhAnh)
                    <div class="mb-1"><img src="{{ asset('storage/' . $optData['D']->HinhAnh) }}" alt="D" style="max-height:50px;" class="border rounded"></div>
                @endif
                <input type="file" name="ImageD" class="form-control form-control-sm" accept="image/*">
            </div>
        </div>
    </div>

    <!-- Form L02 (Fill-in) -->
    <div id="form-L02-edit-{{ $question->MaCauHoi }}" style="display: {{ $maLoai === 'L02' ? 'block' : 'none' }};">
        <div class="mb-3">
            <label class="form-label fw-bold text-success">Đáp án đúng</label>
            <input type="text" name="DapAnDien" class="form-control" placeholder="Nhập đáp án đúng..." value="{{ $dapAnDien }}" {{ $maLoai === 'L02' ? 'required' : 'disabled' }}>
            <small class="text-muted">Hệ thống sẽ so sánh không phân biệt chữ hoa/thường khi người dùng làm bài.</small>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Điểm số</label>
            <input type="number" name="DiemDien" class="form-control" value="{{ $diemDien }}" min="0" {{ $maLoai === 'L02' ? 'required' : 'disabled' }}>
        </div>
    </div>

    <!-- Form L05 (True/False) -->
    <div id="form-L05-edit-{{ $question->MaCauHoi }}" style="display: {{ $maLoai === 'L05' ? 'block' : 'none' }};">
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0 fw-bold">Phương án A</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswerTF" value="A" {{ $maLoai === 'L05' ? 'required' : 'disabled' }} onchange="toggleScoreInputTF(this, 'edit-{{$question->MaCauHoi}}')" {{ $isCorrectTF_A ? 'checked' : '' }}>
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreA_TF" id="score-TF-A-edit-{{$question->MaCauHoi}}" class="form-control mb-1 score-input-TF-edit-{{$question->MaCauHoi}}" style="display:{{ $isCorrectTF_A ? 'block' : 'none' }};" placeholder="Nhập điểm..." value="{{ $diemTF_A }}" {{ $maLoai === 'L05' ? '' : 'disabled' }}>
                <input type="text" name="OptionA_TF" class="form-control mb-1" value="{{ $textTF_A }}" {{ $maLoai === 'L05' ? 'required' : 'disabled' }}>
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="mb-0 fw-bold">Phương án B</label>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="CorrectAnswerTF" value="B" {{ $maLoai === 'L05' ? 'required' : 'disabled' }} onchange="toggleScoreInputTF(this, 'edit-{{$question->MaCauHoi}}')" {{ $isCorrectTF_B ? 'checked' : '' }}>
                        <label class="form-check-label text-success">Đúng</label>
                    </div>
                </div>
                <input type="number" name="ScoreB_TF" id="score-TF-B-edit-{{$question->MaCauHoi}}" class="form-control mb-1 score-input-TF-edit-{{$question->MaCauHoi}}" style="display:{{ $isCorrectTF_B ? 'block' : 'none' }};" placeholder="Nhập điểm..." value="{{ $diemTF_B }}" {{ $maLoai === 'L05' ? '' : 'disabled' }}>
                <input type="text" name="OptionB_TF" class="form-control mb-1" value="{{ $textTF_B }}" {{ $maLoai === 'L05' ? 'required' : 'disabled' }}>
            </div>
        </div>
    </div>
@endif
