<?php

namespace App\Console\Commands;

use Illuminate\Foundation\Console\ServeCommand;
use Symfony\Component\Process\Process;

class ServeWithAi extends ServeCommand
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'serve';

    /**
     * Execute the console command.
     *
     * @return int
     *
     * @throws \Exception
     */
    public function handle()
    {
        $this->info("Đang khởi động Python FastAPI server (port 8001) ở chế độ nền...");

        // Khởi động server Python
        $pythonProcess = new Process(['python', base_path('ai_service/app.py')]);
        $pythonProcess->setTimeout(null);
        $pythonProcess->start();

        // Chờ 1 giây để kiểm tra xem process có bị lỗi khởi động lập tức không
        usleep(1000000); 

        if (!$pythonProcess->isRunning()) {
            $this->error("Không thể khởi động Python FastAPI server. Vui lòng kiểm tra cài đặt Python!");
            $this->error($pythonProcess->getErrorOutput());
        } else {
            $this->info("Python FastAPI server đã khởi động thành công và đang chạy ngầm.");
        }

        // Gọi logic chạy server PHP mặc định của Laravel
        return parent::handle();
    }
}
