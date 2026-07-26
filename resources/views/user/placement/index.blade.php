@extends('layouts.app')

@section('title', 'Cá nhân hóa Lộ trình Học tập')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center mb-5">
        <div class="col-md-10 text-center">
            <h1 class="fw-bold text-[var(--text-primary)] display-5 mb-2" style="font-family: var(--font-display), sans-serif;">
                <i class="fas fa-sliders-h text-primary me-2"></i>Thiết lập Lộ trình Học tập
            </h1>
            <p class="text-[var(--text-secondary)] lead">Chọn cách thức bạn muốn bắt đầu để tối ưu hóa gợi ý bài nghe thích ứng từ AI.</p>
        </div>
    </div>

    <div class="row justify-content-center g-4">
        <!-- Cột 1: Tự chọn trình độ -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 bg-[var(--brand-card-bg)] h-100 backdrop-blur-md" style="border: 1px solid var(--brand-border) !important;">
                <div class="card-body p-4 p-md-5 d-flex flex-column">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex p-3 rounded-circle bg-primary bg-opacity-10 text-primary mb-3 shadow-sm">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                        <h3 class="fw-bold text-[var(--text-primary)]">Tự chọn trình độ</h3>
                        <p class="text-[var(--text-secondary)] text-sm">Nếu bạn đã biết rõ trình độ hiện tại của mình.</p>
                    </div>

                    <form action="{{ route('user.placement.selectLevel') }}" method="POST" class="flex-grow-1 d-flex flex-column">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-bold text-[var(--text-primary)] mb-2"><i class="fas fa-layer-group text-primary me-1"></i> Chọn trình độ hiện tại</label>
                            <select name="current_level" class="form-select rounded-3 py-2.5 bg-transparent border-[var(--brand-border)] text-[var(--text-primary)]" required style="color: var(--text-primary); background-color: var(--brand-card-bg);">
                                <option value="" class="bg-dark text-white">-- Chọn trình độ --</option>
                                @foreach($levels as $lvl)
                                    <option value="{{ $lvl->MaCDN }}" class="bg-dark text-white">{{ $lvl->TenCDN }} ({{ $lvl->MoTaCDN }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-[var(--text-primary)] mb-2"><i class="fas fa-heart text-danger me-1"></i> Chọn chủ đề bạn yêu thích</label>
                            <select name="favorite_topic" class="form-select rounded-3 py-2.5 bg-transparent border-[var(--brand-border)] text-[var(--text-primary)]" style="color: var(--text-primary); background-color: var(--brand-card-bg);">
                                <option value="" class="bg-dark text-white">-- Chọn chủ đề --</option>
                                @foreach($topics as $tpc)
                                    <option value="{{ $tpc->MaCD }}" class="bg-dark text-white">{{ $tpc->TenCD }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mt-auto pt-3">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-2.5 fw-bold shadow-sm transition-all hover-translate-y">
                                <i class="fas fa-check-circle me-1.5"></i> Hoàn tất thiết lập
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cột 2: Kiểm tra trình độ -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 bg-[var(--brand-card-bg)] h-100 backdrop-blur-md" style="border: 1px solid var(--brand-border) !important;">
                <div class="card-body p-4 p-md-5 d-flex flex-column">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex p-3 rounded-circle bg-success bg-opacity-10 text-success mb-3 shadow-sm">
                            <i class="fas fa-clipboard-check fa-2x"></i>
                        </div>
                        <h3 class="fw-bold text-[var(--text-primary)]">Kiểm tra trình độ</h3>
                        <p class="text-[var(--text-secondary)] text-sm">Học viên tham gia chuỗi bài test đánh giá để AI phân loại.</p>
                    </div>

                    <form action="{{ route('user.placement.start') }}" method="POST" class="flex-grow-1 d-flex flex-column">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-[var(--text-primary)] mb-2"><i class="fas fa-heart text-danger me-1"></i> Chọn chủ đề bạn yêu thích</label>
                            <select name="favorite_topic" class="form-select rounded-3 py-2.5 bg-transparent border-[var(--brand-border)] text-[var(--text-primary)]" style="color: var(--text-primary); background-color: var(--brand-card-bg);">
                                <option value="" class="bg-dark text-white">-- Chọn chủ đề --</option>
                                @foreach($topics as $tpc)
                                    <option value="{{ $tpc->MaCD }}" class="bg-dark text-white">{{ $tpc->TenCD }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="alert alert-info bg-primary bg-opacity-10 text-primary border-0 rounded-3 text-start mb-4 text-xs">
                            <ul class="mb-0 ps-3">
                                <li>Bài test gồm {{ $testsCount }} bài kiểm tra liên tiếp từ dễ đến nâng cao.</li>
                                <li>Kết quả kiểm tra sẽ được cập nhật tự động vào thông tin cá nhân của bạn.</li>
                                <li>Hệ thống AI sẽ dựa vào điểm số để tối ưu hóa lộ trình học phù hợp nhất.</li>
                            </ul>
                        </div>

                        <div class="mt-auto pt-3">
                            <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill py-2.5 fw-bold shadow-sm transition-all hover-translate-y">
                                <i class="fas fa-play-circle me-1.5"></i> Bắt đầu Bài Test
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-translate-y {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-translate-y:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15) !important;
}
</style>
@endsection
