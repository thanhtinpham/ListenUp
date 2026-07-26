@extends('layouts.app')

@section('title', $level->TenCDN . ' - English Listening')

@push('styles')
<style>
    /* Page grid background override */
    body {
        background-color: #f3f5f8 !important;
        background-image: linear-gradient(rgba(226, 232, 240, 0.6) 1px, transparent 1px), linear-gradient(90deg, rgba(226, 232, 240, 0.6) 1px, transparent 1px) !important;
        background-size: 30px 30px !important;
    }
    .dark body {
        background-color: #090d16 !important;
        background-image: linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px) !important;
    }

    /* Editorial typography & custom styling */
    .editorial-label {
        font-family: monospace;
        font-size: 10px;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--brand-secondary);
    }
    
    .editorial-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--text-primary);
    }

    .level-breadcrumb {
        font-family: monospace;
        font-size: 10px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    /* Modern 3D blocky card styling */
    .topic-3d-card {
        background: var(--brand-card-bg);
        border: 1.5px solid rgba(15, 23, 42, 0.08);
        border-radius: 1.5rem;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.25s ease, box-shadow 0.25s ease;
        position: relative;
    }
    .dark .topic-3d-card {
        border-color: rgba(255, 255, 255, 0.08);
    }
    
    /* Dynamic 3D depth shadows and transformations per category */
    .topic-3d-card-cyan {
        box-shadow: 0 6px 0px rgba(6, 182, 212, 0.12), 0 12px 24px rgba(0, 0, 0, 0.02);
    }
    .topic-3d-card-cyan:hover {
        transform: translateY(-6px);
        border-color: #06b6d4 !important;
        box-shadow: 0 12px 0px rgba(6, 182, 212, 0.2), 0 20px 35px rgba(6, 182, 212, 0.15);
    }
    .dark .topic-3d-card-cyan {
        box-shadow: 0 6px 0px rgba(6, 182, 212, 0.2), 0 12px 24px rgba(0, 0, 0, 0.25);
    }
    .dark .topic-3d-card-cyan:hover {
        box-shadow: 0 12px 0px rgba(6, 182, 212, 0.35), 0 20px 35px rgba(6, 182, 212, 0.3);
    }

    .topic-3d-card-amber {
        box-shadow: 0 6px 0px rgba(245, 158, 11, 0.12), 0 12px 24px rgba(0, 0, 0, 0.02);
    }
    .topic-3d-card-amber:hover {
        transform: translateY(-6px);
        border-color: #f59e0b !important;
        box-shadow: 0 12px 0px rgba(245, 158, 11, 0.2), 0 20px 35px rgba(245, 158, 11, 0.15);
    }
    .dark .topic-3d-card-amber {
        box-shadow: 0 6px 0px rgba(245, 158, 11, 0.2), 0 12px 24px rgba(0, 0, 0, 0.25);
    }
    .dark .topic-3d-card-amber:hover {
        box-shadow: 0 12px 0px rgba(245, 158, 11, 0.35), 0 20px 35px rgba(245, 158, 11, 0.3);
    }

    .topic-3d-card-emerald {
        box-shadow: 0 6px 0px rgba(16, 185, 129, 0.12), 0 12px 24px rgba(0, 0, 0, 0.02);
    }
    .topic-3d-card-emerald:hover {
        transform: translateY(-6px);
        border-color: #10b981 !important;
        box-shadow: 0 12px 0px rgba(16, 185, 129, 0.2), 0 20px 35px rgba(16, 185, 129, 0.15);
    }
    .dark .topic-3d-card-emerald {
        box-shadow: 0 6px 0px rgba(16, 185, 129, 0.2), 0 12px 24px rgba(0, 0, 0, 0.25);
    }
    .dark .topic-3d-card-emerald:hover {
        box-shadow: 0 12px 0px rgba(16, 185, 129, 0.35), 0 20px 35px rgba(16, 185, 129, 0.3);
    }

    .topic-3d-card-purple {
        box-shadow: 0 6px 0px rgba(168, 85, 247, 0.12), 0 12px 24px rgba(0, 0, 0, 0.02);
    }
    .topic-3d-card-purple:hover {
        transform: translateY(-6px);
        border-color: #a855f7 !important;
        box-shadow: 0 12px 0px rgba(168, 85, 247, 0.2), 0 20px 35px rgba(168, 85, 247, 0.15);
    }
    .dark .topic-3d-card-purple {
        box-shadow: 0 6px 0px rgba(168, 85, 247, 0.2), 0 12px 24px rgba(0, 0, 0, 0.25);
    }
    .dark .topic-3d-card-purple:hover {
        box-shadow: 0 12px 0px rgba(168, 85, 247, 0.35), 0 20px 35px rgba(168, 85, 247, 0.3);
    }

    .topic-3d-card-rose {
        box-shadow: 0 6px 0px rgba(244, 63, 94, 0.12), 0 12px 24px rgba(0, 0, 0, 0.02);
    }
    .topic-3d-card-rose:hover {
        transform: translateY(-6px);
        border-color: #f43f5e !important;
        box-shadow: 0 12px 0px rgba(244, 63, 94, 0.2), 0 20px 35px rgba(244, 63, 94, 0.15);
    }
    .dark .topic-3d-card-rose {
        box-shadow: 0 6px 0px rgba(244, 63, 94, 0.2), 0 12px 24px rgba(0, 0, 0, 0.25);
    }
    .dark .topic-3d-card-rose:hover {
        box-shadow: 0 12px 0px rgba(244, 63, 94, 0.35), 0 20px 35px rgba(244, 63, 94, 0.3);
    }

    .topic-3d-card-indigo {
        box-shadow: 0 6px 0px rgba(99, 102, 241, 0.12), 0 12px 24px rgba(0, 0, 0, 0.02);
    }
    .topic-3d-card-indigo:hover {
        transform: translateY(-6px);
        border-color: #6366f1 !important;
        box-shadow: 0 12px 0px rgba(99, 102, 241, 0.2), 0 20px 35px rgba(99, 102, 241, 0.15);
    }
    .dark .topic-3d-card-indigo {
        box-shadow: 0 6px 0px rgba(99, 102, 241, 0.2), 0 12px 24px rgba(0, 0, 0, 0.25);
    }
    .dark .topic-3d-card-indigo:hover {
        box-shadow: 0 12px 0px rgba(99, 102, 241, 0.35), 0 20px 35px rgba(99, 102, 241, 0.3);
    }

    .topic-3d-card-sky {
        box-shadow: 0 6px 0px rgba(14, 165, 233, 0.12), 0 12px 24px rgba(0, 0, 0, 0.02);
    }
    .topic-3d-card-sky:hover {
        transform: translateY(-6px);
        border-color: #0ea5e9 !important;
        box-shadow: 0 12px 0px rgba(14, 165, 233, 0.2), 0 20px 35px rgba(14, 165, 233, 0.15);
    }
    .dark .topic-3d-card-sky {
        box-shadow: 0 6px 0px rgba(14, 165, 233, 0.2), 0 12px 24px rgba(0, 0, 0, 0.25);
    }
    .dark .topic-3d-card-sky:hover {
        box-shadow: 0 12px 0px rgba(14, 165, 233, 0.35), 0 20px 35px rgba(14, 165, 233, 0.3);
    }

    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
</style>
@endpush

@section('content')
@php
    $colorOptions = [
        [
            'cardClass' => 'topic-3d-card-cyan',
            'iconBg' => 'bg-cyan-500/10 dark:bg-cyan-500/20',
            'iconText' => 'text-cyan-500 dark:text-cyan-400',
            'hoverArrow' => 'group-hover:text-cyan-500'
        ],
        [
            'cardClass' => 'topic-3d-card-amber',
            'iconBg' => 'bg-amber-500/10 dark:bg-amber-500/20',
            'iconText' => 'text-amber-500 dark:text-amber-400',
            'hoverArrow' => 'group-hover:text-amber-500'
        ],
        [
            'cardClass' => 'topic-3d-card-emerald',
            'iconBg' => 'bg-emerald-500/10 dark:bg-emerald-500/20',
            'iconText' => 'text-emerald-500 dark:text-emerald-400',
            'hoverArrow' => 'group-hover:text-emerald-500'
        ],
        [
            'cardClass' => 'topic-3d-card-purple',
            'iconBg' => 'bg-purple-500/10 dark:bg-purple-500/20',
            'iconText' => 'text-purple-500 dark:text-purple-400',
            'hoverArrow' => 'group-hover:text-purple-500'
        ],
        [
            'cardClass' => 'topic-3d-card-rose',
            'iconBg' => 'bg-rose-500/10 dark:bg-rose-500/20',
            'iconText' => 'text-rose-500 dark:text-rose-400',
            'hoverArrow' => 'group-hover:text-rose-500'
        ],
        [
            'cardClass' => 'topic-3d-card-indigo',
            'iconBg' => 'bg-indigo-500/10 dark:bg-indigo-500/20',
            'iconText' => 'text-indigo-500 dark:text-indigo-400',
            'hoverArrow' => 'group-hover:text-indigo-500'
        ],
        [
            'cardClass' => 'topic-3d-card-sky',
            'iconBg' => 'bg-sky-500/10 dark:bg-sky-500/20',
            'iconText' => 'text-sky-500 dark:text-sky-400',
            'hoverArrow' => 'group-hover:text-sky-500'
        ]
    ];
@endphp

<div class="max-w-7xl mx-auto px-6 py-12 relative">
    
    <!-- Minimal Breadcrumb -->
    <nav class="mb-8" aria-label="breadcrumb">
        <ol class="flex items-center gap-2.5 level-breadcrumb text-[var(--text-muted)] p-0 m-0 list-none">
            <li>
                <a href="/" class="hover:text-[var(--brand-secondary)] transition-colors">TRANG CHỦ</a>
            </li>
            <li>/</li>
            <li>
                <a href="{{ route('public.levels') }}" class="hover:text-[var(--brand-secondary)] transition-colors">CẤP ĐỘ</a>
            </li>
            <li>/</li>
            <li class="text-[var(--text-primary)] font-bold">{{ $level->TenCDN }}</li>
        </ol>
    </nav>

    <!-- Header Section -->
    <div class="mb-12 relative">
        <div class="editorial-label mb-2">MODULE 02 // STUDY_SPACE</div>
        <h1 class="text-4xl md:text-5xl editorial-title mb-3">{{ $level->TenCDN }}</h1>
    </div>

    <!-- Split Section: Lessons on Left, Topics on Right -->
    @php
        $hasLessons = isset($uncategorizedLessons) && $uncategorizedLessons->isNotEmpty();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 relative py-2">
        <!-- LEFT COLUMN: BÀI LÀM TỰ DO / GENERAL LESSONS -->
        <div class="relative py-2 px-1">
            <!-- Align marks -->
            <span class="absolute -top-3 -left-2 font-mono text-[10px] text-[var(--text-muted)] opacity-50">+</span>
            <span class="absolute -top-3 -right-2 font-mono text-[10px] text-[var(--text-muted)] opacity-50">+</span>
            <span class="absolute -bottom-3 -left-2 font-mono text-[10px] text-[var(--text-muted)] opacity-50">+</span>
            <span class="absolute -bottom-3 -right-2 font-mono text-[10px] text-[var(--text-muted)] opacity-50">+</span>

            <div class="flex items-center justify-between mb-6">
                <h4 class="text-xs font-mono text-[var(--brand-secondary)] tracking-widest uppercase m-0 font-bold">BÀI LÀM TỰ DO / GENERAL LESSONS</h4>
                <span class="text-[9px] font-mono text-[var(--text-muted)] tracking-wider">TOTAL: {{ $hasLessons ? count($uncategorizedLessons) : 0 }} LESSONS</span>
            </div>

            <div class="grid grid-cols-2 gap-4 md:gap-5">
                @if($hasLessons)
                    @foreach($uncategorizedLessons as $lesson)
                    @php
                        $color = $colorOptions[array_rand($colorOptions)];
                    @endphp
                    <div class="h-full">
                        @auth
                            <a href="{{ route('user.test.show', [$lesson->MaBai, 'from' => 'level']) }}" class="block text-decoration-none group h-full">
                        @else
                            <a href="{{ route('login') }}" class="block text-decoration-none group h-full">
                        @endauth
                            <div class="topic-3d-card p-4 sm:p-5 flex flex-col justify-between h-full aspect-square {{ $color['cardClass'] }} backdrop-blur-md">
                                <!-- Top part: Icon and Badge -->
                                <div class="flex justify-between items-start w-full">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-110 {{ $color['iconBg'] }} {{ $color['iconText'] }}">
                                        <i class="fas fa-headphones text-base sm:text-lg"></i>
                                    </div>
                                    <span class="badge bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 px-2 py-1 rounded text-[8px] font-bold uppercase tracking-wider">
                                        {{ $lesson->SoCauHoi }} CÂU
                                    </span>
                                </div>
                                
                                <!-- Text Details -->
                                <div class="my-2 flex-1 flex flex-col justify-center">
                                    <h5 class="text-xs sm:text-sm font-bold text-[var(--text-primary)] group-hover:text-[var(--brand-secondary)] transition-colors mb-1 line-clamp-1">{{ $lesson->TenBai }}</h5>
                                    <p class="text-[10px] sm:text-xs text-[var(--text-secondary)] font-sans line-clamp-2 sm:line-clamp-3 mb-0">{{ $lesson->MoTa ?? 'Không có mô tả cho bài test này.' }}</p>
                                </div>
                                
                                <!-- Action part -->
                                <div class="mt-auto pt-2 flex items-center justify-between border-t border-[var(--brand-border)] w-full">
                                    @auth
                                        <span class="text-[9px] sm:text-[10px] font-mono text-[var(--brand-secondary)] font-bold tracking-wider">BẮT ĐẦU LUYỆN</span>
                                        <div class="text-[var(--text-muted)] {{ $color['hoverArrow'] }} group-hover:translate-x-1.5 transition-all duration-300 shrink-0">
                                            <i class="fas fa-arrow-right text-[10px] sm:text-xs"></i>
                                        </div>
                                    @else
                                        <span class="text-[9px] sm:text-[10px] font-mono text-[var(--text-muted)] font-bold tracking-wider">ĐĂNG NHẬP</span>
                                        <div class="text-[var(--text-muted)] shrink-0">
                                            <i class="fas fa-lock text-[10px] sm:text-xs"></i>
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                @else
                    <div class="col-span-2 text-center py-12 text-[var(--text-muted)] font-sans text-xs">
                        Chưa có bài làm tự do nào cho cấp độ này.
                    </div>
                @endif
            </div>
        </div>

        <!-- RIGHT COLUMN: CHỦ ĐỀ NGHE / TOPICS -->
        <div class="relative py-2 px-1">
            <!-- Align marks -->
            <span class="absolute -top-3 -left-2 font-mono text-[10px] text-[var(--text-muted)] opacity-50">+</span>
            <span class="absolute -top-3 -right-2 font-mono text-[10px] text-[var(--text-muted)] opacity-50">+</span>
            <span class="absolute -bottom-3 -left-2 font-mono text-[10px] text-[var(--text-muted)] opacity-50">+</span>
            <span class="absolute -bottom-3 -right-2 font-mono text-[10px] text-[var(--text-muted)] opacity-50">+</span>

            <div class="flex items-center justify-between mb-6">
                <h4 class="text-xs font-mono text-[var(--brand-secondary)] tracking-widest uppercase m-0 font-bold">CHỌN CHỦ ĐỀ NGHE / SELECT TOPIC</h4>
                <span class="text-[9px] font-mono text-[var(--text-muted)] tracking-wider">TOTAL: {{ count($topics) }} TOPICS</span>
            </div>

            <div class="grid grid-cols-2 gap-4 md:gap-5">
                @if(count($topics) > 0)
                    @foreach($topics as $topic)
                    @php
                        $color = $colorOptions[array_rand($colorOptions)];
                    @endphp
                    <div class="h-full">
                        <a href="{{ route('public.topics.show', [$level->MaCDN, $topic->MaCD]) }}" class="block text-decoration-none group h-full">
                            <div class="topic-3d-card p-4 sm:p-5 flex flex-col justify-between h-full aspect-square {{ $color['cardClass'] }} backdrop-blur-md">
                                <!-- Top part: Icon and Badge -->
                                <div class="flex justify-between items-start w-full">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-110 {{ $color['iconBg'] }} {{ $color['iconText'] }}">
                                        <i class="{{ $topic->icon_class }} text-base sm:text-lg"></i>
                                    </div>
                                    <span class="badge bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 px-2 py-1 rounded text-[8px] font-bold uppercase tracking-wider">
                                        CHỦ ĐỀ
                                    </span>
                                </div>
                                
                                <!-- Text Details -->
                                <div class="my-2 flex-1 flex flex-col justify-center">
                                    <h5 class="text-xs sm:text-sm font-bold text-[var(--text-primary)] group-hover:text-[var(--brand-secondary)] transition-colors mb-1 line-clamp-1">{{ $topic->TenCD }}</h5>
                                    <p class="text-[10px] sm:text-xs text-[var(--text-secondary)] font-sans line-clamp-2 sm:line-clamp-3 mb-0">{{ $topic->MoTa }}</p>
                                </div>
                                
                                <!-- Action part -->
                                <div class="mt-auto pt-2 flex items-center justify-between border-t border-[var(--brand-border)] w-full">
                                    <span class="text-[9px] sm:text-[10px] font-mono text-[var(--brand-secondary)] font-bold tracking-wider">LUYỆN TẬP</span>
                                    <div class="text-[var(--text-muted)] {{ $color['hoverArrow'] }} group-hover:translate-x-1.5 transition-all duration-300 shrink-0">
                                        <i class="fas fa-chevron-right text-[10px] sm:text-xs"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                @else
                    <div class="col-span-2 text-center py-12 text-[var(--text-muted)] font-sans text-xs">
                        Chưa có chủ đề nghe nào cho cấp độ này.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
