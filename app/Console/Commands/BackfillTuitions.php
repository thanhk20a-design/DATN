<?php

namespace App\Console\Commands;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\Tuition;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillTuitions extends Command
{
    protected $signature = 'tuition:backfill';
    protected $description = 'Tạo tuitions cho những học sinh đã được ghi danh nhưng chưa có tuitions';

    public function handle()
    {
        $this->info('=== Bắt đầu Backfill Tuitions ===');

        $created = 0;
        $skipped = 0;

        // 1. Lấy tất cả các enrollment từ class_id (lớp chính)
        $primaryEnrollments = DB::table('students')
            ->select('id as student_id', 'class_id')
            ->whereNotNull('class_id')
            ->where('class_id', '!=', 0)
            ->get();

        $this->info('Xử lý ' . count($primaryEnrollments) . ' enrollment từ class_id (lớp chính)...');
        
        foreach ($primaryEnrollments as $enrollment) {
            $result = $this->processEnrollment($enrollment->student_id, $enrollment->class_id);
            if ($result === 'created') $created++;
            elseif ($result === 'skipped') $skipped++;
        }

        // 2. Lấy tất cả các enrollment từ pivot table (lớp phụ)
        $pivotEnrollments = DB::table('student_classroom')
            ->select('student_id', 'class_id')
            ->get();

        $this->info('Xử lý ' . count($pivotEnrollments) . ' enrollment từ student_classroom (lớp phụ)...');
        
        foreach ($pivotEnrollments as $enrollment) {
            $result = $this->processEnrollment($enrollment->student_id, $enrollment->class_id);
            if ($result === 'created') $created++;
            elseif ($result === 'skipped') $skipped++;
        }

        $this->info("\n=== Kết quả ===");
        $this->info("Tuitions tạo mới: {$created}");
        $this->info("Tuitions bỏ qua: {$skipped}");
        $this->info("Tổng cộng: " . ($created + $skipped));
    }

    private function processEnrollment($studentId, $classId)
    {
        $student = Student::find($studentId);
        $classroom = Classroom::find($classId);

        if (!$student || !$classroom) {
            $this->warn("Skip: Student {$studentId} hoặc Class {$classId} không tồn tại");
            return 'skipped';
        }

        // Kiểm tra tuition đã tồn tại chưa
        $existing = Tuition::where('student_id', $student->id)
            ->where('class_id', $classroom->id)
            ->exists();

        if ($existing) {
            return 'skipped';
        }

        // Tạo tuition mới
        $tuitionAmount = ($classroom->tuition_fee ?? 0) * ($classroom->number_of_sessions ?? 0);
        
        Tuition::create([
            'student_id' => $student->id,
            'class_id' => $classroom->id,
            'amount' => $tuitionAmount,
            'status' => 'unpaid',
        ]);

        $this->info("✅ Tạo tuition cho {$student->full_name} ({$classroom->name}) - " . number_format($tuitionAmount, 0, ',', '.') . " VNĐ");
        return 'created';
    }
}
