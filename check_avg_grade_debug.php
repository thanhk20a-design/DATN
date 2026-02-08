<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Grade;
use App\Models\Teacher;

echo "=== RÀ SOÁT DỮ LIỆU ĐIỂM TRUNG BÌNH ===\n\n";

// 1. Kiểm tra tổng số grades
$totalGrades = Grade::count();
$totalTeachers = Teacher::count();
echo "1. TỔNG QUAN DỮ LIỆU:\n";
echo "   - Tổng Grades: $totalGrades\n";
echo "   - Tổng Teachers: $totalTeachers\n\n";

// 2. Kiểm tra điểm trung bình toàn hệ thống
$overallAvg = Grade::avg('score');
echo "2. ĐIỂM TRUNG BÌNH TOÀN HỆ THỐNG: " . ($overallAvg ? number_format($overallAvg, 2) : 'N/A') . "\n\n";

// 3. Kiểm tra từng teacher
echo "3. CHI TIẾT TỪNG GIÁO VIÊN:\n";
$teachers = Teacher::with('classes')->get();

foreach ($teachers as $teacher) {
    $grades = Grade::where('teacher_id', $teacher->id)->get();
    $avgGrade = $grades->avg('score');
    $gradeCount = $grades->count();
    
    echo "\n   Teacher: {$teacher->name} (ID: {$teacher->id})\n";
    echo "   - Số Grades: $gradeCount\n";
    echo "   - Điểm TB: " . ($avgGrade ? number_format($avgGrade, 2) : 'N/A') . "\n";
    
    if ($gradeCount > 0 && $gradeCount <= 10) {
        echo "   - Chi tiết grades: ";
        $scores = $grades->pluck('score')->toArray();
        echo implode(', ', $scores) . "\n";
    }
}

echo "\n\n=== KIỂM TRA CÓ CÓ GRADE NÀO KHÔNG CÓ teacher_id ===\n";
$nullTeacherGrades = Grade::whereNull('teacher_id')->count();
echo "Số grades không có teacher_id: $nullTeacherGrades\n";

echo "\n=== KIỂM TRA CÓ CÓ GRADE NÀO KHÔNG CÓ score ===\n";
$nullScoreGrades = Grade::whereNull('score')->count();
echo "Số grades không có score: $nullScoreGrades\n";

echo "\n=== DUMP DỮ LIỆU GRADE (nếu < 20 records) ===\n";
if ($totalGrades <= 20) {
    $allGrades = Grade::with('teacher', 'student', 'classroom')->get();
    foreach ($allGrades as $index => $grade) {
        echo ($index + 1) . ". Teacher: {$grade->teacher?->name}, Score: {$grade->score}, Student: {$grade->student?->name}, Class: {$grade->classroom?->name}\n";
    }
}

echo "\n=== DONE ===\n";
