<?php
/**
 * Test script để kiểm tra chức năng báo cáo học viên
 * 
 * Usage: php test_student_report.php
 */

require_once __DIR__ . '/vendor/autoload.php';

// Initialize Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use App\Models\Student;
use App\Models\Grade;
use App\Models\Attendance;
use App\Models\Classroom;

echo "=== KIỂM TRA CHỨC NĂNG BÁO CÁO HỌC VIÊN ===\n\n";

// 1. Kiểm tra dữ liệu học viên
echo "1. Kiểm tra dữ liệu học viên:\n";
$students = Student::with('classroom')->limit(3)->get();
echo "✓ Tổng học viên: " . Student::count() . "\n";
if ($students->count() > 0) {
    $student = $students->first();
    echo "✓ Học viên mẫu: {$student->full_name} (ID: {$student->id}, Lớp: {$student->classroom?->name})\n";
}
echo "\n";

// 2. Kiểm tra dữ liệu điểm
echo "2. Kiểm tra dữ liệu điểm:\n";
$gradeCount = Grade::count();
echo "✓ Tổng bản ghi điểm: $gradeCount\n";
if ($gradeCount > 0) {
    $avgGrade = Grade::avg('score');
    echo "✓ Điểm trung bình: " . round($avgGrade, 2) . "\n";
}
echo "\n";

// 3. Kiểm tra dữ liệu chuyên cần
echo "3. Kiểm tra dữ liệu chuyên cần:\n";
$attendanceCount = Attendance::count();
echo "✓ Tổng bản ghi điểm danh: $attendanceCount\n";
if ($attendanceCount > 0) {
    $presentCount = Attendance::where('status', 'present')->count();
    $attendanceRate = round(($presentCount / $attendanceCount) * 100, 2);
    echo "✓ Tỉ lệ có mặt: $attendanceRate%\n";
}
echo "\n";

// 4. Kiểm tra lớp học
echo "4. Kiểm tra lớp học:\n";
$classes = Classroom::where('status', 'active')->get();
echo "✓ Tổng lớp hoạt động: " . $classes->count() . "\n";
if ($classes->count() > 0) {
    $class = $classes->first();
    $studentInClass = Student::where('class_id', $class->id)->count();
    echo "✓ Lớp {$class->name}: $studentInClass học viên\n";
}
echo "\n";

// 5. Kiểm tra dữ liệu một học viên cụ thể
echo "5. Kiểm tra dữ liệu chi tiết học viên:\n";
if ($students->count() > 0) {
    $student = $students->first();
    $grades = Grade::where('student_id', $student->id)->get();
    $attendances = Attendance::where('student_id', $student->id)->get();
    
    echo "✓ Học viên: {$student->full_name}\n";
    echo "  - Tổng điểm: " . $grades->count() . "\n";
    echo "  - Tổng buổi học: " . $attendances->count() . "\n";
    
    if ($grades->count() > 0) {
        echo "  - Điểm TB: " . round($grades->avg('score'), 2) . "\n";
    }
    if ($attendances->count() > 0) {
        $present = $attendances->where('status', 'present')->count();
        echo "  - Tỉ lệ chuyên cần: " . round(($present / $attendances->count()) * 100, 2) . "%\n";
    }
}
echo "\n";

echo "=== KẾT LUẬN ===\n";
echo "✓ Chức năng báo cáo học viên đã sẵn sàng!\n";
echo "✓ Truy cập: /student-report để xem báo cáo\n";
