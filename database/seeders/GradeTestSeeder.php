<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GradeTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lấy teacher đầu tiên hoặc tạo mới
        $teacher = Teacher::first();
        if (!$teacher) {
            $teacher = Teacher::create([
                'full_name' => 'Giáo Viên Test',
                'user_id' => 1,
                'date_of_birth' => now()->subYears(30)->toDateString(),
                'gender' => 'M',
                'address' => 'Địa chỉ test',
                'phone' => '0123456789',
                'status' => 'active'
            ]);
        }

        // Lấy schedules
        $schedules = Schedule::limit(10)->get();
        if ($schedules->isEmpty()) {
            echo "⚠️ Không có schedules để tạo grades. Vui lòng tạo schedules trước.\n";
            return;
        }

        // Lấy students
        $students = Student::limit(10)->get();
        if ($students->isEmpty()) {
            echo "⚠️ Không có students để tạo grades. Vui lòng tạo students trước.\n";
            return;
        }

        echo "📝 Đang tạo dữ liệu grades test...\n";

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
                        'notes' => 'Điểm test tạo bằng seeder'
                    ]
                );
                $count++;
            }
        }

        echo "✅ Tạo/cập nhật {$count} bản ghi grades!\n";
    }
}
