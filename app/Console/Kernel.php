<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    /**
     * [Lập lịch các câu lệnh ứng dụng]
     * Cấu hình lịch trình chạy định kỳ cho các console command của dự án.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
    }

    /**
     * Register the commands for the application.
     */
    /**
     * [Đăng ký các câu lệnh Console]
     * Đăng ký và nạp tất cả các file câu lệnh console tự định nghĩa trong thư mục Commands cũng như từ routes/console.php.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}