<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('capdonghe', function (Blueprint $table) {
            $table->string('TenCDN', 100)->nullable()->change();
            $table->string('MoTaCDN', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('capdonghe', function (Blueprint $table) {
            $table->string('TenCDN', 20)->nullable()->change();
            $table->string('MoTaCDN', 100)->nullable()->change();
        });
    }
};
