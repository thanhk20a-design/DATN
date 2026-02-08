<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Classroom;
use Illuminate\Support\Facades\DB;

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║        KIỂM TRA STUDNETS CÓ TUITIONS TRONG DATABASE             ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// Lấy tất cả classes không inactive
$classes = Classroom::where('status', '!=', 'inactive')->get();

echo "🏫 CÁC LỚP HỌC:\n";
foreach ($classes as $class) {
    echo "\n   Lớp: {$class->name} (ID: {$class->id})\n";
    echo "   - Học phí/buổi: " . number_format($class->tuition_fee, 0, ',', '.') . " VNĐ\n";
    echo "   - Số buổi: {$class->number_of_sessions}\n";
    
    // Get primary students (from students.class_id)
    $primaryStudents = DB::table('students')
        ->where('class_id', $class->id)
        ->pluck('id')
        ->toArray();
    
    // Get secondary students (from student_classroom pivot)
    $secondaryStudents = DB::table('student_classroom')
        ->where('class_id', $class->id)
        ->pluck('student_id')
        ->toArray();
    
    // Merge unique
    $allStudents = array_unique(array_merge($primaryStudents, $secondaryStudents));
    sort($allStudents);
    
    echo "   - Tổng học viên: " . count($allStudents) . "\n";
    echo "   - Danh sách: " . implode(', ', $allStudents) . "\n";
    
    // Check tuitions
    $existingTuitions = DB::table('tuitions')
        ->where('class_id', $class->id)
        ->whereNull('deleted_at')
        ->pluck('student_id')
        ->toArray();
    
    sort($existingTuitions);
    
    echo "   - Tuitions có: " . count($existingTuitions) . "\n";
    echo "   - Student IDs: " . implode(', ', $existingTuitions) . "\n";
    
    // Find missing
    $missing = array_diff($allStudents, $existingTuitions);
    if (count($missing) > 0) {
        echo "   ❌ THIẾU TUITIONS CHO STUDENT: " . implode(', ', $missing) . "\n";
    } else {
        echo "   ✓ Đủ tuitions\n";
    }
}

echo "\n\n═══════════════════════════════════════════════════════════════\n";
echo "📊 TÓM TẮT TẤT CẢ LEARNING ARRANGEMENTS:\n\n";

$totalExpected = 0;
$totalExisting = 0;
$missingList = [];

foreach ($classes as $class) {
    // Get primary students
    $primaryStudents = DB::table('students')
        ->where('class_id', $class->id)
        ->pluck('id')
        ->toArray();
    
    // Get secondary students
    $secondaryStudents = DB::table('student_classroom')
        ->where('class_id', $class->id)
        ->pluck('student_id')
        ->toArray();
    
    // Merge unique
    $allStudents = array_unique(array_merge($primaryStudents, $secondaryStudents));
    
    // Check tuitions
    $existingTuitions = DB::table('tuitions')
        ->where('class_id', $class->id)
        ->whereNull('deleted_at')
        ->pluck('student_id')
        ->toArray();
    
    $totalExpected += count($allStudents);
    $totalExisting += count($existingTuitions);
    
    // Find missing
    $missing = array_diff($allStudents, $existingTuitions);
    if (count($missing) > 0) {
        foreach ($missing as $studentId) {
            $missingList[] = [
                'student_id' => $studentId,
                'class_id' => $class->id,
                'class_name' => $class->name,
                'amount' => $class->tuition_fee
            ];
        }
    }
}

echo "Tổng học viên đăng ký: " . $totalExpected . "\n";
echo "Tuitions hiện có: " . $totalExisting . "\n";
echo "Thiếu tuitions: " . count($missingList) . "\n\n";

if (count($missingList) > 0) {
    echo "📋 DANH SÁCH TUITIONS CẦN TẠO:\n";
    foreach ($missingList as $item) {
        echo "   - Student {$item['student_id']} trong Lớp {$item['class_name']} ({$item['class_id']}): {$item['amount']} VNĐ\n";
    }
}
