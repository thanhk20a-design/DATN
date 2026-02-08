<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Classroom;
use App\Models\ClassSession;

class CheckCourseSessions extends Command
{
    protected $signature = 'check:course-sessions';
    protected $description = 'Kiểm tra hiển thị buổi học trong khoá học';

    public function handle()
    {
        $this->line("\n=== KIỂM TRA SỐ BUỔI HỌC TRONG CÁC KHOÁ HỌC ===\n");

        $classes = Classroom::with('schedules')->get();
        
        foreach ($classes as $class) {
            $this->line("📌 Khoá học: {$class->name}");
            $this->line("   - ID: {$class->id}");
            $this->line("   - Số buổi được cấu hình: " . ($class->number_of_sessions ?? 'Chưa xác định'));
            
            $sessionCount = ClassSession::where('class_id', $class->id)->count();
            $this->line("   - Số buổi học trong table class_sessions: {$sessionCount}");
            
            $scheduleCount = $class->schedules()->count();
            $this->line("   - Số lịch học: {$scheduleCount}");
            
            if ($sessionCount > 0) {
                $this->line("   📋 Danh sách buổi học:");
                $sessions = ClassSession::where('class_id', $class->id)->get();
                foreach ($sessions as $i => $session) {
                    $this->line("      {$i}. Buổi {$i + 1}: {$session->start_time} - {$session->end_time}");
                }
            } else {
                $this->line("   ⚠️ Không có buổi học nào được tạo");
            }
            
            $this->line("");
        }

        $this->line("\n=== KẾT THÚC KIỂM TRA ===\n");
    }
}
