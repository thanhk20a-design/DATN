<?php
/**
 * Test: Cache Invalidation khi thêm Grade mới
 * Chạy: php test_cache_invalidation.php
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

use App\Models\Student;
use App\Models\Grade;
use App\Models\Classroom;
use Illuminate\Support\Facades\Cache;

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n╔════════════════════════════════════════════════════╗\n";
echo "║  TEST: CACHE INVALIDATION ON GRADE CREATE          ║\n";
echo "╚════════════════════════════════════════════════════╝\n\n";

// 1. Tìm học sinh Vương Cường
echo "[1] Tìm học sinh Vương Cường\n";
echo "─────────────────────────────────────────────────────\n";

$student = Student::where('full_name', 'like', '%Vương Cường%')
    ->orWhere('full_name', 'like', '%vương cường%')
    ->first();

if (!$student) {
    echo "❌ Không tìm thấy học sinh Vương Cường\n";
    exit(1);
}

echo "✅ Tìm thấy: {$student->full_name} (ID: {$student->id})\n";
$classId = $student->class_id ? $student->class_id : 'all';
$cacheKey = "student_report_{$student->id}_{$classId}_" . date('Y-m-d');
echo "   Cache Key: {$cacheKey}\n\n";

// 2. Tạo cache thủ công
echo "[2] Tạo cache thủ công\n";
echo "─────────────────────────────────────────────────────\n";

$dummyData = [
    'student_id' => $student->id,
    'student_name' => $student->full_name,
    'grades' => [
        'count' => 4,
        'average' => 7,
    ],
    'test' => 'Manual cache entry',
];

Cache::put($cacheKey, $dummyData, 3600);
echo "✅ Cache created\n";
echo "   Value: " . json_encode($dummyData) . "\n";

// 3. Kiểm tra cache tồn tại
echo "\n[3] Kiểm tra cache trước khi tạo grade mới\n";
echo "─────────────────────────────────────────────────────\n";

if (Cache::has($cacheKey)) {
    $cached = Cache::get($cacheKey);
    echo "✅ Cache EXISTS\n";
    echo "   Test field: " . $cached['test'] . "\n";
} else {
    echo "❌ Cache NOT FOUND\n";
}

// 4. Tạo Grade mới
echo "\n[4] Tạo Grade mới (sẽ trigger cache invalidation)\n";
echo "─────────────────────────────────────────────────────\n";

try {
    $hoaClass = Classroom::where('name', 'like', '%Hoá 12-1%')->first();
    
    if (!$hoaClass) {
        echo "⚠️  Lớp Hoá 12-1 không tìm thấy\n";
        exit(1);
    }
    
    // Lấy schedule_id hợp lệ
    $schedule = \App\Models\Schedule::first();
    if (!$schedule) {
        echo "⚠️  Không tìm thấy schedule nào\n";
        exit(1);
    }
    
    $newGrade = Grade::create([
        'student_id' => $student->id,
        'class_id' => $hoaClass->id,
        'teacher_id' => 1,
        'schedule_id' => $schedule->id,
        'score' => 7.5,
        'notes' => 'Test cache invalidation',
    ]);
    
    echo "✅ Grade mới được tạo (ID: {$newGrade->id})\n";
    echo "   Score: {$newGrade->score}\n";
    echo "   Class: {$hoaClass->name}\n";
    
} catch (\Exception $e) {
    echo "❌ Lỗi khi tạo grade: " . $e->getMessage() . "\n";
    exit(1);
}

// 5. Kiểm tra cache sau khi tạo grade
echo "\n[5] Kiểm tra cache AFTER creating new grade\n";
echo "─────────────────────────────────────────────────────\n";

if (Cache::has($cacheKey)) {
    $cached = Cache::get($cacheKey);
    echo "⚠️  Cache STILL EXISTS (Cache invalidation failed!)\n";
    echo "   Value: " . json_encode($cached) . "\n";
} else {
    echo "✅ Cache DELETED (Cache invalidation successful!)\n";
    echo "   Grade model boot() hook xóa cache thành công\n";
}

// 6. Dọn dẹp - Xóa grade test
echo "\n[6] Dọn dẹp - Xóa grade test\n";
echo "─────────────────────────────────────────────────────\n";

try {
    $newGrade->delete();
    echo "✅ Grade test đã được xóa (ID: {$newGrade->id})\n";
} catch (\Exception $e) {
    echo "❌ Lỗi khi xóa grade: " . $e->getMessage() . "\n";
}

echo "\n╔════════════════════════════════════════════════════╗\n";
echo "║  TEST COMPLETE                                     ║\n";
echo "╚════════════════════════════════════════════════════╝\n\n";
