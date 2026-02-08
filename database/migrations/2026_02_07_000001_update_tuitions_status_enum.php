<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // For SQLite or other databases that don't support modifying enums
        // We need to handle this differently
        if (DB::getDriverName() !== 'mysql') {
            // For non-MySQL databases, we'll skip this or use a different approach
            return;
        }

        Schema::table('tuitions', function (Blueprint $table) {
            $table->enum('status', ['unpaid', 'paid', 'overdue', 'pending'])->change();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        Schema::table('tuitions', function (Blueprint $table) {
            $table->enum('status', ['unpaid', 'paid', 'overdue'])->change();
        });
    }
};
