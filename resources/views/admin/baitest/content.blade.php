{{--
    [Quản lý nội dung bài test - content.blade.php]
    Mục đích: Giao diện quản trị chi tiết bài test. Cho phép thêm/sửa/xóa các phần nghe, tải lên hoặc tự động sinh file âm thanh (TTS), cấu hình câu hỏi trắc nghiệm, điền từ, True/False hoặc ô chữ và tính điểm tương ứng.
--}}
@extends('layouts.admin')
@section('title', 'Quản lý nội dung bài test: ' . $baitest->TenBai)
@section('admin_content')
@php
    $mapNumber = 0;
    if ($baitest->MaBanDo) {
        $mapNumber = (int) str_replace('BD', '', $baitest->MaBanDo);
    }
@endphp
<style>
    /* Fix xung đột giữa Tailwind và Bootstrap cho class collapse */
    .collapse:not(.show) {
        display: none;
    }
    .collapse.show {
        visibility: visible !important;
        display: block;
    }
    .collapsing {
        visibility: visible !important;
    }
</style>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Nội dung: {{ $baitest->TenBai }}</h2>
        <div>
            <a href="{{ route('admin.baitest.index') }}" class="btn btn-secondary">Quay lại</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPhanModal">Thêm Phần Mới</button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($mapNumber === 1)
        <div class="alert alert-info border-info d-flex align-items-center gap-3 mb-4 shadow-sm">
            <div class="fs-2 text-info"><i class="fas fa-heading"></i></div>
            <div class="w-100">
                <h5 class="alert-heading mb-2 fw-bold text-info"><i class="fas fa-key me-2"></i>Cấu hình Trò chơi Ô chữ (Map 1)</h5>
                <form action="{{ route('admin.baitest.updateKeyword', $baitest->MaBai) }}" method="POST" class="row align-items-end g-2">
                    @csrf
                    <div class="col-md-8">
                        <label class="form-label mb-1">Từ khóa hàng dọc (Viết liền không dấu, VD: CODE)</label>
                        <input type="text" name="TuKhoaHangDoc" class="form-control text-uppercase" value="{{ old('TuKhoaHangDoc', $baitest->TuKhoaHangDoc) }}" placeholder="Nhập từ khóa dọc..." required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-info text-white fw-bold w-100">Cập nhật từ khóa</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($mapNumber === 8)
        <div class="alert alert-info border-info d-flex align-items-center gap-3 mb-4 shadow-sm">
            <div class="fs-2 text-info"><i class="fas fa-puzzle-piece"></i></div>
            <div>
                <h5 class="alert-heading mb-1 fw-bold text-info"><i class="fas fa-puzzle-piece me-2"></i>Cấu hình Trò chơi Mở mảnh ghép (Map 8)</h5>
                <div class="mb-1">
                    Ảnh nền trò chơi: 
                    @if($baitest->AnhTroChoi)
                        <a href="{{ asset('images/' . $baitest->AnhTroChoi) }}" target="_blank" class="fw-bold text-info text-decoration-underline">{{ $baitest->AnhTroChoi }}</a>
                    @else
                        <span class="text-danger fw-bold">Chưa tải ảnh nền trò chơi! Vui lòng sửa thông tin bài test để cập nhật ảnh.</span>
                    @endif
                </div>
                <div class="mb-0">
                    Số mảnh ghép: <strong class="badge bg-primary fs-6">{{ $baitest->SoManhGhep ?? 4 }}</strong> mảnh.
                    Số phần đã tạo: <strong class="badge bg-secondary fs-6">{{ $baitest->phan->count() }}</strong> / {{ $baitest->SoManhGhep ?? 4 }} phần.
                    @if($baitest->phan->count() !== ($baitest->SoManhGhep ?? 4))
                        <span class="text-warning fw-bold ms-2"><i class="fas fa-exclamation-triangle"></i> Cảnh báo: Hãy tạo đủ {{ $baitest->SoManhGhep ?? 4 }} phần tương ứng với số mảnh ghép!</span>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="accordion" id="testContentAccordion">
        @forelse($baitest->phan as $phan)
        <div class="accordion-item mb-3 border">
            <h2 class="accordion-header position-relative" id="heading-{{ $phan->MaPhan }}">
                <button class="accordion-button collapsed pe-5" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $phan->MaPhan }}">
                    <strong>{{ $phan->TenPhan }}</strong> (Thứ tự: {{ $phan->ThuTuPhan }})
                </button>
                <div class="position-absolute end-0 top-50 translate-middle-y me-5" style="z-index: 10;">
                    <form action="{{ route('admin.phan.destroy', $phan->MaPhan) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa phần này không? Hành động này sẽ xóa toàn bộ câu hỏi và tệp âm thanh liên quan!');" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm bg-white" onclick="event.stopPropagation();">
                            <i class="fas fa-trash-alt me-1"></i> Xóa phần
                        </button>
                    </form>
                </div>
            </h2>
            <div id="collapse-{{ $phan->MaPhan }}" class="accordion-collapse collapse" data-bs-parent="#testContentAccordion">
                <div class="accordion-body">
                    
                    <div class="row">
                        <div class="col-md-5">
                            <h5>Âm thanh</h5>
                            @if($phan->tepamthanh)
                                <div class="p-3 bg-light rounded mb-2">
                                    <audio controls class="w-100 mb-2">
                                        <source src="{{ asset('storage/' . $phan->tepamthanh->DuongDan) }}" type="audio/mpeg">
                                    </audio>
                                    <small>Tên tệp: {{ $phan->tepamthanh->TenTep }}</small><br>
                                    <small>Giới hạn: {{ $phan->tepamthanh->GioiHanPhat }}</small>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editAudioModal-{{ $phan->tepamthanh->MaTep }}"><i class="fas fa-edit"></i> Sửa</button>
                                    <form action="{{ route('admin.audio.destroy', $phan->tepamthanh->MaTep) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa audio này không?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Xóa</button>
                                    </form>
                                </div>
                            @else
                                <div class="alert alert-warning py-2">Chưa có âm thanh</div>
                                <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#addAudioModal-{{ $phan->MaPhan }}">Tải Audio lên</button>
                            @endif
                        </div>
                        
                        <div class="col-md-7">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5>Danh sách câu hỏi ({{ $phan->cauhoi->count() }})</h5>
                                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addCauhoiModal-{{ $phan->MaPhan }}">Thêm câu hỏi</button>
                            </div>
                            
                            @forelse($phan->cauhoi as $question)
                                <div class="card mb-2 border border-info">
                                    <div class="card-body py-2">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>Câu hỏi:</strong> {{ $question->NDCauHoi }}
                                                @if(in_array($mapNumber, [0, 8, 9, 10]))
                                                    @if(($question->MaLoai ?? 'L01') === 'L02')
                                                        <span class="badge bg-secondary ms-1">Điền từ</span>
                                                    @elseif(($question->MaLoai ?? 'L01') === 'L05')
                                                        <span class="badge bg-secondary ms-1">True / False</span>
                                                    @else
                                                        <span class="badge bg-secondary ms-1">Trắc nghiệm</span>
                                                    @endif
                                                @endif

                                                @if(view()->exists("admin.baitest.content-map{$mapNumber}"))
                                                    @include("admin.baitest.content-map{$mapNumber}", ['mode' => 'item', 'question' => $question])
                                                @else
                                                    @include("admin.baitest.content-map0", ['mode' => 'item', 'question' => $question])
                                                @endif
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCauhoiModal-{{ $question->MaCauHoi }}"><i class="fas fa-edit"></i> Sửa</button>
                                                <form action="{{ route('admin.cauhoi.destroy', $question->MaCauHoi) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa câu hỏi này không?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Xóa</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-muted">Chưa có câu hỏi nào.</div>
                            @endforelse
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        @empty
            <div class="alert alert-info">Bài test này chưa có phần nào. Vui lòng thêm phần mới.</div>
        @endforelse
    </div>
</div>

<!-- Modal Add Phan -->
<div class="modal fade" id="addPhanModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.phan.store', $baitest->MaBai) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Thêm Phần mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Tên Phần (Ví dụ: Part 1 - Picture Description)</label>
                        <input type="text" name="TenPhan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Thứ tự</label>
                        <input type="number" name="ThuTuPhan" class="form-control" value="{{ $baitest->phan->count() + 1 }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Mô tả (Tùy chọn)</label>
                        <textarea name="MoTaPhan" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Tạo phần</button>
                </div>
            </div>
        </form>
    </div>
</div>

</div>

<!-- Modals for each Phan -->
@foreach($baitest->phan as $phan)
    @if($phan->tepamthanh)
    <!-- Modal Edit Audio -->
    <div class="modal fade" id="editAudioModal-{{ $phan->tepamthanh->MaTep }}" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.audio.update', $phan->tepamthanh->MaTep) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Sửa Audio cho: {{ $phan->TenPhan }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nguồn Audio mới (Không bắt buộc)</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="audio_source" id="sourceUploadEdit-{{ $phan->tepamthanh->MaTep }}" value="upload" checked onchange="toggleAudioSourceEdit('{{ $phan->tepamthanh->MaTep }}')">
                                    <label class="form-check-label" for="sourceUploadEdit-{{ $phan->tepamthanh->MaTep }}">
                                        Tải tệp lên (Upload)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="audio_source" id="sourceGenerateEdit-{{ $phan->tepamthanh->MaTep }}" value="generate" onchange="toggleAudioSourceEdit('{{ $phan->tepamthanh->MaTep }}')">
                                    <label class="form-check-label" for="sourceGenerateEdit-{{ $phan->tepamthanh->MaTep }}">
                                        Tạo tự động (TTS)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3" id="uploadGroupEdit-{{ $phan->tepamthanh->MaTep }}">
                            <label class="form-label fw-bold">Tải tệp MP3 mới</label>
                            <input type="file" name="audio_file" class="form-control" accept=".mp3,.wav">
                            <small class="text-muted">Chọn tệp khác nếu bạn muốn thay thế tệp cũ</small>
                        </div>

                        <div class="mb-3 d-none" id="generateGroupEdit-{{ $phan->tepamthanh->MaTep }}">
                            <div class="mb-2">
                                <label class="form-label fw-bold">Nội dung văn bản mới (Tiếng Anh)</label>
                                <textarea name="audio_text" id="audioTextInputEdit-{{ $phan->tepamthanh->MaTep }}" class="form-control" rows="3" placeholder="Nhập câu tiếng Anh cần phát âm..."></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fw-bold">Giọng phát âm</label>
                                    <select name="audio_accent" class="form-control">
                                        <option value="en-US">Mỹ (en-US)</option>
                                        <option value="en-GB" selected>Anh (en-GB)</option>
                                        <option value="en-AU">Úc (en-AU)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fw-bold">Tốc độ</label>
                                    <select name="audio_speed" class="form-control">
                                        <option value="1.0">Bình thường (1.0x)</option>
                                        <option value="0.75">Chậm (0.75x)</option>
                                        <option value="1.25">Nhanh (1.25x)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Thời lượng (ví dụ: 30s)</label>
                            <input type="text" name="TGTep" class="form-control" value="{{ $phan->tepamthanh->TGTep }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Giới hạn phát</label>
                            <input type="text" name="GioiHanPhat" class="form-control" value="{{ $phan->tepamthanh->GioiHanPhat }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Modal Add Audio -->
    <div class="modal fade" id="addAudioModal-{{ $phan->MaPhan }}" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.phan.audio.store', $phan->MaPhan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Cung cấp Audio cho: {{ $phan->TenPhan }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nguồn Audio</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="audio_source" id="sourceUpload-{{ $phan->MaPhan }}" value="upload" checked onchange="toggleAudioSource('{{ $phan->MaPhan }}')">
                                    <label class="form-check-label" for="sourceUpload-{{ $phan->MaPhan }}">
                                        Tải tệp lên (Upload)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="audio_source" id="sourceGenerate-{{ $phan->MaPhan }}" value="generate" onchange="toggleAudioSource('{{ $phan->MaPhan }}')">
                                    <label class="form-check-label" for="sourceGenerate-{{ $phan->MaPhan }}">
                                        Tạo tự động (TTS)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3" id="uploadGroup-{{ $phan->MaPhan }}">
                            <label class="form-label fw-bold">Tải tệp MP3</label>
                            <input type="file" name="audio_file" id="audioFileInput-{{ $phan->MaPhan }}" class="form-control" accept=".mp3,.wav" required>
                        </div>

                        <div class="mb-3 d-none" id="generateGroup-{{ $phan->MaPhan }}">
                            <div class="mb-2">
                                <label class="form-label fw-bold">Nội dung văn bản (Tiếng Anh)</label>
                                <textarea name="audio_text" id="audioTextInput-{{ $phan->MaPhan }}" class="form-control" rows="3" placeholder="Nhập câu tiếng Anh cần phát âm..."></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fw-bold">Giọng phát âm</label>
                                    <select name="audio_accent" class="form-control">
                                        <option value="en-US">Mỹ (en-US)</option>
                                        <option value="en-GB" selected>Anh (en-GB)</option>
                                        <option value="en-AU">Úc (en-AU)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fw-bold">Tốc độ</label>
                                    <select name="audio_speed" class="form-control">
                                        <option value="1.0">Bình thường (1.0x)</option>
                                        <option value="0.75">Chậm (0.75x)</option>
                                        <option value="1.25">Nhanh (1.25x)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Thời lượng (ví dụ: 30s hoặc tự động điền)</label>
                            <input type="text" name="TGTep" class="form-control" placeholder="ví dụ: 10s" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Giới hạn phát</label>
                            <input type="text" name="GioiHanPhat" class="form-control" value="3 lần" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Lưu</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Add Question -->
    <div class="modal fade" id="addCauhoiModal-{{ $phan->MaPhan }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('admin.phan.cauhoi.store', $phan->MaPhan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Thêm câu hỏi cho: {{ $phan->TenPhan }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @if(view()->exists("admin.baitest.content-map{$mapNumber}"))
                            @include("admin.baitest.content-map{$mapNumber}", ['mode' => 'add', 'phan' => $phan])
                        @else
                            @include("admin.baitest.content-map0", ['mode' => 'add', 'phan' => $phan])
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Lưu câu hỏi</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @foreach($phan->cauhoi as $question)
    <!-- Modal Edit Question -->
    <div class="modal fade" id="editCauhoiModal-{{ $question->MaCauHoi }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('admin.cauhoi.update', $question->MaCauHoi) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Sửa câu hỏi: {{ $phan->TenPhan }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @if(view()->exists("admin.baitest.content-map{$mapNumber}"))
                            @include("admin.baitest.content-map{$mapNumber}", ['mode' => 'edit', 'question' => $question, 'phan' => $phan])
                        @else
                            @include("admin.baitest.content-map0", ['mode' => 'edit', 'question' => $question, 'phan' => $phan])
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endforeach

@endforeach

@endsection

@push('scripts')
<script>
    const composingStates = {};

    /**
     * [Tạo lưới xem trước ô chữ hàng ngang]
     * Chuẩn hóa từ vựng (viết hoa không dấu), vẽ các ô vuông chữ cái xem trước, và cho phép click chọn ký tự giao để làm giao điểm với từ khóa hàng dọc.
     */
    function generateCrosswordPreview(id) {
        const isAdd = id.startsWith('add-');
        const actualId = id.replace('add-', '').replace('edit-', '');
        const inputEl = document.getElementById(isAdd ? 'dap_an_ochu_add_' + actualId : 'dap_an_ochu_edit_' + actualId);
        const containerEl = document.getElementById('crossword-preview-' + id);
        const hiddenEl = document.getElementById(isAdd ? 'vi_tri_giao_add_' + actualId : 'vi_tri_giao_edit_' + actualId);
        const charIndicator = document.getElementById('vertical-char-' + id);

        if (!inputEl || !containerEl || !hiddenEl) return;

        // Set up composition event listeners once
        if (!inputEl.dataset.compositionBound) {
            inputEl.dataset.compositionBound = 'true';
            inputEl.addEventListener('compositionstart', () => {
                composingStates[id] = true;
            });
            inputEl.addEventListener('compositionend', () => {
                composingStates[id] = false;
                generateCrosswordPreview(id);
            });
            inputEl.addEventListener('input', () => {
                generateCrosswordPreview(id);
            });
        }

        // If user is currently composing IME, do not modify input value yet
        if (composingStates[id]) {
            return;
        }

        let originalVal = inputEl.value;
        let val = originalVal;
        
        val = val.replace(/à|á|ạ|ả|ã|â|ần|ấn|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ/g, "a");
        val = val.replace(/è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ/g, "e");
        val = val.replace(/ì|í|ị|ỉ|ĩ/g, "i");
        val = val.replace(/ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ/g, "o");
        val = val.replace(/ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ/g, "u");
        val = val.replace(/ỳ|ý|ỵ|ỷ|ỹ/g, "y");
        val = val.replace(/đ/g, "d");
        val = val.replace(/À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ/g, "A");
        val = val.replace(/È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ/g, "E");
        val = val.replace(/Ì|Í|Ị|Ỉ|Ĩ/g, "I");
        val = val.replace(/Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ/g, "O");
        val = val.replace(/Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ/g, "U");
        val = val.replace(/Ỳ|Ý|Ỵ|Ỷ|Ỹ/g, "Y");
        val = val.replace(/Đ/g, "D");
        
        val = val.normalize('NFD').replace(/[\u0300-\u036f]/g, "");
        val = val.toUpperCase().trim().replace(/[^A-Z]/g, '');

        if (originalVal !== val) {
            const start = inputEl.selectionStart;
            const end = inputEl.selectionEnd;
            inputEl.value = val;
            if (document.activeElement === inputEl) {
                try {
                    inputEl.setSelectionRange(start, end);
                } catch (e) {}
            }
        }

        let selectedIdx = parseInt(hiddenEl.value) || 0;
        if (selectedIdx >= val.length) {
            selectedIdx = 0;
            hiddenEl.value = 0;
        }

        containerEl.innerHTML = '';

        if (val.length === 0) {
            if(charIndicator) charIndicator.textContent = '?';
            return;
        }

        for (let i = 0; i < val.length; i++) {
            const char = val[i];
            const box = document.createElement('div');
            box.className = 'border rounded text-center fw-bold d-flex align-items-center justify-content-center cursor-pointer transition-all';
            box.style.width = '40px';
            box.style.height = '40px';
            box.style.fontSize = '1.2rem';
            box.textContent = char;

            if (i === selectedIdx) {
                box.classList.add('bg-warning', 'text-dark', 'border-warning');
                if(charIndicator) charIndicator.textContent = char;
            } else {
                box.classList.add('bg-white', 'text-dark');
            }

            box.addEventListener('click', () => {
                hiddenEl.value = i;
                generateCrosswordPreview(id);
            });

            containerEl.appendChild(box);
        }
    }

    /**
     * [Ẩn/hiện điểm của phương án trắc nghiệm]
     * Hiển thị ô nhập điểm cho phương án được chọn làm đáp án đúng (A/B/C/D) và ẩn các ô nhập điểm của các phương án khác trong modal.
     */
    function toggleScoreInput(radio, modalId) {
        // Hide all score inputs in this modal group
        document.querySelectorAll('.score-input-' + modalId).forEach(el => {
            el.style.display = 'none';
        });
        
        // Show the score input for the selected correct answer
        let val = radio.value;
        let scoreInput = document.getElementById('score-' + val + '-' + modalId);
        if(scoreInput) {
            scoreInput.style.display = 'block';
            if(!scoreInput.value || scoreInput.value == 0) {
                scoreInput.value = 10; // Default score when checked
            }
        }
    }

    /**
     * [Sinh ô nhập từ vựng cho câu sắp xếp từ]
     * Tự động tạo số lượng ô input nhập từ phù hợp với số từ cần sắp xếp do admin chỉ định và khôi phục giá trị cũ nếu có.
     */
    function generateWordInputs(id) {
        const isAdd = id.startsWith('add-');
        const actualId = id.replace('add-', '').replace('edit-', '');
        
        const countInput = document.getElementById(isAdd ? 'word_count_add_' + actualId : 'word_count_edit_' + actualId);
        const container = document.getElementById(isAdd ? 'word_inputs_container_add_' + actualId : 'word_inputs_container_edit_' + actualId);
        
        if (!countInput || !container) return;
        
        const count = parseInt(countInput.value) || 0;
        
        // Save current values to restore them if count increases
        const currentInputs = container.querySelectorAll('input[name="words[]"]');
        const savedValues = [];
        currentInputs.forEach(inp => savedValues.push(inp.value));
        
        container.innerHTML = '';
        
        for (let i = 0; i < count; i++) {
            const wrapper = document.createElement('div');
            wrapper.className = 'input-group';
            
            const labelSpan = document.createElement('span');
            labelSpan.className = 'input-group-text bg-light text-secondary font-monospace';
            labelSpan.style.width = '80px';
            labelSpan.textContent = 'Từ ' + (i + 1);
            
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'words[]';
            input.className = 'form-control';
            input.placeholder = 'Nhập từ...';
            input.required = true;
            input.value = savedValues[i] || '';
            
            wrapper.appendChild(labelSpan);
            wrapper.appendChild(input);
            container.appendChild(wrapper);
        }
    }

    /**
     * [Chuyển đổi nguồn âm thanh khi thêm mới]
     * Thay đổi giữa chế độ tải tệp âm thanh có sẵn từ máy tính (Upload) hoặc nhập văn bản Tiếng Anh để sinh giọng đọc tự động (TTS).
     */
    function toggleAudioSource(phanId) {
        const isUpload = document.getElementById('sourceUpload-' + phanId).checked;
        const uploadGroup = document.getElementById('uploadGroup-' + phanId);
        const generateGroup = document.getElementById('generateGroup-' + phanId);
        const audioFileInput = document.getElementById('audioFileInput-' + phanId);
        const audioTextInput = document.getElementById('audioTextInput-' + phanId);

        if (isUpload) {
            uploadGroup.classList.remove('d-none');
            generateGroup.classList.add('d-none');
            if (audioFileInput) audioFileInput.required = true;
            if (audioTextInput) audioTextInput.required = false;
        } else {
            uploadGroup.classList.add('d-none');
            generateGroup.classList.remove('d-none');
            if (audioFileInput) audioFileInput.required = false;
            if (audioTextInput) audioTextInput.required = true;
        }
    }

    /**
     * [Chuyển đổi nguồn âm thanh khi chỉnh sửa]
     * Thay đổi giữa chế độ tải tệp âm thanh có sẵn từ máy tính hoặc sinh giọng đọc tự động trong giao diện sửa audio.
     */
    function toggleAudioSourceEdit(tepFileId) {
        const isUpload = document.getElementById('sourceUploadEdit-' + tepFileId).checked;
        const uploadGroup = document.getElementById('uploadGroupEdit-' + tepFileId);
        const generateGroup = document.getElementById('generateGroupEdit-' + tepFileId);
        const audioTextInput = document.getElementById('audioTextInputEdit-' + tepFileId);

        if (isUpload) {
            uploadGroup.classList.remove('d-none');
            generateGroup.classList.add('d-none');
            if (audioTextInput) audioTextInput.required = false;
        } else {
            uploadGroup.classList.add('d-none');
            generateGroup.classList.remove('d-none');
            if (audioTextInput) audioTextInput.required = true;
        }
    }

    /**
     * [Chuyển đổi form theo loại câu hỏi]
     * Ẩn/hiện và bật/tắt (disabled) các trường nhập dữ liệu tương ứng của form câu hỏi khi chuyển đổi giữa Trắc nghiệm, Điền từ, hoặc True/False.
     */
    function toggleQuestionTypeForm(selectEl, prefixId) {
        const type = selectEl.value;
        
        // Hide all type forms for this question/partition
        const f1 = document.getElementById('form-L01-' + prefixId);
        const f2 = document.getElementById('form-L02-' + prefixId);
        const f5 = document.getElementById('form-L05-' + prefixId);

        if (f1) f1.style.display = 'none';
        if (f2) f2.style.display = 'none';
        if (f5) f5.style.display = 'none';

        // Disable all inputs inside all type forms
        if (f1) {
            f1.querySelectorAll('input, select, textarea').forEach(el => {
                el.disabled = true;
            });
        }
        if (f2) {
            f2.querySelectorAll('input, select, textarea').forEach(el => {
                el.disabled = true;
            });
        }
        if (f5) {
            f5.querySelectorAll('input, select, textarea').forEach(el => {
                el.disabled = true;
            });
        }

        // Show and enable active form
        const activeForm = document.getElementById('form-' + type + '-' + prefixId);
        if (activeForm) {
            activeForm.style.display = 'block';
            activeForm.querySelectorAll('input, select, textarea').forEach(el => {
                el.disabled = false;
            });
            // Re-run toggleScoreInput or toggleScoreInputTF to make sure score inputs matches radio state
            if (type === 'L01') {
                const checkedRadio = activeForm.querySelector('input[type="radio"]:checked');
                if (checkedRadio) {
                    toggleScoreInput(checkedRadio, prefixId);
                } else {
                    // Hide all score inputs in f1
                    activeForm.querySelectorAll('[id^="score-"]').forEach(el => el.style.display = 'none');
                }
            } else if (type === 'L05') {
                const checkedRadio = activeForm.querySelector('input[type="radio"]:checked');
                if (checkedRadio) {
                    toggleScoreInputTF(checkedRadio, prefixId);
                } else {
                    // Hide all score inputs in f5
                    activeForm.querySelectorAll('[id^="score-TF-"]').forEach(el => el.style.display = 'none');
                }
            }
        }
    }

    /**
     * [Ẩn/hiện điểm của phương án True/False]
     * Hiển thị ô nhập điểm cho đáp án đúng (True hoặc False) được chọn và ẩn ô nhập điểm của đáp án còn lại.
     */
    function toggleScoreInputTF(radio, modalId) {
        // Hide all TF score inputs in this modal group
        document.querySelectorAll('.score-input-TF-' + modalId).forEach(el => {
            el.style.display = 'none';
        });
        
        // Show the score input for the selected correct answer
        let val = radio.value;
        let scoreInput = document.getElementById('score-TF-' + val + '-' + modalId);
        if(scoreInput) {
            scoreInput.style.display = 'block';
            if(!scoreInput.value || scoreInput.value == 0) {
                scoreInput.value = 10; // Default score when checked
            }
        }
    }
</script>
@endpush
