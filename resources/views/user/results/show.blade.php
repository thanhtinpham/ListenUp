@extends('layouts.app')

@section('title', 'Chi tiết kết quả: ' . ($result->baitest->TenBai ?? 'Không xác định'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-check-circle text-success me-2"></i> Kết quả làm bài</h2>
                <a href="{{ route('user.results') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Quay lại lịch sử</a>
            </div>

            <!-- Tổng quan kết quả -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px;">
                <div class="card-body p-4 bg-light text-center">
                    <h3 class="fw-bold text-dark mb-3">{{ $result->baitest->TenBai ?? 'Không xác định' }}</h3>
                    <div class="row justify-content-center">
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-white rounded shadow-sm border">
                                <h1 class="display-5 fw-bold text-primary mb-0">{{ $result->SoCauDung ?? 0 }} / {{ $result->TongSoCau ?? 0 }}</h1>
                                <span class="text-muted">Câu trả lời đúng</span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-white rounded shadow-sm border h-100 d-flex flex-column justify-content-center">
                                @php
                                    $duration = $result->ThoiGianLam ?? 0;
                                    $minutes = floor($duration / 60);
                                    $seconds = $duration % 60;
                                @endphp
                                <h3 class="fw-bold text-dark mb-0"><i class="fas fa-clock text-warning me-2"></i>{{ sprintf("%02d:%02d", $minutes, $seconds) }}</h3>
                                <span class="text-muted">Thời gian làm bài</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chi tiết từng câu hỏi -->
            <h4 class="mb-4">Xem lại bài làm</h4>
            
            @if($result->baitest && $result->baitest->phan)
                @php $globalQuestionIndex = 1; @endphp
                @foreach($result->baitest->phan as $phan)
                    <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px;">
                        <div class="card-header bg-white p-4 border-bottom-0">
                            <h5 class="fw-bold text-primary mb-1">{{ $phan->TenPhan }}</h5>
                        </div>
                        
                        <!-- Audio Player for this Phan in Review Mode -->
                        @if($phan->tepamthanh)
                        <div class="card-body px-4 py-0">
                            <div class="audio-decoder-card py-3 px-3.5 mb-3 bg-[#f8fafc] dark:bg-[var(--brand-card-bg)] border border-slate-200 dark:border-slate-800 rounded-3xl shadow-[0_10px_30px_rgba(0,0,0,0.03)] dark:shadow-[0_10px_30px_rgba(0,0,0,0.2)] relative overflow-hidden">
                                <audio id="audio-player-{{ $phan->tepamthanh->MaTep ?? $phan->tepamthanh->id }}" class="d-none">
                                    <source src="{{ asset('storage/' . $phan->tepamthanh->DuongDan) }}" type="audio/mpeg">
                                </audio>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 flex items-center justify-center text-primary dark:text-[var(--brand-secondary)] text-sm shadow-sm" style="width: 40px; height: 40px; min-width: 40px;">
                                            <i class="fas fa-headphones"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold text-[var(--text-primary)] mb-0.5" style="font-family: var(--font-display), sans-serif; font-size: 1rem;">Audio Decoder (Xem lại)</h5>
                                            <span class="text-[10px] font-mono text-primary dark:text-[var(--brand-secondary)] uppercase tracking-wider">Nghe lại không giới hạn</span>
                                        </div>
                                    </div>
                                    <span class="badge bg-transparent border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 px-3 py-1.5 rounded-full text-[9px] font-bold uppercase tracking-wider flex items-center gap-1.5 audio-status-badge">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 status-dot"></span> READY
                                    </span>
                                </div>

                                <div class="d-flex justify-content-center align-items-center gap-3.5 mb-2 mt-0">
                                    <button type="button" class="btn btn-link text-slate-400 dark:text-slate-600 hover:text-primary dark:hover:text-white p-0 btn-rewind" data-target="audio-player-{{ $phan->tepamthanh->MaTep ?? $phan->tepamthanh->id }}">
                                        <i class="fas fa-step-backward text-lg"></i>
                                    </button>
                                    
                                    <button type="button" class="rounded-full bg-primary dark:bg-[var(--brand-secondary)] text-white shadow-md d-flex align-items-center justify-center btn-play-pause" style="width: 44px; height: 44px; border: none; font-size: 1.1rem;" data-target="audio-player-{{ $phan->tepamthanh->MaTep ?? $phan->tepamthanh->id }}">
                                        <i class="fas fa-play"></i>
                                    </button>

                                    <button type="button" class="btn btn-link text-slate-400 dark:text-slate-600 hover:text-primary dark:hover:text-white p-0 btn-forward" data-target="audio-player-{{ $phan->tepamthanh->MaTep ?? $phan->tepamthanh->id }}">
                                        <i class="fas fa-step-forward text-lg"></i>
                                    </button>
                                </div>

                                <div class="p-2 bg-slate-100/50 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-800/80 rounded-xl mb-1.5">
                                    <div class="audio-progress-container py-2 position-relative" style="cursor: pointer;" data-target="audio-player-{{ $phan->tepamthanh->MaTep ?? $phan->tepamthanh->id }}">
                                        <div class="progress bg-slate-200 dark:bg-slate-700 rounded-pill" style="height: 6px;">
                                            <div class="progress-bar bg-primary dark:bg-[var(--brand-secondary)] rounded-pill" role="progressbar" style="width: 0%;"></div>
                                        </div>
                                        <div class="progress-handle position-absolute rounded-full bg-primary dark:bg-[var(--brand-secondary)]" style="width: 12px; height: 12px; top: 5px; left: 0%; transform: translateX(-50%); transition: left 0.1s ease; border: 2px solid white; display: none;"></div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between px-1 mb-2">
                                    <small class="text-[var(--text-secondary)] font-mono current-time">00:00</small>
                                    <small class="text-[var(--text-secondary)] font-mono duration-time">00:00</small>
                                </div>
                                
                                <div class="d-flex justify-content-end align-items-center mt-2 pt-1.5 border-top border-slate-200 dark:border-slate-800 flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-1.5 playback-speed-control" data-target="audio-player-{{ $phan->tepamthanh->MaTep ?? $phan->tepamthanh->id }}">
                                        <small class="text-[var(--text-secondary)] me-1"><i class="fas fa-running me-1"></i>Tốc độ:</small>
                                        <button type="button" class="btn btn-xs btn-outline-secondary py-0.5 px-2 text-xs rounded-pill speed-btn active" data-speed="1.0" style="font-size: 0.75rem;">1.0x</button>
                                        <button type="button" class="btn btn-xs btn-outline-secondary py-0.5 px-2 text-xs rounded-pill speed-btn" data-speed="0.75" style="font-size: 0.75rem;">0.75x</button>
                                        <button type="button" class="btn btn-xs btn-outline-secondary py-0.5 px-2 text-xs rounded-pill speed-btn" data-speed="1.25" style="font-size: 0.75rem;">1.25x</button>
                                        <button type="button" class="btn btn-xs btn-outline-secondary py-0.5 px-2 text-xs rounded-pill speed-btn" data-speed="1.5" style="font-size: 0.75rem;">1.5x</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="card-body p-4 pt-0">
                            @foreach($phan->cauhoi as $question)
                                @php
                                    $userChoice = null;
                                    foreach($userAnswers as $qId => $ans) {
                                        if (trim($qId) == trim($question->MaCauHoi)) {
                                            $userChoice = $ans;
                                            break;
                                        }
                                    }
                                @endphp
                                <div class="mb-4 p-3 border rounded {{ $userChoice ? '' : 'bg-light' }}">
                                    <h6 class="fw-bold mb-3">
                                        <span class="text-dark me-2">Câu {{ $globalQuestionIndex++ }}:</span>
                                        {{ $question->NDCauHoi }}
                                    </h6>
                                    
                                    @if(($question->MaLoai ?? 'L01') === 'L02')
                                        @php
                                            $option = $question->phuongancauhoi->first();
                                            $correctText = $option ? $option->NDPA : '';
                                            $isCorrect = $option && \App\Models\Baitest::compareAnswers($userChoice, $correctText);
                                            
                                            $bgClass = $isCorrect ? 'bg-success text-white border-success' : 'bg-danger text-white border-danger';
                                            if (is_null($userChoice) || trim($userChoice) === '') {
                                                $bgClass = 'bg-light text-dark border-secondary';
                                            }
                                        @endphp
                                        <div class="p-3 border rounded {{ $bgClass }}">
                                            <div>
                                                <strong>Câu trả lời của bạn:</strong> 
                                                @if(is_null($userChoice) || trim($userChoice) === '')
                                                    <span class="text-muted fst-italic">Bỏ trống</span>
                                                    <span class="badge bg-secondary float-end"><i class="fas fa-exclamation-triangle me-1"></i> Bỏ trống</span>
                                                @else
                                                    <span>{{ $userChoice }}</span>
                                                    @if($isCorrect)
                                                        <span class="badge bg-white text-success float-end"><i class="fas fa-check-circle me-1"></i> Đúng</span>
                                                    @else
                                                        <span class="badge bg-white text-danger float-end"><i class="fas fa-times-circle me-1"></i> Sai</span>
                                                    @endif
                                                @endif
                                            </div>
                                            <div class="mt-2 pt-2 border-top border-white border-opacity-25">
                                                <strong>Đáp án chính xác:</strong> <span class="fw-bold">{{ $correctText }}</span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="options-list d-flex flex-column gap-2">
                                            @foreach($question->phuongancauhoi->sortBy('NDPA') as $option)
                                                @php
                                                    $isCorrectOption = (mb_strtolower(trim($option->DapAn), 'UTF-8') === 'dung' || mb_strtolower(trim($option->DapAn), 'UTF-8') === 'đúng' || $option->DapAn == '1');
                                                    $isSelected = (trim($userChoice) == trim($option->MaPA));
                                                    
                                                    $bgClass = '';
                                                    $icon = '';
                                                    
                                                    if ($isSelected && $isCorrectOption) {
                                                        $bgClass = 'bg-success text-white border-success';
                                                        $icon = '<i class="fas fa-check-circle float-end mt-1"></i>';
                                                    } elseif ($isSelected && !$isCorrectOption) {
                                                        $bgClass = 'bg-danger text-white border-danger';
                                                        $icon = '<i class="fas fa-times-circle float-end mt-1"></i> <span class="badge bg-white text-danger float-end me-2 mt-1">Sai</span>';
                                                    } elseif (!$isSelected && $isCorrectOption) {
                                                        $bgClass = 'bg-success bg-opacity-25 border-success fw-bold';
                                                        $icon = '<span class="badge bg-success float-end mt-1">Đúng</span>';
                                                    }
                                                @endphp
                                                <div class="p-2 border rounded {{ $bgClass }}">
                                                    <div class="form-check m-0">
                                                        <input class="form-check-input" type="radio" disabled {{ $isSelected ? 'checked' : '' }}>
                                                        <label class="form-check-label d-block w-100">
                                                            {{ $option->NDPA }}
                                                            {!! $icon !!}
                                                            
                                                            @if($option->HinhAnh)
                                                                <div class="mt-2">
                                                                    <img src="{{ asset('storage/' . $option->HinhAnh) }}" alt="Option Image" style="max-height: 100px; object-fit: contain;" class="border rounded bg-white">
                                                                </div>
                                                            @endif
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        @if(!$userChoice)
                                            <div class="mt-2 text-warning"><i class="fas fa-exclamation-triangle"></i> Bạn đã bỏ trống câu này.</div>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
            
            <div class="text-center mt-4">
                <a href="{{ route('user.lessons') }}" class="btn btn-primary btn-lg rounded-pill px-5"><i class="fas fa-book-open me-2"></i> Luyện tập bài khác</a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Custom Audio Players Logic
        document.querySelectorAll('.audio-decoder-card').forEach(playerCard => {
            const audio = playerCard.querySelector('audio');
            if (!audio) return;
            
            const btnPlayPause = playerCard.querySelector('.btn-play-pause');
            const btnRewind = playerCard.querySelector('.btn-rewind');
            const btnForward = playerCard.querySelector('.btn-forward');
            const currentTimeLabel = playerCard.querySelector('.current-time');
            const durationTimeLabel = playerCard.querySelector('.duration-time');
            const statusBadge = playerCard.querySelector('.audio-status-badge');
            const statusDot = playerCard.querySelector('.status-dot');
            const speedBtns = playerCard.querySelectorAll('.speed-btn');
            
            function formatTime(secs) {
                if (isNaN(secs) || secs === Infinity) return '00:00';
                const m = Math.floor(secs / 60);
                const s = Math.floor(secs % 60);
                return `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
            }

            function togglePlay() {
                if (audio.paused) {
                    document.querySelectorAll('audio').forEach(a => {
                        if (a !== audio) {
                            a.pause();
                            a.dispatchEvent(new Event('pause'));
                        }
                    });
                    audio.play();
                } else {
                    audio.pause();
                }
            }

            btnPlayPause.addEventListener('click', togglePlay);

            btnRewind.addEventListener('click', () => {
                audio.currentTime = Math.max(0, audio.currentTime - 10);
            });

            btnForward.addEventListener('click', () => {
                audio.currentTime = Math.min(audio.duration || 0, audio.currentTime + 10);
            });

            audio.addEventListener('loadedmetadata', () => {
                durationTimeLabel.textContent = formatTime(audio.duration);
            });
            
            if (audio.readyState >= 1) {
                durationTimeLabel.textContent = formatTime(audio.duration);
            }

            audio.addEventListener('play', () => {
                btnPlayPause.innerHTML = '<i class="fas fa-pause"></i>';
                statusDot.classList.remove('bg-slate-400');
                statusDot.classList.add('bg-success', 'animate-ping');
                statusBadge.classList.add('border-success/30', 'text-success');
                statusBadge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-success animate-ping status-dot"></span> PLAYING';
            });

            audio.addEventListener('pause', () => {
                btnPlayPause.innerHTML = '<i class="fas fa-play"></i>';
                statusDot.classList.add('bg-slate-400');
                statusDot.classList.remove('bg-success', 'animate-ping');
                statusBadge.classList.remove('border-success/30', 'text-success');
                statusBadge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-slate-400 status-dot"></span> PAUSED';
            });

            audio.addEventListener('ended', () => {
                audio.pause();
                audio.currentTime = 0;
            });

            audio.addEventListener('timeupdate', () => {
                currentTimeLabel.textContent = formatTime(audio.currentTime);
                if (audio.duration) {
                    durationTimeLabel.textContent = formatTime(audio.duration);
                    const pct = (audio.currentTime / audio.duration) * 100;
                    const progressBar = playerCard.querySelector('.progress-bar');
                    const progressHandle = playerCard.querySelector('.progress-handle');
                    if (progressBar) progressBar.style.width = `${pct}%`;
                    if (progressHandle) {
                        progressHandle.style.left = `${pct}%`;
                        progressHandle.style.display = 'block';
                    }
                }
            });

            playerCard.querySelector('.audio-progress-container').addEventListener('click', function(e) {
                if (!audio.duration) return;
                const rect = this.getBoundingClientRect();
                const clickX = e.clientX - rect.left;
                const percent = Math.max(0, Math.min(1, clickX / rect.width));
                audio.currentTime = percent * audio.duration;
            });
            
            speedBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const speed = parseFloat(btn.getAttribute('data-speed'));
                    audio.playbackRate = speed;
                    
                    speedBtns.forEach(b => {
                        b.classList.remove('active', 'btn-primary', 'text-white');
                        b.classList.add('btn-outline-secondary');
                    });
                    btn.classList.add('active', 'btn-primary', 'text-white');
                    btn.classList.remove('btn-outline-secondary');
                });
            });
        });
    });
</script>
@endsection
