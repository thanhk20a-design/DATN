<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Schedule;
use App\Models\User;

class CheckStudentScheduleSync extends Command
{
    protected $signature = 'check:student-schedule-sync';
    protected $description = 'Kiểm tra sự đồng bộ dữ liệu lịch học của học viên';

    public function handle()
    {
        $this->line("\n=== KIỂM TRA ĐỒNG BỘ DỮ LIỆU LỊCH HỌC HỌC VIÊN ===\n");

        // 1. Kiểm tra tài khoản học viên
        $this->line("1️⃣ KIỂM TRA TÀI KHOẢN HỌC VIÊN:");
        $students = Student::with('user', 'classroom')->get();
        $this->line("   Tổng số học viên: " . $students->count() . "\n");

        if ($students->count() > 0) {
            foreach ($students as $student) {
                $this->line("   📌 Học viên: {$student->full_name}");
                $this->line("      - User ID: {$student->user_id}");
                $this->line("      - Lớp ID: {$student->class_id}");
                $this->line("      - Lớp: " . ($student->classroom?->name ?? 'Không có'));
                
                if ($student->user) {
                    $this->line("      - Tài khoản: {$student->user->email}");
                    $this->line("      - Role: {$student->user->role}");
                } else {
                    $this->line("      - ⚠️ CẢNH BÁO: Không có tài khoản User liên kết!");
                }
                
                if (!$student->class_id) {
                    $this->line("      - ❌ LỖI: Học viên chưa được gán vào lớp!");
                }
                $this->line("");
            }
        } else {
            $this->line("   ❌ LỖI: Không có học viên nào trong database!\n");
        }

        // 2. Kiểm tra lịch học
        $this->line("\n2️⃣ KIỂM TRA LỊCH HỌC:");
        $schedules = Schedule::with('classroom')->get();
        $this->line("   Tổng số lịch học: " . $schedules->count() . "\n");

        if ($schedules->count() > 0) {
            foreach ($schedules as $schedule) {
                $this->line("   📌 Lịch học:");
                $this->line("      - Lớp: " . ($schedule->classroom?->name ?? 'Không xác định') . " (ID: {$schedule->class_id})");
                $this->line("      - Ngày: " . $schedule->schedule_date->format('d/m/Y'));
                $this->line("      - Giờ: " . $schedule->start_time . " - " . $schedule->end_time);
                $this->line("      - Phòng: {$schedule->room}");
                $this->line("      - Ghi chú: {$schedule->notes}");
                $this->line("");
            }
        } else {
            $this->line("   ⚠️ CẢNH BÁO: Không có lịch học nào trong database!\n");
        }

        // 3. Kiểm tra ánh xạ học viên <-> lịch học
        $this->line("\n3️⃣ KIỂM TRA ÁNH XẠ HỌC VIÊN <-> LỊCH HỌC:");
        if ($students->count() > 0 && $schedules->count() > 0) {
            foreach ($students as $student) {
                if ($student->class_id) {
                    $studentSchedules = Schedule::where('class_id', $student->class_id)->get();
                    $this->line("   📌 Học viên: {$student->full_name} (Lớp: {$student->classroom?->name})");
                    
                    if ($studentSchedules->count() > 0) {
                        $this->line("      ✅ Có {$studentSchedules->count()} lịch học:");
                        foreach ($studentSchedules as $sch) {
                            $this->line("         - {$sch->schedule_date->format('d/m/Y')} {$sch->start_time} ({$sch->room})");
                        }
                    } else {
                        $this->line("      ⚠️ CẢNH BÁO: Lớp này không có lịch học nào!");
                    }
                    $this->line("");
                }
            }
        } else {
            if ($students->count() === 0) {
                $this->line("   ⚠️ Không có học viên để kiểm tra");
            }
            if ($schedules->count() === 0) {
                $this->line("   ⚠️ Không có lịch học để kiểm tra");
            }
        }

        // 4. Kiểm tra tính toàn vẹn dữ liệu
        $this->line("\n4️⃣ KIỂM TRA TÍNH TOÀN VẸN DỮ LIỆU:");
        $issues = [];

        // Kiểm tra học viên không có tài khoản
        $studentsWithoutUser = Student::whereNull('user_id')->count();
        if ($studentsWithoutUser > 0) {
            $issues[] = "❌ {$studentsWithoutUser} học viên không có tài khoản User";
        }

        // Kiểm tra học viên không có lớp
        $studentsWithoutClass = Student::whereNull('class_id')->count();
        if ($studentsWithoutClass > 0) {
            $issues[] = "❌ {$studentsWithoutClass} học viên chưa được gán lớp";
        }

        // Kiểm tra Schedule không có lớp
        $schedulesWithoutClass = Schedule::whereNull('class_id')->count();
        if ($schedulesWithoutClass > 0) {
            $issues[] = "⚠️ {$schedulesWithoutClass} lịch học không có lớp";
        }

        if (count($issues) === 0) {
            $this->info("   ✅ Tất cả dữ liệu đều đồng bộ và toàn vẹn!");
        } else {
            $this->warn("   Phát hiện " . count($issues) . " vấn đề:");
            foreach ($issues as $issue) {
                $this->line("   $issue");
            }
        }

        $this->line("\n=== KẾT THÚC KIỂM TRA ===\n");
    }
}
