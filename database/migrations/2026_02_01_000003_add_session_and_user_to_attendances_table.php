<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (!Schema::hasColumn('attendances', 'session_id')) {
                $table->foreignId('session_id')->nullable()->constrained('class_sessions')->onDelete('cascade')->after('class_id');
            }
            if (!Schema::hasColumn('attendances', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null')->after('session_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'session_id')) {
                $table->dropConstrainedForeignId('session_id');
            }
            if (Schema::hasColumn('attendances', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
