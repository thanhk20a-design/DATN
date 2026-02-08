<?php
/**
 * Seeder để tạo dữ liệu test cho grades
 * Chạy: php artisan tinker
 * > require 'create_test_grades.php';
 */

use App\Models\Grade;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;

// Lấy 5 schedules đầu tiên
$schedules = Schedule::limit(5)->get();

if ($schedules->isEmpty()) {
    echo "❌ Không có schedules. Vui lòng tạo schedules trước.\n";
    return;
}

// Lấy students
$students = Student::limit(10)->get();

if ($students->isEmpty()) {
    echo "❌ Không có students. Vui lòng tạo students trước.\n";
    return;
}

// Lấy teacher (dùng ID 1 hoặc teacher đầu tiên)
$teacher = Teacher::first() ?? Teacher::create([
    'full_name' => 'Teacher Test',
    'user_id' => 1,
    'date_of_birth' => now()->subYears(30)->toDateString(),
    'gender' => 'M',
    'address' => 'Test Address',
    'phone' => '0123456789',
    'status' => 'active'
]);

echo "📝 Đang tạo dữ liệu grades test...\n\n";

$count = 0;
foreach ($schedules as $schedule) {
    foreach ($students as $student) {
        Grade::firstOrCreate(
            [
                'schedule_id' => $schedule->id,
                'student_id' => $student->id,
            ],
            [
                'teacher_id' => $teacher->id,
                'class_id' => $schedule->class_id,
                'score' => rand(50, 100) / 10, // Điểm từ 5.0 đến 10.0
                'notes' => 'Test grade - Tạo bằng seeder'
            ]
        );
        $count++;
    }
}

echo "✅ Tạo thành công {$count} bản ghi grades!\n";
echo "\nDữ liệu test:\n";

Grade::with(['student', 'schedule'])
    ->limit(10)
    ->get()
    ->each(function ($grade, $index) {
        echo ($index + 1) . ". Student: {$grade->student->full_name}, Schedule: {$grade->schedule->schedule_date}, Score: {$grade->score}\n";
    });
