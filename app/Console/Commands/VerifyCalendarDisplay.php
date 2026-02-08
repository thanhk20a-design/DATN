<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use App\Models\Classroom;

class VerifyCalendarDisplay extends Command
{
    protected $signature = 'schedule:verify-calendar';
    protected $description = 'Verify calendar display is showing correct times';

    public function handle()
    {
        $this->info('=== KIỂM TRA HIỂN THỊ LỊCH HỌC ===');
        $this->newLine();

        // Lấy tất cả schedule
        $schedules = Schedule::with('classroom')
            ->orderBy('schedule_date')
            ->orderBy('room')
            ->orderBy('start_time')
            ->get();

        if ($schedules->isEmpty()) {
            $this->warn('Không có schedule nào trong database!');
            return;
        }

        // Group theo ngày
        $byDate = $schedules->groupBy(function($s) {
            return $s->schedule_date->format('Y-m-d');
        });

        foreach ($byDate as $date => $daySchedules) {
            $this->line("📅 Ngày: $date");
            
            foreach ($daySchedules as $schedule) {
                $this->line("   • {$schedule->classroom->name}");
                $this->line("     ⏰ {$schedule->start_time} - {$schedule->end_time}");
                $this->line("     📍 Phòng: {$schedule->room}");
                $this->newLine();
            }
            
            // Kiểm tra xem có 2 lớp cùng giờ không
            $timeGroups = $daySchedules->groupBy(function($s) {
                return $s->start_time . '|' . $s->end_time;
            });
            
            if ($timeGroups->count() < $daySchedules->count()) {
                $this->warn("   ⚠️ CẢNH BÁO: Có 2 lớp cùng khung giờ!");
            }
        }

        $this->info('=== TỔNG HỢP ===');
        $this->info("Tổng lớp học: " . $schedules->count());
        
        // Tính năng cuối
        $groups = $byDate->count();
        $this->info("Số ngày có lịch: $groups");

        // Kiểm tra xung đột toàn bộ
        $conflictCount = 0;
        foreach ($byDate as $date => $daySchedules) {
            $timeGroups = $daySchedules->groupBy(function($s) {
                return $s->start_time . '|' . $s->end_time;
            });
            
            foreach ($timeGroups as $sameTimeSchedules) {
                if ($sameTimeSchedules->count() > 1) {
                    $conflictCount += $sameTimeSchedules->count() - 1;
                }
            }
        }

        if ($conflictCount === 0) {
            $this->info("✓ Không có lớp nào trùng khung giờ");
        } else {
            $this->warn("⚠️ Phát hiện $conflictCount lớp trùng khung giờ");
        }

        $this->newLine();
        $this->info('✓ Lịch học đã sẵn sàng để hiển thị trên calendar!');
    }
}
