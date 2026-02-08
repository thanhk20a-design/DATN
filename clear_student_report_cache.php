<?php
/**
 * Clear Cache - Xóa cache báo cáo học viên
 * Chạy: php clear_student_report_cache.php
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

use App\Models\Student;
use Illuminate\Support\Facades\Cache;

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n╔════════════════════════════════════════════════════╗\n";
echo "║  CLEAR STUDENT REPORT CACHE                        ║\n";
echo "╚════════════════════════════════════════════════════╝\n\n";

// Option 1: Clear all student report cache
echo "[1] Xóa tất cả cache báo cáo học viên\n";
echo "─────────────────────────────────────────────────────\n";

$students = Student::all();
$cleared = 0;

foreach ($students as $student) {
    $classId = $student->class_id ? $student->class_id : 'all';
    $cacheKey = "student_report_{$student->id}_{$classId}_" . date('Y-m-d');
    
    if (Cache::has($cacheKey)) {
        Cache::forget($cacheKey);
        $cleared++;
        echo "✅ Xóa cache: {$cacheKey}\n";
    }
}

echo "\nTổng cache đã xóa: {$cleared}\n\n";

// Option 2: Clear cache for specific student
echo "[2] Xóa cache của học sinh Vương Cường\n";
echo "─────────────────────────────────────────────────────\n";

$student = Student::where('full_name', 'like', '%Vương Cường%')
    ->orWhere('full_name', 'like', '%vương cường%')
    ->first();

if ($student) {
    $classId = $student->class_id ? $student->class_id : 'all';
    $cacheKey = "student_report_{$student->id}_{$classId}_" . date('Y-m-d');
    
    if (Cache::has($cacheKey)) {
        Cache::forget($cacheKey);
        echo "✅ Xóa cache: {$cacheKey}\n";
    } else {
        echo "ℹ️  Cache không tồn tại: {$cacheKey}\n";
    }
} else {
    echo "❌ Không tìm thấy học sinh Vương Cường\n";
}

echo "\n";
