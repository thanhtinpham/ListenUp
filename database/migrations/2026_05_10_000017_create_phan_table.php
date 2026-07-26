<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phan', function (Blueprint $table) {
            $table->string('MaPhan', 10)->primary();
            $table->string('MaBai', 10);
            $table->string('MaTep', 10)->nullable();
            $table->string('TenPhan', 100)->nullable();
            $table->integer('ThuTuPhan')->nullable();
            $table->integer('SoCauHoi')->nullable();
            $table->string('ThoiLuong', 20)->nullable();
            $table->string('GioiHanPhat', 20)->nullable();
            $table->string('MoTaPhan', 255)->nullable();
            $table->string('TrangThaiPhan', 20)->nullable();

            $table->foreign('MaBai')->references('MaBai')->on('baitest')->onDelete('cascade');
            $table->foreign('MaTep')->references('MaTep')->on('tepamthanh')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phan');
    }
};
