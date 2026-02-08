<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            if (!Schema::hasColumn('classes', 'tuition_fee')) {
                $table->decimal('tuition_fee', 10, 2)->nullable()->after('max_students')->comment('Học phí');
            }
            if (!Schema::hasColumn('classes', 'number_of_sessions')) {
                $table->integer('number_of_sessions')->nullable()->after('tuition_fee')->comment('Số buổi học');
            }
            if (!Schema::hasColumn('classes', 'start_date')) {
                $table->date('start_date')->nullable()->after('number_of_sessions')->comment('Ngày bắt đầu');
            }
        });
    }

    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropColumn(['tuition_fee', 'number_of_sessions', 'start_date']);
        });
    }
};
