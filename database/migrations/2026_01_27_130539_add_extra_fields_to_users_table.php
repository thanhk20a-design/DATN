<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'ho_ten') || !Schema::hasColumn('users', 'sdt') || !Schema::hasColumn('users', 'ngay_sinh') || !Schema::hasColumn('users', 'dia_chi')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'ho_ten')) {
                    $table->string('ho_ten')->nullable()->after('name'); // Họ tên
                }
                if (!Schema::hasColumn('users', 'sdt')) {
                    $table->string('sdt')->nullable()->after('ho_ten'); // Số điện thoại
                }
                if (!Schema::hasColumn('users', 'ngay_sinh')) {
                    $table->date('ngay_sinh')->nullable()->after('sdt'); // Ngày sinh
                }
                if (!Schema::hasColumn('users', 'dia_chi')) {
                    $table->text('dia_chi')->nullable()->after('ngay_sinh'); // Địa chỉ
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ho_ten', 'sdt', 'ngay_sinh', 'dia_chi']);
        });
    }
};
