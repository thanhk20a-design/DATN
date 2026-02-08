<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Đổi default thành hoc_vien
            $table->enum('role', ['admin', 'giao_vien', 'hoc_vien'])->default('hoc_vien')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'giao_vien', 'hoc_vien'])->default(null)->change();
        });
    }
};
