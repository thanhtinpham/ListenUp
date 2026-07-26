@extends('layouts.app')

@section('title', 'Kết quả Đánh giá')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="card border-0 shadow-sm rounded-4 bg-[var(--brand-card-bg)]" style="border: 1px solid var(--brand-border) !important;">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <div class="d-inline-block p-4 rounded-circle bg-success bg-opacity-10 mb-4 text-success shadow-sm">
                            <i class="fas fa-check-circle fa-4x"></i>
                        </div>
                        <h2 class="fw-bold text-[var(--text-primary)]">Hoàn thành bài đánh giá!</h2>
                        <p class="text-[var(--text-secondary)]">Smart Engine đã phân tích kết quả của bạn thành công.</p>
                    </div>
                    
                    <div class="card bg-light border-0 rounded-4 mb-5 p-4 shadow-sm">
                        <h5 class="text-muted text-uppercase fw-bold mb-2 small">Trình độ gợi ý của bạn</h5>
                        <h1 class="display-5 fw-bold text-primary mb-0">{{ $finalLevelName }}</h1>
                    </div>

                    <div class="alert alert-info bg-primary bg-opacity-10 text-primary border-0 rounded-3 text-start mb-4">
                        <h5 class="alert-heading fw-bold"><i class="fas fa-lightbulb me-2"></i> Lộ trình tiếp theo</h5>
                        <p class="mb-0">Hệ thống đã cập nhật trình độ này vào hồ sơ của bạn. Từ giờ, Dashboard sẽ tự động đề xuất các bài nghe phù hợp nhất với năng lực hiện tại của bạn.</p>
                    </div>

                    <a href="{{ route('user.dashboard') }}" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fas fa-home me-2"></i> Trở về Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
