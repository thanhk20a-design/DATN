<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Teacher;
use App\Models\Grade;
use App\Models\Classroom;

echo "\n===== KIỂM TRA CƠ CHẾ TÍNH ĐIỂM TRUNG BÌNH CỦA GIÁO VIÊN =====\n\n";

// Lấy tất cả giáo viên
$teachers = Teacher::with('classes')->get();

echo "Số lượng giáo viên: " . $teachers->count() . "\n";
echo "─" . str_repeat("─", 100) . "\n\n";

foreach ($teachers as $teacher) {
    echo "Giáo viên: {$teacher->full_name} (ID: {$teacher->id})\n";
    
    // Lấy tất cả điểm của giáo viên
    $allGrades = Grade::where('teacher_id', $teacher->id)->get();
    echo "  └─ Tổng số điểm: " . $allGrades->count() . "\n";
    
    if ($allGrades->isEmpty()) {
        echo "    └─ ⚠️ Chưa có điểm\n\n";
        continue;
    }
    
    // Phân tích theo lớp
    echo "  └─ Chi tiết theo lớp:\n";
    $gradesByClass = $allGrades->groupBy('class_id');
    
    $classAverages = [];
    
    foreach ($gradesByClass as $classId => $classGrades) {
        $classroom = Classroom::find($classId);
        $className = $classroom ? $classroom->name : "Class #{$classId}";
        
        $avgScore = $classGrades->avg('score');
        $gradeCount = $classGrades->count();
        $minScore = $classGrades->min('score');
        $maxScore = $classGrades->max('score');
        
        $classAverages[] = $avgScore;
        
        echo "      ├─ {$className} (ID: {$classId})\n";
        echo "      │  ├─ Số điểm: {$gradeCount}\n";
        echo "      │  ├─ Trung bình: " . number_format($avgScore, 2) . "\n";
        echo "      │  ├─ Min: {$minScore}\n";
        echo "      │  └─ Max: {$maxScore}\n";
    }
    
    // Tính toán các cách khác nhau
    echo "\n  └─ So sánh các cách tính:\n";
    
    // Cách 1: Trung bình của trung bình các lớp (hiện tại)
    $avg1 = collect($classAverages)->avg();
    echo "      ├─ Cách 1 (TB của TB các lớp): " . number_format($avg1, 2) . "\n";
    
    // Cách 2: Trung bình của tất cả điểm
    $avg2 = $allGrades->avg('score');
    echo "      ├─ Cách 2 (TB của tất cả điểm): " . number_format($avg2, 2) . "\n";
    
    // Cách 3: Trung bình theo schedule (nếu các schedule khác nhau)
    $gradesBySchedule = $allGrades->groupBy('schedule_id');
    $scheduleAverages = [];
    foreach ($gradesBySchedule as $scheduleGrades) {
        $scheduleAverages[] = $scheduleGrades->avg('score');
    }
    $avg3 = collect($scheduleAverages)->avg();
    echo "      └─ Cách 3 (TB của TB các buổi học): " . number_format($avg3, 2) . "\n";
    
    echo "\n  ⚠️ Hiệu số giữa Cách 1 và Cách 2: " . number_format(abs($avg1 - $avg2), 2) . "\n";
    
    echo str_repeat("─", 100) . "\n\n";
}

echo "\n===== PHÂN TÍCH CÁCH TÍNH HỢP LÝ NHẤT =====\n\n";

echo "Vấn đề tiềm ẩn:\n";
echo "  1. Nếu số lượng điểm mỗi lớp không bằng nhau:\n";
echo "     → Cách 1 (TB của TB) sẽ bị sai lệch nếu lớp A có 1 điểm 10 + lớp B có 10 điểm 5\n";
echo "     → Kết quả: TB của TB = (10 + 5) / 2 = 7.5, nhưng TB thực tế ≈ 5.45\n\n";
echo "  2. Nếu các buổi học cần được tính bình đẳng:\n";
echo "     → Cách 3 (TB của TB các buổi) có thể phù hợp hơn\n\n";
echo "  3. Nếu chỉ muốn TB tổng thể:\n";
echo "     → Cách 2 (TB tất cả điểm) là đơn giản và chính xác nhất\n\n";

echo "✅ Khuyến nghị: Sử dụng Cách 2 (TB của tất cả điểm) vì đơn giản, chính xác và công bằng\n";
echo "              (không bị ảnh hưởng bởi số lượng lớp hoặc điểm mỗi lớp)\n\n";

?>
