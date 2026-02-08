<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Classroom;

class AssignStudentToClasses extends Command
{
    protected $signature = 'assign:student-classes';
    protected $description = 'Gán học viên vào các lớp';

    public function handle()
    {
        $this->line("\n=== GÁN HỌC VIÊN VÀO CÁC LỚP ===\n");

        // Gán 3 học viên vào lớp Hoá 12-1 (ID 10) - đã có từ class_id
        $students = Student::all();
        $hoaClass = Classroom::find(10);
        $toanClass = Classroom::find(9);

        foreach ($students as $student) {
            // Gán vào lớp chính (đã có)
            $student->classrooms()->syncWithoutDetaching([$hoaClass->id]);
            $this->line("✅ Gán {$student->full_name} vào lớp {$hoaClass->name}");

            // Thêm vào lớp phụ (toán 1)
            $student->classrooms()->syncWithoutDetaching([$toanClass->id]);
            $this->line("✅ Gán {$student->full_name} vào lớp {$toanClass->name}");
        }

        $this->line("\n=== KẾT THÚC GÁN LỚP ===\n");
    }
}
