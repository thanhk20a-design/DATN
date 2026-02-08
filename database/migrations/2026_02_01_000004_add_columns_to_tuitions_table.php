<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tuitions', function (Blueprint $table) {
            if (!Schema::hasColumn('tuitions', 'class_id')) {
                $table->foreignId('class_id')->nullable()->constrained('classes')->onDelete('cascade')->after('student_id');
            }
            if (!Schema::hasColumn('tuitions', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('status')->comment('bank_transfer, cash, online');
            }
            if (!Schema::hasColumn('tuitions', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_method');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tuitions', function (Blueprint $table) {
            if (Schema::hasColumn('tuitions', 'class_id')) {
                $table->dropConstrainedForeignId('class_id');
            }
            if (Schema::hasColumn('tuitions', 'payment_method')) {
                $table->dropColumn('payment_method');
            }
            if (Schema::hasColumn('tuitions', 'paid_at')) {
                $table->dropColumn('paid_at');
            }
        });
    }
};
