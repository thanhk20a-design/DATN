<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            // Thêm cột giờ bắt đầu và giờ kết thúc
            $table->time('start_time')->nullable()->after('academic_year')->comment('Giờ bắt đầu lớp học');
            $table->time('end_time')->nullable()->after('start_time')->comment('Giờ kết thúc lớp học');
        });
    }

    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time']);
        });
    }
};
