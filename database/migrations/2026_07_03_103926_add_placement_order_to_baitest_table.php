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
        Schema::table('baitest', function (Blueprint $table) {
            $table->integer('placement_order')->nullable()->after('is_placement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('baitest', function (Blueprint $table) {
            $table->dropColumn('placement_order');
        });
    }
};
