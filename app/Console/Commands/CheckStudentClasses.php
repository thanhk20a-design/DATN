<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\Schedule;

class CheckStudentClasses extends Command
{
    protected $signature = 'check:student-classes {email}';
    protected $description = 'Kiểm tra các lớp của học viên';

    public function handle()
    {
        $email = $this->argument('email');
        
        $this->line("\n=== KIỂM TRA LỚP HỌC CỦA HỌC VIÊN ===\n");
        
        $student = Student::with('user', 'classroom')
            ->whereHas('user', function($q) use ($email) {
                $q->where('email', $email);
            })
            ->first();
        
        if (!$student) {
            $this->error("❌ Không tìm thấy học viên với email: {$email}");
            return;
        }
        
        $this->line("📌 Học viên: {$student->full_name}");
        $this->line("   - Email: {$student->user->email}");
        $this->line("   - Lớp ID: {$student->class_id}");
        $this->line("   - Lớp: {$student->classroom?->name}");
        
        // Kiểm tra tất cả lớp trong database
        $this->line("\n📚 TẤT CẢ LỚP TRONG DATABASE:");
        $allClasses = Classroom::with('subject', 'teachers')->get();
        foreach ($allClasses as $class) {
            $this->line("   - ID {$class->id}: {$class->name} (Học phí: " . ($class->tuition_fee ?? 'Chưa có') . ")");
        }
        
        // Query thực tế mà DashboardController sử dụng
        $this->line("\n🔍 QUERY CỦA DASHBOARD CONTROLLER (từ pivot):");
        $classrooms = $student->classrooms()
            ->with('subject', 'teachers')
            ->get();
        
        $this->line("   Số lớp được lấy: " . $classrooms->count());
        foreach ($classrooms as $class) {
            $this->line("   - {$class->name}");
            $this->line("     - Học phí: " . ($class->tuition_fee ?? 'Chưa có') . " VNĐ/buổi");
            $this->line("     - Số buổi: " . ($class->number_of_sessions ?? 'Chưa xác định'));
            if ($class->tuition_fee && $class->number_of_sessions) {
                $totalTuition = $class->tuition_fee * $class->number_of_sessions;
                $this->line("     - Tổng học phí: {$totalTuition} VNĐ");
            }
        }
        
        $this->line("\n=== KẾT THÚC KIỂM TRA ===\n");
    }
}
