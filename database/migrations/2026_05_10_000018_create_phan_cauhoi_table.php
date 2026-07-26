<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phan_cauhoi', function (Blueprint $table) {
            $table->string('MaPhan', 10);
            $table->string('MaCauHoi', 10);

            $table->primary(['MaPhan', 'MaCauHoi']);
            $table->foreign('MaPhan')->references('MaPhan')->on('phan')->onDelete('cascade');
            $table->foreign('MaCauHoi')->references('MaCauHoi')->on('cauhoi')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phan_cauhoi');
    }
};
