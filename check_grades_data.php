<?php
/**
 * Script kiểm tra dữ liệu grades trong database
 * Chạy: php check_grades_data.php
 */

require 'vendor/autoload.php';
require 'bootstrap/app.php';

use App\Models\Grade;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Support\Facades\DB;

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n=== KIỂM TRA DỮ LIỆU GRADES ===\n\n";

// 1. Kiểm tra số lượng grades
$gradeCount = Grade::count();
echo "✓ Tổng số bản ghi grades: {$gradeCount}\n";

if ($gradeCount > 0) {
    // 2. Hiển thị vài grades mẫu
    echo "\n--- Các grades mẫu ---\n";
    Grade::with(['student', 'schedule', 'classroom'])
        ->limit(5)
        ->get()
        ->each(function ($grade) {
            echo "- Student ID: {$grade->student_id}, Schedule ID: {$grade->schedule_id}, Score: {$grade->score}\n";
            if ($grade->student) {
                echo "  Student: {$grade->student->full_name}\n";
            }
            if ($grade->schedule) {
                echo "  Schedule Date: {$grade->schedule->schedule_date}\n";
            }
        });
} else {
    echo "⚠ Không có dữ liệu grades. Hãy tạo dữ liệu test.\n\n";
    
    // 3. Gợi ý tạo dữ liệu test
    echo "--- Hướng dẫn tạo dữ liệu test ---\n";
    echo "1. Đảm bảo có Schedule: SELECT COUNT(*) FROM schedules;\n";
    echo "2. Đảm bảo có Student: SELECT COUNT(*) FROM students;\n";
    echo "3. Chạy: php artisan tinker\n";
    echo "4. Tạo grades test:\n";
    echo "   \$schedules = Schedule::where('id', '>', 0)->limit(5)->get();\n";
    echo "   \$students = Student::where('id', '>', 0)->limit(5)->get();\n";
    echo "   foreach (\$schedules as \$sched) {\n";
    echo "       foreach (\$students as \$student) {\n";
    echo "           Grade::create([\n";
    echo "               'schedule_id' => \$sched->id,\n";
    echo "               'student_id' => \$student->id,\n";
    echo "               'class_id' => \$sched->class_id,\n";
    echo "               'teacher_id' => 1,\n";
    echo "               'score' => rand(5, 10),\n";
    echo "               'notes' => 'Test grade'\n";
    echo "           ]);\n";
    echo "       }\n";
    echo "   }\n";
}

// 4. Kiểm tra schedules
$scheduleCount = Schedule::count();
echo "\n✓ Tổng số schedules: {$scheduleCount}\n";

// 5. Kiểm tra students
$studentCount = Student::count();
echo "✓ Tổng số students: {$studentCount}\n";

echo "\n=== KẾT THÚC ===\n\n";
