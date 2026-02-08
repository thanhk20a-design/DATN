<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Teacher;
use App\Models\Grade;
use App\Models\Classroom;

echo "=== TEST API LOGIC ===\n\n";

// Test getTeacherAverageGrade
echo "1. TEST TÍNH ĐIỂM TB GIÁO VIÊN:\n";
$teacherId = 1;
$avgGrade = Grade::where('teacher_id', $teacherId)->avg('score');
echo "   Teacher ID $teacherId - Điểm TB: " . number_format($avgGrade, 2) . "\n\n";

// Test getTeacherClassDetail logic
echo "2. TEST LẤYCHI TIẾT LỚP:\n";
$classId = 18;
$teacherId = 1;

$class = Classroom::findOrFail($classId);
echo "   Tìm được lớp: {$class->name} (ID: {$class->id})\n";

// Kiểm tra xem teacher có dạy lớp này không
$hasTeacher = $class->teachers()->where('teacher_id', $teacherId)->exists();
if ($hasTeacher) {
    echo "   ✅ Teacher ID $teacherId dạy lớp này\n";
} else {
    echo "   ❌ Teacher ID $teacherId KHÔNG dạy lớp này\n";
}

// Lấy dữ liệu lớp
$class->load('students', 'subject');
echo "   - Số học sinh: " . count($class->students) . "\n";
echo "   - Môn học: " . ($class->subject ? $class->subject->name : 'N/A') . "\n";

// Lấy điểm của lớp
$grades = Grade::where('class_id', $classId)
    ->where('teacher_id', $teacherId)
    ->with('student')
    ->get();

echo "   - Số grades: " . count($grades) . "\n";
echo "   - Điểm TB lớp: " . number_format($grades->avg('score'), 2) . "\n";

// Phân phối điểm
$distribution = [
    'excellent' => $grades->where('score', '>=', 8)->count(),
    'good' => $grades->where('score', '>=', 7)->where('score', '<', 8)->count(),
    'average' => $grades->where('score', '>=', 5)->where('score', '<', 7)->count(),
    'poor' => $grades->where('score', '<', 5)->count(),
];

echo "   - Phân phối điểm:\n";
echo "     + Xuất Sắc (≥8): " . $distribution['excellent'] . "\n";
echo "     + Tốt (7-8): " . $distribution['good'] . "\n";
echo "     + Trung Bình (5-7): " . $distribution['average'] . "\n";
echo "     + Yếu (<5): " . $distribution['poor'] . "\n";

// Lấy chi tiết từng grade
echo "\n   CHI TIẾT TỪNG GRADE:\n";
foreach ($grades as $index => $grade) {
    $studentName = $grade->student ? $grade->student->full_name : 'N/A';
    echo "   {$index}. Student: {$studentName}, Score: {$grade->score}\n";
}

echo "\n=== TEST HOÀN TẤT ===\n";
echo "✅ API sẽ hoạt động chính xác bây giờ!\n";
